<?php include 'app/views/shares/header.php'; ?>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="list-group">
            <a href="/WebDoAn/Admin/" class="list-group-item list-group-item-action">Bảng điều khiển</a>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="/WebDoAn/Admin/users" class="list-group-item list-group-item-action">Quản lý nhân viên</a>
            <?php endif; ?>
            <a href="/WebDoAn/Product/" class="list-group-item list-group-item-action">Quản lý thực đơn</a>
            <a href="/WebDoAn/Table/" class="list-group-item list-group-item-action">Quản lý bàn</a>
            <a href="/WebDoAn/Order/" class="list-group-item list-group-item-action">Quản lý đơn hàng</a>
            <a href="/WebDoAn/PaymentMethod/" class="list-group-item list-group-item-action active">Hình thức thanh toán</a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Hình thức thanh toán</h2>
            <a href="/WebDoAn/PaymentMethod/add" class="btn btn-success">Thêm hình thức</a>
        </div>
        
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên hình thức</th>
                    <th class="text-center">Mã QR</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($methods as $m): ?>
                    <tr>
                        <td><?php echo $m->id; ?></td>
                        <td><?php echo htmlspecialchars($m->name); ?></td>
                        <td class="text-center">
                            <?php if ($m->qr_code): ?>
                                <img src="/WebDoAn/public/uploads/qr/<?php echo $m->qr_code; ?>" alt="QR" style="height: 50px;" class="img-thumbnail" title="Click để xem lớn" onclick="window.open(this.src)">
                            <?php else: ?>
                                <span class="text-muted small">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo $m->status == 'active' ? 'success' : 'secondary'; ?>">
                                <?php echo $m->status == 'active' ? 'Hoạt động' : 'Đã ẩn'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="/WebDoAn/PaymentMethod/edit/<?php echo $m->id; ?>" class="btn btn-sm btn-info text-white">Sửa</a>
                            <a href="/WebDoAn/PaymentMethod/delete/<?php echo $m->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có muốn xóa?');">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

