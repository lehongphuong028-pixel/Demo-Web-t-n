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

    /* Stat Cards Revamp */
    .stat-card {
        border: none;
        border-radius: var(--card-radius);
        padding: 35px 30px;
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-premium);
    }

    .stat-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.15);
    }

    .stat-card::after {
        content: "";
        position: absolute;
        top: -10%;
        right: -10%;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        filter: blur(30px);
    }

    .stat-card-primary { background: linear-gradient(135deg, #0ea5e9, #6366f1); }
    .stat-card-success { background: linear-gradient(135deg, #10b981, #34d399); }
    .stat-card-warning { background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; }
    .stat-card-danger { background: linear-gradient(135deg, #f43f5e, #e11d48); }

    .stat-label { font-size: 0.8rem; font-weight: 800; opacity: 0.9; letter-spacing: 1.5px; text-transform: uppercase; }
    .stat-value { font-size: 2.6rem; font-weight: 800; margin-top: 10px; font-variant-numeric: tabular-nums; letter-spacing: -1px; }

    /* Chart & Orders Design */
    .chart-card, .orders-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: var(--shadow-premium);
        background: white;
        margin-bottom: 30px;
        border: 1px solid #f1f5f9;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .chart-card:hover, .orders-card:hover {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
    }

    .chart-card-header {
        padding: 30px;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 800;
        font-size: 1.25rem;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 15px;
        letter-spacing: -1px;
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

    .orders-table th {
        background: #f8fafc;
        border: none;
        text-transform: uppercase;
        font-size: 0.7rem;
        font-weight: 800;
        color: #94a3b8;
        padding: 24px;
        letter-spacing: 1px;
    }

    .orders-table td {
        padding: 24px;
        border-top: 1px solid #f1f5f9;
        font-weight: 600;
        color: #475569;
    }

    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); filter: blur(10px); }
        to { opacity: 1; transform: translateY(0); filter: blur(0); }
    }

    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .animate-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards; }

</style>

<div class="row mt-4 px-2">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
        <div class="sidebar-premium list-group">
            <a href="/WebDoAn/Admin/" class="list-group-item list-group-item-premium active">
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
            <a href="/WebDoAn/Order/" class="list-group-item list-group-item-premium">
                <i class="fas fa-receipt"></i> Quản lý đơn hàng
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 animate-up">
            <div>
                <h2 class="font-weight-bold mb-1" style="font-size: 2rem; letter-spacing: -1px;">Trung tâm điều khiển</h2>
                <p class="text-muted mb-0">Theo dõi doanh thu và hoạt động kinh doanh thời gian thực</p>
            </div>
            
            <div class="mt-3 mt-md-0">
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <form action="/WebDoAn/Admin/" method="GET" class="bg-white p-2 rounded-lg shadow-sm d-flex align-items-center border">
                        <i class="fas fa-calendar-alt text-primary mx-3"></i>
                        <input type="date" name="date" id="date" class="form-control border-0 font-weight-bold" style="cursor: pointer;" value="<?php echo $date_filter; ?>" onchange="this.form.submit()">
                        <a href="/WebDoAn/Admin/" class="btn btn-light rounded-pill px-3 ml-2 font-weight-bold btn-sm">Hôm nay</a>
                    </form>
                <?php else: ?>
                    <div class="bg-white p-3 rounded-lg shadow-sm d-flex align-items-center border font-weight-bold text-primary">
                        <i class="fas fa-clock mr-2"></i> Ca làm việc: <?php echo date('d/m/Y'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="stat-card stat-card-primary p-4 animate-up" style="animation-delay: 0.1s;">
                    <span class="stat-label">Đơn hàng mới</span>
                    <div class="stat-value"><?php echo $stats ? $stats->today_orders : 0; ?></div>
                    <i class="fas fa-shopping-bag position-absolute" style="top: 20px; right: 20px; opacity: 0.2; font-size: 1.5rem;"></i>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card stat-card-success p-4 animate-up" style="animation-delay: 0.2s;">
                    <span class="stat-label">Doanh thu ngày</span>
                    <div class="stat-value" style="font-size: 1.8rem;"><?php echo $stats ? number_format($stats->today_revenue, 0, ',', '.') : 0; ?>đ</div>
                    <i class="fas fa-bolt position-absolute" style="top: 20px; right: 20px; opacity: 0.2; font-size: 1.5rem;"></i>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card stat-card-warning p-4 animate-up" style="animation-delay: 0.3s;">
                    <span class="stat-label">Doanh thu tháng</span>
                    <div class="stat-value" style="font-size: 1.8rem;"><?php echo $stats ? number_format($stats->month_revenue, 0, ',', '.') : 0; ?>đ</div>
                    <i class="fas fa-calendar-check position-absolute" style="top: 20px; right: 20px; opacity: 0.2; font-size: 1.5rem;"></i>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card stat-card-danger p-4 animate-up" style="animation-delay: 0.4s;">
                    <span class="stat-label">Tổng tích lũy</span>
                    <div class="stat-value" style="font-size: 1.8rem;"><?php echo $stats ? number_format($stats->total_revenue ?? 0, 0, ',', '.') : 0; ?>đ</div>
                    <i class="fas fa-wallet position-absolute" style="top: 20px; right: 20px; opacity: 0.2; font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <!-- Charts Area -->
        <div class="row mt-2">
            <div class="col-md-12">
                <div class="chart-card animate-up" style="animation-delay: 0.5s;">
                    <div class="chart-card-header">
                        <i class="fas fa-chart-area text-primary"></i> Xu hướng doanh thu theo ngày
                    </div>
                    <div class="card-body p-4">
                        <canvas id="dailyChart" height="100"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="chart-card animate-up" style="animation-delay: 0.6s;">
                    <div class="chart-card-header">
                        <i class="fas fa-chart-bar text-success"></i> Tăng trưởng theo tháng
                    </div>
                    <div class="card-body p-4">
                        <canvas id="monthlyChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Orders Table -->
        <div class="animate-up" style="animation-delay: 0.7s;">
            <h4 class="font-weight-bold mb-4 d-flex align-items-center">
                <i class="fas fa-receipt mr-3 text-primary"></i> 
                Đơn hàng ngày <?php echo date('d/m/Y', strtotime($date_filter)); ?>
            </h4>
            <div class="orders-card mb-5">
                <table class="table orders-table mb-0">
                    <thead>
                        <tr>
                            <th>Mã ĐH</th>
                            <th>Khách hàng</th>
                            <th>Loại dịch vụ</th>
                            <th>Tổng tiền</th>
                            <th>Thời gian</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recent_orders)): ?>
                            <?php foreach ($recent_orders as $o): ?>
                                <tr>
                                    <td><span class="id-badge">#<?php echo $o->id; ?></span></td>
                                    <td>
                                        <div class="font-weight-bold text-dark"><?php echo htmlspecialchars($o->customer_name ?? 'Khách lẻ'); ?></div>
                                    </td>
                                    <td>
                                        <span class="text-uppercase small font-weight-bold <?php echo $o->order_type == 'dine-in' ? 'text-info' : 'text-warning'; ?>">
                                            <?php if ($o->order_type == 'dine-in'): ?>
                                                <i class="fas fa-chair mr-2"></i>TẠI QUÁN
                                            <?php else: ?>
                                                <i class="fas fa-motorcycle mr-2"></i>MANG VỀ
                                            <?php endif; ?>
                                        </span>
                                    </td>
                                    <td><div class="font-weight-bold text-danger"><?php echo number_format($o->total_price, 0, ',', '.'); ?>đ</div></td>
                                    <td><div class="small text-muted font-weight-bold"><?php echo date('H:i', strtotime($o->created_at)); ?></div></td>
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
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">Hôm nay chưa có giao dịch nào được thực hiện.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const chartData = <?php echo json_encode($chartData ?? []); ?>;
    
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#64748b';
    Chart.defaults.plugins.tooltip.backgroundColor = '#1e293b';
    Chart.defaults.plugins.tooltip.padding = 12;
    Chart.defaults.plugins.tooltip.cornerRadius = 12;

    if (chartData.daily) {
        const ctxDaily = document.getElementById('dailyChart').getContext('2d');
        const gradient = ctxDaily.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(14, 165, 233, 0.2)');
        gradient.addColorStop(1, 'rgba(14, 165, 233, 0)');

        new Chart(ctxDaily, {
            type: 'line',
            data: {
                labels: chartData.daily.labels,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: chartData.daily.data,
                    backgroundColor: gradient,
                    borderColor: '#0ea5e9',
                    borderWidth: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#0ea5e9',
                    pointBorderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#f1f5f9', drawBorder: false }, beginAtZero: true, ticks: { padding: 10 } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    if (chartData.monthly) {
        const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
        const gradBar = ctxMonthly.createLinearGradient(0, 0, 0, 300);
        gradBar.addColorStop(0, '#6366f1');
        gradBar.addColorStop(1, '#818cf8');

        new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: chartData.monthly.labels,
                datasets: [{
                    label: 'Doanh thu tháng',
                    data: chartData.monthly.data,
                    backgroundColor: gradBar,
                    borderRadius: 12,
                    hoverBackgroundColor: '#4f46e5',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#f1f5f9', drawBorder: false }, beginAtZero: true },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>

<?php include 'app/views/shares/footer.php'; ?>

