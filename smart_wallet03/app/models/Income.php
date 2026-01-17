<?php
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Database.php';

class Income extends Model {

    public function getByUser(int $userId): array {
        $stmt = $this->conn->prepare(
            "SELECT i.*, c.name AS category_name
             FROM incomes i
             LEFT JOIN categories c ON i.category_id = c.id
             WHERE i.user_id = ?
             ORDER BY i.created_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO incomes (user_id, amount, category_id, description) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$data['user_id'], $data['amount'], $data['category_id'], $data['description']]);
    }

    public function delete(int $id, int $userId): bool {
        $stmt = $this->conn->prepare("DELETE FROM incomes WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }
}
