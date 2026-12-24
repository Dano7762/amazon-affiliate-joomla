<?php
/**
 * Keyword Auto Linker (port of AAWP 5.1.3): turns keywords in text into Amazon affiliate links.
 *
 * Pure string processing, no Joomla calls, so tests/check_api.php can run it.
 *
 * @package Aaj\Component\Aaj
 */

namespace Aaj\Component\Aaj\Administrator\Helper;

defined('_JEXEC') or die;

class AutoLinker
{
    /**
     * @param string $html     Content to process
     * @param array  $keywords Rows of #__aaj_keywords (id, keyword, target_type asin|search, target_value, max_replacements)
     * @param array  $opts     replacement_limit, max_links, target, rel, css_class, in_headings, shortcode_tag
     * @param string $tld      Amazon store, e.g. 'fr'
     * @param string $tag      Associate tag
     */
    public static function process(string $html, array $keywords, array $opts, string $tld, string $tag): string
    {
        // lower-cased keyword => [row, url]; first row wins on duplicates
        $lookup = [];
        foreach ($keywords as $kw) {
            $key = mb_strtolower(trim($kw['keyword'] ?? ''));
            if ($key !== '' && !isset($lookup[$key]) && ($url = self::buildUrl($kw, $tld, $tag))) {
                $lookup[$key] = [$kw, $url];
            }
        }
        if (!$lookup || $html === '') {
            return $html;
        }

        // One alternation, longest first, so a text node is scanned once and inserted links are never re-scanned.
        $alts = array_map(fn($k) => preg_quote($k, '/'), array_keys($lookup));
        usort($alts, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        $pattern = '/(?<![\w&])(?:' . implode('|', $alts) . ')(?!\w)/iu';

        $globalLimit = (int) ($opts['replacement_limit'] ?? 2);
        $pageCap     = (int) ($opts['max_links'] ?? 6);
        $target      = htmlspecialchars($opts['target'] ?? '_blank', ENT_QUOTES, 'UTF-8');
        $rel         = htmlspecialchars($opts['rel'] ?? 'sponsored nofollow', ENT_QUOTES, 'UTF-8');
        $class       = trim('aaj-autolink ' . preg_replace('/[^\w -]/', '', $opts['css_class'] ?? ''));
        $inHeadings  = !empty($opts['in_headings']);

        $total  = 0;
        $counts = [];
        $depth  = ['a' => 0, 'h' => 0, 'code' => 0];

        // Tags and {aaj ...} shortcodes are delimiters: only the text between them is touched.
        $parts = preg_split('/(<[^>]+>|' . Shortcode::regex($opts['shortcode_tag'] ?? 'aaj') . ')/is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($parts as $i => $part) {
            if ($part === '') continue;
            if ($i % 2) { // odd = captured delimiter
                if (preg_match('/^<(\/?)(a|h[1-6]|code|pre|script|style)[\s>]/i', $part, $m)) {
                    $k = strtolower($m[2]);
                    $k = $k === 'a' ? 'a' : ($k[0] === 'h' ? 'h' : 'code');
                    $depth[$k] = max(0, $depth[$k] + ($m[1] === '/' ? -1 : 1));
                }
                continue;
            }
            if ($depth['a'] || $depth['code'] || ($depth['h'] && !$inHeadings)) continue;
            if ($pageCap > 0 && $total >= $pageCap) break;

            $replaced = preg_replace_callback($pattern, function ($m) use ($lookup, $globalLimit, $pageCap, $target, $rel, $class, &$counts, &$total) {
                [$kw, $url] = $lookup[mb_strtolower($m[0])];
                $id    = (int) ($kw['id'] ?? 0);
                $limit = (int) ($kw['max_replacements'] ?? 0) ?: $globalLimit;

                if (($limit > 0 && ($counts[$id] ?? 0) >= $limit) || ($pageCap > 0 && $total >= $pageCap)) {
                    return $m[0];
                }
                $counts[$id] = ($counts[$id] ?? 0) + 1;
                $total++;

                // $m[0] is already HTML text (entities intact), so it is not re-escaped
                return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" class="' . $class
                     . '" target="' . $target . '" rel="' . $rel . '">' . $m[0] . '</a>';
            }, $part);

            if ($replaced !== null) {
                $parts[$i] = $replaced;
            }
        }

        return implode('', $parts);
    }

    public static function buildUrl(array $kw, string $tld, string $tag): string
    {
        $value = trim($kw['target_value'] ?? '');
        if ($value === '') {
            return '';
        }
        $tagQ = $tag !== '' ? 'tag=' . rawurlencode($tag) : '';

        if (($kw['target_type'] ?? 'asin') === 'asin') {
            if (!preg_match('/^[A-Z0-9]{10}$/i', $value)) {
                return '';
            }
            return "https://www.amazon.{$tld}/dp/" . strtoupper($value) . '/' . ($tagQ ? "?{$tagQ}" : '');
        }

        return "https://www.amazon.{$tld}/s?k=" . rawurlencode($value) . ($tagQ ? "&{$tagQ}" : '');
    }
}
