<?php
session_start();
require_once 'classesExpense.php';
require_once 'configdb.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli($configdb['host'], $configdb['username'], $configdb['password'], $configdb['dbname']);
$expense = null;
$categories = ['Food', 'Transportation', 'Family', 'Phone Bills', 'Entertainment', 'Others'];

// Fetch expense to edit
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $sql = "SELECT * FROM Expenses WHERE expense_id = ? AND user_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ii", $_GET['id'], $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $expense = new Expense($result->fetch_assoc());
        } else {
            header("Location: Expense_PAGE1.php");
            exit();
        }
        $stmt->close();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $expenseData = [
        'expense_id' => $_POST['expense_id'],
        'user_id' => $_SESSION['user_id'],
        'day' => $_POST['day'],
        'category' => $_POST['category'],
        'amount' => $_POST['amount'],
        'frequency' => $_POST['frequency'],
        'type' => $_POST['type']
    ];
    $expense = new Expense($expenseData);
    if ($expense->save($conn)) {
        header("Location: Expense_PAGE1.php?success=updated");
        exit();
    } else {
        $error = "Failed to update expense";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($_GET['id']) ? 'Edit' : 'Add' ?> Expense</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-4">
    <h1 class="mb-4"><?= isset($_GET['id']) ? 'Edit' : 'Add' ?> Expense</h1>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="post">
      <input type="hidden" name="expense_id" value="<?= $expense ? htmlspecialchars($expense->getId()) : '' ?>">
      
      <div class="row g-3">
        <div class="col-md-6">
          <label for="day" class="form-label">Date</label>
          <input type="date" class="form-control" id="day" name="day" 
                 value="<?= $expense ? htmlspecialchars($expense->getDay()) : '' ?>" required>
        </div>
        
        <div class="col-md-6">
          <label for="type" class="form-label">Type</label>
          <select class="form-select" id="type" name="type" required>
            <option value="daily" <?= ($expense && $expense->getType() == 'daily') ? 'selected' : '' ?>>Daily</option>
            <option value="weekly" <?= ($expense && $expense->getType() == 'weekly') ? 'selected' : '' ?>>Weekly</option>
          </select>
        </div>
        
        <div class="col-md-6">
          <label for="category" class="form-label">Category</label>
          <select class="form-select" id="category" name="category" required>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= htmlspecialchars($cat) ?>" <?= ($expense && $expense->getCategory() == $cat) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="col-md-6">
          <label for="amount" class="form-label">Amount</label>
          <input type="number" step="0.01" class="form-control" id="amount" name="amount" 
                 value="<?= $expense ? htmlspecialchars($expense->getAmount()) : '' ?>" required>
        </div>
        
        <div class="col-md-6">
          <label for="frequency" class="form-label">Frequency</label>
          <input type="text" class="form-control" id="frequency" name="frequency" 
                 value="<?= $expense ? htmlspecialchars($expense->getFrequency()) : '' ?>" required>
        </div>
      </div>
      
      <div class="mt-4">
        <button type="submit" class="btn btn-primary"><?= isset($_GET['id']) ? 'Update' : 'Add' ?> Expense</button>
        <a href="Expense_PAGE1.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</body>
</html>