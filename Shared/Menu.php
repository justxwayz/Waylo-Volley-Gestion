<?php
// Le menu est construit ICI, et seulement ici, à partir des routes.
// Chaque slice déclare son entrée dans son Route.php ('menu' => ['label' => ..., 'ordre' => ...]) ;
// le rôle requis de la route décide qui la voit (hiérarchie membre < coach < admin).
final class Menu
{
    /**
     * @param array|null $index index des routes (par défaut : Router::index())
     * @return array<int,array{path:string,label:string,groupe:string,icone:string}>
     */
    public static function pour(?array $utilisateur, ?array $index = null): array
    {
        if (!$utilisateur) {
            return [];
        }
        $index ??= Router::index();
        $entrees = [];
        foreach ($index as $path => $def) {
            if (!$def['menu'] || !Roles::atteint($utilisateur['role'], $def['role'])) {
                continue;
            }
            $label = str_replace(':nom', $utilisateur['nom'], $def['menu']['label']);
            $entrees[] = ['path' => $path, 'label' => $label, 'ordre' => $def['menu']['ordre'] ?? 50,
                'groupe' => $def['menu']['groupe'] ?? 'Club', 'icone' => $def['menu']['icone'] ?? 'info'];
        }
        usort($entrees, fn($a, $b) => [$a['ordre'], $a['label']] <=> [$b['ordre'], $b['label']]);
        return array_map(fn($e) => ['path' => $e['path'], 'label' => $e['label'], 'groupe' => $e['groupe'], 'icone' => $e['icone']], $entrees);
    }

    /** Menu latéral : entrées regroupées (Club / Mon espace / Gestion), puis identité et déconnexion. */
    public static function html(Context $c): string
    {
        $u = $c->user();
        if (!$u) {
            return '';
        }
        $courant = (string)($c->get['p'] ?? 'tableau-de-bord');
        $parGroupe = [];
        foreach (self::pour($u) as $e) {
            $parGroupe[$e['groupe']][] = $e;
        }
        $html = '';
        foreach (['Club', 'Boutique', 'Mon espace', 'Gestion'] as $g) {
            if (empty($parGroupe[$g])) {
                continue;
            }
            $html .= '<p class="nav-groupe">' . Html::e($g) . '</p>';
            foreach ($parGroupe[$g] as $e) {
                $html .= '<a href="?p=' . Html::e($e['path']) . '"' . ($e['path'] === $courant ? ' aria-current="page"' : '') . '>'
                       . Icones::svg($e['icone']) . '<span>' . Html::e($e['label']) . '</span></a>';
            }
        }
        return $html;
    }
}
