<?php
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Database.php';

class Expense extends Model {

    public function getByUser(int $userId): array {
        $stmt = $this->conn->prepare(
            "SELECT e.*, c.name AS category_name
             FROM expenses e
             LEFT JOIN categories c ON e.category_id = c.id
             WHERE e.user_id = ?
             ORDER BY e.created_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO expenses (user_id, amount, category_id, description) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$data['user_id'], $data['amount'], $data['category_id'], $data['description']]);
    }

    public function delete(int $id, int $userId): bool {
        $stmt = $this->conn->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }
}
