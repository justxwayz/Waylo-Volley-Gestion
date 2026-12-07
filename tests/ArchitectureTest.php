<?php
// Garde-fous du monolithe modulaire :
//  1. Un module ne connaît d'un autre module que son dossier Api/ (son interface publique).
//  2. Shared/ ne dépend d'aucun module.
//  3. Chaque module contient au moins une slice ; une slice = Route + Handler + (View) + Test.
$racine = dirname(__DIR__);
$modules = array_map('basename', glob($racine . '/Modules/*', GLOB_ONLYDIR));
sort($modules);

/** @var array<string,string> classe => module (hors Api) */
$interne = [];
/** @var array<string,string> classe => module (Api) */
$publique = [];
foreach ($modules as $m) {
    foreach (glob("$racine/Modules/$m/*/*.php") as $f) {
        $classe = basename($f, '.php');
        if (str_ends_with($classe, 'Test') || $classe === 'Route') continue;
        if (basename(dirname($f)) === 'Api') $publique[$classe] = $m; else $interne[$classe] = $m;
    }
}

$violations = [];
foreach ($modules as $m) {
    foreach (glob("$racine/Modules/$m/*/*.php") as $f) {
        if (str_ends_with($f, 'Test.php')) continue;
        $code = file_get_contents($f);
        foreach ($interne as $classe => $autre) {
            if ($autre !== $m && preg_match('/\b' . preg_quote($classe, '/') . '\b/', $code)) {
                $violations[] = "$m (" . basename($f) . ") -> $autre::$classe";
            }
        }
    }
}
T::check(!$violations, 'architecture : un module ne touche que l\'Api des autres modules' . ($violations ? ' [' . implode('; ', $violations) . ']' : ''));

$fuites = [];
foreach (glob("$racine/Shared/*.php") as $f) {
    $code = file_get_contents($f);
    foreach (array_merge($interne, $publique) as $classe => $m) {
        if (preg_match('/\b' . preg_quote($classe, '/') . '\b/', $code)) $fuites[] = basename($f) . " -> $classe";
    }
}
T::check(!$fuites, 'architecture : Shared ne dépend d\'aucun module' . ($fuites ? ' [' . implode('; ', $fuites) . ']' : ''));

foreach ($modules as $m) {
    $slices = array_filter(glob("$racine/Modules/$m/*", GLOB_ONLYDIR), fn($d) => basename($d) !== 'Api');
    T::check(count($slices) >= 1, "module $m : au moins une slice");
    foreach ($slices as $d) {
        $s = basename($d);
        $ok = is_file("$d/Route.php") && glob("$d/*Test.php") && glob("$d/*Handler.php") || is_file("$d/Route.php") && glob("$d/*Test.php");
        T::check((bool)$ok, "slice $m/$s : Route + Test présents");
    }
}

// Propriété des données : dans la boutique, chaque module ne lit et n'écrit QUE ses propres tables.
$tables = [
    'Catalogue'   => ['produit'],
    'Commande'    => ['panier_ligne', 'commande', 'commande_ligne'],
    'Paiement'    => ['paiement'],
    'Facturation' => ['facture'],
];
$intrus = [];
foreach ($tables as $m => $miennes) {
    foreach (glob("$racine/Modules/$m/*/*.php") as $f) {
        if (str_ends_with($f, 'Test.php')) continue;
        preg_match_all('/\b(?:FROM|JOIN|INTO|UPDATE)\s+([a-z_]+)/i', file_get_contents($f), $mm);
        foreach ($mm[1] as $t) {
            if (!in_array(strtolower($t), $miennes, true) && !in_array(strtolower($t), ['select', 'set'], true)) $intrus[] = "$m (" . basename($f) . ") -> $t";
        }
    }
}
T::check(!$intrus, 'architecture : les modules boutique ne touchent que leurs propres tables' . ($intrus ? ' [' . implode('; ', array_unique($intrus)) . ']' : ''));
