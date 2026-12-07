<?php
// Garde-fous d'architecture : (1) aucune slice n'utilise le code d'une autre slice,
// (2) chaque slice appartient à un contexte métier déclaré (docs/contextes.md).
$contextes = [
    'Identite'   => ['Connexion', 'Deconnexion', 'ModifierMonProfil', 'AjouterMembre', 'DesactiverMembre', 'ListerMembres', 'ReinitialiserMotDePasse', 'ExporterMembres'],
    'Planning'   => ['CreerSeance', 'ModifierSeance', 'AnnulerSeance', 'CreerSeanceRecurrente', 'ListerSeances', 'VoirCalendrier', 'VoirDetailSeance'],
    'Presences'  => ['RepondrePresence', 'PointerPresenceReelle', 'VoirListeParticipants', 'VoirMesPresences', 'ExporterPresences'],
    'Evenements' => ['ListerEvenements', 'VoirDetailEvenement', 'CreerEvenement', 'AnnulerEvenement', 'InscrireEvenement', 'ExporterInscritsEvenement'],
    'Pilotage'   => ['VoirTableauDeBord', 'VoirEffectif', 'VoirFicheJoueur'],
];
$declarees = array_merge(...array_values($contextes));
$reelles = array_map('basename', glob(__DIR__ . '/../Features/*', GLOB_ONLYDIR));
sort($reelles);
$inconnues = array_diff($reelles, $declarees);
$fantomes = array_diff($declarees, $reelles);
T::check(!$inconnues, 'architecture : toutes les slices ont un contexte' . ($inconnues ? ' (sans contexte : ' . implode(', ', $inconnues) . ')' : ''));
T::check(!$fantomes, 'architecture : aucun contexte ne cite une slice inexistante');

$violations = [];
foreach ($reelles as $slice) {
    foreach (glob(__DIR__ . "/../Features/$slice/*.php") as $f) {
        if (str_ends_with($f, 'Test.php')) continue;
        $code = file_get_contents($f);
        foreach ($reelles as $autre) {
            if ($autre !== $slice && preg_match('/\b' . $autre . '(Handler|View)\b/', $code)) {
                $violations[] = "$slice -> $autre";
            }
        }
    }
}
T::check(!$violations, 'architecture : aucune slice ne dépend d\'une autre' . ($violations ? ' (' . implode(', ', $violations) . ')' : ''));
