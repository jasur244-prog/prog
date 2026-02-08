<?php
declare(strict_types=1);

final class OrderRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function list(array $filters = []): array
    {
        $sql = 'SELECT * FROM orders';
        $where = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[] = 'status = :status';
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $where[] = '(client_name LIKE :search OR client_phone LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $payload): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO orders
            (client_name, client_phone, contact_pref, contact_time, location, object_type, object_state, categories, source, brief, status)
            VALUES
            (:client_name, :client_phone, :contact_pref, :contact_time, :location, :object_type, :object_state, :categories, :source, :brief, :status)'
        );
        $stmt->execute($payload);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $payload): void
    {
        $payload['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE orders SET
                client_name = :client_name,
                client_phone = :client_phone,
                contact_pref = :contact_pref,
                contact_time = :contact_time,
                location = :location,
                object_type = :object_type,
                object_state = :object_state,
                categories = :categories,
                source = :source,
                brief = :brief,
                status = :status,
                updated_at = NOW()
            WHERE id = :id'
        );
        $stmt->execute($payload);
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare(
            'UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id'
        );
        $stmt->execute(['status' => $status, 'id' => $id]);
    }
}
