<?php
/**
 * Shortcode recognition, shared by the content plugin and the Auto Linker.
 *
 * Pure string processing, no Joomla calls, so tests/check_api.php can run it.
 *
 * @package Aaj\Component\Aaj
 */

namespace Aaj\Component\Aaj\Administrator\Helper;

defined('_JEXEC') or die;

class Shortcode
{
    /**
     * Keep only characters that are safe in a shortcode name; falls back to "aaj".
     */
    public static function cleanTag(string $tag): string
    {
        return preg_replace('/[^a-z0-9_-]/', '', strtolower($tag)) ?: 'aaj';
    }

    /**
     * Regex body (no delimiters, no capture group, use with /is) for {aaj ...} and {<custom tag> ...}.
     * {aaj} always works, so existing articles survive a change of the setting. Braces may be
     * HTML-encoded by the editor (JCE).
     */
    public static function regex(string $tag = 'aaj'): string
    {
        $tags = implode('|', array_unique(['aaj', self::cleanTag($tag)]));

        return '(?:\{|&#0*123;|&#x0*7b;|&lcub;|&lbrace;)(?:' . $tags . ')(?![a-z0-9_-])'
            . '(?:(?!&#0*125;|&#x0*7d;|&rcub;|&rbrace;)[^}])*(?:\}|&#0*125;|&#x0*7d;|&rcub;|&rbrace;)';
    }

    /**
     * Attributes of one matched shortcode. A value may contain the other kind of quote (title="Voir l'offre").
     */
    public static function parseAtts(string $shortcode): array
    {
        $atts = [];
        preg_match_all(
            '/(\w+)\s*=\s*(["\'])(.*?)\2/s',
            html_entity_decode($shortcode, ENT_QUOTES, 'UTF-8'),
            $matches,
            PREG_SET_ORDER
        );
        foreach ($matches as $m) {
            $atts[strtolower($m[1])] = $m[3];
        }
        return $atts;
    }
}
