<?php
final class CreerEvenementView
{
    public static function form(Context $c, ?string $erreur = null, array $v = []): string
    {
        $err = $erreur ? '<p class="flash ko" role="alert">' . Icones::svg('alerte', 18) . '<span>' . Html::e($erreur) . '</span></p>' : '';
        $csrf = Html::csrfField($c->session);
        $titre = Html::e($v['titre'] ?? '');
        $desc = Html::e($v['description'] ?? '');
        $debut = Html::e(SeanceDonnees::pourInput($v['debut'] ?? null));
        $fin = Html::e(SeanceDonnees::pourInput($v['fin'] ?? null));
        $limite = Html::e(SeanceDonnees::pourInput($v['date_limite'] ?? null));
        $lieu = Html::e($v['lieu'] ?? '');
        $btn = Ui::bouton('Créer l\'événement', 'primaire', null, 'trophee');
        return <<<HTML
$err
<form method="post" action="?p=evenement/creer" class="carte">
  $csrf
  <label for="titre">Titre</label><input id="titre" name="titre" value="$titre" required maxlength="150">
  <label for="description">Description</label><textarea id="description" name="description" rows="4" maxlength="2000">$desc</textarea>
  <div class="form-ligne">
    <div><label for="debut">Début</label><input id="debut" type="datetime-local" name="debut" value="$debut" required></div>
    <div><label for="fin">Fin</label><input id="fin" type="datetime-local" name="fin" value="$fin" required></div>
  </div>
  <label for="lieu">Lieu</label><input id="lieu" name="lieu" value="$lieu" required maxlength="150">
  <label for="limite">Date limite d'inscription</label><input id="limite" type="datetime-local" name="date_limite" value="$limite" required>
  <div class="form-actions">$btn</div>
</form>
HTML;
    }
}
