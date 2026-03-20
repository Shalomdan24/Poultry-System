<?php
class Expense {
    private $conn;
    private $table_name = "Expenses";

    public $expense_id;
    public $category;
    public $amount;
    public $description;
    public $date;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (category, amount, description, date) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->category);
        $stmt->bindParam(2, $this->amount);
        $stmt->bindParam(3, $this->description);
        $stmt->bindParam(4, $this->date);
        
        return $stmt->execute();
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE expense_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->expense_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET category = ?, amount = ?, description = ?, date = ? WHERE expense_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->category);
        $stmt->bindParam(2, $this->amount);
        $stmt->bindParam(3, $this->description);
        $stmt->bindParam(4, $this->date);
        $stmt->bindParam(5, $this->expense_id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE expense_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->expense_id);
        
        return $stmt->execute();
    }

    public function getTotalExpenses() {
        $query = "SELECT SUM(amount) as total FROM " . $this->table_name . " WHERE date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
?>
