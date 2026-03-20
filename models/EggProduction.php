<?php
class EggProduction {
    private $conn;
    private $table_name = "EggProduction";

    public $production_id;
    public $flock_id;
    public $date;
    public $total_eggs;
    public $cracked_eggs;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT ep.*, f.breed FROM " . $this->table_name . " ep 
                  LEFT JOIN Flocks f ON ep.flock_id = f.flock_id 
                  ORDER BY ep.date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (flock_id, date, total_eggs, cracked_eggs) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->flock_id);
        $stmt->bindParam(2, $this->date);
        $stmt->bindParam(3, $this->total_eggs);
        $stmt->bindParam(4, $this->cracked_eggs);
        
        return $stmt->execute();
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE production_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->production_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET flock_id = ?, date = ?, total_eggs = ?, cracked_eggs = ? WHERE production_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->flock_id);
        $stmt->bindParam(2, $this->date);
        $stmt->bindParam(3, $this->total_eggs);
        $stmt->bindParam(4, $this->cracked_eggs);
        $stmt->bindParam(5, $this->production_id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE production_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->production_id);
        
        return $stmt->execute();
    }

    public function getTotalProduction() {
        $query = "SELECT SUM(total_eggs) as total FROM " . $this->table_name . " WHERE date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
?>
