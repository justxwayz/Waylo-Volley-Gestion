<?php
final class CreerSeanceRecurrenteView
{
    public static function form(Context $c, ?string $erreur = null, array $v = []): string
    {
        $err = $erreur ? '<p class="flash ko" role="alert">' . Icones::svg('alerte', 18) . '<span>' . Html::e($erreur) . '</span></p>' : '';
        $csrf = Html::csrfField($c->session);
        $coches = array_map('intval', (array)($v['jours'] ?? [2, 4]));
        $jours = '';
        foreach (CreerSeanceRecurrenteHandler::JOURS as $n => $nom) {
            $jours .= '<label class="option"><input type="checkbox" name="jours[]" value="' . $n . '"'
                    . (in_array($n, $coches, true) ? ' checked' : '') . '> ' . $nom . '</label>';
        }
        $titre = Html::e($v['titre'] ?? 'Entrainement');
        $lieu = Html::e($v['lieu'] ?? '');
        $hd = Html::e($v['heure_debut'] ?? '20:00');
        $hf = Html::e($v['heure_fin'] ?? '22:00');
        $dd = Html::e($v['date_debut'] ?? '');
        $df = Html::e($v['date_fin'] ?? '');
        $max = CreerSeanceRecurrenteHandler::MAX_SEANCES;
        $champs = SeanceFormulaire::champsTypeEntraineur($c, $v);
        $btn = Ui::bouton('Générer les séances', 'primaire', null, 'repeter');
        return <<<HTML
$err
<form method="post" action="?p=seance/recurrente" class="carte">
  $csrf
  <label for="titre">Titre</label><input id="titre" name="titre" value="$titre" required maxlength="150">
  $champs
  <label for="lieu">Lieu</label><input id="lieu" name="lieu" value="$lieu" required maxlength="150">
  <label>Jours de la semaine</label><div>$jours</div>
  <div class="form-ligne">
    <div><label for="hd">Heure de début</label><input id="hd" type="time" name="heure_debut" value="$hd" required></div>
    <div><label for="hf">Heure de fin</label><input id="hf" type="time" name="heure_fin" value="$hf" required></div>
    <div><label for="dd">Du</label><input id="dd" type="date" name="date_debut" value="$dd" required></div>
    <div><label for="df">Au (inclus)</label><input id="df" type="date" name="date_fin" value="$df" required></div>
  </div>
  <p class="aide">Maximum $max séances d'un coup. Les séances déjà existantes (même titre, même début) sont ignorées.</p>
  <div class="form-actions">$btn</div>
</form>
HTML;
    }
}
