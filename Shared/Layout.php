<?php
// Coquille HTML commune (menu latéral + contenu). Le contenu vient de chaque slice.
// $opts : surtitre (petit texte au-dessus du titre), actions (HTML des boutons d'en-tête),
//         entete (false = la slice affiche elle-même son titre), etroit (true = colonne étroite pour les formulaires).
final class Layout
{
    public static function page(Context $c, string $titre, string $contenu, array $opts = []): string
    {
        $u = $c->user();
        $flash = '';
        foreach ($c->session->takeFlash() as $f) {
            $type = in_array($f['t'], ['ko', 'alerte'], true) ? $f['t'] : 'ok';
            $flash .= '<p class="flash ' . $type . '" role="status">' . Icones::svg($type === 'ok' ? 'coche' : 'alerte', 18) . '<span>' . Html::e($f['m']) . '</span></p>';
        }
        $entete = ($opts['entete'] ?? true) ? Ui::entete($titre, (string)($opts['surtitre'] ?? ''), (string)($opts['actions'] ?? '')) : '';
        $classe = !empty($opts['etroit']) ? 'contenu etroit' : 'contenu';
        $corps = $u ? self::avecMenu($c, $u, $flash . $entete . $contenu, $classe) : '<main class="' . $classe . '" style="margin:0 auto">' . $flash . $entete . $contenu . '</main>';
        return self::document($titre, $corps);
    }

    /** Page sans menu (connexion, mot de passe oublié) : $corps est le HTML complet du <body>. */
    public static function nue(string $titre, string $corps): string
    {
        return self::document($titre, $corps);
    }

    private static function avecMenu(Context $c, array $u, string $contenu, string $classe): string
    {
        $initiales = '';
        foreach (preg_split('/\s+/', trim($u['nom'])) as $mot) {
            $initiales .= mb_strtoupper(mb_substr($mot, 0, 1));
        }
        $initiales = mb_substr($initiales, 0, 2);
        $marque = '<a class="marque" href="?p=tableau-de-bord"><span class="marque-logo">' . Icones::svg('ballon', 22) . '</span>'
                . '<span><b>Waylo</b><small>Volley Club</small></span></a>';
        return '<input type="checkbox" id="nav-toggle">'
             . '<div class="app"><aside class="lateral" id="menu">' . $marque . '<nav aria-label="Navigation principale">' . Menu::html($c) . '</nav>'
             . '<div class="lateral-bas"><a class="qui" href="?p=profil" style="text-decoration:none"><span class="avatar">' . Html::e($initiales) . '</span>'
             . '<span>' . Html::e($u['nom']) . '<small>' . Html::e(Roles::libelle($u['role'])) . '</small></span></a>'
             . '<form method="post" action="?p=deconnexion" class="inline">' . Html::csrfField($c->session)
             . '<button type="submit">' . Icones::svg('sortie', 16) . 'Déconnexion</button></form></div></aside>'
             . '<div><div class="barre-mobile">' . $marque . '<label for="nav-toggle" aria-label="Ouvrir le menu">' . Icones::svg('menu', 26) . '</label></div>'
             . '<main class="' . $classe . '">' . $contenu . '</main></div></div>';
    }

    private static function document(string $titre, string $corps): string
    {
        $t = Html::e($titre);
        // ?v=<date de modification> : le navigateur recharge le CSS/JS dès qu'ils changent (jamais de vieux style en cache)
        $css = 'style.css?v=' . (int)@filemtime(__DIR__ . '/../public/style.css');
        $js = 'app.js?v=' . (int)@filemtime(__DIR__ . '/../public/app.js');
        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b2545">
<title>$t - Waylo Volley</title>
<link rel="stylesheet" href="$css">
<script src="$js" defer></script>
</head>
<body>
$corps
</body>
</html>
HTML;
    }
}
