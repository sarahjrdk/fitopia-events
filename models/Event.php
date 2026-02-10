<?php
// models/Event.php
// Data access layer for events.

require_once __DIR__ . '/../config/database.php';

class Event
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function all(?string $search, ?string $type, ?string $sort): array
    {
        $sql = "SELECT * FROM events WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (titre LIKE :q)";
            $params[':q'] = '%' . $search . '%';
        }

        if (!empty($type)) {
            $sql .= " AND type_event = :type";
            $params[':type'] = $type;
        }

        $order = ($sort === 'asc') ? 'ASC' : 'DESC';
        $sql .= " ORDER BY date_event {$order}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM events WHERE id_event = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO events (titre, description, date_event, lieu, capacite, type_event, image_event, prix_event, created_at)
             VALUES (:titre, :description, :date_event, :lieu, :capacite, :type_event, :image_event, :prix_event, NOW())'
        );

        $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':date_event' => $data['date_event'],
            ':lieu' => $data['lieu'],
            ':capacite' => $data['capacite'],
            ':type_event' => $data['type_event'],
            ':image_event' => $data['image_event'] ?? null,
            ':prix_event' => $data['prix_event'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE events
             SET titre = :titre,
                 description = :description,
                 date_event = :date_event,
                 lieu = :lieu,
                 capacite = :capacite,
                 type_event = :type_event,
                 image_event = :image_event,
                 prix_event = :prix_event
             WHERE id_event = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':date_event' => $data['date_event'],
            ':lieu' => $data['lieu'],
            ':capacite' => $data['capacite'],
            ':type_event' => $data['type_event'],
            ':image_event' => $data['image_event'] ?? null,
            ':prix_event' => $data['prix_event'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM events WHERE id_event = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function countParticipation(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS total FROM participation WHERE id_event = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return (int) ($row['total'] ?? 0);
    }

    public function countAll(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) AS total FROM events');
        $row = $stmt->fetch();

        return (int) ($row['total'] ?? 0);
    }
}
