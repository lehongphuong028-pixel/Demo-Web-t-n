<?php include 'app/views/shares/header.php'; ?>

<div class="row mt-4 justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">Thêm Hình Thức Thanh Toán</div>
            <div class="card-body">
                <form action="/WebDoAn/PaymentMethod/add" method="POST" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <label>Tên hình thức *</label>
                        <input type="text" name="name" class="form-control" required placeholder="VD: Momo, ZaloPay">
                    </div>
                    <div class="form-group mb-4">
                        <label>Trạng thái</label>
                        <select name="status" class="form-control">
                            <option value="active">Hoạt động</option>
                            <option value="inactive">Ẩn</option>
                        </select>
                    </div>
                    <div class="form-group mb-4">
                        <label>Mã QR Thanh Toán (Ảnh)</label>
                        <input type="file" name="qr_code" class="form-control-file">
                        <small class="text-muted">Tải lên ảnh QR chuyển khoản (VietQR) nếu là hình thức chuyển khoản.</small>
                    </div>
                    <button type="submit" class="btn btn-success">Lưu</button>
                    <a href="/WebDoAn/PaymentMethod/" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

