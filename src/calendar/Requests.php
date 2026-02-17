<?php
namespace calendar;

use Exception;

class Requests {
    private $pdo;

    public function __construct(\PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Récupère les demandes entre deux dates
     */
    public function getRequestsBetween(\DateTime $start, \DateTime $end, $userId = null, $isAdmin = false): array {
        $sql = "SELECT r.*, u.username FROM requests r JOIN users u ON r.user_id = u.id WHERE (r.start_date BETWEEN ? AND ? OR r.end_date BETWEEN ? AND ? OR (r.start_date <= ? AND (r.end_date IS NULL OR r.end_date >= ?)))";
        $params = [
            $start->format('Y-m-d 00:00:00'), 
            $end->format('Y-m-d 23:59:59'),
            $start->format('Y-m-d 00:00:00'), 
            $end->format('Y-m-d 23:59:59'),
            $end->format('Y-m-d 23:59:59'),
            $start->format('Y-m-d 00:00:00')
        ];
        if (!$isAdmin) {
            $sql .= " AND r.user_id = ?";
            $params[] = $userId;
        }
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    /**
     * Récupère les demandes indexées par jour (Y-m-d)
     */
    public function getRequestsBetweenByDay(\DateTime $start, \DateTime $end, $userId = null, $isAdmin = false): array {
        $requests = $this->getRequestsBetween($start, $end, $userId, $isAdmin);
        $days = [];
        foreach($requests as $request) {
            $date = explode(' ', $request['start_date'])[0];
            if (!isset($days[$date])) {
                $days[$date] = [];
            }
            $days[$date][] = $request;
        }
        return $days;
    }

    public function createRequest($userId, $title, $description, $startDate, $endDate = null) {
        $stmt = $this->pdo->prepare('INSERT INTO requests (user_id, title, description, start_date, end_date) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$userId, $title, $description, $startDate, $endDate]);
    }

    public function updateStatus($id, $status, $reason = null) {
        $stmt = $this->pdo->prepare('UPDATE requests SET status = ?, refusal_reason = ? WHERE id = ?');
        return $stmt->execute([$status, $reason, $id]);
    }

    public function updateRequest($id, $userId, $title, $description, $startDate, $endDate = null) {
        $stmt = $this->pdo->prepare('UPDATE requests SET title = ?, description = ?, start_date = ?, end_date = ? WHERE id = ? AND user_id = ?');
        return $stmt->execute([$title, $description, $startDate, $endDate, $id, $userId]);
    }

    public function deleteRequest($id, $userId) {
        $stmt = $this->pdo->prepare('DELETE FROM requests WHERE id = ? AND user_id = ?');
        return $stmt->execute([$id, $userId]);
    }

    public function getRequestById($id, $userId = null) {
        if ($userId) {
            $stmt = $this->pdo->prepare('SELECT * FROM requests WHERE id = ? AND user_id = ?');
            $stmt->execute([$id, $userId]);
        } else {
            $stmt = $this->pdo->prepare('SELECT * FROM requests WHERE id = ?');
            $stmt->execute([$id]);
        }
        return $stmt->fetch();
    }

    public function getUserRequest($id, $userId) {
        $stmt = $this->pdo->prepare('SELECT * FROM requests WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch();
    }

    public function canModifyRequest($id, $userId) {
        $stmt = $this->pdo->prepare('SELECT id FROM requests WHERE id = ? AND user_id = ? AND status = ?');
        $stmt->execute([$id, $userId, 'en cours']);
        return $stmt->fetch() !== false;
    }

    public function canDeleteRequest($id, $userId) {
        $stmt = $this->pdo->prepare('SELECT id FROM requests WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() !== false;
    }
}
?>