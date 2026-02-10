<?php
// models/Participation.php
// Data access layer for event participations.

require_once __DIR__ . '/../config/database.php';

class Participation
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO participation (id_event, nom_participant, email_participant, date_inscription)
             VALUES (:id_event, :nom_participant, :email_participant, NOW())'
        );

        $stmt->execute([
            ':id_event' => $data['id_event'],
            ':nom_participant' => $data['nom_participant'],
            ':email_participant' => $data['email_participant'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) AS total FROM participation');
        $row = $stmt->fetch();

        return (int) ($row['total'] ?? 0);
    }
}
