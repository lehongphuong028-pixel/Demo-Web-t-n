<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --dash-primary: #0ea5e9;
        --dash-secondary: #6366f1;
        --dash-bg: #f8fafc;
        --card-radius: 30px;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --shadow-premium: 0 20px 40px -15px rgba(0, 0, 0, 0.05);
    }

    body { 
        background-color: var(--dash-bg);
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    /* Sidebar Styling Premium */
    .sidebar-premium {
        background: white;
        border-radius: var(--card-radius);
        padding: 24px;
        box-shadow: var(--shadow-premium);
        border: 1px solid #f1f5f9;
        position: sticky;
        top: 100px;
        animation: fadeInLeft 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .list-group-item-premium {
        border: none;
        border-radius: 20px !important;
        margin-bottom: 8px;
        padding: 16px 22px;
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
        transition: all 0.3s ease;
    }

    .list-group-item-premium:hover {
        background: #f8fafc;
        color: var(--dash-primary);
        transform: translateX(8px);
    }

    .list-group-item-premium.active {
        background: linear-gradient(135deg, #0ea5e9, #6366f1) !important;
        color: white !important;
        box-shadow: 0 10px 20px -5px rgba(14, 165, 233, 0.4);
    }

    /* Summary Stats Row */
    .summary-card {
        background: white;
        border-radius: 20px;
        padding: 20px 25px;
        border: 1px solid #f1f5f9;
        box-shadow: var(--shadow-md);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.3s ease;
        animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) backwards;
    }

    .summary-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
    
    .summary-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .bg-soft-primary { background: rgba(14, 165, 233, 0.1); color: #0ea5e9; }
    .bg-soft-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }

    /* Orders Card Design */
    .orders-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: var(--shadow-md);
        background: white;
        overflow: hidden;
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
    }

    .orders-table thead th {
        background: #f8fafc;
        border: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        color: #64748b;
        padding: 20px 25px;
    }

    .orders-table td {
        padding: 20px 25px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        color: #334155;
    }

    /* Staggered Slide-in Animation */
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(30px) scale(0.98); filter: blur(10px); }
        to { opacity: 1; transform: translateX(0) scale(1); filter: blur(0); }
    }

    .order-item-animate {
        animation: slideInRight 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
    }

    /* History Card for Customers */
    .history-card {
        background: white;
        border-radius: 25px;
        border: 1px solid #f1f5f9;
        padding: 25px;
        margin-bottom: 20px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
    }

    .history-card:hover {
        transform: translateY(-8px) scale(1.01);
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.08);
        border-color: var(--dash-primary);
    }

    .history-card::before {
        content: '';
        position: absolute;
        bottom: 0px;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--dash-primary);
        opacity: 0.1;
    }

    /* Custom Status Indicators */
    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }

    .dot-pending { background: #f59e0b; box-shadow: 0 0 12px #f59e0b; }
    .dot-processing { background: #10b981; box-shadow: 0 0 12px #10b981; }
    .dot-completed { background: #0ea5e9; box-shadow: 0 0 12px #0ea5e9; }
    .dot-cancelled { background: #ef4444; box-shadow: 0 0 12px #ef4444; }

    /* Orders Card Design (Admin Table) */
    .orders-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: var(--shadow-premium);
        background: white;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
    }

    .orders-table thead th {
        background: #f8fafc;
        border: none;
        text-transform: uppercase;
        font-size: 0.7rem;
        font-weight: 800;
        color: #94a3b8;
        padding: 22px 25px;
        letter-spacing: 1px;
    }

    .orders-table td {
        padding: 22px 25px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        font-weight: 600;
        color: #475569;
    }

    .id-badge {
        background: #f1f5f9;
        color: #475569;
        font-weight: 800;
        padding: 6px 14px;
        border-radius: 12px;
        font-size: 0.8rem;
    }

    /* Filters Pill */
    .filter-pill {
        background: white;
        border: 1px solid #e2e8f0;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .filter-pill:hover {
        border-color: #0ea5e9;
        color: #0ea5e9;
        text-decoration: none;
        background: rgba(14, 165, 233, 0.05);
    }

    .filter-active {
        background: #0ea5e9;
        color: white !important;
        border-color: #0ea5e9;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
    }

    .btn-detail-premium {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #f8fafc;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }

    .btn-detail-premium:hover {
        background: #0ea5e9;
        color: white;
        transform: translateY(-3px);
        border-color: #0ea5e9;
    }

    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInLeft { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
</style>

<div class="container-fluid px-4 py-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-xl-3 col-lg-4 mb-4">
            <div class="sidebar-premium list-group">
                <?php if ($_SESSION['user']['role'] === 'admin' || $_SESSION['user']['role'] === 'staff'): ?>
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
                    <a href="/WebDoAn/Table/" class="list-group-item list-group-item-premium">
                        <i class="fas fa-th-large"></i> Sơ đồ bàn
                    </a>
                <?php endif; ?>
                
                <a href="/WebDoAn/Order/" class="list-group-item list-group-item-premium active">
                    <i class="fas fa-receipt"></i> <?php echo $_SESSION['user']['role'] === 'customer' ? 'Lịch sử đơn hàng' : 'Quản lý đơn hàng'; ?>
                </a>

                <?php if ($_SESSION['user']['role'] === 'customer'): ?>
                    <a href="/WebDoAn/Product/" class="list-group-item list-group-item-premium">
                        <i class="fas fa-shopping-bag"></i> Tiếp tục mua sắm
                    </a>
                <?php endif; ?>
            </div>
        </div>

        
        <!-- Main Content -->
        <div class="col-xl-9 col-lg-8">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 content-header">
                <div>
                    <h1 class="font-weight-bold mb-2" style="font-size: 2.8rem; letter-spacing: -2px; color: #1e293b;">
                        <?php echo $_SESSION['user']['role'] === 'customer' ? 'Lịch sử đơn hàng' : 'Quản lý doanh thu'; ?>
                    </h1>
                    <p class="text-muted h6 mb-0">
                        <?php echo $_SESSION['user']['role'] === 'customer' ? 'Theo dõi các đơn hàng bạn đã đặt' : 'Theo dõi hiệu quả kinh doanh và xử lý đơn hàng'; ?>
                    </p>
                </div>

                <div class="mt-4 mt-md-0 d-flex flex-wrap gap-2 align-items-center justify-content-center">
                    <a href="/WebDoAn/Order/?date=<?php echo date('Y-m-d'); ?>" 
                       class="filter-pill <?php echo (isset($_GET['date']) && $_GET['date'] == date('Y-m-d')) ? 'filter-active' : ''; ?>">
                       <i class="fas fa-calendar-day"></i>Hôm nay
                    </a>
                    <a href="/WebDoAn/Order/?date=<?php echo date('Y-m-d', strtotime('-1 day')); ?>" 
                       class="filter-pill <?php echo (isset($_GET['date']) && $_GET['date'] == date('Y-m-d', strtotime('-1 day'))) ? 'filter-active' : ''; ?>">
                       <i class="fas fa-calendar-week"></i>Hôm qua
                    </a>
                    <form action="/WebDoAn/Order/" method="GET" class="d-flex align-items-center bg-white p-2 rounded-pill shadow-sm border px-3">
                        <input type="date" name="date" class="form-control border-0 bg-transparent p-0 mr-3" style="font-size: 0.9rem; font-weight: 600;" value="<?php echo $_GET['date'] ?? ''; ?>">
                        <button type="submit" class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; box-shadow: 0 4px 10px rgba(14, 165, 233, 0.3); border: none; background: #0ea5e9;">
                            <i class="fas fa-search-dollar small"></i>
                        </button>
                        <?php if (isset($_GET['date'])): ?>
                            <a href="/WebDoAn/Order/" class="ml-3 text-danger" title="Xóa lọc"><i class="fas fa-circle-xmark fa-lg"></i></a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <?php if ($_SESSION['user']['role'] !== 'customer'): ?>
                <?php 
                    $total_revenue = 0;
                    $order_count = count($orders);
                    foreach($orders as $o) {
                        if ($o->status == 'completed') {
                            $total_revenue += $o->total_price;
                        }
                    }
                ?>
                <div class="row mb-5">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="summary-card">
                            <div class="summary-icon bg-soft-success">
                                <i class="fas fa-sack-dollar"></i>
                            </div>
                            <div>
                                <div class="text-muted small font-weight-bold text-uppercase">Doanh thu hoàn tất</div>
                                <div class="h3 font-weight-bold mb-0" style="color: #10b981;"><?php echo number_format($total_revenue, 0, ',', '.'); ?>đ</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon bg-soft-primary">
                                <i class="fas fa-boxes-stacked"></i>
                            </div>
                            <div>
                                <div class="text-muted small font-weight-bold text-uppercase">Tổng số đơn hàng</div>
                                <div class="h3 font-weight-bold mb-0" style="color: #0ea5e9;"><?php echo $order_count; ?> đơn</div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="<?php echo $_SESSION['user']['role'] === 'customer' ? '' : 'orders-card'; ?>">
                <?php if ($_SESSION['user']['role'] === 'customer'): ?>
                    <!-- Customer View: Card Based -->
                    <div class="row">
                        <?php foreach ($orders as $index => $o): ?>
                            <div class="col-md-6 order-item-animate" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                                <div class="history-card">
                                    <div class="d-flex justify-content-between align-items-start mb-4">
                                        <div>
                                            <span class="id-badge mb-2 d-inline-block">#<?php echo $o->id; ?></span>
                                            <h5 class="font-weight-bold mb-0 text-dark"><?php echo date('d M, Y', strtotime($o->created_at)); ?></h5>
                                            <span class="text-muted small"><?php echo date('H:i', strtotime($o->created_at)); ?></span>
                                        </div>
                                        <?php
                                        $dot_class = ''; $label = $o->status;
                                        switch($o->status) {
                                            case 'pending': $dot_class = 'dot-pending'; $label = 'Chờ xử lý'; break;
                                            case 'processing': $dot_class = 'dot-processing'; $label = 'Đang làm'; break;
                                            case 'shipping': $dot_class = 'dot-completed'; $label = 'Đang giao'; break;
                                            case 'completed': $dot_class = 'dot-completed'; $label = 'Đã nhận'; break;
                                            case 'cancelled': case 'issue': $dot_class = 'dot-cancelled'; $label = 'Đã hủy'; break;
                                        }
                                        ?>
                                        <div class="text-right">
                                            <div class="font-weight-bold <?php echo str_replace('dot-', 'text-', $dot_class); ?> small">
                                                <span class="status-dot <?php echo $dot_class; ?>"></span> <?php echo $label; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-lg mb-4">
                                        <div>
                                            <div class="text-muted small text-uppercase font-weight-bold">Tổng thanh toán</div>
                                            <div class="h4 font-weight-bold mb-0 text-danger"><?php echo number_format($o->total_price, 0, ',', '.'); ?>đ</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-muted small text-uppercase font-weight-bold">Dịch vụ</div>
                                            <div class="font-weight-bold text-dark"><?php echo $o->order_type == 'dine-in' ? 'Tại quán' : 'Mang về'; ?></div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted small"><i class="fas fa-wallet mr-2"></i><?php echo htmlspecialchars($o->payment_method_name ?? 'Tiền mặt'); ?></span>
                                        <a href="/WebDoAn/Order/detail/<?php echo $o->id; ?>" class="btn btn-primary btn-sm rounded-pill px-4 font-weight-bold shadow-sm" style="background: var(--dash-primary); border: none;">
                                            Chi tiết <i class="fas fa-arrow-right ml-1 small"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- Admin/Staff View: Table Based -->
                    <div class="table-responsive">
                        <table class="table orders-table mb-0">
                            <thead>
                                <tr>
                                    <th width="10%">MÃ ĐƠN</th>
                                    <th width="20%">KHÁCH HÀNG</th>
                                    <th width="15%">DỊCH VỤ</th>
                                    <th width="20%">GIÁ TRỊ</th>
                                    <th width="15%">THỜI GIAN</th>
                                    <th width="15%">TRẠNG THÁI</th>
                                    <th width="5%" class="text-center">XỬ LÝ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $index => $o): ?>
                                    <tr class="order-item-animate" style="animation-delay: <?php echo $index * 0.05; ?>s;">
                                        <td><span class="id-badge">#<?php echo $o->id; ?></span></td>
                                        <td><div class="font-weight-bold" style="font-size: 1rem; color: #1e293b;"><?php echo htmlspecialchars($o->customer_name ?? 'Khách lẻ'); ?></div></td>
                                        <td>
                                            <span class="badge <?php echo $o->order_type == 'dine-in' ? 'badge-soft-info' : 'badge-soft-warning'; ?> p-2 px-3 rounded-pill font-weight-bold" style="font-size: 0.7rem;">
                                                <?php echo $o->order_type == 'dine-in' ? 'TẠI QUÁN' : 'MANG VỀ'; ?>
                                            </span>
                                        </td>
                                        <td><div class="h6 font-weight-bold text-danger mb-0"><?php echo number_format($o->total_price, 0, ',', '.'); ?>đ</div></td>
                                        <td>
                                            <div class="small font-weight-bold"><?php echo date('d/m/Y', strtotime($o->created_at)); ?></div>
                                            <div class="text-muted small"><?php echo date('H:i', strtotime($o->created_at)); ?></div>
                                        </td>
                                        <td>
                                            <?php
                                            $dot_class = ''; $label = $o->status;
                                            switch($o->status) {
                                                case 'pending': $dot_class = 'dot-pending'; $label = 'Chờ xử lý'; break;
                                                case 'processing': $dot_class = 'dot-processing'; $label = 'Đang làm'; break;
                                                case 'shipping': $dot_class = 'dot-completed'; $label = 'Đang giao'; break;
                                                case 'completed': $dot_class = 'dot-completed'; $label = 'Xong'; break;
                                                case 'cancelled': case 'issue': $dot_class = 'dot-cancelled'; $label = 'Hủy'; break;
                                            }
                                            ?>
                                            <div class="font-weight-bold small"><span class="status-dot <?php echo $dot_class; ?>"></span> <?php echo $label; ?></div>
                                        </td>
                                        <td class="text-center">
                                            <a href="/WebDoAn/Order/detail/<?php echo $o->id; ?>" class="btn-detail-premium"><i class="fas fa-eye"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <?php if (empty($orders)): ?>
                    <div class="text-center py-5 glass-card bg-white mt-4" style="border-radius: 40px;">
                        <i class="fas fa-receipt fa-5x text-muted opacity-25 mb-4"></i>
                        <h2 class="font-weight-bold text-dark">Chưa có đơn hàng nào</h2>
                        <p class="text-muted">Bạn chưa có giao dịch nào trong khoảng thời gian này.</p>
                        <a href="/WebDoAn/Product" class="btn btn-primary rounded-pill px-5 mt-3 shadow-lg" style="background: var(--dash-primary); border: none;">KHÁM PHÁ THỰC ĐƠN</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.item-row');
        rows.forEach(row => {
            const delay = row.dataset.delay;
            setTimeout(() => { row.classList.add('visible'); }, delay);
        });
    });
</script>

<?php include 'app/views/shares/footer.php'; ?>

