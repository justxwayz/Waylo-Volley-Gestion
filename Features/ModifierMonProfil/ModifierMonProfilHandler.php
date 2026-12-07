<?php
// SLICE ModifierMonProfil : changer son nom et, si besoin, son mot de passe (ancien mot de passe exigé).
final class ModifierMonProfilHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{ok:bool,erreur:?string} */
    public function handle(int $membreId, string $nom, string $ancien, string $nouveau, mixed $poste = false, mixed $numero = false): array
    {
        $nom = trim($nom);
        if ($nom === '' || mb_strlen($nom) > 100) {
            return ['ok' => false, 'erreur' => 'Le nom est obligatoire (100 caractères maximum).'];
        }
        // poste / numéro : false = champs absents du formulaire (coach, admin) => inchangés
        $maj = $poste !== false || $numero !== false;
        if ($maj) {
            $poste = Postes::normaliser($poste === false ? null : $poste);
            $numero = Postes::numero($numero === false ? null : $numero);
            if ($poste === false) {
                return ['ok' => false, 'erreur' => 'Poste invalide.'];
            }
            if ($numero === false) {
                return ['ok' => false, 'erreur' => 'Le numéro de maillot doit être compris entre 1 et 99.'];
            }
            $this->db->prepare('UPDATE membre SET poste = :p, numero_maillot = :n WHERE id = :id')->execute([':p' => $poste, ':n' => $numero, ':id' => $membreId]);
        }
        if ($nouveau !== '') {
            if (strlen($nouveau) < 8) {
                return ['ok' => false, 'erreur' => 'Le nouveau mot de passe doit faire au moins 8 caractères.'];
            }
            $stmt = $this->db->prepare('SELECT mot_de_passe FROM membre WHERE id = :id');
            $stmt->execute([':id' => $membreId]);
            $hash = $stmt->fetchColumn();
            if (!$hash || !password_verify($ancien, $hash)) {
                return ['ok' => false, 'erreur' => 'Ancien mot de passe incorrect.'];
            }
            $this->db->prepare('UPDATE membre SET nom = :n, mot_de_passe = :p WHERE id = :id')
                ->execute([':n' => $nom, ':p' => password_hash($nouveau, PASSWORD_DEFAULT), ':id' => $membreId]);
        } else {
            $this->db->prepare('UPDATE membre SET nom = :n WHERE id = :id')->execute([':n' => $nom, ':id' => $membreId]);
        }
        return ['ok' => true, 'erreur' => null];
    }

    public function find(int $membreId): array
    {
        $stmt = $this->db->prepare('SELECT id, nom, email, role, poste, numero_maillot FROM membre WHERE id = :id');
        $stmt->execute([':id' => $membreId]);
        return $stmt->fetch();
    }
}
