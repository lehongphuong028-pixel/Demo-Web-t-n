<?php
class OrderModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function createOrder($user_id, $table_id, $total_price, $order_type, $cart_items, $payment_method_id = null, $status = 'pending', $note = null)
    {
        try {
            $this->conn->beginTransaction();

            // Insert into orders table
            $query = "INSERT INTO orders (user_id, table_id, total_price, order_type, status, created_at, payment_method_id, note) 
                      VALUES (:user_id, :table_id, :total_price, :order_type, :status, NOW(), :payment_method_id, :note)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':table_id', $table_id);
            $stmt->bindParam(':total_price', $total_price);
            $stmt->bindParam(':order_type', $order_type);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':payment_method_id', $payment_method_id);
            $stmt->bindParam(':note', $note);
            $stmt->execute();

            
            $order_id = $this->conn->lastInsertId();

            // Insert into order_details table
            $query_details = "INSERT INTO order_details (order_id, product_id, quantity, unit_price) 
                              VALUES (:order_id, :product_id, :quantity, :unit_price)";
            $stmt_details = $this->conn->prepare($query_details);

            foreach ($cart_items as $product_id => $item) {
                $stmt_details->bindParam(':order_id', $order_id);
                $stmt_details->bindParam(':product_id', $product_id);
                $stmt_details->bindParam(':quantity', $item['quantity']);
                $stmt_details->bindParam(':unit_price', $item['price']);
                $stmt_details->execute();
            }

            // Update table status if it's a dine-in order
            if ($order_type == 'dine-in' && $table_id) {
                $query_table = "UPDATE `tables` SET status = 'occupied' WHERE id = :table_id";
                $stmt_table = $this->conn->prepare($query_table);
                $stmt_table->bindParam(':table_id', $table_id);
                $stmt_table->execute();
            }

            $this->conn->commit();
            return $order_id;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Order creation failed: " . $e->getMessage());
            return false;
        }

    }

    public function getAllOrders($date = null)
    {
        $query = "SELECT o.*, u.full_name as customer_name, t.name as table_name, s.full_name as shipper_name, pm.name as payment_method_name 
                  FROM orders o
                  LEFT JOIN users u ON o.user_id = u.id
                  LEFT JOIN `tables` t ON o.table_id = t.id
                  LEFT JOIN users s ON o.shipper_id = s.id
                  LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id";
        
        if ($date) {
            $query .= " WHERE DATE(o.created_at) = :date";
        }
        
        $query .= " ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        if ($date) {
            $stmt->bindParam(':date', $date);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getOrdersByShipper($shipper_id)
    {
        $query = "SELECT o.*, u.full_name as customer_name, u.phone as customer_phone, u.email as customer_email, pm.name as payment_method_name 
                  FROM orders o
                  LEFT JOIN users u ON o.user_id = u.id
                  LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
                  WHERE o.shipper_id = :shipper_id AND o.order_type = 'delivery'
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':shipper_id', $shipper_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    
    public function getOrdersByUser($user_id)
    {
        $query = "SELECT o.*, t.name as table_name, s.full_name as shipper_name, pm.name as payment_method_name 
                  FROM orders o
                  LEFT JOIN `tables` t ON o.table_id = t.id
                  LEFT JOIN users s ON o.shipper_id = s.id
                  LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
                  WHERE o.user_id = :user_id
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getOrderById($id)
    {
        $query = "SELECT o.*, u.full_name as customer_name, u.phone as customer_phone, u.email as customer_email, 
                  t.name as table_name, s.full_name as shipper_name, pm.name as payment_method_name, pm.qr_code 
                  FROM orders o
                  LEFT JOIN users u ON o.user_id = u.id
                  LEFT JOIN `tables` t ON o.table_id = t.id
                  LEFT JOIN users s ON o.shipper_id = s.id
                  LEFT JOIN payment_methods pm ON o.payment_method_id = pm.id
                  WHERE o.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getOrderDetails($order_id)
    {
        $query = "SELECT od.*, p.name as product_name 
                  FROM order_details od
                  JOIN product p ON od.product_id = p.id
                  WHERE od.order_id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $order_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function updateOrderStatus($id, $status)
    {
        $query = "UPDATE orders SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function assignShipper($order_id, $shipper_id)
    {
        $query = "UPDATE orders SET shipper_id = :shipper_id, status = 'shipping' WHERE id = :order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':shipper_id', $shipper_id);
        $stmt->bindParam(':order_id', $order_id);
        return $stmt->execute();
    }

    public function getStatistics($date = null)
    {
        $date = $date ?: date('Y-m-d');
        $query = "SELECT 
                  COALESCE(SUM(CASE WHEN DATE(created_at) = :date THEN total_price ELSE 0 END), 0) as today_revenue,
                  COUNT(CASE WHEN DATE(created_at) = :date THEN id END) as today_orders,
                  COALESCE(SUM(CASE WHEN MONTH(created_at) = MONTH(:date) AND YEAR(created_at) = YEAR(:date) THEN total_price ELSE 0 END), 0) as month_revenue,
                  COALESCE(SUM(total_price), 0) as total_revenue
                  FROM orders WHERE status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function getDailyRevenue($month, $year)
    {
        $query = "SELECT DAY(created_at) as day, SUM(total_price) as revenue 
                  FROM orders 
                  WHERE status = 'completed' AND MONTH(created_at) = :month AND YEAR(created_at) = :year
                  GROUP BY DAY(created_at)
                  ORDER BY DAY(created_at)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':month', $month);
        $stmt->bindParam(':year', $year);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMonthlyRevenue($year)
    {
        $query = "SELECT MONTH(created_at) as month, SUM(total_price) as revenue 
                  FROM orders 
                  WHERE status = 'completed' AND YEAR(created_at) = :year
                  GROUP BY MONTH(created_at)
                  ORDER BY MONTH(created_at)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':year', $year);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
