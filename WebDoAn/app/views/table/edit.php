<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --dash-primary: #f0932b;
        --dash-bg: #f8faff;
        --card-radius: 20px;
    }

    body { background-color: var(--dash-bg); }

    .premium-form-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        background: white;
        overflow: hidden;
        animation: fadeInUp 0.8s cubic-bezier(0.23, 1, 0.32, 1) backwards;
    }

    .form-header {
        background: linear-gradient(135deg, #f0932b, #ffbe76);
        padding: 30px;
        color: white;
        text-align: center;
    }

    .form-body {
        padding: 40px;
    }

    .form-group label {
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 10px;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control-premium {
        border-radius: 12px;
        padding: 12px 20px;
        border: 2px solid #f1f2f6;
        font-weight: 500;
        transition: all 0.3s ease;
        height: auto;
    }

    select.form-control-premium {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23f0932b' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1.2em;
        line-height: 1.5;
        padding-right: 40px;
    }

    .form-control-premium:focus {
        border-color: var(--dash-primary);
        box-shadow: 0 0 0 4px rgba(240, 147, 43, 0.1);
        transform: translateY(-2px);
    }

    .btn-submit {
        background: linear-gradient(135deg, #f0932b, #ffbe76);
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 700;
        color: white;
        box-shadow: 0 8px 20px rgba(240, 147, 43, 0.3);
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 12px 25px rgba(240, 147, 43, 0.4);
        color: white;
    }

    .btn-cancel {
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 700;
        color: #a4b0be;
        background: #f1f2f6;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #dfe4ea;
        color: #2d3436;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-delay-1 { animation-delay: 0.1s; }
    .animate-delay-2 { animation-delay: 0.2s; }
    .animate-delay-3 { animation-delay: 0.3s; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="premium-form-card">
                <div class="form-header">
                    <i class="fas fa-edit fa-3x mb-3"></i>
                    <h2 class="font-weight-bold mb-1">Cập Nhật Bàn</h2>
                    <p class="mb-0 text-white-50">Chỉnh sửa thông tin thiết lập bàn ăn</p>
                </div>
                
                <div class="form-body">
                    <form action="/WebDoAn/Table/edit/<?php echo $table->id; ?>" method="POST">
                        <div class="form-group mb-4 animate-up animate-delay-1">
                            <label>Tên / Số hiệu bàn *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-0 rounded-left px-3"><i class="fas fa-hashtag text-muted"></i></span>
                                </div>
                                <input type="text" class="form-control form-control-premium" name="name" value="<?php echo htmlspecialchars($table->name); ?>" required>
                            </div>
                        </div>

                        <div class="form-group mb-4 animate-up animate-delay-2">
                            <label>Sức chứa tối đa (người) *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-0 rounded-left px-3"><i class="fas fa-users text-muted"></i></span>
                                </div>
                                <input type="number" class="form-control form-control-premium" name="capacity" value="<?php echo $table->capacity; ?>" required min="1">
                            </div>
                        </div>

                        <div class="form-group mb-5 animate-up animate-delay-3">
                            <label>Trạng thái phục vụ</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-0 rounded-left px-3"><i class="fas fa-info-circle text-muted"></i></span>
                                </div>
                                <select name="status" class="form-control form-control-premium">
                                    <option value="empty" <?php echo $table->status == 'empty' ? 'selected' : ''; ?>>Sẵn sàng đón khách</option>
                                    <option value="occupied" <?php echo $table->status == 'occupied' ? 'selected' : ''; ?>>Đang có khách ngồi</option>
                                    <option value="reserved" <?php echo $table->status == 'reserved' ? 'selected' : ''; ?>>Khách đã đặt trước</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="/WebDoAn/Table/" class="btn btn-cancel">
                                <i class="fas fa-arrow-left mr-2"></i> Quay lại
                            </a>
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-save mr-2"></i> Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

