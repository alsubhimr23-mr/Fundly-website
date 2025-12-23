<?php
require_once 'configdb.php';

$conn = new mysqli($configdb['host'], $configdb['username'], $configdb['password'], $configdb['dbname']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $contact_pref = isset($_POST['prefer']) ? implode(", ", (array)$_POST['prefer']) : "";
    
    $sql = "INSERT INTO Questionnaires (name, phone, age, gender, financial_status, question, contact_pref, rating) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $age = intval($_POST['Age']);
    $gender = htmlspecialchars($_POST['gender']);
    $fin_status = htmlspecialchars($_POST['Fin-Status']);
    $feedback = htmlspecialchars($_POST['feedback']);
    $rating = intval($_POST['S']);

    $stmt->bind_param("ssissssi", 
        $name,
        $phone,
        $age,
        $gender,
        $fin_status,
        $feedback,
        $contact_pref,
        $rating
    );
    
    $success = $stmt->execute();
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Questionnaire Submission</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-<?= isset($success) && $success ? 'success' : 'danger' ?> text-white">
                <h2>Questionnaire Submission <?= isset($success) && $success ? 'Successful' : 'Failed' ?></h2>
            </div>
            <div class="card-body">
                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success">Thank you for your feedback!</div>
                    <h4>Your Responses:</h4>
                    <dl class="row">
                        <dt class="col-sm-3">Name</dt>
                        <dd class="col-sm-9"><?= htmlspecialchars($_POST['name']) ?></dd>
                        
                        <dt class="col-sm-3">Question</dt>
                        <dd class="col-sm-9"><?= htmlspecialchars($_POST['feedback']) ?></dd>
                        
                        <dt class="col-sm-3">Rating</dt>
                        <dd class="col-sm-9"><?= intval($_POST['S']) ?>/5</dd>
                    </dl>
                    <a href="index.html" class="btn btn-primary">Return Home</a>
                <?php else: ?>
                    <div class="alert alert-danger">There was an error submitting your questionnaire.</div>
                    <a href="questionnaire.html" class="btn btn-warning">Try Again</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>