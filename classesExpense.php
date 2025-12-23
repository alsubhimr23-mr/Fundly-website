<?php

class Expense
{
    private $id;
    private $user_id;
    private $type;
    private $day;
    private $weekDay;
    private $category;
    private $amount;
    private $frequency;

    public function __construct($data)
    {
        $this->id = $data['id'] ?? null;
        $this->user_id = $data['user_id'] ?? null;
        $this->type = $data['type'] ?? null;
        $this->day = $data['day'] ?? ($data['weekDay'] ?? null);
        $this->weekDay = $data['weekDay'] ?? null;
        $this->category = $data['category'] ?? ($data['weekCategory'] ?? null);
        $this->amount = $data['amount'] ?? ($data['weekAmount'] ?? null);
        $this->frequency = $data['frequency'] ?? ($data['weekFrequency'] ?? null);
    }

    public function getId() { return $this->id; }
    public function getUserId() { return $this->user_id; }
    public function getType() { return $this->type; }
    public function getDay() { return $this->day; }
    public function getWeekDay() { return $this->weekDay; }
    public function getCategory() { return $this->category; }
    public function getAmount() { return $this->amount; }
    public function getFrequency() { return $this->frequency; }

    public function save($conn)
    {
        if ($this->type === 'weekly') {
            $stmt = $conn->prepare("INSERT INTO expenses (user_id, type, weekDay, category, amount, frequency) VALUES (?, 'weekly', ?, ?, ?, ?)");
            $stmt->bind_param(
                "issds",
                $this->user_id,
                $this->weekDay,
                $this->category,
                $this->amount,
                $this->frequency
            );
        } else { // daily
            $stmt = $conn->prepare("INSERT INTO expenses (user_id, type, day, category, amount, frequency) VALUES (?, 'daily', ?, ?, ?, ?)");
            $stmt->bind_param(
                "issds",
                $this->user_id,
                $this->day,
                $this->category,
                $this->amount,
                $this->frequency
            );
        }
        return $stmt->execute();
    }

    public static function delete($expense_id, $user_id, $conn)
    {
        $stmt = $conn->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $expense_id, $user_id);
        return $stmt->execute();
    }

    public static function getAllByUserAndType($user_id, $type, $conn)
    {
        $stmt = $conn->prepare("SELECT * FROM expenses WHERE user_id = ? AND type = ? ORDER BY id DESC");
        $stmt->bind_param("is", $user_id, $type);
        $stmt->execute();
        $result = $stmt->get_result();
        $expenses = [];
        while ($row = $result->fetch_assoc()) {
            $expenses[] = new Expense($row);
        }
        return $expenses;
    }


    public static function getAllByUser($user_id, $conn) {
        $expenses = [];
        $stmt = $conn->prepare("SELECT * FROM expenses WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $expenses[] = new self($row);
        }
        $stmt->close();
        return $expenses;
    }

    public static function search($user_id, $conn, $search_term = '', $type = null, $category = null) {
        $results = [];
        $params = [];
        $types = '';
        $sql = "SELECT * FROM expenses WHERE user_id = ?";
        $params[] = $user_id;
        $types .= 'i';

        if (!empty($search_term)) {
            $sql .= " AND (category LIKE ? OR type LIKE ?)";
            $params[] = "%$search_term%";
            $params[] = "%$search_term%";
            $types .= 'ss';
        }
        if (!empty($type)) {
            $sql .= " AND type = ?";
            $params[] = $type;
            $types .= 's';
        }
        if (!empty($category)) {
            $sql .= " AND category = ?";
            $params[] = $category;
            $types .= 's';
        }

        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $expense = new Expense($row);
                $results[] = $expense;
            }
            $stmt->close();
        }
        return $results;
    }
}

?>