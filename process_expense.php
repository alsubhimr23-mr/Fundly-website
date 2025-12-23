<?php
session_start();
require_once 'classesExpense.php';
require_once 'configdb.php';
$conn = new mysqli($configdb['host'], $configdb['username'], $configdb['password'], $configdb['dbname']);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $expenseData = [
        'user_id' => $_SESSION['user_id'],
        'day' => htmlspecialchars($_POST['day'] ?? $_POST['weekDay']),
        'category' => htmlspecialchars($_POST['category'] ?? $_POST['weekCategory']),
        'amount' => floatval($_POST['amount'] ?? $_POST['weekAmount']),
        'frequency' => htmlspecialchars($_POST['frequency'] ?? $_POST['weekFrequency']),
        'type' => $_POST['expense_type']
    ];

    $expense = new Expense($expenseData);
    $success = $expense->save($conn);
}

$expenses = [];
if (isset($_SESSION['user_id'])) {
    $expenses = Expense::getAllByUser($_SESSION['user_id'], $conn);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Expense Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <?php if (isset($success) && $success): ?>
            <div class="alert alert-success">Expense recorded successfully!</div>
        <?php elseif (isset($success)): ?>
            <div class="alert alert-danger">Failed to record expense. Please try again.</div>
        <?php endif; ?>

        <h2 class="mb-4">Your Expense Summary</h2>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Amount (OMR)</th>
                        <th>Frequency</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($expenses)): ?>
                        <?php foreach ($expenses as $expense): ?>
                            <tr>
                                <td><?= htmlspecialchars($expense->getDay()) ?></td>
                                <td><?= htmlspecialchars($expense->getCategory()) ?></td>
                                <td><?= number_format($expense->getAmount(), 2) ?></td>
                                <td><?= htmlspecialchars($expense->getFrequency()) ?></td>
                                <td><?= ucfirst(htmlspecialchars($expense->getType())) ?></td>
                                <td>
                                    <a href="Add_expense.php?id=<?= $expense->getId() ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <form method="post" action="Delete_expense.php" style="display:inline;">
                                        <input type="hidden" name="expense_id" value="<?= $expense->getId() ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No expenses recorded yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            <a href="Expense_PAGE1.php" class="btn btn-primary">Add New Expense</a>
            <a href="User Dashboard1.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>