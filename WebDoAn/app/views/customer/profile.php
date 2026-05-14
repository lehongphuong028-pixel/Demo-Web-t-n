<?php include 'app/views/shares/header.php'; ?>

<style>
    body {
        background-color: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }
    
    .profile-container {
        max-width: 800px;
        margin: 2rem auto;
        animation: fadeInUp 0.6s ease-out;
    }
    
    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    
    .profile-header {
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        padding: 3rem 2rem;
        text-align: center;
        position: relative;
    }

    .avatar-wrapper {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        background: #fff;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .avatar-wrapper:hover {
        transform: scale(1.05);
    }
    
    .avatar-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .avatar-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0,0,0,0.6);
        color: white;
        padding: 8px 0;
        font-size: 0.85rem;
        text-align: center;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .avatar-wrapper:hover .avatar-overlay {
        opacity: 1;
    }
    
    .form-control-premium {
        border-radius: 12px;
        padding: 12px 18px;
        border: 2px solid #f1f5f9;
        background: #f8fafc;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 500;
        color: #1e293b;
    }
    
    .form-control-premium:focus {
        background: #fff;
        border-color: #0ea5e9;
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
        outline: none;
    }
    
    .btn-premium {
        background: linear-gradient(135deg, #0ea5e9, #0284c7);
        color: white;
        border: none;
        border-radius: 16px;
        padding: 14px 40px;
        font-weight: 800;
        letter-spacing: 0.5px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3);
    }
    
    .btn-premium:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 20px 25px -5px rgba(14, 165, 233, 0.4);
        color: white;
    }
    
    .section-title {
        color: #1e293b;
        font-weight: 800;
        margin-bottom: 2rem;
        position: relative;
        display: inline-block;
        letter-spacing: -1px;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 6px;
        background: rgba(14, 165, 233, 0.2);
        bottom: 2px;
        left: 0;
        z-index: -1;
        border-radius: 3px;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="profile-container">
    <?php if (!empty($success)): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm text-center" style="border-radius: 10px;">
            <i class="fas fa-check-circle mr-2"></i> <?php echo $success; ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm text-center" style="border-radius: 10px;">
            <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error; ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>

    <div class="glass-card">
        <form action="/WebDoAn/Customer/update_profile" method="POST" enctype="multipart/form-data">
            
            <!-- Header & Avatar Section -->
            <div class="profile-header">
                <div class="avatar-wrapper" onclick="document.getElementById('avatar_input').click()">
                    <?php 
                        $avatar_url = !empty($user->avatar) ? "/WebDoAn/public/uploads/avatars/" . $user->avatar : "/WebDoAn/public/images/default-avatar.png"; 
                    ?>
                    <img src="<?php echo $avatar_url; ?>" id="avatar_preview" class="avatar-image" alt="User Avatar" onerror="this.src='https://via.placeholder.com/150?text=Avatar'">
                    <div class="avatar-overlay">
                        <i class="fas fa-camera mb-1"></i><br>Thay đổi
                    </div>
                </div>
                <!-- Hidden file input -->
                <input type="file" id="avatar_input" name="avatar" style="display: none;" accept="image/*" onchange="previewImage(event)">
                
                <h3 class="mt-3 mb-1 font-weight-bold"><?php echo htmlspecialchars($user->full_name); ?></h3>
                <p class="mb-0 text-light opacity-75"><i class="fas fa-user-circle mr-1"></i> <?php echo ucfirst($user->role); ?></p>
            </div>

            <!-- Profile Info Section -->
            <div class="p-4 p-md-5">
                <h4 class="section-title">Thông tin cá nhân</h4>
                
                <div class="row mt-4">
                    <div class="col-md-6 mb-4">
                        <label class="font-weight-bold text-muted small">HỌ VÀ TÊN</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-user text-primary"></i></span>
                            </div>
                            <input type="text" class="form-control form-control-premium border-left-0" name="full_name" value="<?php echo htmlspecialchars($user->full_name); ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label class="font-weight-bold text-muted small">SỐ ĐIỆN THOẠI</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-phone text-success"></i></span>
                            </div>
                            <input type="text" class="form-control form-control-premium border-left-0" name="phone" value="<?php echo htmlspecialchars($user->phone); ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-12 mb-4">
                        <label class="font-weight-bold text-muted small">EMAIL</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-envelope text-info"></i></span>
                            </div>
                            <input type="email" class="form-control form-control-premium border-left-0" name="email" value="<?php echo htmlspecialchars($user->email); ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-12 mb-4">
                        <div class="p-3 bg-light rounded shadow-sm border border-white">
                            <label class="font-weight-bold text-muted small text-warning"><i class="fas fa-lock mr-1"></i>ĐỔI MẬT KHẨU (Bỏ trống nếu không đổi)</label>
                            <input type="password" class="form-control form-control-premium mt-1" name="password" placeholder="Nhập mật khẩu mới...">
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <button type="submit" class="btn btn-premium btn-lg px-5">
                        <i class="fas fa-save mr-2"></i> LƯU THAY ĐỔI
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('avatar_preview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

<?php include 'app/views/shares/footer.php'; ?>

