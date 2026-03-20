<?php
class Feed {
    private $conn;
    private $table_name = "Feed";

    public $feed_id;
    public $feed_type;
    public $quantity_kg;
    public $cost;
    public $date_purchased;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY date_purchased DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (feed_type, quantity_kg, cost, date_purchased) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->feed_type);
        $stmt->bindParam(2, $this->quantity_kg);
        $stmt->bindParam(3, $this->cost);
        $stmt->bindParam(4, $this->date_purchased);
        
        return $stmt->execute();
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE feed_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->feed_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET feed_type = ?, quantity_kg = ?, cost = ?, date_purchased = ? WHERE feed_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->feed_type);
        $stmt->bindParam(2, $this->quantity_kg);
        $stmt->bindParam(3, $this->cost);
        $stmt->bindParam(4, $this->date_purchased);
        $stmt->bindParam(5, $this->feed_id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE feed_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->feed_id);
        
        return $stmt->execute();
    }

    public function getTotalStock() {
        $query = "SELECT SUM(quantity_kg) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
?>
