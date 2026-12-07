<?php
final class AjouterMembreView
{
    public static function form(Context $c, ?string $erreur = null, array $v = []): string
    {
        $err = $erreur ? '<p class="flash ko" role="alert">' . Icones::svg('alerte', 18) . '<span>' . Html::e($erreur) . '</span></p>' : '';
        $csrf = Html::csrfField($c->session);
        $nom = Html::e($v['nom'] ?? '');
        $email = Html::e($v['email'] ?? '');
        $num = Html::e($v['numero'] ?? '');
        $options = '';
        foreach (Roles::valides() as $r) {
            $options .= '<option value="' . $r . '"' . (($v['role'] ?? 'membre') === $r ? ' selected' : '') . '>' . Roles::libelle($r) . '</option>';
        }
        $postes = '<option value="">Non renseigné</option>';
        foreach (Postes::LISTE as $cle => $p) {
            $postes .= '<option value="' . Html::e($cle) . '"' . (($v['poste'] ?? '') === $cle ? ' selected' : '') . '>' . Html::e($p['libelle']) . '</option>';
        }
        $btn = Ui::bouton('Créer le compte', 'primaire');
        $retour = Ui::bouton('Retour', 'secondaire', '?p=membres');
        return <<<HTML
$err
<form method="post" action="?p=membre/ajouter" class="carte">
  $csrf
  <label for="nom">Nom</label><input id="nom" name="nom" value="$nom" required maxlength="100">
  <label for="email">Adresse e-mail</label><input id="email" type="email" name="email" value="$email" required>
  <div class="form-ligne">
    <div><label for="role">Rôle</label><select id="role" name="role">$options</select></div>
    <div><label for="poste">Poste (joueurs)</label><select id="poste" name="poste">$postes</select></div>
    <div><label for="numero">N° de maillot</label><input id="numero" type="number" name="numero" min="1" max="99" value="$num"></div>
  </div>
  <label for="mdp">Mot de passe temporaire</label><input id="mdp" name="mot_de_passe" autocomplete="off">
  <p class="aide">Laissez vide pour en générer un automatiquement.</p>
  <div class="form-actions">$btn $retour</div>
</form>
HTML;
    }
}
