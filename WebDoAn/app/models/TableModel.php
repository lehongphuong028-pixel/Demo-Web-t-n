<?php
class TableModel
{
    private $conn;
    private $table_name = "`tables`"; // Ensure to use backticks to avoid syntax error in MySQL

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAllTables()
    {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getTableById($id)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function addTable($name, $capacity)
    {
        $query = "INSERT INTO " . $this->table_name . " (name, capacity, status) VALUES (:name, :capacity, 'empty')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':capacity', $capacity);
        return $stmt->execute();
    }

    public function updateTable($id, $name, $capacity, $status)
    {
        $query = "UPDATE " . $this->table_name . " SET name=:name, capacity=:capacity, status=:status WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':capacity', $capacity);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    public function updateTableStatus($id, $status)
    {
        $query = "UPDATE " . $this->table_name . " SET status=:status WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    public function deleteTable($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
