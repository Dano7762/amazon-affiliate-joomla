<?php
/**
 * Vérifie que manifestes, fichiers updates/*.xml et zips de dist/ concordent.
 * À lancer avant chaque release : php tests/check_updates.php
 */
$root   = dirname(__DIR__);
$repo   = 'Dano7762/amazon-affiliate-joomla';
$errors = [];
$check  = function (bool $ok, string $msg) use (&$errors) {
    if (!$ok) {
        $errors[] = $msg;
    }
};

// manifeste => [fichier updates, type, element, dossier du plugin, client]
$extensions = [
    'component/aaj.xml'           => ['com_aaj', 'component', 'com_aaj', '', 'administrator'],
    'plugin/aaj.xml'              => ['plg_content_aaj', 'plugin', 'aaj', 'content', 'site'],
    'module/mod_aaj_products.xml' => ['mod_aaj_products', 'module', 'mod_aaj_products', '', 'site'],
    'plugin_xtd/aaj.xml'          => ['plg_editors-xtd_aaj', 'plugin', 'aaj', 'editors-xtd', 'site'],
];
$tags = [];

foreach ($extensions as $path => [$name, $type, $element, $folder, $client]) {
    $manifest = simplexml_load_file("$root/$path");
    $feed     = simplexml_load_file("$root/updates/$name.xml");

    if (!$manifest || !$feed) {
        $errors[] = "$name : XML illisible";
        continue;
    }

    $update  = $feed->update;
    $version = (string) $manifest->version;
    $url     = trim((string) $update->downloads->downloadurl);

    $check(count($feed->update) === 1, "$name : une seule entrée <update> attendue");
    $check(
        trim((string) $manifest->updateservers->server) === "https://raw.githubusercontent.com/$repo/main/updates/$name.xml",
        "$name : adresse du serveur de mise à jour incorrecte"
    );
    $check((string) $update->version === $version, "$name : version {$update->version} annoncée, manifeste en $version");
    $check(
        [(string) $update->type, (string) $update->element, (string) $update->folder, (string) $update->client]
            === [$type, $element, $folder, $client],
        "$name : identité de l'extension incorrecte"
    );

    $pattern = '~^https://github\.com/' . preg_quote($repo, '~') . '/releases/download/(v[0-9.]+)/([^/]+\.zip)$~';

    if (!preg_match($pattern, $url, $m)) {
        $errors[] = "$name : URL de téléchargement incorrecte";
        continue;
    }

    $tags[$m[1]] = true;
    $check(str_ends_with($m[2], "_{$name}_$version.zip"), "$name : nom de zip incorrect ({$m[2]})");
    $zip = "$root/dist/{$m[2]}";

    if (!is_file($zip)) {
        $errors[] = "$name : {$m[2]} absent de dist/";
        continue;
    }

    $check(hash_file('sha256', $zip) === (string) $update->sha256, "$name : sha256 différent du zip");

    $archive = new ZipArchive();
    $opened  = $archive->open($zip) === true;
    $packed  = $opened ? simplexml_load_string((string) $archive->getFromName(basename($path))) : false;
    $check($packed && $packed->asXML() === $manifest->asXML(), "$name : manifeste du zip différent des sources");
}

$check(count($tags) === 1, 'Les quatre fichiers doivent pointer vers la même release');

echo $errors ? implode(PHP_EOL, $errors) . PHP_EOL : 'OK' . PHP_EOL;
exit($errors ? 1 : 0);
