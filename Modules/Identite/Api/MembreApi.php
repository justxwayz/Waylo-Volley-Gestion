<?php
// INTERFACE PUBLIQUE du module Identité : ce que les autres modules ont le droit de savoir d'un membre.
final class MembreApi
{
    public function __construct(private PDO $db) {}

    public function nom(int $membreId): ?string
    {
        $s = $this->db->prepare('SELECT nom FROM membre WHERE id = ?');
        $s->execute([$membreId]);
        $nom = $s->fetchColumn();
        return $nom === false ? null : (string)$nom;
    }
}
