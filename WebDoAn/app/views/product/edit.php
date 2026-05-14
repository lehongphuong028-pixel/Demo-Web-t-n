<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --edit-gradient: linear-gradient(135deg, #0ea5e9, #6366f1);
        --secondary-bg: #f8fafc;
        --input-focus: #0ea5e9;
        --card-border-radius: 24px;
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
    }

    body {
        background-color: var(--secondary-bg);
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    .premium-card {
        border: none;
        border-radius: var(--card-border-radius);
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(240, 147, 43, 0.08);
        animation: fadeInUp 0.8s cubic-bezier(0.23, 1, 0.32, 1) backwards;
        background: white;
    }

    .premium-header {
        background: var(--edit-gradient);
        padding: 40px 30px;
        position: relative;
        overflow: hidden;
    }

    .premium-header::after {
        content: "";
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        animation: shimmer 12s linear infinite;
    }

    @keyframes shimmer {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .premium-header h3 {
        font-weight: 800;
        letter-spacing: -2px;
        position: relative;
        z-index: 1;
        font-size: 2rem;
        color: white;
    }

    .form-label {
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 10px;
        font-size: 0.95rem;
        display: block;
        transition: color 0.3s ease;
    }

    .form-control-premium {
        border-radius: 12px;
        padding: 12px 20px;
        border: 2px solid #edeff2;
        background: #fdfdfd;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        font-size: 1rem;
    }

    .form-control-premium:focus {
        border-color: var(--input-focus);
        box-shadow: 0 5px 15px rgba(240, 147, 43, 0.1);
        background: white;
        transform: translateY(-2px);
    }

    .premium-btn {
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 700;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
    }

    .btn-save-premium {
        background: var(--edit-gradient);
        color: white;
        box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3);
    }

    .btn-save-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 25px -5px rgba(14, 165, 233, 0.4);
        color: white;
    }

    .btn-back-premium {
        background: #f1f2f6;
        color: #57606f;
    }

    .btn-back-premium:hover {
        background: #e1e2e6;
        transform: translateX(-5px);
    }

    .form-group-animated {
        animation: fadeInUp 0.6s cubic-bezier(0.23, 1, 0.32, 1) backwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .img-upload-section {
        background: #fdfdfd;
        border: 2px dashed #edeff2;
        border-radius: 20px;
        padding: 30px;
        transition: all 0.3s ease;
    }

    .img-upload-section:hover {
        border-color: var(--input-focus);
    }

    .current-img-preview {
        max-height: 150px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }

    .upload-placeholder {
        cursor: pointer;
        padding: 20px;
        border-radius: 12px;
        background: rgba(240, 147, 43, 0.05);
        border: 1px solid rgba(240, 147, 43, 0.1);
        transition: all 0.3s ease;
    }

    .upload-placeholder:hover {
        background: rgba(240, 147, 43, 0.1);
    }

    #new-image-preview {
        max-width: 150px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: none;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-7 col-md-10 mb-5">
        <div class="premium-card">
            <div class="premium-header">
                <h3 class="mb-0"><i class="fas fa-edit mr-2"></i>Chỉnh sửa sản phẩm</h3>
                <p class="text-dark opacity-75 mb-0 mt-1">Cập nhật thông tin chi tiết cho <strong><?php echo htmlspecialchars($product->name); ?></strong></p>
            </div>
            <div class="card-body p-4 p-md-5">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger shadow-sm border-0 rounded-lg py-3 mb-4">
                        <strong class="d-block mb-1"><i class="fas fa-exclamation-triangle mr-2"></i>Cần kiểm tra lại:</strong>
                        <ul class="mb-0 pl-4">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/WebDoAn/Product/update" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $product->id; ?>">
                    <input type="hidden" name="existing_image" value="<?php echo $product->image; ?>">

                    <div class="form-group form-group-animated" style="animation-delay: 0.1s;">
                        <label for="name" class="form-label">Tên món ăn</label>
                        <input type="text" id="name" name="name" class="form-control-premium w-100" value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" required <?php echo $_SESSION['user']['role'] === 'staff' ? 'readonly' : ''; ?>>
                    </div>

                    <div class="form-group form-group-animated" style="animation-delay: 0.2s;">
                        <label for="description" class="form-label">Mô tả đặc sắc</label>
                        <textarea id="description" name="description" class="form-control-premium w-100" rows="4" required <?php echo $_SESSION['user']['role'] === 'staff' ? 'readonly' : ''; ?>><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 form-group-animated" style="animation-delay: 0.3s;">
                            <label for="price" class="form-label">Giá niêm yết (VNĐ)</label>
                            <input type="number" id="price" name="price" class="form-control-premium w-100" step="1" value="<?php echo htmlspecialchars($product->price, ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <div class="form-group col-md-6 form-group-animated" style="animation-delay: 0.4s;">
                            <label for="category_id" class="form-label">Loại sản phẩm</label>
                            <select id="category_id" name="category_id" class="form-control-premium w-100" required <?php echo $_SESSION['user']['role'] === 'staff' ? 'disabled' : ''; ?>>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category->id; ?>" <?php echo $category->id == $product->category_id ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($_SESSION['user']['role'] === 'staff'): ?>
                                <input type="hidden" name="category_id" value="<?php echo $product->category_id; ?>">
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group form-group-animated" style="animation-delay: 0.5s;">
                        <label for="status" class="form-label">Trạng thái hiện tại</label>
                        <select id="status" name="status" class="form-control-premium w-100">
                            <option value="available" <?php echo ($product->status ?? 'available') == 'available' ? 'selected' : ''; ?>>Đang phục vụ (Còn hàng)</option>
                            <option value="out_of_stock" <?php echo ($product->status ?? 'available') == 'out_of_stock' ? 'selected' : ''; ?>>Tạm ngừng (Hết hàng)</option>
                        </select>
                    </div>

                    <?php if ($_SESSION['user']['role'] !== 'staff'): ?>
                    <div class="form-group form-group-animated" style="animation-delay: 0.6s;">
                        <label class="form-label">Hình ảnh minh họa</label>
                        <div class="img-upload-section text-center">
                            <div class="row align-items-center">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <p class="small text-muted mb-2">Ảnh đang sử dụng:</p>
                                    <?php if ($product->image): ?>
                                        <img src="/WebDoAn/<?php echo $product->image; ?>" class="current-img-preview" alt="Current Image">
                                    <?php else: ?>
                                        <div class="current-img-preview d-flex align-items-center justify-content-center bg-light mx-auto" style="width:120px; height: 120px;">
                                            <i class="fas fa-image fa-2x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <p class="small text-muted mb-2">Thay đổi ảnh mới:</p>
                                    <img id="new-image-preview" src="#" alt="New Preview">
                                    <div class="upload-placeholder" onclick="document.getElementById('image').click();">
                                        <i class="fas fa-camera mb-1 d-block text-warning"></i>
                                        <span class="small font-weight-bold">Chọn ảnh khác</span>
                                    </div>
                                    <input type="file" id="image" name="image" style="display:none" accept="image/*" onchange="previewImage(this);">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <hr class="mt-5 mb-5 opacity-50">

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center form-group-animated" style="animation-delay: 0.7s;">
                        <a href="/WebDoAn/Product" class="premium-btn btn-back-premium mb-3 mb-md-0 d-block text-center text-decoration-none">
                            <i class="fas fa-times-circle mr-2"></i>Hủy bỏ
                        </a>
                        <button type="submit" class="premium-btn btn-save-premium d-block w-100 w-md-auto">
                            <i class="fas fa-check-circle mr-2"></i>Lưu các thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('new-image-preview');
    const placeholder = document.querySelector('.upload-placeholder');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'inline-block';
            placeholder.querySelector('span').innerHTML = "Đã chọn: " + input.files[0].name.substring(0, 15) + "...";
            placeholder.classList.add('border-warning');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
