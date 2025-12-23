<?php
include("config.php");  
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['Age'];
    $fin_status = $_POST['Fin-Status'];
    $marital_status = $_POST['MStatus'];
    $password = password_hash($_POST['Email'], PASSWORD_DEFAULT);


    $stmt = $conn->prepare("INSERT INTO users (username, gender, age, financial_status, marital_status, password)
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisss", $name, $gender, $age, $fin_status, $marital_status, $password);

    if ($stmt->execute()) {
        echo "User saved successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
