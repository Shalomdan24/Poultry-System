<?php
class Employee {
    private $conn;
    private $table_name = "Employees";

    public $employee_id;
    public $name;
    public $role;
    public $contact;
    public $salary;
    public $hire_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (name, role, contact, salary, hire_date) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->role);
        $stmt->bindParam(3, $this->contact);
        $stmt->bindParam(4, $this->salary);
        $stmt->bindParam(5, $this->hire_date);
        
        return $stmt->execute();
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE employee_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->employee_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET name = ?, role = ?, contact = ?, salary = ?, hire_date = ? WHERE employee_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->name);
        $stmt->bindParam(2, $this->role);
        $stmt->bindParam(3, $this->contact);
        $stmt->bindParam(4, $this->salary);
        $stmt->bindParam(5, $this->hire_date);
        $stmt->bindParam(6, $this->employee_id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE employee_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->employee_id);
        
        return $stmt->execute();
    }
}
?>
