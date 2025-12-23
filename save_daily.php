<?php
header("Content-Type: application/json");
require_once 'config.php';

try {
    $conn = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) throw new Exception("Invalid input data");
    
    $required = ['day', 'category', 'amount', 'frequency'];
    foreach ($required as $field) {
        if (empty($data[$field])) throw new Exception("$field is required");
    }
    
    if (!is_numeric($data['amount']) || $data['amount'] <= 0) {
        throw new Exception("Amount must be positive number");
    }

    $stmt = $conn->prepare("INSERT INTO daily_expenses 
                          (day_date, category, amount, frequency) 
                          VALUES (:day, :cat, :amt, :freq)");
    
    $stmt->execute([
        ':day' => $data['day'],
        ':cat' => $data['category'],
        ':amt' => $data['amount'],
        ':freq' => $data['frequency']
    ]);

    echo json_encode([
        "success" => true,
        "id" => $conn->lastInsertId()
    ]);

        if (!filter_var($data['frequency'], FILTER_VALIDATE_INT, 
        ["options" => ["min_range" => 1, "max_range" => 50]])) {
        throw new Exception("Frequency must be integer between 1 and 50");
    }
    
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>