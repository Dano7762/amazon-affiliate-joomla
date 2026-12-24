<?php
/**
 * Vérifie que le français et l'anglais ont les mêmes clés, et que chaque clé utilisée existe.
 * Usage : php tests/check_language.php
 */
$root   = dirname(__DIR__);
$errors = [];
$all    = [];

foreach (glob("$root/{component/admin,module,plugin,plugin_xtd,package}/language/en-GB/*.ini", GLOB_BRACE) as $en) {
    $fr   = str_replace('en-GB', 'fr-FR', $en);
    $name = basename($en);
    $a    = parse_ini_file($en, false, INI_SCANNER_RAW);
    $b    = is_file($fr) ? parse_ini_file($fr, false, INI_SCANNER_RAW) : false;

    if (!$a || !$b) {
        $errors[] = "$name : fichier absent ou illisible dans une langue";
        continue;
    }

    foreach (array_merge(array_diff_key($a, $b), array_diff_key($b, $a)) as $key => $_) {
        $errors[] = "$name : $key n'existe que dans une langue";
    }

    foreach (array_intersect_key($a, $b) as $key => $text) {
        preg_match_all('/%[sd]/', $text, $m1);
        preg_match_all('/%[sd]/', $b[$key], $m2);

        if ($m1 !== $m2) {
            $errors[] = "$name : $key n'a pas les mêmes paramètres dans les deux langues";
        }
    }

    $all += $a;
}

$used = [];

foreach (['component', 'module', 'plugin', 'plugin_xtd', 'package'] as $dir) {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/$dir", FilesystemIterator::SKIP_DOTS)) as $file) {
        if (in_array($file->getExtension(), ['php', 'xml'], true)) {
            preg_match_all('/\b(?:COM|MOD|PLG|PKG)_[A-Z_]*AAJ[A-Z0-9_]*\b/', file_get_contents($file), $m);
            $used += array_flip($m[0]);
        }
    }
}

foreach (array_diff_key($used, $all) as $key => $_) {
    $errors[] = "$key est utilisée mais absente des fichiers de langue";
}

echo $errors ? implode(PHP_EOL, $errors) . PHP_EOL : 'OK' . PHP_EOL;
exit($errors ? 1 : 0);
