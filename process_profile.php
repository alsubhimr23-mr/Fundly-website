<?php
session_start();
require_once 'classesUser.php';
require_once 'configdb.php';

$conn = new mysqli($configdb['host'], $configdb['username'], $configdb['password'], $configdb['dbname']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userData = [
        'name' => htmlspecialchars($_POST['name']),
        'gender' => htmlspecialchars($_POST['gender']),
        'age' => intval($_POST['Age']),
        'financial_status' => htmlspecialchars($_POST['Fin-Status']),
        'marital_status' => htmlspecialchars($_POST['MStatus']),
        'password' => password_hash($_POST['psw'], PASSWORD_DEFAULT)
    ];

    $user = new User($userData);
    
    if ($user->save($conn)) {
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['user_name'] = $userData['name'];
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Profile Submission</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h2>Profile Submission Confirmation</h2>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="alert alert-success">Your profile has been successfully saved!</div>
                    <h4>Profile Details:</h4>
                    <dl class="row">
                        <?php foreach ($userData as $key => $value): ?>
                            <?php if ($key != 'password'): ?>
                                <dt class="col-sm-3"><?= ucfirst(str_replace('_', ' ', $key)) ?></dt>
                                <dd class="col-sm-9"><?= $value ?></dd>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </dl>
                    <a href="User Dashboard1.html" class="btn btn-primary">Continue to Dashboard</a>
                <?php else: ?>
                    <div class="alert alert-danger">There was an error processing your profile.</div>
                    <a href="Profile1.html" class="btn btn-warning">Try Again</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>