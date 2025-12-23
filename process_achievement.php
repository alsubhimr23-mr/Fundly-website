<?php
session_start();
require_once 'configdb.php';

$conn = new mysqli($configdb['host'], $configdb['username'], $configdb['password'], $configdb['dbname']);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $points = intval($_POST['points']);
    $achievement_name = "Custom Achievement"; // This would be determined by your logic
    
    $sql = "INSERT INTO Achievements (user_id, achievement_name, points, completed) 
            VALUES (?, ?, ?, TRUE)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isi", $_SESSION['user_id'], $achievement_name, $points);
    $success = $stmt->execute();
    $stmt->close();
}

// Get user's achievements
$achievements = [];
if (isset($_SESSION['user_id'])) {
    $sql = "SELECT achievement_name, points, completed_date FROM Achievements 
            WHERE user_id = ? ORDER BY completed_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $achievements = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Achievement Recorded</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <?php if (isset($success)): ?>
            <div class="alert alert-success">Congratulations! Your achievement has been recorded.</div>
        <?php endif; ?>

        <h2 class="mb-4">Your Achievements</h2>
        
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>Achievement</th>
                        <th>Points</th>
                        <th>Date Completed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($achievements)): ?>
                        <?php foreach ($achievements as $achievement): ?>
                            <tr>
                                <td><?= htmlspecialchars($achievement['achievement_name']) ?></td>
                                <td><?= $achievement['points'] ?></td>
                                <td><?= $achievement['completed_date'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">No achievements recorded yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($achievements)): ?>
                    <tfoot>
                        <tr class="table-info">
                            <th>Total Points</th>
                            <th colspan="2"><?= array_sum(array_column($achievements, 'points')) ?></th>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
        
        <div class="mt-4">
            <a href="achievement1.html" class="btn btn-primary">Add More Points</a>
            <a href="User Dashboard1.html" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>