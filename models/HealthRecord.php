<?php
class HealthRecord {
    private $conn;
    private $table_name = "HealthRecords";

    public $record_id;
    public $flock_id;
    public $treatment_type;
    public $medicine;
    public $date;
    public $notes;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT hr.*, f.breed FROM " . $this->table_name . " hr 
                  LEFT JOIN Flocks f ON hr.flock_id = f.flock_id 
                  ORDER BY hr.date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (flock_id, treatment_type, medicine, date, notes) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->flock_id);
        $stmt->bindParam(2, $this->treatment_type);
        $stmt->bindParam(3, $this->medicine);
        $stmt->bindParam(4, $this->date);
        $stmt->bindParam(5, $this->notes);
        
        return $stmt->execute();
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE record_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->record_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET flock_id = ?, treatment_type = ?, medicine = ?, date = ?, notes = ? WHERE record_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->flock_id);
        $stmt->bindParam(2, $this->treatment_type);
        $stmt->bindParam(3, $this->medicine);
        $stmt->bindParam(4, $this->date);
        $stmt->bindParam(5, $this->notes);
        $stmt->bindParam(6, $this->record_id);
        
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE record_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->record_id);
        
        return $stmt->execute();
    }
}
?>
