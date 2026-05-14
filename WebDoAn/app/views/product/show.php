<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #0ea5e9, #6366f1);
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.8);
    }

    body {
        background-color: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    .detail-container {
        padding: 60px 0;
        animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) ease-out;
    }

    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(25px);
        border: 1px solid var(--glass-border);
        border-radius: 40px;
        overflow: hidden;
        box-shadow: 0 40px 100px -20px rgba(14, 165, 233, 0.15);
        display: flex;
        flex-direction: row;
        min-height: 600px;
        transition: all 0.4s ease;
    }

    .product-image-side {
        flex: 1;
        position: relative;
        overflow: hidden;
        background: #f8fafc;
    }

    .product-image-side img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .glass-card:hover .product-image-side img {
        transform: scale(1.1);
    }

    .product-info-side {
        flex: 1.2;
        padding: 80px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .category-label {
        display: inline-block;
        padding: 8px 24px;
        background: rgba(14, 165, 233, 0.1);
        color: #0ea5e9;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 30px;
    }

    .product-name {
        font-size: 4rem;
        font-weight: 800;
        color: #1e293b;
        line-height: 1;
        margin-bottom: 24px;
        letter-spacing: -3px;
    }

    .product-price {
        font-size: 2.5rem;
        font-weight: 800;
        color: #ef4444;
        margin-bottom: 32px;
        letter-spacing: -1px;
    }

    .product-description {
        font-size: 1.15rem;
        color: #64748b;
        line-height: 2;
        margin-bottom: 48px;
        font-weight: 400;
    }

    .status-indicator {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 48px;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .dot-available { background: #10b981; box-shadow: 0 0 15px rgba(16, 185, 129, 0.5); }
    .dot-out { background: #ef4444; box-shadow: 0 0 15px rgba(239, 68, 68, 0.5); }

    .action-buttons {
        display: flex;
        gap: 20px;
    }

    .btn-premium {
        padding: 18px 48px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 1.05rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .btn-add-cart {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 15px 30px -5px rgba(14, 165, 233, 0.4);
    }

    .btn-add-cart:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 40px -10px rgba(14, 165, 233, 0.5);
        color: white;
        text-decoration: none;
    }

    .btn-back {
        background: #f1f5f9;
        color: #64748b;
        border: 2px solid #f1f5f9;
    }

    .btn-back:hover {
        background: #e2e8f0;
        text-decoration: none;
        color: #1e293b;
        transform: translateX(-5px);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 992px) {
        .glass-card { flex-direction: column; border-radius: 30px; }
        .product-image-side { height: 450px; }
        .product-info-side { padding: 48px 32px; }
        .product-name { font-size: 2.8rem; letter-spacing: -2px; }
    }
</style>

<div class="container detail-container">
    <div class="glass-card">
        <div class="product-image-side">
            <?php if ($product->image): ?>
                <img src="/WebDoAn/<?php echo $product->image; ?>" alt="<?php echo htmlspecialchars($product->name); ?>">
            <?php else: ?>
                <div class="h-100 d-flex align-items-center justify-content-center text-muted">
                    <i class="fas fa-image fa-5x opacity-25"></i>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="product-info-side">
            <span class="category-label"><?php echo htmlspecialchars($product->category_name ?? 'Tuyển chọn'); ?></span>
            <h1 class="product-name"><?php echo htmlspecialchars($product->name); ?></h1>
            <div class="product-price"><?php echo number_format($product->price, 0, ',', '.'); ?>đ</div>
            
            <p class="product-description">
                <?php echo nl2br(htmlspecialchars($product->description)); ?>
            </p>

            <div class="status-indicator">
                <?php if (($product->status ?? 'available') == 'available'): ?>
                    <div class="dot dot-available"></div>
                    <span class="text-success">Hiện đang phục vụ</span>
                <?php else: ?>
                    <div class="dot dot-out"></div>
                    <span class="text-muted">Đã hết món này</span>
                <?php endif; ?>
            </div>

            <div class="action-buttons">
                <?php if (($product->status ?? 'available') == 'available' && isset($_SESSION['user'])): ?>
                    <a href="/WebDoAn/Order/addToCart/<?php echo $product->id; ?>" class="btn-premium btn-add-cart">
                        <i class="fas fa-shopping-basket"></i> Thêm vào giỏ hàng
                    </a>
                <?php endif; ?>
                <a href="/WebDoAn/Product/" class="btn-premium btn-back">
                    <i class="fas fa-arrow-left"></i> Quay lại thực đơn
                </a>
            </div>
            
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                <div class="mt-5 pt-4 border-top">
                    <p class="small text-muted mb-3"><i class="fas fa-user-shield mr-1"></i> Quản trị viên:</p>
                    <div class="d-flex gap-2">
                        <a href="/WebDoAn/Product/edit/<?php echo $product->id; ?>" class="btn btn-sm btn-link text-primary font-weight-bold">
                            <i class="fas fa-edit mr-1"></i> Chỉnh sửa món ăn
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

