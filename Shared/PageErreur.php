<?php
// Page d'erreur autonome : n'a besoin ni de la base, ni de la session (elle sert justement quand elles sont en panne).
final class PageErreur
{
    public static function html(Throwable $e, bool $debug = false): array
    {
        $r = Erreurs::classer($e);
        $detail = '';
        if ($debug) {
            $detail = '<details><summary>Détail technique (APP_DEBUG=1)</summary><pre>'
                    . htmlspecialchars(Erreurs::masquer(get_class($e) . ': ' . $e->getMessage()), ENT_QUOTES, 'UTF-8') . '</pre></details>';
        }
        $conseil = $r['conseil'] ? '<p class="muted">' . htmlspecialchars($r['conseil'], ENT_QUOTES, 'UTF-8') . '</p>' : '';
        $titre = htmlspecialchars($r['titre'], ENT_QUOTES, 'UTF-8');
        $message = htmlspecialchars($r['message'], ENT_QUOTES, 'UTF-8');
        $page = <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>$titre - Waylo Volley</title>
<style>html{--marine:#0b2545;--azur:#3eadf2}body{font:15px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;background:#f3f5f8;color:#1c2431;margin:0}
main{max-width:560px;margin:14vh auto;padding:0 1rem}.carte{background:#fff;border:1px solid #dfe4ec;border-top:6px solid var(--azur);border-radius:12px;padding:1.6rem;box-shadow:0 2px 8px rgba(11,37,69,.08)}
.marque{font:italic 800 1rem system-ui;letter-spacing:.12em;text-transform:uppercase;color:var(--azur);margin:0 0 .6rem}h1{margin:0 0 .5rem;font:italic 800 1.9rem/1.1 "Arial Narrow",system-ui,sans-serif;text-transform:uppercase;color:var(--marine)}
.muted{color:#5d6879}a.btn{display:inline-block;background:#1769b8;color:#fff;text-decoration:none;font-weight:600;padding:.5rem 1rem;border-radius:8px}pre{white-space:pre-wrap;background:#f3f5f8;padding:.6rem;border-radius:8px}</style>
</head>
<body><main><div class="carte" role="alert">
<p class="marque">Waylo Volley</p>
<h1>$titre</h1>
<p>$message</p>
$conseil
<p><a class="btn" href="">Réessayer</a></p>
$detail
</div></main></body>
</html>
HTML;
        return ['code' => $r['code'], 'html' => $page];
    }

    public static function envoyer(Throwable $e): void
    {
        Erreurs::journaliser($e);
        $p = self::html($e, getenv('APP_DEBUG') === '1');
        if (!headers_sent()) {
            http_response_code($p['code']);
            header('Content-Type: text/html; charset=utf-8');
            if ($p['code'] === 503) {
                header('Retry-After: 10');
            }
        }
        echo $p['html'];
    }
}
