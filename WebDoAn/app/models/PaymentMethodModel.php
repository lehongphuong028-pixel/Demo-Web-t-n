<?php
class PaymentMethodModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAllPaymentMethods()
    {
        $query = "SELECT * FROM payment_methods ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getActivePaymentMethods()
    {
        $query = "SELECT * FROM payment_methods WHERE status = 'active' ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getPaymentMethodById($id)
    {
        $query = "SELECT * FROM payment_methods WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function addPaymentMethod($name, $status, $qr_code = null)
    {
        $query = "INSERT INTO payment_methods (name, status, qr_code) VALUES (:name, :status, :qr_code)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':qr_code', $qr_code);
        return $stmt->execute();
    }

    public function updatePaymentMethod($id, $name, $status, $qr_code = null)
    {
        $query = "UPDATE payment_methods SET name=:name, status=:status, qr_code=:qr_code WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':qr_code', $qr_code);
        return $stmt->execute();
    }

    public function deletePaymentMethod($id)
    {
        $query = "DELETE FROM payment_methods WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
