<?php
final class ListerEvenementsView
{
    public static function render(array $evenements, bool $passes): string
    {
        $filtres = '<div class="filtres"><a href="?p=evenements"' . (!$passes ? ' aria-current="true"' : '') . '>À venir</a>'
                 . '<a href="?p=evenements&passes=1"' . ($passes ? ' aria-current="true"' : '') . '>Passés</a></div>';
        if (!$evenements) {
            return $filtres . Ui::carte(Ui::vide($passes ? 'Aucun événement passé.' : 'Aucun événement à venir.', 'trophee'));
        }
        $h = '<ul class="liste">';
        foreach ($evenements as $e) {
            $badges = ($e['statut'] === 'annule' ? Ui::badge('Annulé', 'annulee') . ' ' : '')
                    . ((int)$e['moi'] > 0 ? Ui::badge('Inscrit', 'present', 'coche') : '');
            $h .= '<li>' . Ui::dateBloc($e['debut'], true) . '<div class="corps"><a href="?p=evenement&id=' . (int)$e['id'] . '"><strong>' . Html::e($e['titre']) . '</strong></a>'
                . '<span>' . Html::dateLongue(new DateTimeImmutable($e['debut'])) . ' · ' . Html::heure($e['debut']) . ' · ' . Html::e($e['lieu']) . '<br>'
                . (int)$e['nb_inscrits'] . ' inscrit(s) · inscriptions jusqu\'au ' . Html::dateFr($e['date_limite']) . '</span></div>' . $badges . '</li>';
        }
        return $filtres . Ui::carte($h . '</ul>');
    }
}
