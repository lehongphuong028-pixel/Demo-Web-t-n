<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --dash-primary: #0ea5e9;
        --dash-primary-light: rgba(14, 165, 233, 0.1);
        --dash-secondary: #6366f1;
        --dash-bg: #f8fafc;
        --card-radius: 24px;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 10px 15px -3px rgb(0 0 0 / 0.1);
    }

    body { 
        background-color: var(--dash-bg);
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    /* Sidebar Styling */
    .sidebar-premium {
        background: white;
        border-radius: var(--card-radius);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid #f1f5f9;
        position: sticky;
        top: 30px;
        animation: fadeInLeft 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .list-group-item-premium {
        border: none;
        border-radius: 16px !important;
        margin-bottom: 8px;
        padding: 14px 22px;
        font-weight: 700;
        color: #64748b;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 0.9rem;
    }

    .list-group-item-premium i {
        font-size: 1.1rem;
        width: 24px;
        text-align: center;
        opacity: 0.8;
    }

    .list-group-item-premium:hover {
        background: #f8fafc;
        color: var(--dash-primary);
        transform: translateX(5px);
    }

    .list-group-item-premium.active {
        background: linear-gradient(135deg, #0ea5e9, #6366f1) !important;
        color: white !important;
        box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3);
    }

    /* Table Design */
    .table-card-premium {
        background: white;
        border-radius: var(--card-radius);
        padding: 30px;
        border: 1px solid #f1f5f9;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        margin-bottom: 25px;
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
        box-shadow: var(--shadow-sm);
    }

    .table-card-premium:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-md);
        border-color: var(--dash-primary);
    }

    .status-badge-premium {
        padding: 8px 18px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.7rem;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        letter-spacing: 0.5px;
    }

    .status-empty { background: #dcfce7; color: #16a34a; }
    .status-occupied { background: #fee2e2; color: #dc2626; }
    .status-reserved { background: #fef9c3; color: #ca8a04; }

    .pulse-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
    .status-empty .pulse-dot { background: #16a34a; box-shadow: 0 0 0 rgba(22, 163, 74, 0.4); animation: pulse-green 2s infinite; }
    .status-occupied .pulse-dot { background: #dc2626; box-shadow: 0 0 0 rgba(220, 38, 38, 0.4); animation: pulse-red 2s infinite; }
    .status-reserved .pulse-dot { background: #ca8a04; box-shadow: 0 0 0 rgba(202, 138, 4, 0.4); animation: pulse-yellow 2s infinite; }

    @keyframes pulse-green { 0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.4); } 70% { box-shadow: 0 0 0 10px rgba(22, 163, 74, 0); } 100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); } }
    @keyframes pulse-red { 0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); } 70% { box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); } 100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); } }
    @keyframes pulse-yellow { 0% { box-shadow: 0 0 0 0 rgba(202, 138, 4, 0.4); } 70% { box-shadow: 0 0 0 10px rgba(202, 138, 4, 0); } 100% { box-shadow: 0 0 0 0 rgba(202, 138, 4, 0); } }

    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInLeft { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
</style>

<div class="row mt-4 px-2">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="sidebar-premium list-group">
            <a href="/WebDoAn/Admin/" class="list-group-item list-group-item-premium">
                <i class="fas fa-chart-pie"></i> Thống kê kinh doanh
            </a>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="/WebDoAn/Admin/users" class="list-group-item list-group-item-premium">
                    <i class="fas fa-users-cog"></i> Quản lý nhân viên
                </a>
            <?php endif; ?>
            <a href="/WebDoAn/Product/" class="list-group-item list-group-item-premium">
                <i class="fas fa-utensils"></i> Quản lý thực đơn
            </a>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="/WebDoAn/Category/" class="list-group-item list-group-item-premium">
                    <i class="fas fa-layer-group"></i> Quản lý danh mục
                </a>
            <?php endif; ?>
            <a href="/WebDoAn/Table/" class="list-group-item list-group-item-premium active">
                <i class="fas fa-th-large"></i> Sơ đồ bàn
            </a>
            <a href="/WebDoAn/Order/" class="list-group-item list-group-item-premium">
                <i class="fas fa-receipt"></i> Quản lý đơn hàng
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9 animate-up">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5">
            <div>
                <h2 class="font-weight-bold mb-1" style="font-size: 2rem; letter-spacing: -1px;">Thiết lập không gian</h2>
                <p class="text-muted mb-0">Quản lý sơ đồ bàn và trạng thái phục vụ khách hàng</p>
            </div>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="/WebDoAn/Table/add" class="btn btn-primary rounded-pill px-4 py-2 font-weight-bold shadow-sm mt-3 mt-md-0">
                <i class="fas fa-plus mr-2"></i> Thêm bàn mới
            </a>
            <?php endif; ?>
        </div>

        <div class="row">
            <?php $delay = 0.1; ?>
            <?php foreach ($tables as $table): ?>
                <div class="col-lg-6 mb-4">
                    <div class="table-card-premium d-flex justify-content-between align-items-center" style="animation-delay: <?php echo $delay; ?>s;">
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded-lg p-3 mr-4 text-primary" style="font-size: 1.5rem;">
                                <i class="fas fa-tablet-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-weight-bold mb-1"><?php echo htmlspecialchars($table->name); ?></h4>
                                <div class="text-muted small mb-3"><i class="fas fa-users mr-1"></i> Sức chứa: <?php echo $table->capacity; ?> người</div>
                                
                                <?php 
                                    $status_label = 'Trống'; $cls = 'empty';
                                    if($table->status=='occupied') { $status_label = 'Đang dùng'; $cls = 'occupied'; }
                                    elseif($table->status=='reserved') { $status_label = 'Đã đặt'; $cls = 'reserved'; }
                                ?>
                                <span class="status-badge-premium status-<?php echo $cls; ?>">
                                    <span class="pulse-dot"></span> <?php echo $status_label; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="text-right" style="min-width: 140px;">
                            <form action="/WebDoAn/Table/updateStatus" method="POST" class="mb-3">
                                <input type="hidden" name="table_id" value="<?php echo $table->id; ?>">
                                <select name="status" class="form-control form-control-sm border-0 bg-light font-weight-bold" onchange="this.form.submit()" style="border-radius: 8px;">
                                    <option value="empty" <?php echo $table->status == 'empty' ? 'selected' : ''; ?>>Làm trống</option>
                                    <option value="occupied" <?php echo $table->status == 'occupied' ? 'selected' : ''; ?>>Có khách</option>
                                    <option value="reserved" <?php echo $table->status == 'reserved' ? 'selected' : ''; ?>>Đặt trước</option>
                                </select>
                            </form>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <div class="d-flex justify-content-end">
                                <a href="/WebDoAn/Table/edit/<?php echo $table->id; ?>" class="btn btn-sm btn-outline-info rounded-circle mr-2 border-0 bg-light" title="Chỉnh sửa"><i class="fas fa-edit"></i></a>
                                <a href="/WebDoAn/Table/delete/<?php echo $table->id; ?>" class="btn btn-sm btn-outline-danger rounded-circle border-0 bg-light" onclick="return confirm('Xóa bàn này?');" title="Xóa"><i class="fas fa-trash"></i></a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php $delay += 0.05; ?>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($tables)): ?>
            <div class="text-center py-5">
                <i class="fas fa-store-slash fa-4x text-muted mb-4"></i>
                <p class="text-muted">Chưa có bàn nào được thiết lập trong sơ đồ của bạn.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

