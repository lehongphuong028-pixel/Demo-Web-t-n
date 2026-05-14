<?php
/**
 * Chatbot Controller
 * Handles AI requests from the chat interface
 */
require_once('app/helpers/AIHelper.php');
require_once('app/models/ProductModel.php');
require_once('app/config/database.php');

class ChatbotController {
    
    private $db;
    private $productModel;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        if ($this->db === null) {
            die("<h1>Lỗi kết nối cơ sở dữ liệu!</h1>
                 <p>Vui lòng mở Laragon và nhấn nút <b>'Start All'</b> để bật dịch vụ MySQL.</p>
                 <p>Sau khi đã bật dịch vụ, hãy tải lại trang này.</p>");
        }
        $this->productModel = new ProductModel($this->db);
    }

    public function ask() {
        // Only allow POST requests
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Content-Type: application/json');
            echo json_encode(['reply' => 'Lỗi: Yêu cầu không hợp lệ.']);
            return;
        }

        // Get input message
        $input = json_decode(file_get_contents('php://input'), true);
        $message = strtolower($input['message'] ?? '');

        if (empty($message)) {
            header('Content-Type: application/json');
            echo json_encode(['reply' => 'Tôi có thể giúp gì cho bạn?']);
            return;
        }

        // Determine context
        $role = $_SESSION['user']['role'] ?? 'guest';
        $userName = $_SESSION['user']['full_name'] ?? 'Khách';

        // --- Step 1: Specific Store Knowledge (Dynamic/Rule-based) ---
        $reply = "";
        
        // Admin specific queries
        if ($role === 'admin' && $this->contains($message, ['thống kê', 'doanh thu', 'số lượng', 'đơn hàng', 'hôm nay'])) {
            require_once('app/models/OrderModel.php');
            $orderModel = new OrderModel($this->db);
            $stats = $orderModel->getStatistics(date('Y-m-d'));
            $reply = "Thưa Sếp " . $userName . "! Báo cáo nhanh hôm nay: Bạn có " . ($stats->today_orders ?? 0) . " đơn hàng đã hoàn thành, doanh thu đạt " . number_format($stats->today_revenue ?? 0, 0, ',', '.') . "đ. Tổng thu nhập tính đến hiện tại là " . number_format($stats->total_revenue ?? 0, 0, ',', '.') . "đ. Hệ thống đang vận hành rất tốt!";
        } 
        else if ($this->contains($message, ['xin chào', 'hi', 'hello', 'chào'])) {
            $reply = "Xin chào " . $userName . "! Chào mừng bạn đến với WebDoAn. Tôi là trợ lý AI thông minh tích hợp. Tôi có thể giải đáp mọi thắc mắc từ thực đơn đến kiến thức tổng quát!";
        } 
        else if ($this->contains($message, ['sản phẩm', 'bán gì', 'có món gì', 'thực đơn'])) {
            $products = $this->productModel->getProducts('', '');
            if (!empty($products)) {
                $count = count($products);
                $list = [];
                for($i=0; $i < min(5, $count); $i++) { $list[] = $products[$i]->name; }
                $reply = "Chúng tôi hiện có " . $count . " món ăn đặc sắc. Gợi ý cho bạn: " . implode(', ', $list) . ". Bạn muốn xem chi tiết món nào không?";
            } else {
                $reply = "Thực đơn hiện đang được cập nhật. Bạn vui lòng quay lại sau nhé!";
            }
        }
        else if ($this->contains($message, ['ship', 'giao hàng', 'bao lâu', 'địa chỉ'])) {
            $reply = "WebDoAn giao hàng siêu tốc trong vòng 30-45 phút tại Quận 1 (Địa chỉ: 123 Đường ABC). Bạn cứ yên tâm đồ ăn luôn nóng hổi!";
        } 
        else if ($this->contains($message, ['thanh toán', 'trả tiền', 'momo', 'vnpay', 'cod'])) {
            $reply = "Chúng tôi chấp nhận: Tiền mặt khi nhận hàng (COD), Chuyển khoản, Momo và VNPay. Chúc " . $userName . " chọn được phương thức phù hợp!";
        }
        else if ($this->contains($message, ['khuyến mãi', 'giảm giá', 'voucher', 'sale'])) {
            $reply = "Đang có ưu đãi 'Mùa Hè Rực Rỡ' - Giảm ngay 10% cho mọi đơn hàng đặt trực tiếp trên Web! Đừng bỏ lỡ nhé " . $userName . ".";
        }
        else {
            // General Fallback to AI Helper
            require_once('app/models/CategoryModel.php');
            $catModel = new CategoryModel($this->db);
            $categories = $catModel->getCategories();
            $catList = [];
            foreach($categories as $cat) { $catList[] = $cat->name; }
            $storeContext = "Cửa hàng WebDoAn, bán: " . implode(', ', $catList);
            
            $reply = AIHelper::getResponse($message, $userName, $storeContext);
        }

        header('Content-Type: application/json');
        echo json_encode(['reply' => $reply]);
    }

    private function contains($message, $keywords) {
        foreach ($keywords as $keyword) {
            if (strpos($message, $keyword) !== false) return true;
        }
        return false;
    }
}
