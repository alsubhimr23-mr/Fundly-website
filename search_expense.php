<?php
session_start();
require_once 'classesExpense.php';
require_once 'configdb.php';

$conn = new mysqli($configdb['host'], $configdb['username'], $configdb['password'], $configdb['dbname']);
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

$search_results = [];
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_SESSION['user_id'])) {
    $search_performed = true;
    $search_term = $_GET['search_term'] ?? '';
    $type = $_GET['type'] ?? null;
    $category = $_GET['category'] ?? null;

    if (class_exists('Expense') && method_exists('Expense', 'search')) {
        $search_results = Expense::search($_SESSION['user_id'], $conn, $search_term, $type, $category);
    }
}

$categories = ['Food', 'Transportation', 'Family', 'Phone Bills', 'Entertainment', 'Others'];
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Expense Search</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-4">
    <h1 class="mb-4">Search Expenses</h1>
    
    <form method="get" class="mb-4">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="search_term" class="form-label">Search Term</label>
          <input type="text" class="form-control" id="search_term" name="search_term" 
                 value="<?= htmlspecialchars($_GET['search_term'] ?? '') ?>">
        </div>
        
        <div class="col-md-3">
          <label for="type" class="form-label">Type</label>
          <select class="form-select" id="type" name="type">
            <option value="">All Types</option>
            <option value="daily" <?= ($_GET['type'] ?? '') == 'daily' ? 'selected' : '' ?>>Daily</option>
            <option value="weekly" <?= ($_GET['type'] ?? '') == 'weekly' ? 'selected' : '' ?>>Weekly</option>
          </select>
        </div>
        
        <div class="col-md-3">
          <label for="category" class="form-label">Category</label>
          <select class="form-select" id="category" name="category">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= htmlspecialchars($cat) ?>" <?= ($_GET['category'] ?? '') == $cat ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      
      <button type="submit" class="btn btn-primary mt-3">Search</button>
      <a href="Expense_PAGE1.php" class="btn btn-secondary mt-3">Back to Expenses</a>
    </form>
    
    <?php if ($search_performed): ?>
      <h2 class="mb-3">Search Results</h2>
      
      <?php if (count($search_results) > 0): ?>
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead class="table-dark">
              <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Frequency</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($search_results as $expense): ?>
                <tr>
                  <td><?= htmlspecialchars($expense->getDay()) ?></td>
                  <td><?= ucfirst(htmlspecialchars($expense->getType())) ?></td>
                  <td><?= htmlspecialchars($expense->getCategory()) ?></td>
                  <td><?= number_format($expense->getAmount(), 2) ?></td>
                  <td><?= htmlspecialchars($expense->getFrequency()) ?></td>
                  <td>
                    <a href="Add_expense.php?id=<?= urlencode($expense->getId()) ?>" class="btn btn-sm btn-warning">Edit</a>
                    <form method="post" action="Delete_expense.php" style="display:inline;">
                      <input type="hidden" name="expense_id" value="<?= htmlspecialchars($expense->getId()) ?>">
                      <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="alert alert-info">No expenses found matching your search criteria.</div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>