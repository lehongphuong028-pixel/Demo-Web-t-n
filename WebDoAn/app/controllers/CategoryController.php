<?php
require_once('app/config/database.php');
require_once('app/models/CategoryModel.php');

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        if ($this->db === null) {
            die("<h1>Lỗi kết nối cơ sở dữ liệu!</h1>
                 <p>Vui lòng mở Laragon và nhấn nút <b>'Start All'</b> để bật dịch vụ MySQL.</p>
                 <p>Sau khi đã bật dịch vụ, hãy tải lại trang này.</p>");
        }
        $this->categoryModel = new CategoryModel($this->db);
    }

    private function checkAdminOnly()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /WebDoAn/Auth/login');
            exit;
        }
    }

    public function index()
    {
        $this->checkAdminOnly();
        $categories = $this->categoryModel->getCategories();
        include 'app/views/category/list.php';
    }

    public function add()
    {
        $this->checkAdminOnly();
        include 'app/views/category/add.php';
    }

    public function save()
    {
        $this->checkAdminOnly();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';

            if ($this->categoryModel->addCategory($name, $description)) {
                header('Location: /WebDoAn/Category');
            } else {
                echo "Lỗi khi thêm danh mục.";
            }
        }
    }

    public function edit($id)
    {
        $this->checkAdminOnly();
        $category = $this->categoryModel->getCategoryById($id);
        if ($category) {
            include 'app/views/category/edit.php';
        } else {
            echo "Không tìm thấy danh mục.";
        }
    }

    public function update()
    {
        $this->checkAdminOnly();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];

            if ($this->categoryModel->updateCategory($id, $name, $description)) {
                header('Location: /WebDoAn/Category');
            } else {
                echo "Lỗi khi cập nhật danh mục.";
            }
        }
    }

    public function delete($id)
    {
        $this->checkAdminOnly();
        if ($this->categoryModel->deleteCategory($id)) {
            header('Location: /WebDoAn/Category');
        } else {
            echo "Lỗi khi xóa danh mục.";
        }
    }
}
?>
