<?php
class Sale {
    private $conn;
    private $table_name = "Sales";

    public $sale_id;
    public $product_type;
    public $quantity;
    public $price;
    public $date;
    public $customer_name;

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
        $query = "INSERT INTO " . $this->table_name . " (product_type, quantity, price, date, customer_name) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->product_type);
        $stmt->bindParam(2, $this->quantity);
        $stmt->bindParam(3, $this->price);
        $stmt->bindParam(4, $this->date);
        $stmt->bindParam(5, $this->customer_name);
        
        return $stmt->execute();
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE sale_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->sale_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET product_type = ?, quantity = ?, price = ?, date = ?, customer_name = ? WHERE sale_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->product_type);
        $stmt->bindParam(2, $this->quantity);
        $stmt->bindParam(3, $this->price);
        $stmt->bindParam(4, $this->date);
        $stmt->bindParam(5, $this->customer_name);
        $stmt->bindParam(6, $this->sale_id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE sale_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->sale_id);
        
        return $stmt->execute();
    }

    public function getTotalRevenue() {
        $query = "SELECT SUM(price * quantity) as total FROM " . $this->table_name . " WHERE date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
?>
