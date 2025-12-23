<?php
session_start();
require_once 'classesExpense.php';
require_once 'configdb.php';

if (
    $_SERVER['REQUEST_METHOD'] == 'POST' &&
    isset($_SESSION['user_id']) &&
    isset($_POST['expense_id']) &&
    is_numeric($_POST['expense_id']) &&
    class_exists('Expense') &&
    method_exists('Expense', 'delete')
) {
    $conn = new mysqli($configdb['host'], $configdb['username'], $configdb['password'], $configdb['dbname']);
    
    $success = Expense::delete((int)$_POST['expense_id'], $_SESSION['user_id'], $conn);
    $conn->close();
    
    if ($success) {
        header("Location: Expense_PAGE1.php?success=deleted");
    } else {
        header("Location: Expense_PAGE1.php?error=delete_failed");
    }
    exit();
}

header("Location: Expense_PAGE1.php");
exit();
?>