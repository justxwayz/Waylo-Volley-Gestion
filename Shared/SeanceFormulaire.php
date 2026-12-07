<?php
// Formulaire HTML d'une séance, commun à CreerSeance et ModifierSeance (et ses champs type / entraîneur réutilisés par la récurrence).
final class SeanceFormulaire
{
    /** Listes déroulantes "Type" et "Entraîneur". */
    public static function champsTypeEntraineur(Context $c, array $valeurs): string
    {
        $type = $valeurs['type'] ?? 'technique';
        $coach = (string)($valeurs['entraineur'] ?? $valeurs['entraineur_id'] ?? '');
        $types = '';
        foreach (TypesSeance::LISTE as $cle => $libelle) {
            $types .= '<option value="' . Html::e($cle) . '"' . ($cle === $type ? ' selected' : '') . '>' . Html::e($libelle) . '</option>';
        }
        $coachs = '<option value="">Non renseigné</option>';
        foreach (SeanceDonnees::entraineurs($c->db) as $e) {
            $coachs .= '<option value="' . (int)$e['id'] . '"' . ((string)$e['id'] === $coach ? ' selected' : '') . '>' . Html::e($e['nom']) . ' (' . Html::e(Roles::libelle($e['role'])) . ')</option>';
        }
        return '<div class="form-ligne"><div><label for="type">Type de séance</label><select id="type" name="type">' . $types . '</select></div>'
             . '<div><label for="entraineur">Entraîneur</label><select id="entraineur" name="entraineur">' . $coachs . '</select></div></div>';
    }

    /**
     * @param array $valeurs titre, debut, fin, lieu, type, entraineur (debut/fin au format datetime-local ou SQL)
     * @param string $lienAnnuler  si fourni, ajoute un lien "Annuler" à côté du bouton
     */
    public static function render(Context $c, string $action, string $bouton, array $valeurs = [], ?string $erreur = null, ?string $lienAnnuler = null): string
    {
        $err = $erreur ? '<p class="flash ko" role="alert">' . Icones::svg('alerte', 18) . '<span>' . Html::e($erreur) . '</span></p>' : '';
        $csrf = Html::csrfField($c->session);
        $titre = Html::e($valeurs['titre'] ?? 'Entraînement');
        $debut = Html::e(SeanceDonnees::pourInput($valeurs['debut'] ?? null));
        $fin = Html::e(SeanceDonnees::pourInput($valeurs['fin'] ?? null));
        $lieu = Html::e($valeurs['lieu'] ?? '');
        $champs = self::champsTypeEntraineur($c, $valeurs);
        $lien = $lienAnnuler ? Ui::bouton('Annuler', 'secondaire', $lienAnnuler) : '';
        $btn = Ui::bouton($bouton, 'primaire');
        return <<<HTML
$err
<form method="post" action="{$action}" class="carte">
  $csrf
  <label for="titre">Titre</label><input id="titre" name="titre" value="$titre" required maxlength="150">
  $champs
  <div class="form-ligne">
    <div><label for="debut">Début</label><input id="debut" type="datetime-local" name="debut" value="$debut" required></div>
    <div><label for="fin">Fin</label><input id="fin" type="datetime-local" name="fin" value="$fin" required></div>
  </div>
  <label for="lieu">Lieu</label><input id="lieu" name="lieu" value="$lieu" required maxlength="150">
  <div class="form-actions">$btn $lien</div>
</form>
HTML;
    }
}
