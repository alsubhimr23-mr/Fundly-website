<?php
session_start();
require_once 'configdb.php';

$conn = new mysqli($configdb['host'], $configdb['username'], $configdb['password'], $configdb['dbname']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT user_id, name, password FROM Users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-<?= isset($_SESSION['user_id']) ? 'success' : 'danger' ?> text-white">
                <h2>Login <?= isset($_SESSION['user_id']) ? 'Successful' : 'Failed' ?></h2>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>!</p>
                    <a href="User_Dashboard1.html" class="btn btn-primary">Go to Dashboard</a>
                <?php else: ?>
                    <p>Invalid email or password. Please try again.</p>
                    <a href="Log_in1.html" class="btn btn-warning">Try Again</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>