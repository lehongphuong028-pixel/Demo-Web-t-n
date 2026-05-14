<?php
require_once('app/config/database.php');
require_once('app/models/OrderModel.php');
require_once('app/models/ProductModel.php');
require_once('app/models/TableModel.php');
require_once('app/models/UserModel.php');
require_once('app/models/PaymentMethodModel.php');

class OrderController
{
    private $orderModel;
    private $productModel;
    private $tableModel;
    private $userModel;
    private $paymentModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        if ($this->db === null) {
            die("<h1>Lỗi kết nối cơ sở dữ liệu!</h1>
                 <p>Vui lòng mở Laragon và nhấn nút <b>'Start All'</b> để bật dịch vụ MySQL.</p>
                 <p>Sau khi đã bật dịch vụ, hãy tải lại trang này.</p>");
        }
        $this->orderModel = new OrderModel($this->db);
        $this->productModel = new ProductModel($this->db);
        $this->tableModel = new TableModel($this->db);
        $this->userModel = new UserModel($this->db);
        $this->paymentModel = new PaymentMethodModel($this->db);
    }

    private function requireLogin()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /WebDoAn/Auth/login');
            exit;
        }
    }

    public function addToCart($id)
    {
        $this->requireLogin();
        $product = $this->productModel->getProductById($id);
        if (!$product || $product->status == 'out_of_stock') {
            die("Sản phẩm không hợp lệ hoặc đã hết hàng.");
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }

        header('Location: /WebDoAn/Product');
    }

    public function removeFromCart($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: /WebDoAn/Order/cart');
    }

    public function updateQuantity($id)
    {
        header('Content-Type: application/json');
        if (!isset($_SESSION['cart'][$id])) {
            echo json_encode(['success' => false, 'message' => 'Sản phẩm không có trong giỏ hàng.']);
            return;
        }

        $action = $_GET['action'] ?? '';
        if ($action === 'increase') {
            $_SESSION['cart'][$id]['quantity']++;
        } elseif ($action === 'decrease') {
            if ($_SESSION['cart'][$id]['quantity'] > 1) {
                $_SESSION['cart'][$id]['quantity']--;
            }
        }

        echo json_encode([
            'success' => true,
            'new_quantity' => $_SESSION['cart'][$id]['quantity'],
            'new_item_total' => number_format($_SESSION['cart'][$id]['price'] * $_SESSION['cart'][$id]['quantity'], 0, ',', '.')
        ]);
    }

    public function cart()
    {
        $this->requireLogin();
        $cart = $_SESSION['cart'] ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        include 'app/views/order/cart.php';
    }

    public function checkout()
    {
        $this->requireLogin();

        // Handle selected items from the cart form
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selected_items'])) {
            $_SESSION['checkout_selected_items'] = $_POST['selected_items'];
        }

        if (empty($_SESSION['cart']) || empty($_SESSION['checkout_selected_items'])) {
            header('Location: /WebDoAn/Order/cart');
            exit;
        }

        $tables = $this->tableModel->getAllTables();
        $payment_methods = $this->paymentModel->getActivePaymentMethods();
        
        $customers = [];
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            $all_users = $this->userModel->getAllUsers();
            foreach ($all_users as $u) {
                if ($u->role === 'customer') {
                    $customers[] = $u;
                }
            }
        }
        
        // Filter cart based on selection
        $cart = [];
        $total = 0;
        foreach ($_SESSION['checkout_selected_items'] as $id) {
            if (isset($_SESSION['cart'][$id])) {
                $cart[$id] = $_SESSION['cart'][$id];
                $total += $cart[$id]['price'] * $cart[$id]['quantity'];
            }
        }

        if (empty($cart)) {
            header('Location: /WebDoAn/Order/cart');
            exit;
        }

        include 'app/views/order/checkout.php';
    }

    public function processCheckout()
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart']) && !empty($_SESSION['checkout_selected_items'])) {
            $order_type = $_POST['order_type'];
            $table_id = ($order_type == 'dine-in' && !empty($_POST['table_id'])) ? $_POST['table_id'] : null;
            $payment_method_id = !empty($_POST['payment_method_id']) ? $_POST['payment_method_id'] : null;
            
            $user_id = $_SESSION['user']['id'];
            $status = 'pending';
            $note = $_POST['note'] ?? null;
            
            if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
                if (!empty($_POST['customer_id'])) {
                    $user_id = $_POST['customer_id'];
                }
                $status = 'completed';
            }

            // Group selected items for the order
            $order_items = [];
            $total = 0;
            foreach ($_SESSION['checkout_selected_items'] as $id) {
                if (isset($_SESSION['cart'][$id])) {
                    $order_items[$id] = $_SESSION['cart'][$id];
                    $total += $order_items[$id]['price'] * $order_items[$id]['quantity'];
                }
            }

            if (empty($order_items)) {
                die("Không có sản phẩm nào được chọn.");
            }

            $order_id = $this->orderModel->createOrder($user_id, $table_id, $total, $order_type, $order_items, $payment_method_id, $status, $note);


            if ($order_id) {
                // Remove only the purchased items from the cart
                foreach ($_SESSION['checkout_selected_items'] as $id) {
                    unset($_SESSION['cart'][$id]);
                }
                unset($_SESSION['checkout_selected_items']);
                header('Location: /WebDoAn/Order/detail/' . $order_id . '?success=1');
            } else {
                echo "Có lỗi xảy ra khi tạo đơn hàng.";
            }
        }
    }

    public function index()
    {
        $this->requireLogin();
        $role = $_SESSION['user']['role'];
        $user_id = $_SESSION['user']['id'];

        if ($role == 'admin' || $role == 'staff') {
            $date_filter = $_GET['date'] ?? null;
            $orders = $this->orderModel->getAllOrders($date_filter);
            $shippers = [];
            $all_users = $this->userModel->getAllUsers();
            foreach ($all_users as $u) {
                if ($u->role == 'shipper') {
                    $shippers[] = $u;
                }
            }
        } elseif ($role == 'shipper') {
            $orders = $this->orderModel->getOrdersByShipper($user_id);
            $shippers = [];
        } else {
            // Customer view their own orders
            $orders = $this->orderModel->getOrdersByUser($user_id);
            $shippers = [];
        }

        include 'app/views/order/list.php';
    }

    public function detail($id)
    {
        $this->requireLogin();
        $order = $this->orderModel->getOrderById($id);
        $details = $this->orderModel->getOrderDetails($id);
        if (!$order) {
            die("Không tìm thấy đơn hàng");
        }
        include 'app/views/order/detail.php';
    }

    public function updateStatus()
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $order_id = $_POST['order_id'];
            $role = $_SESSION['user']['role'];

            if (isset($_POST['shipper_id']) && $role == 'admin') {
                $this->orderModel->assignShipper($order_id, $_POST['shipper_id']);
            } elseif (isset($_POST['status'])) {
                $this->orderModel->updateOrderStatus($order_id, $_POST['status']);
                if ($_POST['status'] == 'completed' || $_POST['status'] == 'cancelled') {
                    // Free up table if needed
                    $order = $this->orderModel->getOrderById($order_id);
                    if ($order->table_id && $order->order_type == 'dine-in') {
                        $this->tableModel->updateTableStatus($order->table_id, 'empty');
                    }
                }
            }
            header('Location: /WebDoAn/Order/detail/' . $order_id);
        }
    }

    // Invoice export
    public function invoice($id)
    {
        $this->requireLogin();
        $order = $this->orderModel->getOrderById($id);
        $details = $this->orderModel->getOrderDetails($id);
        if (!$order) {
            die("Không tìm thấy đơn hàng");
        }
        
        // Simple HTML print view
        include 'app/views/order/invoice.php';
    }
}
?>

