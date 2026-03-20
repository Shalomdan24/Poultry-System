<?php
class Flock {
    private $conn;
    private $table_name = "Flocks";

    public $flock_id;
    public $breed;
    public $total_birds;
    public $start_date;
    public $age_weeks;
    public $notes;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY start_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (breed, total_birds, start_date, age_weeks, notes) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->breed);
        $stmt->bindParam(2, $this->total_birds);
        $stmt->bindParam(3, $this->start_date);
        $stmt->bindParam(4, $this->age_weeks);
        $stmt->bindParam(5, $this->notes);
        
        return $stmt->execute();
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE flock_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->flock_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET breed = ?, total_birds = ?, start_date = ?, age_weeks = ?, notes = ? WHERE flock_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->breed);
        $stmt->bindParam(2, $this->total_birds);
        $stmt->bindParam(3, $this->start_date);
        $stmt->bindParam(4, $this->age_weeks);
        $stmt->bindParam(5, $this->notes);
        $stmt->bindParam(6, $this->flock_id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE flock_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->flock_id);
        
        return $stmt->execute();
    }

    public function getTotalBirds() {
        $query = "SELECT SUM(total_birds) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
?>
