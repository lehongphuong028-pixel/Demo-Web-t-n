<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4834d4, #686de0);
        --secondary-bg: #f8f9ff;
        --input-focus: #4834d4;
        --card-border-radius: 24px;
    }

    body {
        background-color: var(--secondary-bg);
    }

    .premium-card {
        border: none;
        border-radius: var(--card-border-radius);
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(72, 52, 212, 0.08);
        animation: fadeInUp 0.8s cubic-bezier(0.23, 1, 0.32, 1) backwards;
        background: white;
    }

    .premium-header {
        background: var(--primary-gradient);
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
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: shimmer 10s linear infinite;
    }

    @keyframes shimmer {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .premium-header h3 {
        font-weight: 850;
        letter-spacing: -1px;
        position: relative;
        z-index: 1;
        font-size: 2rem;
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
        box-shadow: 0 5px 15px rgba(72, 52, 212, 0.1);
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

    .btn-submit-premium {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 10px 20px rgba(72, 52, 212, 0.2);
    }

    .btn-submit-premium:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 30px rgba(72, 52, 212, 0.3);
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

    .img-upload-wrapper {
        border: 2px dashed #edeff2;
        border-radius: 15px;
        padding: 40px;
        text-align: center;
        transition: all 0.3s ease;
        background: #fafbff;
        cursor: pointer;
    }

    .img-upload-wrapper:hover {
        border-color: var(--input-focus);
        background: #f0f3ff;
    }

    .img-upload-icon {
        font-size: 3rem;
        color: #a4b0be;
        margin-bottom: 15px;
        display: block;
    }

    #image-preview {
        max-width: 200px;
        border-radius: 12px;
        margin-top: 20px;
        display: none;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-7 col-md-10 mb-5">
        <div class="premium-card">
            <div class="premium-header text-white">
                <h3 class="mb-0"><i class="fas fa-plus-circle mr-2"></i>Thêm sản phẩm mới</h3>
                <p class="opacity-75 mb-0 mt-1">Điền thông tin chi tiết để thêm món vào thực đơn</p>
            </div>
            <div class="card-body p-4 p-md-5">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger shadow-sm border-0 rounded-lg py-3 mb-4">
                        <strong class="d-block mb-1"><i class="fas fa-exclamation-triangle mr-2"></i>Đã có lỗi xảy ra:</strong>
                        <ul class="mb-0 pl-4">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/WebDoAn/Product/save" enctype="multipart/form-data">
                    
                    <div class="form-group form-group-animated" style="animation-delay: 0.1s;">
                        <label for="name" class="form-label">Tên sản phẩm</label>
                        <input type="text" id="name" name="name" class="form-control-premium w-100" placeholder="VD: Bún đậu mắm tôm..." required>
                    </div>
                    
                    <div class="form-group form-group-animated" style="animation-delay: 0.2s;">
                        <label for="description" class="form-label">Mô tả chi tiết</label>
                        <textarea id="description" name="description" class="form-control-premium w-100" rows="4" placeholder="Nhập câu chuyện về món ăn của bạn..." required></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6 form-group-animated" style="animation-delay: 0.3s;">
                            <label for="price" class="form-label">Giá bán (VNĐ)</label>
                            <div class="input-group">
                                <input type="number" id="price" name="price" class="form-control-premium w-100" step="1" placeholder="Ví dụ: 50000" required>
                            </div>
                        </div>
                        
                        <div class="form-group col-md-6 form-group-animated" style="animation-delay: 0.4s;">
                            <label for="category_id" class="form-label">Danh mục món</label>
                            <select id="category_id" name="category_id" class="form-control-premium w-100" required>
                                <option value="" disabled selected>-- Chọn danh mục --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category->id; ?>">
                                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group form-group-animated" style="animation-delay: 0.5s;">
                        <label for="status" class="form-label">Trạng thái bán</label>
                        <select id="status" name="status" class="form-control-premium w-100">
                            <option value="available">Sẵn sàng phục vụ (Còn hàng)</option>
                            <option value="out_of_stock">Tạm ngừng phục vụ (Hết hàng)</option>
                        </select>
                    </div>
                    
                    <div class="form-group form-group-animated" style="animation-delay: 0.6s;">
                        <label for="image" class="form-label">Hình ảnh sản phẩm</label>
                        <div class="img-upload-wrapper" onclick="document.getElementById('image').click();">
                            <i class="fas fa-cloud-upload-alt img-upload-icon"></i>
                            <p class="mb-0 text-muted">Bấm để tải ảnh hoặc kéo thả vào đây</p>
                            <p class="small text-muted mt-1">(JPG, PNG max 2MB)</p>
                            <input type="file" id="image" name="image" style="display:none" accept="image/*" onchange="previewImage(this);">
                            <img id="image-preview" src="#" alt="Preview">
                        </div>
                    </div>
                    
                    <hr class="mt-5 mb-5 opacity-50">
                    
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center form-group-animated" style="animation-delay: 0.7s;">
                        <a href="/WebDoAn/Product" class="premium-btn btn-back-premium mb-3 mb-md-0 d-block text-center text-decoration-none">
                            <i class="fas fa-arrow-left mr-2"></i>Hủy và Quay lại
                        </a>
                        <button type="submit" class="premium-btn btn-submit-premium d-block w-100 w-md-auto">
                            <i class="fas fa-save mr-2"></i>Thêm vào thực đơn
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const icon = document.querySelector('.img-upload-icon');
    const text = document.querySelector('.img-upload-wrapper p');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'inline-block';
            icon.style.display = 'none';
            text.innerHTML = "Đã chọn: " + input.files[0].name;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'app/views/shares/footer.php'; ?>
