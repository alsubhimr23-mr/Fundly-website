<?php
header("Content-Type: application/json");
require_once 'config.php';

try {
    $conn = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) throw new Exception("Invalid input data");

    $required = ['weekDay', 'weekCategory', 'weekAmount', 'weekFrequency'];
    foreach ($required as $field) {
        if (empty($data[$field])) throw new Exception("$field is required");
    }

    if (!is_numeric($data['weekAmount']) || $data['weekAmount'] <= 0) {
        throw new Exception("Amount must be positive number");
    }

    $stmt = $conn->prepare("INSERT INTO weekly_expenses (week_name, category, amount, frequency) VALUES (:week, :cat, :amt, :freq)");

    $stmt->execute([
        ':week' => $data['weekDay'],
        ':cat' => $data['weekCategory'],
        ':amt' => $data['weekAmount'],
        ':freq' => $data['weekFrequency']
    ]);

    echo json_encode([
        "success" => true,
        "id" => $conn->lastInsertId()
    ]);


    if (!filter_var($data['weekFrequency'], FILTER_VALIDATE_INT, 
        ["options" => ["min_range" => 1, "max_range" => 50]])) {
        throw new Exception("Frequency must be integer between 1 and 50");
    }

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
