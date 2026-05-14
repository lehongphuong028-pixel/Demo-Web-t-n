<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --empty-bg: #f5fdf9;
        --empty-border: #2ecc71;
        --occupied-bg: #fff5f5;
        --occupied-border: #ff4757;
        --reserved-bg: #fff9f0;
        --reserved-border: #f39c12;
        --primary-gradient: linear-gradient(135deg, #4834d4, #686de0);
    }

    .table-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 30px;
        padding: 20px 0;
    }

    .table-box {
        background: white;
        border-radius: 24px;
        padding: 35px 20px;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 2px solid #eee;
        position: relative;
        overflow: hidden;
        animation: fadeInBox 0.6s ease backwards;
    }

    .table-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .table-box.empty { border-color: var(--empty-border); background: var(--empty-bg); }
    .table-box.occupied { border-color: var(--occupied-border); background: var(--occupied-bg); }
    .table-box.reserved { border-color: var(--reserved-border); background: var(--reserved-bg); }

    .table-number {
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 5px;
        color: #2d3436;
    }

    .table-capacity {
        font-size: 0.95rem;
        color: #636e72;
        margin-bottom: 20px;
    }

    .table-status-label {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 6px 18px;
        border-radius: 50px;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .empty .table-status-label { background: var(--empty-border); color: white; }
    .occupied .table-status-label { background: var(--occupied-border); color: white; }
    .reserved .table-status-label { background: var(--reserved-border); color: white; }

    .table-icon-large {
        font-size: 3.5rem;
        margin-bottom: 20px;
        transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .table-box:hover .table-icon-large {
        transform: scale(1.15) rotate(5deg);
    }

    .empty .table-icon-large { color: var(--empty-border); }
    .occupied .table-icon-large { color: var(--occupied-border); }
    .reserved .table-icon-large { color: var(--reserved-border); }

    /* Admin Action Buttons */
    .admin-actions {
        position: absolute;
        top: 15px;
        right: 15px;
        display: flex;
        gap: 8px;
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.3s ease;
    }

    .table-box:hover .admin-actions {
        opacity: 1;
        transform: translateY(0);
    }

    .btn-table-action {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .btn-table-edit { background: var(--reserved-border); }
    .btn-table-edit:hover { transform: scale(1.15) rotate(-10deg); background: #d35400; }

    .btn-table-delete { background: var(--occupied-border); }
    .btn-table-delete:hover { transform: scale(1.15) rotate(10deg); background: #c0392b; }

    .btn-add-table-floating {
        animation: pulseAdd 2s infinite;
        background: var(--primary-gradient);
        border: none;
        box-shadow: 0 10px 20px rgba(72, 52, 212, 0.4);
        transition: all 0.3s ease;
    }

    .btn-add-table-floating:hover {
        transform: scale(1.05) translateY(-3px);
        box-shadow: 0 15px 30px rgba(72, 52, 212, 0.5);
    }

    @keyframes pulseAdd {
        0% { box-shadow: 0 0 0 0 rgba(72, 52, 212, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(72, 52, 212, 0); }
        100% { box-shadow: 0 0 0 0 rgba(72, 52, 212, 0); }
    }

    @keyframes fadeInBox {
        from { opacity: 0; transform: scale(0.85) translateY(30px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* Text Animations */
    .animate-title {
        background: linear-gradient(to right, #2d3436 20%, #4834d4 40%, #686de0 60%, #2d3436 80%);
        background-size: 200% auto;
        color: #000;
        background-clip: text;
        text-fill-color: transparent;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shineTitle 3s linear infinite, fadeInUp 0.8s ease-out;
    }

    .animate-subtitle {
        animation: fadeInUp 1s ease-out 0.2s backwards;
    }

    @keyframes shineTitle {
        to { background-position: 200% center; }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Legend & Utility */
    .legend-pills {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        margin: 30px 0;
        animation: fadeInUp 1s ease-out 0.4s backwards;
    }

    .legend-pill {
        display: flex;
        align-items: center;
        gap: 8px;
        background: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.95rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.04);
        border: 1px solid #f0f0f0;
    }
</style>

<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 text-center text-md-left">
        <div class="mb-4 mb-md-0">
            <h1 class="font-weight-bold animate-title" style="font-size: 2.8rem; letter-spacing: -1px;">Sơ Đồ Chỗ Ngồi</h1>
            <p class="text-muted lead mb-0 animate-subtitle">Chọn không gian lý tưởng cho bữa ăn của bạn</p>
        </div>
        <?php if (isset($_SESSION['user']) && in_array($_SESSION['user']['role'], ['admin', 'staff'])): ?>
            <a href="/WebDoAn/Table/add" class="btn btn-primary btn-lg rounded-pill px-4 py-2 btn-add-table-floating font-weight-bold">
                <i class="fas fa-plus-circle mr-2"></i> THÊM BÀN MỚI
            </a>
        <?php endif; ?>
    </div>

    <div class="legend-pills">
        <div class="legend-pill"><span style="width:14px; height:14px; background:var(--empty-border); border-radius:50%; box-shadow: 0 0 10px rgba(46, 204, 113, 0.4)"></span> Trống</div>
        <div class="legend-pill"><span style="width:14px; height:14px; background:var(--occupied-border); border-radius:50%; box-shadow: 0 0 10px rgba(255, 71, 87, 0.4)"></span> Đang dùng</div>
        <div class="legend-pill"><span style="width:14px; height:14px; background:var(--reserved-border); border-radius:50%; box-shadow: 0 0 10px rgba(243, 156, 18, 0.4)"></span> Đã đặt</div>
    </div>

    <div class="table-grid">
        <?php $delay = 0; ?>
        <?php foreach ($tables as $table): ?>
            <div class="table-box <?php echo $table->status; ?>" style="animation-delay: <?php echo $delay; ?>s;">
                <?php if (isset($_SESSION['user']) && in_array($_SESSION['user']['role'], ['admin', 'staff'])): ?>
                    <div class="admin-actions">
                        <a href="/WebDoAn/Table/edit/<?php echo $table->id; ?>" class="btn-table-action btn-table-edit" title="Sửa bàn">
                            <i class="fas fa-pen"></i>
                        </a>
                        <a href="/WebDoAn/Table/delete/<?php echo $table->id; ?>" class="btn-table-action btn-table-delete" onclick="return confirm('Bạn có muốn xóa bàn này?');" title="Xóa bàn">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="table-icon-large">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="table-number"><?php echo htmlspecialchars($table->name); ?></div>
                <div class="table-capacity">
                    <i class="fas fa-users mr-1"></i> <strong><?php echo $table->capacity; ?></strong> khách
                </div>
                <div class="table-status-label shadow-sm">
                    <?php
                        if ($table->status == 'empty') echo 'Sẵn sàng';
                        elseif ($table->status == 'occupied') echo 'Đang ngồi';
                        else echo 'Đặt trước';
                    ?>
                </div>
            </div>
            <?php $delay += 0.08; ?>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
        <a href="/WebDoAn/Product/" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-lg font-weight-bold" style="background: var(--primary-gradient); border: none;">
            <i class="fas fa-shopping-cart mr-2"></i> KHÁM PHÁ THỰC ĐƠN
        </a>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

