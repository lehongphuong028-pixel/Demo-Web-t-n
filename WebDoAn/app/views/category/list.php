<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --dash-primary: #0ea5e9;
        --dash-primary-light: rgba(14, 165, 233, 0.1);
        --dash-secondary: #6366f1;
        --dash-bg: #f8fafc;
        --card-radius: 24px;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.8);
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
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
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

    .list-group-item-premium.active i {
        opacity: 1;
    }

    /* Main Content */
    .content-header {
        animation: fadeInLeft 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .category-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        background: white;
        border: 1px solid #f1f5f9;
        overflow: hidden;
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.1s backwards;
    }

    .category-table thead th {
        background: #f8fafc;
        border: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1.5px;
        color: #64748b;
        padding: 24px;
        font-weight: 800;
        border-bottom: 2px solid #f1f5f9;
    }

    .category-table tr {
        transition: all 0.3s ease;
    }

    .category-table td {
        padding: 24px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
    }

    .category-table tr:hover { 
        background: #f8fafc;
    }

    /* Badges */
    .badge-premium {
        padding: 8px 18px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.2);
        transition: all 0.3s ease;
        text-transform: uppercase;
    }

    .item-row:hover .badge-premium {
        transform: scale(1.05);
    }

    .badge-id {
        background: #f1f5f9;
        color: #64748b;
        font-weight: 800;
        padding: 6px 14px;
        border-radius: 12px;
        font-size: 0.75rem;
    }

    /* Action Buttons */
    .btn-action {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid #f1f5f9;
        background: white;
        color: #64748b;
    }

    .btn-action:hover {
        transform: translateY(-3px);
        color: white;
    }

    .btn-edit:hover { background: var(--dash-secondary); border-color: var(--dash-secondary); box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3); }
    .btn-delete:hover { background: #ef4444; border-color: #ef4444; box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.3); }

    .btn-add-premium {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        color: white;
        font-weight: 800;
        padding: 14px 32px;
        border-radius: 50px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
    }

    .btn-add-premium:hover {
        transform: translateY(-4px);
        color: white;
        box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.4);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .item-row {
        opacity: 0;
        transform: translateY(10px);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .item-row.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .product-count-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        background: var(--dash-primary-light);
        color: var(--dash-primary);
        border-radius: 14px;
        font-weight: 800;
        transition: all 0.3s ease;
        font-size: 1.1rem;
    }

    .item-row:hover .product-count-wrap {
        background: var(--dash-primary);
        color: white;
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
                    <a href="/WebDoAn/Admin/users" class="list-group-item list-group-item-premium">
                        <i class="fas fa-users-cog"></i> Quản lý nhân viên
                    </a>
                <?php endif; ?>
                <a href="/WebDoAn/Product/" class="list-group-item list-group-item-premium">
                    <i class="fas fa-utensils"></i> Quản lý thực đơn
                </a>
                <a href="/WebDoAn/Category/" class="list-group-item list-group-item-premium active">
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
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 content-header">
                <div>
                    <h1 class="font-weight-bold mb-2" style="font-size: 2.8rem; letter-spacing: -2px; color: #2d3436;">Danh mục thực đơn</h1>
                    <p class="text-muted h6 mb-0">Phân loại và tối ưu hóa trải nghiệm gọi món của khách hàng</p>
                </div>
                <a href="/WebDoAn/Category/add" class="btn btn-add-premium mt-3 mt-md-0">
                    <i class="fas fa-plus-circle mr-2"></i>Thêm danh mục
                </a>
            </div>

            <div class="category-card">
                <div class="table-responsive">
                    <table class="table category-table mb-0">
                        <thead>
                            <tr>
                                <th width="10%">MÃ</th>
                                <th width="30%">TÊN DANH MỤC</th>
                                <th width="35%">MÔ TẢ CHI TIẾT</th>
                                <th width="10%" class="text-center">SẢN PHẨM</th>
                                <th width="15%" class="text-right">HÀNH ĐỘNG</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $index => $cat): ?>
                                    <tr class="item-row" data-delay="<?php echo $index * 50; ?>">
                                        <td><span class="badge-id">#<?php echo $cat->id; ?></span></td>
                                        <td>
                                            <span class="badge-premium bg-primary text-white" style="background: linear-gradient(135deg, #4834d4, #686de0) !important;">
                                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($cat->name); ?>
                                            </span>
                                        </td>
                                        <td><div class="text-muted" style="font-size: 0.9rem; line-height: 1.6;"><?php echo htmlspecialchars($cat->description); ?></div></td>
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center">
                                                <div class="product-count-wrap mr-2">
                                                    <?php echo $cat->product_count; ?>
                                                </div>
                                                <a href="/WebDoAn/Product/?category_id=<?php echo $cat->id; ?>" class="btn-action" title="Xem danh sách món" style="width: 30px; height: 30px; border-radius: 8px;">
                                                    <i class="fas fa-external-link-alt small"></i>
                                                </a>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="/WebDoAn/Category/edit/<?php echo $cat->id; ?>" class="btn-action btn-edit" title="Chỉnh sửa">
                                                    <i class="fas fa-pen small"></i>
                                                </a>
                                                <a href="/WebDoAn/Category/delete/<?php echo $cat->id; ?>" 
                                                   class="btn-action btn-delete" 
                                                   title="Xóa"
                                                   onclick="return confirm('Xóa danh mục này có thể ảnh hưởng đến các sản phẩm liên quan. Bạn chắc chắn chứ?');">
                                                    <i class="fas fa-trash-alt small"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted h5">Hệ thống chưa có danh mục món ăn nào.</td></tr>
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

