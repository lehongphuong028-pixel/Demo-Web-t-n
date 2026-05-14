<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --dash-primary: #4834d4;
        --dash-primary-light: rgba(72, 52, 212, 0.1);
        --dash-secondary: #686de0;
        --dash-bg: #f8faff;
        --card-radius: 24px;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.4);
    }

    body { 
        background-color: var(--dash-bg);
        font-family: 'Outfit', sans-serif;
    }

    /* Sidebar Styling */
    .sidebar-premium {
        background: white;
        border-radius: var(--card-radius);
        padding: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.02);
        border: 1px solid rgba(0,0,0,0.03);
        position: sticky;
        top: 30px;
        animation: fadeInLeft 0.8s ease-out;
    }

    .list-group-item-premium {
        border: none;
        border-radius: 16px !important;
        margin-bottom: 8px;
        padding: 14px 22px;
        font-weight: 600;
        color: #57606f;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 0.95rem;
    }

    .list-group-item-premium i {
        font-size: 1.2rem;
        width: 28px;
        text-align: center;
        opacity: 0.7;
    }

    .list-group-item-premium:hover {
        background: #f1f2f6;
        color: var(--dash-primary);
        transform: translateX(8px);
    }

    .list-group-item-premium.active {
        background: linear-gradient(135deg, #4834d4, #686de0) !important;
        color: white !important;
        box-shadow: 0 8px 20px rgba(72, 52, 212, 0.25);
    }

    .list-group-item-premium.active i {
        opacity: 1;
    }

    /* Filters */
    .filter-pill {
        border-radius: 50px;
        padding: 10px 22px;
        font-weight: 700;
        font-size: 0.8rem;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 2px solid transparent;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .filter-pill:hover { 
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    }

    .filter-pill.active {
        animation: pulse-soft 2s infinite;
        border-width: 2px;
    }

    @keyframes pulse-soft {
        0% { box-shadow: 0 0 0 0 rgba(72, 52, 212, 0.2); }
        70% { box-shadow: 0 0 0 12px rgba(72, 52, 212, 0); }
        100% { box-shadow: 0 0 0 0 rgba(72, 52, 212, 0); }
    }

    /* User Cards Table */
    .users-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: 0 15px 45px rgba(0,0,0,0.04);
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        overflow: hidden;
        animation: fadeInUp 0.8s cubic-bezier(0.23, 1, 0.32, 1) 0.1s backwards;
    }

    .users-table thead th {
        background: #f8faff;
        border: none;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1.5px;
        color: #a4b0be;
        padding: 22px 25px;
        font-weight: 800;
        border-bottom: 2px solid #f1f2f6;
    }

    .users-table tr {
        transition: all 0.3s ease;
    }

    .users-table td {
        padding: 22px 25px;
        vertical-align: middle;
        border-top: 1px solid #f1f2f6;
    }

    .users-table tr:hover { 
        background: rgba(72, 52, 212, 0.02);
        transform: scale(1.002);
    }

    .avatar-wrap {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .item-row:hover .avatar-wrap {
        transform: rotate(-5deg) scale(1.1);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    /* Badges */
    .badge-premium {
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .role-admin { background: linear-gradient(135deg, #ff4757, #ff6b81); color: white; }
    .role-staff { background: linear-gradient(135deg, #1e90ff, #70a1ff); color: white; }
    .role-shipper { background: linear-gradient(135deg, #ffa502, #ff7f50); color: white; }
    .role-customer { background: linear-gradient(135deg, #2f3542, #57606f); color: white; }

    /* Action Buttons */
    .btn-action {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 2px solid #f1f2f6;
        background: white;
        color: #57606f;
    }

    .btn-action:hover {
        transform: translateY(-3px) scale(1.1);
        color: white;
    }

    .btn-edit:hover { background: var(--dash-secondary); border-color: var(--dash-secondary); box-shadow: 0 5px 15px rgba(104, 109, 224, 0.3); }
    .btn-delete:hover { background: #ff4757; border-color: #ff4757; box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3); }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-40px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .item-row {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .item-row.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<div class="container-fluid px-4 py-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-xl-3 col-lg-4 mb-4">
            <div class="sidebar-premium list-group">
                <a href="/WebDoAn/Admin/" class="list-group-item list-group-item-premium">
                    <i class="fas fa-chart-pie"></i> Thống kê kinh doanh
                </a>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a href="/WebDoAn/Admin/users" class="list-group-item list-group-item-premium active">
                        <i class="fas fa-users-cog"></i> Quản lý nhân viên
                    </a>
                <?php endif; ?>
                <a href="/WebDoAn/Product/" class="list-group-item list-group-item-premium">
                    <i class="fas fa-utensils"></i> Quản lý thực đơn
                </a>
                <a href="/WebDoAn/Category/" class="list-group-item list-group-item-premium">
                    <i class="fas fa-layer-group"></i> Quản lý danh mục
                </a>
                <a href="/WebDoAn/Table/" class="list-group-item list-group-item-premium">
                    <i class="fas fa-th-large"></i> Quản lý bàn
                </a>
                <a href="/WebDoAn/Order/" class="list-group-item list-group-item-premium">
                    <i class="fas fa-receipt"></i> Quản lý đơn hàng
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-xl-9 col-lg-8">
            <div class="d-flex flex-column mb-5" style="animation: fadeInLeft 0.8s ease-out;">
                <h1 class="font-weight-bold mb-4" style="font-size: 2.8rem; letter-spacing: -2px; color: #2d3436;">Quản lý nhân sự</h1>
                
                <div class="d-flex flex-wrap gap-3">
                    <a href="/WebDoAn/Admin/users" class="btn filter-pill btn-outline-primary mb-2 <?php echo !isset($_GET['role']) ? 'active' : ''; ?>">
                        Tất cả <span class="ml-2 font-weight-bold opacity-75"><?php echo $counts['all']; ?></span>
                    </a>
                    <a href="/WebDoAn/Admin/users?role=admin" class="btn filter-pill btn-outline-danger mb-2 <?php echo ($_GET['role'] ?? '') === 'admin' ? 'active' : ''; ?>">
                        <i class="fas fa-user-shield mr-2"></i> Admin <span class="ml-2 font-weight-bold opacity-75"><?php echo $counts['admin']; ?></span>
                    </a>
                    <a href="/WebDoAn/Admin/users?role=staff" class="btn filter-pill btn-outline-info mb-2 <?php echo ($_GET['role'] ?? '') === 'staff' ? 'active' : ''; ?>">
                        <i class="fas fa-user-tie mr-2"></i> Nhân viên <span class="ml-2 font-weight-bold opacity-75"><?php echo $counts['staff']; ?></span>
                    </a>
                    <a href="/WebDoAn/Admin/users?role=shipper" class="btn filter-pill btn-outline-warning mb-2 <?php echo ($_GET['role'] ?? '') === 'shipper' ? 'active' : ''; ?>">
                        <i class="fas fa-motorcycle mr-2"></i> Shipper <span class="ml-2 font-weight-bold opacity-75"><?php echo $counts['shipper']; ?></span>
                    </a>
                    <a href="/WebDoAn/Admin/users?role=customer" class="btn filter-pill btn-outline-secondary mb-2 <?php echo ($_GET['role'] ?? '') === 'customer' ? 'active' : ''; ?>">
                        <i class="fas fa-user mr-2"></i> Khách hàng <span class="ml-2 font-weight-bold opacity-75"><?php echo $counts['customer']; ?></span>
                    </a>
                </div>
            </div>
            
            <div class="users-card">
                <div class="table-responsive">
                    <table class="table users-table mb-0">
                        <thead>
                            <tr>
                                <th>NHÂN SỰ</th>
                                <th>THÔNG TIN TÀI KHOẢN</th>
                                <th>VAI TRÒ</th>
                                <th>LIÊN HỆ</th>
                                <th class="text-right">HÀNH ĐỘNG</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted h5">Không tìm thấy dữ liệu nhân sự phù hợp.</td></tr>
                            <?php else: ?>
                                <?php foreach ($users as $index => $u): ?>
                                    <tr class="item-row" data-delay="<?php echo $index * 50; ?>">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-wrap bg-light mr-3">
                                                    <i class="fas fa-user text-muted opacity-50"></i>
                                                </div>
                                                <div>
                                                    <div class="font-weight-bold text-dark h6 mb-0"><?php echo htmlspecialchars($u->full_name); ?></div>
                                                    <div class="small text-muted">ID: #<?php echo $u->id; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-primary font-weight-bold h6 mb-0"><?php echo htmlspecialchars($u->username); ?></div>
                                            <small class="text-muted">Tài khoản truy cập</small>
                                        </td>
                                        <td>
                                            <?php
                                            $role_class = 'role-customer';
                                            $icon = 'user';
                                            if ($u->role === 'admin') { $role_class = 'role-admin'; $icon = 'user-shield'; }
                                            elseif ($u->role === 'staff') { $role_class = 'role-staff'; $icon = 'user-tie'; }
                                            elseif ($u->role === 'shipper') { $role_class = 'role-shipper'; $icon = 'motorcycle'; }
                                            ?>
                                            <span class="badge-premium <?php echo $role_class; ?>">
                                                <i class="fas fa-<?php echo $icon; ?>"></i> <?php echo ucfirst($u->role); ?>
                                            </span>
                                            <?php if ($u->role === 'shipper'): ?>
                                                <div class="mt-2 small text-muted font-italic">
                                                    PT: <?php echo ($u->vehicle_type ?? 'motorbike') == 'car' ? 'Ô tô' : 'Xe máy'; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <div class="mb-2 d-flex align-items-center"><i class="fas fa-envelope mr-2 text-muted" style="width: 15px;"></i> <span class="font-weight-500"><?php echo htmlspecialchars($u->email ?? 'Chưa cập nhật'); ?></span></div>
                                                <div class="d-flex align-items-center"><i class="fas fa-phone mr-2 text-muted" style="width: 15px;"></i> <span class="font-weight-500"><?php echo htmlspecialchars($u->phone ?? 'Chưa cập nhật'); ?></span></div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="/WebDoAn/Admin/edit_user/<?php echo $u->id; ?>" class="btn-action btn-edit" title="Chỉnh sửa">
                                                    <i class="fas fa-pen small"></i>
                                                </a>
                                                <?php if ($_SESSION['user']['id'] != $u->id): ?>
                                                    <a href="/WebDoAn/Admin/delete_user/<?php echo $u->id; ?>" class="btn-action btn-delete" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa nhân sự này không?');">
                                                        <i class="fas fa-trash-alt small"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.item-row');
        rows.forEach(row => {
            const delay = row.dataset.delay;
            setTimeout(() => {
                row.classList.add('visible');
            }, delay);
        });
    });
</script>

<?php include 'app/views/shares/footer.php'; ?>

