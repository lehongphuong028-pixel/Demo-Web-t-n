<?php include 'app/views/shares/header.php'; ?>

<div class="row mt-4 justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">Sửa Hình Thức Thanh Toán</div>
            <div class="card-body">
                <form action="/WebDoAn/PaymentMethod/edit/<?php echo $method->id; ?>" method="POST" enctype="multipart/form-data">
                    <div class="form-group mb-3">
                        <label>Tên hình thức *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($method->name); ?>" required>
                    </div>
                    <div class="form-group mb-4">
                        <label>Trạng thái</label>
                        <select name="status" class="form-control">
                            <option value="active" <?php echo $method->status == 'active' ? 'selected' : ''; ?>>Hoạt động</option>
                            <option value="inactive" <?php echo $method->status == 'inactive' ? 'selected' : ''; ?>>Ẩn</option>
                        </select>
                    </div>
                    <div class="form-group mb-4">
                        <label>Mã QR Hiện Tại</label>
                        <?php if ($method->qr_code): ?>
                            <div class="mb-2">
                                <img src="/WebDoAn/public/uploads/qr/<?php echo $method->qr_code; ?>" alt="QR Code" style="max-width: 150px;" class="img-thumbnail">
                            </div>
                        <?php else: ?>
                            <p class="text-muted small">Chưa có mã QR.</p>
                        <?php endif; ?>
                        <label>Thay đổi mã QR (Ảnh)</label>
                        <input type="file" name="qr_code" class="form-control-file">
                    </div>
                    <button type="submit" class="btn btn-warning">Lập tức lưu</button>
                    <a href="/WebDoAn/PaymentMethod/" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

