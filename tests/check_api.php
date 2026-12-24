<?php
// Self-check, no Joomla needed:  php tests/check_api.php
// Item shape = Creators API JSON, field paths from the official PHP SDK 1.3.0 models (AAWP 5.1.2).
// Asserts are skipped silently when zend.assertions != 1 (production php.ini): refuse to report a false OK.
if (ini_get('zend.assertions') !== '1') exit("Run with: php -d zend.assertions=1 tests/check_api.php\n");
ini_set('assert.exception', '1');
define('_JEXEC', 1);
require __DIR__ . '/../component/admin/classes/Product/AajProduct.php';
require __DIR__ . '/../component/admin/classes/Api/AmazonApi.php';

use Aaj\Component\Aaj\Administrator\Product\AajProduct;
use Aaj\Component\Aaj\Administrator\Api\AmazonApi;

$item = [
    'asin' => 'B000TEST01',
    'detailPageURL' => 'https://www.amazon.fr/dp/B000TEST01?tag=x-21',
    'itemInfo' => [
        'title' => ['displayValue' => 'Produit test'],
        'features' => ['displayValues' => ['A', 'B']],
        'byLineInfo' => ['brand' => ['displayValue' => 'Marque']],
    ],
    'images' => ['primary' => ['medium' => ['url' => 'https://m.media-amazon.com/m.jpg']]],
    'offersV2' => ['listings' => [
        ['isBuyBoxWinner' => true, 'merchantInfo' => ['id' => 'A1X6FK5RDHNB96'],
         'price' => ['money' => ['amount' => 19.99, 'currency' => 'EUR'],
                     'savings' => ['money' => ['amount' => 5.0], 'percentage' => 20],
                     'savingBasis' => ['money' => ['amount' => 24.99]]]],
        ['availability' => ['type' => 'IN_STOCK_SCARCE']], // availability only on 2nd listing
    ]],
    'customerReviews' => ['count' => 1234, 'starRating' => ['value' => 4.5]],
    'browseNodeInfo' => ['browseNodes' => [['salesRank' => 7]]],
];

$d = AajProduct::fromApiItem($item);
assert($d['price'] === '19.99' && $d['currency'] === 'EUR');
assert($d['savings'] === '5' && $d['savings_percentage'] === 20.0 && $d['savings_basis'] === '24.99');
assert($d['availability'] === 'in_stock');
assert($d['is_prime'] === 1 && $d['is_amazon_fulfilled'] === 0);
assert($d['reviews'] === 1234 && $d['rating'] === '4.5' && $d['salesrank'] === 7.0);
assert(!array_key_exists('binding', $d) && !array_key_exists('product_group', $d)); // not in DB schema
assert((new AajProduct($d))->isAvailable());
assert(!(new AajProduct(['availability' => 'out_of_stock']))->isAvailable());

$empty = AajProduct::fromApiItem(['asin' => 'X']);
assert($empty['availability'] === 'out_of_stock' && $empty['is_prime'] === 0 && $empty['price'] === '');

// Credential version: major from credential type, region from marketplace
$ver = fn(AmazonApi $a) => (fn() => $this->credVersion)->call($a);
assert($ver(new AmazonApi('amzn1.application-oa2-client.x', 's', 't', 'fr')) === '3.2');
assert($ver(new AmazonApi('amzn1.application-oa2-client.x', 's', 't', 'com')) === '3.1');
assert($ver(new AmazonApi('7abc123cognito', 's', 't', 'de')) === '2.2');
assert($ver(new AmazonApi('7abc123cognito', 's', 't', 'co.jp')) === '2.3');

// Lists: SearchItems paging (itemPage), NewestArrivals sort, numeric category = browse node
$stub = new class('amzn1.x', 's', 't', 'fr') extends AmazonApi {
    public array $calls = [];
    public function searchItems(string $keywords, string $searchIndex = 'All', int $count = 10,
        int $page = 1, string $sortBy = '', string $browseNodeId = ''): ?array {
        $this->calls[] = [$keywords, $page, $sortBy, $browseNodeId];
        return array_map(fn($i) => ['asin' => "P{$page}_{$i}"], range(1, 10));
    }
};
$items = $stub->getListItems('2454160031', 'NewReleases', 15);
assert(count($items) === 15 && $items[10]['asin'] === 'P2_1');
assert($stub->calls === [['', 1, 'NewestArrivals', '2454160031'], ['', 2, 'NewestArrivals', '2454160031']]);
$stub->calls = [];
$stub->getListItems('casque bluetooth', 'BestSellers', 5);
assert($stub->calls === [['casque bluetooth', 1, '', '']]);

// Requests carry only SDK model fields (GetItemsRequestContent / SearchItemsRequestContent), marketplace in header
$cap = new class('amzn1.x', 's', 'tag-21', 'fr') extends AmazonApi {
    public array $sent = [];
    protected function request(string $path, array $payload): ?array {
        $this->sent[$path] = $payload;
        return ['itemsResult' => ['items' => [['asin' => 'A']]], 'searchResult' => ['items' => [['asin' => 'B']]]];
    }
};
$cap->getItems(['B000TEST01']);
$cap->getListItems('2454160031', 'NewReleases', 10);
assert(array_keys($cap->sent['/catalog/v1/getItems']) === ['itemIds', 'partnerTag', 'resources']);
$sdkSearch = ['actor','artist','author','availability','brand','browseNodeId','condition','currencyOfPreference','deliveryFlags',
    'itemCount','itemPage','keywords','languagesOfPreference','maxPrice','minPrice','minReviewsRating','minSavingPercent',
    'partnerTag','properties','resources','searchIndex','sortBy','title'];
assert(!array_diff(array_keys($cap->sent['/catalog/v1/searchItems']), $sdkSearch));
assert($cap->sent['/catalog/v1/searchItems']['browseNodeId'] === '2454160031');
assert($cap->testCredentials() === true); // real SearchItems call, not just a token

// Authorization header: version sent for v3 too (SDK 1.3.0 DefaultApi::buildAuthenticatedHeaders)
$auth = fn(AmazonApi $a) => (fn() => $this->authHeader('TOK'))->call($a);
assert($auth(new AmazonApi('amzn1.application-oa2-client.x', 's', 't', 'fr')) === 'Bearer TOK, Version 3.2');
assert($auth(new AmazonApi('7abc123cognito', 's', 't', 'com')) === 'Bearer TOK, Version 2.1');

// Keyword Auto Linker
require __DIR__ . '/../component/admin/classes/Helper/Shortcode.php';
require __DIR__ . '/../component/admin/classes/Helper/AutoLinker.php';
use Aaj\Component\Aaj\Administrator\Helper\AutoLinker;
$kws  = [
    ['id' => 1, 'keyword' => 'casque', 'target_type' => 'asin', 'target_value' => 'b000test01', 'max_replacements' => 0],
    ['id' => 2, 'keyword' => 'casque bluetooth', 'target_type' => 'search', 'target_value' => 'casque bluetooth', 'max_replacements' => 1],
];
$opts = ['replacement_limit' => 2, 'max_links' => 6];
$al   = fn(string $h, array $o = []) => AutoLinker::process($h, $kws, $o + $opts, 'fr', 'tag-21');

$out = $al('<p>Un Casque bluetooth, un casque, un casque, un casque.</p>');
assert(substr_count($out, '<a ') === 3);                                     // 1 (limit 1) + 2 (global limit)
assert(str_contains($out, 'href="https://www.amazon.fr/s?k=casque%20bluetooth&amp;tag=tag-21"'));
assert(str_contains($out, '>Casque bluetooth</a>'));                         // longest first, case kept
assert(str_contains($out, 'href="https://www.amazon.fr/dp/B000TEST01/?tag=tag-21"'));
assert(str_contains($out, 'rel="sponsored nofollow"'));

$skip = '<a href="/x">casque</a><h2>casque</h2><code>casque</code>{aaj asin="B0" keywords="casque"}<span title="casque">x</span>';
assert($al($skip) === $skip);                                                // links, headings, code, shortcodes, attributes
assert(substr_count($al('<h2>casque</h2>', ['in_headings' => 1]), '<a ') === 1);
assert(substr_count($al('<p>casque casque casque</p>', ['max_links' => 1]), '<a ') === 1);
assert($al('<p>casques</p>') === '<p>casques</p>');                          // whole words only
assert(AutoLinker::buildUrl(['target_type' => 'asin', 'target_value' => '../evil'], 'fr', 't') === '');

// Shortcodes: custom tag next to {aaj}, encoded braces, other text left alone, quotes inside values
use Aaj\Component\Aaj\Administrator\Helper\Shortcode;
$sc = fn(string $t, string $tag = 'aaj') => preg_replace_callback('/' . Shortcode::regex($tag) . '/is',
    fn($m) => json_encode(Shortcode::parseAtts($m[0]), JSON_UNESCAPED_UNICODE), $t);
assert($sc('{aaj type="box" asin=\'B0\'}') === '{"type":"box","asin":"B0"}');
assert($sc('&#123;aaj title=&quot;Voir l&#39;offre&quot;&#125; fin}') === '{"title":"Voir l\'offre"} fin}');
assert($sc('&lt;b&gt; {aaj asin="B0"}') === '&lt;b&gt; {"asin":"B0"}');
assert($sc('{aajx asin="B0"} {amz asin="B0"}') === '{aajx asin="B0"} {amz asin="B0"}');
assert($sc('{amz asin="B0"}{aaj asin="B1"}', 'AMZ') === '{"asin":"B0"}{"asin":"B1"}');
assert(Shortcode::cleanTag('a}|b/') === 'ab' && Shortcode::cleanTag('{}') === 'aaj');
$enc = '&#123;aaj keywords="casque"&#125;{amz keywords="casque"}';
assert($al($enc, ['shortcode_tag' => 'amz']) === $enc);

// Failures that pause every call, versus those of a single item
$err = new ReflectionProperty(AmazonApi::class, 'errors');
$down = function (int|string $code, string $msg = 'x') use ($err): bool {
    $a = new AmazonApi('amzn1.x', 's', 't', 'fr');
    $err->setValue($a, [['Code' => $code, 'Message' => $msg]]);
    return $a->isUnavailable();
};
foreach ([0, 401, 403, 429, 500, 503, 'TokenError'] as $c) assert($down($c));
foreach ([400, 404, 'ItemNotAccessible'] as $c) assert(!$down($c));
assert($down(400, 'Token request failed: invalid_client'));
assert(!(new AmazonApi('amzn1.x', 's', 't', 'fr'))->isUnavailable());

echo "OK\n";
