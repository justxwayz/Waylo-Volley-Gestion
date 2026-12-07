<?php
final class ModifierMonProfilView
{
    public static function form(Context $c, array $membre, ?string $erreur = null): string
    {
        $err = $erreur ? '<p class="flash ko" role="alert">' . Icones::svg('alerte', 18) . '<span>' . Html::e($erreur) . '</span></p>' : '';
        $csrf = Html::csrfField($c->session);
        $nom = Html::e($membre['nom']);
        $email = Html::e($membre['email']);
        $btn = Ui::bouton('Enregistrer', 'primaire');
        $sport = '';
        if (($membre['role'] ?? '') === 'membre') {
            $opts = '<option value="">Non renseigné</option>';
            foreach (Postes::LISTE as $cle => $p) {
                $opts .= '<option value="' . Html::e($cle) . '"' . ($membre['poste'] === $cle ? ' selected' : '') . '>' . Html::e($p['libelle']) . '</option>';
            }
            $num = Html::e($membre['numero_maillot'] ?? '');
            $sport = '<h2 style="margin-top:1.4rem">Sur le terrain</h2><div class="form-ligne">'
                   . '<div><label for="poste">Poste</label><select id="poste" name="poste">' . $opts . '</select></div>'
                   . '<div><label for="numero">Numéro de maillot</label><input id="numero" type="number" name="numero" min="1" max="99" value="' . $num . '"></div></div>';
        }
        return <<<HTML
$err
<form method="post" action="?p=profil" class="carte">
  $csrf
  <label for="email">Adresse e-mail (non modifiable)</label><input id="email" value="$email" disabled>
  <label for="nom">Nom</label><input id="nom" name="nom" value="$nom" required maxlength="100">
  $sport
  <h2 style="margin-top:1.4rem">Changer de mot de passe <span class="muted petit">(facultatif)</span></h2>
  <label for="ancien">Ancien mot de passe</label><input id="ancien" type="password" name="ancien" autocomplete="current-password">
  <label for="nouveau">Nouveau mot de passe</label><input id="nouveau" type="password" name="nouveau" autocomplete="new-password">
  <p class="aide">8 caractères minimum.</p>
  <div class="form-actions">$btn</div>
</form>
HTML;
    }
}
