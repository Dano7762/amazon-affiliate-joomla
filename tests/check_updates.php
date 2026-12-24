<?php
/**
 * Vérifie que manifestes, updates/pkg_aaj.xml et zip de dist/ concordent.
 * À lancer avant chaque release : php tests/check_updates.php
 */
$root   = dirname(__DIR__);
$errors = [];
$check  = function (bool $ok, string $msg) use (&$errors) {
    if (!$ok) {
        $errors[] = $msg;
    }
};

$package = simplexml_load_file("$root/package/pkg_aaj.xml");
$update  = simplexml_load_file("$root/updates/pkg_aaj.xml")->update;
$version = (string) $package->version;
$file    = "$root/dist/pkg_aaj_$version.zip";
$repo    = 'Dano7762/amazon-affiliate-joomla';

$check(
    trim((string) $package->updateservers->server) === "https://raw.githubusercontent.com/$repo/main/updates/pkg_aaj.xml",
    'Adresse du serveur de mise à jour incorrecte'
);
$check((string) $update->version === $version, "Version {$update->version} annoncée, paquet en $version");
$check(
    (string) $update->downloads->downloadurl === "https://github.com/$repo/releases/download/v$version/pkg_aaj_$version.zip",
    'URL de téléchargement incorrecte'
);
$check(is_file($file) && hash_file('sha256', $file) === (string) $update->sha256, 'Zip absent de dist/ ou sha256 différent');

// Joomla cherche les SQL dans le dossier admin installé et ignore en silence tout charset autre que utf8
$component = simplexml_load_file("$root/component/aaj.xml");

foreach ([$component->install->sql->file, $component->uninstall->sql->file] as $sql) {
    $check((string) $sql['charset'] === 'utf8' && is_file("$root/component/admin/$sql"), "SQL ignoré ou introuvable : $sql");
}

$check(is_dir("$root/component/admin/{$component->update->schemas->schemapath}"), 'Dossier des mises à jour SQL introuvable');

$zip = new ZipArchive();

if (is_file($file) && $zip->open($file) === true) {
    $check(
        simplexml_load_string((string) $zip->getFromName('pkg_aaj.xml'))->asXML() === $package->asXML(),
        'Manifeste du paquet différent des sources'
    );

    $sources = [
        'com_aaj.zip'             => 'component/aaj.xml',
        'plg_content_aaj.zip'     => 'plugin/aaj.xml',
        'plg_editors-xtd_aaj.zip' => 'plugin_xtd/aaj.xml',
        'mod_aaj_products.zip'    => 'module/mod_aaj_products.xml',
    ];
    $listed = array_map('strval', iterator_to_array($package->files->file, false));
    $check(!array_diff_key($sources, array_flip($listed)) && count($listed) === 4, 'Liste des extensions du paquet incorrecte');

    foreach ($sources as $name => $path) {
        $check((string) simplexml_load_file("$root/$path")->version === $version, "$path : version différente de $version");

        $tmp = tempnam(sys_get_temp_dir(), 'aaj');
        file_put_contents($tmp, (string) $zip->getFromName($name));
        $inner = new ZipArchive();

        if ($inner->open($tmp) !== true) {
            $errors[] = "$name : absent ou illisible";
            continue;
        }

        // Chaque fichier source doit être dans le zip, à l'identique (fins de ligne mises à part)
        $dir   = "$root/" . dirname($path);
        $count = 0;

        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $source) {
            $entry = str_replace('\\', '/', substr($source->getPathname(), strlen($dir) + 1));
            $count++;
            $check(
                str_replace("\r\n", "\n", (string) $inner->getFromName($entry))
                    === str_replace("\r\n", "\n", file_get_contents($source->getPathname())),
                "$name : $entry absent ou périmé, relancer build.php"
            );
        }

        $check($inner->numFiles === $count, "$name : fichiers en trop");
        $inner->close();
        unlink($tmp);
    }
}

echo $errors ? implode(PHP_EOL, $errors) . PHP_EOL : 'OK' . PHP_EOL;
exit($errors ? 1 : 0);
