<!-- filepath: c:\New folder\htdocs\pp4\pp4\Expense_PAGE1.php -->
<?php
session_start();
require_once 'classesExpense.php';
require_once 'configdb.php';

$conn = new mysqli($configdb['host'], $configdb['username'], $configdb['password'], $configdb['dbname']);

// Handle form submissions (add/delete)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    if (isset($_POST['expense_type']) && $_POST['expense_type'] === 'weekly') {
        // Add weekly expense
        $expenseData = [
            'user_id' => $_SESSION['user_id'],
            'weekDay' => $_POST['weekDay'],
            'weekCategory' => $_POST['weekCategory'],
            'weekAmount' => $_POST['weekAmount'],
            'weekFrequency' => $_POST['weekFrequency'],
            'type' => 'weekly'
        ];
        $expense = new Expense($expenseData);
        $expense->save($conn);
    } elseif (isset($_POST['expense_type']) && $_POST['expense_type'] === 'daily') {
        // Add daily expense
        $expenseData = [
            'user_id' => $_SESSION['user_id'],
            'day' => $_POST['day'],
            'category' => $_POST['category'],
            'amount' => $_POST['amount'],
            'frequency' => $_POST['frequency'],
            'type' => 'daily'
        ];
        $expense = new Expense($expenseData);
        $expense->save($conn);
    } elseif (isset($_POST['delete_expense_id'])) {
        // Delete expense
        Expense::delete((int)$_POST['delete_expense_id'], $_SESSION['user_id'], $conn);
    }
}

// Fetch expenses
$weeklyExpenses = Expense::getAllByUserAndType($_SESSION['user_id'], 'weekly', $conn);
$dailyExpenses = Expense::getAllByUserAndType($_SESSION['user_id'], 'daily', $conn);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Expense Tracker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    th, td { text-align: center; vertical-align: middle; }
    .error-message { color: red; font-size: 0.8em; margin-top: 5px; }
    .form-control-sm::placeholder { color: #999; font-size: 0.9em; font-style: italic; }
  </style>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <div class="container-fluid">
    <nav class="navbar navbar-expand-sm bg-warning">
      <ul class="navbar-nav fw-bold">
        <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about1.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="User Dashboard1.html">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="Expense_PAGE1.php">Expenses</a></li>
        <li class="nav-item"><a class="nav-link" href="method and plan1.html">Plans</a></li>
        <li class="nav-item"><a class="nav-link" href="report1.html">Reports</a></li>
        <li class="nav-item"><a class="nav-link" href="achievement1.html">Achievements</a></li>
        <li class="nav-item"><a class="nav-link" href="calculate.html">Calculator</a></li>
        <li class="nav-item"><a class="nav-link" href="funpage.html">Fun Page</a></li>
        <li class="nav-item"><a class="nav-link" href="questionnaire.html">Questionnaire</a></li>
        <li class="nav-item"><a class="nav-link" href="Contact us1.html">Contact us</a></li>
      </ul>
    </nav>
  </div>

  <div class="container-fluid text-light bg-success" style="text-align:center;">
    <img src="22.png" alt="" class="float-start" style="width: 3in;height: 3in;">
    <h1 class="p-5">Expense Tracker</h1>
    <h6 class="fst-italic" >Tracking your expenses helps identify areas where you can save <br/>
        Your Money on Your Terms
    </h6> 
  </div>
  <br/>

  <div class="container mt-3">
    <h2 class="text-center mb-4">Weekly Expense Tracker</h2>
    <!-- Weekly Form -->
    <form action="Expense_PAGE1.php" method="post">    
      <input type="hidden" name="expense_type" value="weekly">
      <div class="mb-2">
        <label for="weekDay" class="form-label">Week</label>
        <input type="text" id="weekDay" name="weekDay" class="form-control" 
               placeholder="e.g. Week 1, January" required>
      </div>
      <div class="mb-2">
        <label for="weekCategory" class="form-label">Category</label>
        <select id="weekCategory" name="weekCategory" class="form-select" required>
          <option value="">Select a category</option>
          <option>Food</option>
          <option>Transportation</option>
          <option>Family</option>
          <option>Phone Bills</option>
          <option>Entertainment</option>
          <option>Others</option>
        </select>
      </div>
      <div class="mb-2">
        <label for="weekAmount" class="form-label">Amount</label>
        <input type="number" id="weekAmount" name="weekAmount" class="form-control" 
               placeholder="e.g. 150.50" min="0.01" step="0.01" required>
      </div>
      <div class="mb-3">
        <label for="weekFrequency" class="form-label">Frequency</label>
        <input type="text" id="weekFrequency" name="weekFrequency" class="form-control" 
               placeholder="e.g. 5" min="1" max="50" step="1" required>
      </div>
      <button type="submit" class="btn btn-primary">Add Weekly Expense</button>
    </form>

    <!-- Weekly Table -->
    <h4>Weekly Expenses</h4>
    <table class="table table-bordered table-striped">
      <thead class="table-secondary">
        <tr>
          <th>Week</th>
          <th>Category</th>
          <th>Amount</th>
          <th>Frequency</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($weeklyExpenses)): ?>
          <?php foreach ($weeklyExpenses as $expense): ?>
            <tr>
              <td><?= htmlspecialchars($expense->getWeekDay()) ?></td>
              <td><?= htmlspecialchars($expense->getCategory()) ?></td>
              <td><?= number_format($expense->getAmount(), 2) ?></td>
              <td><?= htmlspecialchars($expense->getFrequency()) ?></td>
              <td>
                <form method="post" action="Expense_PAGE1.php" style="display:inline;">
                  <input type="hidden" name="delete_expense_id" value="<?= htmlspecialchars($expense->getId()) ?>">
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center">No weekly expenses recorded yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <hr>
    <h2 class="text-center mb-4">Daily Expense Tracker</h2>
    <!-- Daily Form -->
    <form action="Expense_PAGE1.php" method="post">    
      <input type="hidden" name="expense_type" value="daily">
      <div class="mb-2">
        <label for="day" class="form-label">Day</label>
        <input type="text" id="day" name="day" class="form-control" 
               placeholder="e.g. Monday, 2023-01-01" required>
      </div>
      <div class="mb-2">
        <label for="category" class="form-label">Category</label>
        <select id="category" name="category" class="form-select" required>
          <option value="">Select a category</option>
          <option>Food</option>
          <option>Transportation</option>
          <option>Family</option>
          <option>Phone Bills</option>
          <option>Entertainment</option>
          <option>Others</option>
        </select>
      </div>
      <div class="mb-2">
        <label for="amount" class="form-label">Amount</label>
        <input type="number" id="amount" name="amount" class="form-control" 
               placeholder="e.g. 25.75" min="0.01" step="0.01" required>
      </div>
      <div class="mb-3">
        <label for="frequency" class="form-label">Frequency</label>
        <input type="text" id="frequency" name="frequency" class="form-control" 
               placeholder="e.g. 5" min="1" max="50" step="1" required>
      </div>
      <button type="submit" class="btn btn-primary">Add Daily Expense</button>
    </form>
    
    <!-- Daily Table -->
    <h4>Daily Expenses</h4>
    <table class="table table-bordered table-striped">
      <thead class="table-secondary">
        <tr>
          <th>Day</th>
          <th>Category</th>
          <th>Amount</th>
          <th>Frequency</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($dailyExpenses)): ?>
          <?php foreach ($dailyExpenses as $expense): ?>
            <tr>
              <td><?= htmlspecialchars($expense->getDay()) ?></td>
              <td><?= htmlspecialchars($expense->getCategory()) ?></td>
              <td><?= number_format($expense->getAmount(), 2) ?></td>
              <td><?= htmlspecialchars($expense->getFrequency()) ?></td>
              <td>
                <form method="post" action="Expense_PAGE1.php" style="display:inline;">
                  <input type="hidden" name="delete_expense_id" value="<?= htmlspecialchars($expense->getId()) ?>">
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center">No daily expenses recorded yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>



  <!-- Footer -->
  <div class="container-fluid mt-5">
    <a class="text-dark" href="index.html">
      <img src="home.jpg" alt="Home Page" class="float-start" style="width:45px;height: 45px;"/><br/> Home Page
    </a><br/>
    <pre class="text-success text-center">Thank you for choosing FUNDLY–<br/><span class="text-muted">Your partner in financial growth!</span></pre>
  </div>

  <div class="container mt-3 bg-success text-white fst-italic text-end">
    <h6>fundly</h6>
  </div>
</body>
</html>