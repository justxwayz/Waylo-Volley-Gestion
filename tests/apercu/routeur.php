<?php
// Aperçu SANS Docker ni MySQL (développement uniquement) :
//   php tests/apercu/preparer.php && php -S 127.0.0.1:8099 -t public tests/apercu/routeur.php
// Utilise une base SQLite jetable remplie par DonneesDemo (mêmes données que le seed MySQL).
// WAYLO_NOW="2026-12-07 09:30:00" fige l'heure pour des captures reproductibles.
require __DIR__ . '/../bootstrap.php';
$fichier = __DIR__ . '/../../public' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (is_file($fichier)) {
    return false;
}
$db = new PDO('sqlite:' . sys_get_temp_dir() . '/waylo-apercu.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
try {
    $ctx = new Context($db, Session::native(), new DateTimeImmutable(getenv('WAYLO_NOW') ?: 'now'), $_GET, $_POST, $_SERVER['REQUEST_METHOD'] ?? 'GET');
    Router::dispatch($ctx, (string)($_GET['p'] ?? 'tableau-de-bord'))->send();
} catch (Throwable $e) {
    PageErreur::envoyer($e);
}
