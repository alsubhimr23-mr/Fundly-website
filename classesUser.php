<?php
class User {
    private $user_id;
    private $name;
    private $gender;
    private $age;
    private $financial_status;
    private $marital_status;
    private $password;

    public function __construct($data) {
        $this->name = $data['name'];
        $this->gender = $data['gender'];
        $this->age = $data['age'];
        $this->financial_status = $data['financial_status'];
        $this->marital_status = $data['marital_status'];
        $this->password = $data['password'];
    }

    public function save($conn) {
        $sql = "INSERT INTO Users (name, gender, age, financial_status, marital_status, password) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisss", 
            $this->name,
            $this->gender,
            $this->age,
            $this->financial_status,
            $this->marital_status,
            $this->password);
        
        return $stmt->execute();
    }
}
?>