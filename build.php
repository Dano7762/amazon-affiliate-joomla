<?php
/**
 * Construit dist/pkg_aaj_<version>.zip et met à jour updates/pkg_aaj.xml.
 * La version vient de package/pkg_aaj.xml. Usage : php build.php
 */
$repo    = 'https://github.com/Dano7762/amazon-affiliate-joomla';
$version = (string) simplexml_load_file(__DIR__ . '/package/pkg_aaj.xml')->version;
$sources = [
    'com_aaj'             => 'component',
    'plg_content_aaj'     => 'plugin',
    'plg_editors-xtd_aaj' => 'plugin_xtd',
    'mod_aaj_products'    => 'module',
];

function zipFiles(string $target, array $files): void
{
    $zip = new ZipArchive();

    if ($zip->open($target, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException("Impossible de créer $target");
    }

    foreach ($files as $name => $path) {
        $zip->addFile($path, $name);
    }

    if (!$zip->close()) {
        throw new RuntimeException("Impossible d'écrire $target");
    }
}

function listFiles(string $dir): array
{
    $files = [];

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $file) {
        $files[str_replace('\\', '/', substr($file->getPathname(), strlen($dir) + 1))] = $file->getPathname();
    }

    ksort($files);

    return $files;
}

$package = ['pkg_aaj.xml' => __DIR__ . '/package/pkg_aaj.xml'];

foreach ($sources as $name => $dir) {
    $tmp = tempnam(sys_get_temp_dir(), 'aaj');
    zipFiles($tmp, listFiles(__DIR__ . "/$dir"));
    $package["$name.zip"] = $tmp;
}

$target = __DIR__ . "/dist/pkg_aaj_$version.zip";
zipFiles($target, $package);
array_map('unlink', array_slice($package, 1));

$sha = hash_file('sha256', $target);
file_put_contents(__DIR__ . '/updates/pkg_aaj.xml', <<<XML
<?xml version="1.0" encoding="utf-8"?>
<updates>
    <update>
        <name>AAJ - Amazon Affiliate Joomla</name>
        <description>AAJ - Amazon Affiliate Joomla</description>
        <element>pkg_aaj</element>
        <type>package</type>
        <client>site</client>
        <version>$version</version>
        <infourl title="AAJ">$repo/releases/tag/v$version</infourl>
        <downloads>
            <downloadurl type="full" format="zip">$repo/releases/download/v$version/pkg_aaj_$version.zip</downloadurl>
        </downloads>
        <sha256>$sha</sha256>
        <tags>
            <tag>stable</tag>
        </tags>
        <maintainer>AAJ</maintainer>
        <maintainerurl>$repo</maintainerurl>
        <targetplatform name="joomla" version="6\.[0-9]+"/>
        <php_minimum>8.3</php_minimum>
    </update>
</updates>

XML);

echo "dist/pkg_aaj_$version.zip\n";
