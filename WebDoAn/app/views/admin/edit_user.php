<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --edit-primary: #4834d4;
        --edit-bg: #f8faff;
        --card-radius: 24px;
        --glass-bg: rgba(255, 255, 255, 0.9);
        --glass-border: rgba(255, 255, 255, 0.4);
    }

    body { 
        background-color: var(--edit-bg);
        font-family: 'Outfit', sans-serif;
    }

    .edit-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: 0 20px 60px rgba(0,0,0,0.05);
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        overflow: hidden;
        animation: slideUp 0.8s cubic-bezier(0.23, 1, 0.32, 1);
    }

    .edit-header {
        background: linear-gradient(135deg, #4834d4, #686de0);
        padding: 40px;
        color: white;
        text-align: center;
    }

    .edit-form-wrap {
        padding: 40px;
    }

    .form-label-premium {
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #a4b0be;
        margin-bottom: 10px;
        display: block;
    }

    .form-control-premium {
        border-radius: 16px;
        padding: 14px 20px;
        border: 2px solid #f1f2f6;
        font-weight: 600;
        color: #2d3436;
        transition: all 0.3s ease;
        background: #f8faff;
    }

    .form-control-premium:focus {
        border-color: var(--edit-primary);
        box-shadow: 0 0 0 4px rgba(72, 52, 212, 0.1);
        background: white;
    }

    .btn-premium-save {
        background: linear-gradient(135deg, #4834d4, #686de0);
        border: none;
        border-radius: 16px;
        padding: 16px 32px;
        font-weight: 700;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(72, 52, 212, 0.3);
    }

    .btn-premium-save:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(72, 52, 212, 0.4);
        color: white;
    }

    .btn-premium-cancel {
        border: 2px solid #f1f2f6;
        border-radius: 16px;
        padding: 16px 32px;
        font-weight: 700;
        color: #57606f;
        background: white;
        transition: all 0.3s ease;
    }

    .btn-premium-cancel:hover {
        background: #f1f2f6;
        color: #2d3436;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .avatar-preview {
        width: 100px;
        height: 100px;
        background: white;
        border-radius: 30px;
        margin: -50px auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: var(--edit-primary);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        position: relative;
        z-index: 10;
        border: 5px solid var(--edit-bg);
    }
</style>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="edit-card">
                <div class="edit-header" id="edit-header">
                    <h2 class="font-weight-bold mb-0" style="letter-spacing: -1px;">Thay đổi hồ sơ</h2>
                    <p class="opacity-75 small">Cập nhật thông tin chi tiết của người dùng</p>
                </div>
                <div class="avatar-preview" id="avatar-preview">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div class="edit-form-wrap">
                    <form action="/WebDoAn/Admin/update_user" method="POST">
                        <input type="hidden" name="id" value="<?php echo $user->id; ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label-premium">Tên đăng nhập</label>
                                <input type="text" class="form-control form-control-premium" value="<?php echo htmlspecialchars($user->username); ?>" readonly style="background: rgba(0,0,0,0.02);">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label-premium">Họ và tên</label>
                                <input type="text" class="form-control form-control-premium" name="full_name" value="<?php echo htmlspecialchars($user->full_name); ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-premium">Email liên hệ</label>
                            <input type="email" class="form-control form-control-premium" name="email" value="<?php echo htmlspecialchars($user->email); ?>" placeholder="example@gmail.com">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label-premium">Số điện thoại</label>
                                <input type="text" class="form-control form-control-premium" name="phone" value="<?php echo htmlspecialchars($user->phone); ?>" placeholder="09xx xxx xxx">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label-premium">Vai trò</label>
                                <select name="role" id="role_select" class="form-control form-control-premium" onchange="updateRoleUI()">
                                    <option value="customer" <?php echo $user->role == 'customer' ? 'selected' : ''; ?>>Khách hàng</option>
                                    <option value="shipper" <?php echo $user->role == 'shipper' ? 'selected' : ''; ?>>Shipper</option>
                                    <option value="staff" <?php echo $user->role == 'staff' ? 'selected' : ''; ?>>Nhân viên</option>
                                    <option value="admin" <?php echo $user->role == 'admin' ? 'selected' : ''; ?>>Quản trị viên (Admin)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-premium">Thiết lập mật khẩu mới</label>
                            <input type="password" class="form-control form-control-premium" name="password" placeholder="Chỉ nhập nếu muốn thay đổi">
                            <small class="text-muted mt-2 d-block px-1">Để trống nếu bạn muốn giữ mật khẩu hiện tại.</small>
                        </div>

                        <div class="mb-5 animate__animated animate__fadeIn" id="vehicle_type_group" style="<?php echo $user->role == 'shipper' ? '' : 'display: none;'; ?>">
                            <label class="form-label-premium">Phương tiện (Dành cho Shipper) *</label>
                            <select name="vehicle_type" id="vehicle_select" class="form-control form-control-premium">
                                <option value="">-- Chọn phương tiện --</option>
                                <option value="motorbike" <?php echo ($user->vehicle_type ?? '') == 'motorbike' ? 'selected' : ''; ?>>Xe máy</option>
                                <option value="car" <?php echo ($user->vehicle_type ?? '') == 'car' ? 'selected' : ''; ?>>Ô tô</option>
                            </select>
                        </div>

                        <div class="d-flex gap-3 justify-content-center pt-3">
                            <a href="/WebDoAn/Admin/users" class="btn btn-premium-cancel px-5">Quay lại</a>
                            <button type="submit" class="btn btn-premium-save px-5" id="btn-save">Lưu thay đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateRoleUI() {
        var role = document.getElementById('role_select').value;
        var header = document.getElementById('edit-header');
        var avatar = document.getElementById('avatar-preview');
        var btnSave = document.getElementById('btn-save');
        var vehicleGroup = document.getElementById('vehicle_type_group');
        var vehicleSelect = document.getElementById('vehicle_select');

        var colors = {
            'admin': { bg: 'linear-gradient(135deg, #ff4757, #ff6b81)', icon: '#ff4757' },
            'customer': { bg: 'linear-gradient(135deg, #747d8c, #a4b0be)', icon: '#747d8c' },
            'staff': { bg: 'linear-gradient(135deg, #1e90ff, #70a1ff)', icon: '#1e90ff' },
            'shipper': { bg: 'linear-gradient(135deg, #ffa502, #ffbe76)', icon: '#ffa502' }
        };

        var config = colors[role] || colors['customer'];
        
        header.style.background = config.bg;
        avatar.style.color = config.icon;
        btnSave.style.background = config.bg;

        if (role === 'shipper') {
            vehicleGroup.style.display = 'block';
            vehicleSelect.required = true;
        } else {
            vehicleGroup.style.display = 'none';
            vehicleSelect.required = false;
        }
    }

    // Initialize on load
    document.addEventListener('DOMContentLoaded', updateRoleUI);
</script>

<?php include 'app/views/shares/footer.php'; ?>

