<?php

class DefaultController {
    public function index() {
        header('Location: /WebDoAn/Product');
        exit;
    }

    // Bạn có thể thêm các hàm khác ở đây
    public function contact() {
        echo "Đây là trang liên hệ.";
    }
}
