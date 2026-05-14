<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --dash-primary: #f39c12;
        --dash-bg: #f8faff;
        --card-radius: 24px;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.4);
    }

    body { 
        background: radial-gradient(circle at top right, #f8faff, #fef5e7);
        font-family: 'Outfit', sans-serif;
        min-height: 100vh;
    }

    .form-container {
        animation: fadeInUp 0.8s cubic-bezier(0.23, 1, 0.32, 1) backwards;
        max-width: 650px;
        margin: 50px auto;
    }

    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: var(--card-radius);
        box-shadow: 0 20px 60px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .card-header-premium {
        background: linear-gradient(135deg, #f39c12, #f1c40f);
        padding: 35px;
        text-align: center;
        border: none;
    }

    .card-header-premium h2 {
        color: white;
        font-weight: 800;
        letter-spacing: -1.5px;
        margin: 0;
        font-size: 2.2rem;
    }

    .card-body-premium {
        padding: 40px;
    }

    .form-group-premium {
        margin-bottom: 30px;
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.5s ease forwards;
    }

    .form-group-premium:nth-child(1) { animation-delay: 0.2s; }
    .form-group-premium:nth-child(2) { animation-delay: 0.3s; }
    .form-group-premium:nth-child(3) { animation-delay: 0.4s; }

    .label-premium {
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 12px;
        display: block;
        font-size: 0.95rem;
        letter-spacing: 0.5px;
    }

    .input-premium {
        border-radius: 16px;
        border: 2px solid #f1f2f6;
        padding: 16px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        background: white;
        font-size: 1rem;
    }

    .input-premium:focus {
        border-color: #f39c12;
        box-shadow: 0 0 0 5px rgba(243, 156, 18, 0.1);
        transform: translateY(-2px);
    }

    .btn-update-premium {
        background: linear-gradient(135deg, #f39c12, #f1c40f);
        border: none;
        padding: 18px 40px;
        border-radius: 50px;
        color: white;
        font-weight: 800;
        font-size: 1rem;
        letter-spacing: 1px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 25px rgba(243, 156, 18, 0.2);
    }

    .btn-update-premium:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 15px 35px rgba(243, 156, 18, 0.3);
        color: white;
    }

    .btn-back-premium {
        color: #a4b0be;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-back-premium:hover {
        color: #57606f;
        transform: translateX(-5px);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="form-container">
    <div class="glass-card">
        <div class="card-header-premium">
            <h2><i class="fas fa-edit mr-3"></i>Chỉnh sửa danh mục</h2>
        </div>
        <div class="card-body-premium">
            <form method="POST" action="/WebDoAn/Category/update">
                <input type="hidden" name="id" value="<?php echo $category->id; ?>">
                
                <div class="form-group-premium">
                    <label for="name" class="label-premium">Tên danh mục:</label>
                    <input type="text" id="name" name="name" class="form-control input-premium" value="<?php echo htmlspecialchars($category->name); ?>" required>
                </div>
                
                <div class="form-group-premium">
                    <label for="description" class="label-premium">Mô tả:</label>
                    <textarea id="description" name="description" class="form-control input-premium" rows="4"><?php echo htmlspecialchars($category->description); ?></textarea>
                </div>
                
                <div class="form-group-premium pt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="/WebDoAn/Category" class="btn-back-premium">
                            <i class="fas fa-arrow-left"></i> Quay lại danh sách
                        </a>
                        <button type="submit" class="btn btn-update-premium">
                            Cập nhật <i class="fas fa-sync-alt ml-2"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

