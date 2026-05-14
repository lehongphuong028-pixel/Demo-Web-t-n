<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --dash-primary: #0ea5e9;
        --dash-secondary: #6366f1;
        --dash-bg: #f8fafc;
        --card-radius: 30px;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --shadow-premium: 0 20px 40px -15px rgba(0, 0, 0, 0.05);
        --primary-gradient: linear-gradient(135deg, #0ea5e9, #6366f1);
    }

    body {
        background-color: var(--dash-bg);
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    /* Header & Title */
    .page-title {
        font-weight: 800;
        letter-spacing: -2px;
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 0;
        animation: titleEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .animate-title p {
        animation: titleEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.1s backwards;
    }

    @keyframes titleEntrance {
        from { opacity: 0; transform: translateY(15px); filter: blur(10px); }
        to { opacity: 1; transform: translateY(0); filter: blur(0); }
    }

    /* Search Section Premium Glass */
    .search-section {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        padding: 40px;
        border-radius: var(--card-radius);
        box-shadow: var(--shadow-premium);
        border: 1px solid rgba(255, 255, 255, 0.5);
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
    }

    .search-input-group {
        background: #f1f5f9;
        border-radius: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid transparent;
        display: flex;
        align-items: center;
        padding: 6px 22px;
    }

    .search-input-group:focus-within {
        background: #fff;
        border-color: var(--dash-primary);
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
        transform: translateY(-2px);
    }

    .btn-search-pill {
        background: var(--primary-gradient);
        color: white;
        border-radius: 20px;
        font-weight: 800;
        letter-spacing: 0.5px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        box-shadow: 0 10px 20px -5px rgba(14, 165, 233, 0.4);
    }

    .btn-search-pill:hover {
        transform: scale(1.03) translateY(-2px);
        box-shadow: 0 15px 30px -8px rgba(14, 165, 233, 0.5);
        color: #fff;
    }

    /* Product Cards Premium v3 */
    .product-card {
        border: none;
        border-radius: var(--card-radius);
        overflow: hidden;
        background: white;
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        border: 1px solid #f1f5f9;
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
    }

    .product-card:hover {
        transform: translateY(-15px) scale(1.01);
        box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.1);
        border-color: var(--dash-primary);
    }

    .img-container {
        height: 280px;
        overflow: hidden;
        position: relative;
    }

    .card-img-top {
        transition: transform 1.5s cubic-bezier(0.16, 1, 0.3, 1);
        object-fit: cover;
        width: 100%;
        height: 100%;
    }

    .product-card:hover .card-img-top {
        transform: scale(1.1) rotate(1deg);
    }

    .category-badge {
        position: absolute;
        top: 25px;
        right: 25px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        color: var(--dash-primary);
        font-weight: 800;
        font-size: 0.65rem;
        padding: 8px 18px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        z-index: 1;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .price-tag {
        font-size: 1.7rem;
        font-weight: 800;
        color: #ef4444;
        letter-spacing: -1px;
    }

    /* Buttons Animation */
    .btn-premium {
        border-radius: 18px;
        font-weight: 800;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    .btn-cart {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 10px 20px -5px rgba(14, 165, 233, 0.3);
    }

    .btn-cart:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 20px 35px -10px rgba(14, 165, 233, 0.5);
        color: #fff;
    }

    .btn-cart i {
        transition: transform 0.4s;
    }

    .btn-cart:hover i {
        transform: translateX(4px) scale(1.2);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px) scale(0.98); filter: blur(10px); }
        to { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }

    .status-badge {
        font-size: 0.7rem;
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* Animation cho Sẵn sàng */
    .bg-ready { 
        background: #dcfce7; 
        color: #10b981; 
        border: 1px solid #bcf1cc;
        animation: pulseReady 2s infinite ease-in-out;
    }

    @keyframes pulseReady {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
        70% { transform: scale(1.02); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .bg-out { background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; }

    /* Animation cho nút Sửa/Xóa */
    .btn-action-premium {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 2px solid #f1f5f9;
        background: white;
    }

    .btn-edit-action { color: #0ea5e9; }
    .btn-edit-action:hover {
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        color: white;
        border-color: transparent;
        transform: translateY(-3px) rotate(15deg);
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.3);
    }

    .btn-delete-action { color: #ef4444; }
    .btn-delete-action:hover {
        background: #ef4444;
        color: white;
        border-color: transparent;
        transform: translateY(-3px) scale(1.15);
        box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
        animation: shakeMini 0.5s ease-in-out infinite;
    }

    @keyframes shakeMini {
        0%, 100% { transform: translateY(-3px) rotate(0deg); }
        25% { transform: translateY(-3px) rotate(-5deg); }
        75% { transform: translateY(-3px) rotate(5deg); }
    }

    .btn-add-food {
        background: white;
        color: var(--dash-primary);
        border-radius: 50px;
        padding: 12px 28px;
        font-weight: 800;
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .btn-add-food:hover {
        background: var(--dash-primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-5 mt-4">
    <div class="animate-title">
        <h1 class="page-title">Thực Đơn Đặc Sắc</h1>
        <p class="text-muted small mb-0 font-weight-bold" style="opacity: 0.7;">Khám phá tinh hoa ẩm thực mỗi ngày cùng WebDoAn</p>
    </div>
    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
        <a href="/WebDoAn/Product/add" class="btn btn-add-food shadow-sm animate-up">
            <i class="fas fa-magic mr-2"></i> THÊM MÓN MỚI
        </a>
    <?php endif; ?>
</div>

<div class="search-section mb-5">
    <form method="GET" action="/WebDoAn/Product/">
        <div class="row align-items-center">
            <div class="col-md-5">
                <div class="search-input-group px-3">
                    <i class="fas fa-search text-muted mr-3"></i>
                    <input type="text" name="search" class="form-control bg-transparent border-0" placeholder="Tìm món ăn yêu thích..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" style="font-weight: 600;">
                </div>
            </div>
            <div class="col-md-5">
                <div class="search-input-group px-3">
                    <i class="fas fa-th-large text-muted mr-3"></i>
                    <select name="category_id" class="form-control bg-transparent border-0" style="font-weight: 600; cursor: pointer;">
                        <option value="">Khám phá theo danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat->id; ?>" <?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $cat->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat->name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-search-pill w-100 py-3">
                    Bắt đầu tìm
                </button>
            </div>
        </div>
    </form>
</div>

<div class="row">
    <?php if (empty($products)): ?>
        <div class="col-12 text-center py-5">
            <img src="https://cdni.iconscout.com/illustration/premium/thumb/not-found-4064375-3363936.png" style="width: 200px;" alt="Not Found">
            <p class="text-muted mt-4 font-weight-bold">Rất tiếc, chúng tôi chưa tìm thấy món ăn này...</p>
        </div>
    <?php endif; ?>
    <?php $delay = 0; ?>
    <?php foreach ($products as $product): ?>
        <div class="col-lg-4 col-md-6 mb-5" style="animation-delay: <?php echo $delay; ?>s;">
            <div class="card h-100 product-card">
                <a href="/WebDoAn/Product/show/<?php echo $product->id; ?>" class="text-decoration-none">
                    <div class="img-container">
                        <span class="category-badge"><?php echo htmlspecialchars($product->category_name ?? 'Món khác'); ?></span>
                        <?php if ($product->image): ?>
                            <img src="/WebDoAn/<?php echo $product->image; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product->name); ?>">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-utensils fa-3x text-white-50"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="font-weight-bold mb-3">
                        <a href="/WebDoAn/Product/show/<?php echo $product->id; ?>" class="text-dark text-decoration-none" style="letter-spacing: -0.5px; line-height: 1.4;">
                            <?php echo htmlspecialchars($product->name); ?>
                        </a>
                    </h5>

                    <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6; opacity: 0.8;"><?php echo htmlspecialchars($product->description); ?></p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="price-tag"><?php echo number_format($product->price, 0, ',', '.'); ?>đ</span>
                        <?php if (($product->status ?? 'available') == 'available'): ?>
                            <span class="status-badge bg-ready"><i class="fas fa-check-circle mr-1"></i>Sẵn sàng</span>
                        <?php else: ?>
                            <span class="status-badge bg-out"><i class="fas fa-clock mr-1"></i>Hết món</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 px-4 pb-4">
                    <div class="d-flex align-items-center">
                        <?php if (isset($_SESSION['user']) && in_array($_SESSION['user']['role'], ['admin', 'staff'])): ?>
                            <div class="d-flex mr-2">
                                <a href="/WebDoAn/Product/edit/<?php echo $product->id; ?>" class="btn-action-premium btn-edit-action mr-2" title="Chỉnh sửa">
                                    <i class="fas fa-pen small"></i>
                                </a>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="/WebDoAn/Product/delete/<?php echo $product->id; ?>" class="btn-action-premium btn-delete-action" onclick="return confirm('Xóa món này?');" title="Xóa">
                                        <i class="fas fa-trash small"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (($product->status ?? 'available') == 'available' && isset($_SESSION['user'])): ?>
                            <a href="/WebDoAn/Order/addToCart/<?php echo $product->id; ?>" class="btn btn-cart btn-premium flex-grow-1 py-3">
                                <i class="fas fa-plus-circle mr-2"></i>Thêm vào giỏ
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php $delay += 0.08; ?>
    <?php endforeach; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>
