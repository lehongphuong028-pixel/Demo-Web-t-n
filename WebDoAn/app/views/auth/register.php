<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --auth-primary: #0ea5e9;
        --auth-secondary: #6366f1;
        --auth-bg: #f8fafc;
        --card-radius: 40px;
        --glass-bg: rgba(255, 255, 255, 0.85);
        --glass-border: rgba(255, 255, 255, 0.5);
    }

    body { 
        background: radial-gradient(circle at top left, #f8fafc, #edf2f7) !important;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        overflow-x: hidden;
    }

    .premium-auth-wrapper {
        min-height: calc(100vh - 120px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 0;
        position: relative;
    }

    .auth-container {
        width: 100%;
        max-width: 880px;
        position: relative;
        z-index: 10;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }

    .auth-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: 0 50px 120px -25px rgba(14, 165, 233, 0.2);
        background: var(--glass-bg);
        backdrop-filter: blur(25px) saturate(180%);
        border: 1px solid var(--glass-border);
        overflow: hidden;
        animation: authEntrance 1s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .auth-header {
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        padding: 50px 40px;
        color: white;
        text-align: center;
        position: relative;
    }

    .auth-header i {
        font-size: 3.5rem;
        margin-bottom: 20px;
        display: block;
        animation: iconBounce 1.5s infinite ease-in-out;
    }

    @keyframes iconBounce {
        0%, 100% { transform: scale(1); opacity: 0.9; }
        50% { transform: scale(1.1); opacity: 1; }
    }

    .auth-body {
        padding: 50px;
    }

    .form-label-auth {
        font-weight: 800;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #94a3b8;
        margin-bottom: 12px;
        display: block;
    }

    .form-control-auth {
        border-radius: 20px;
        padding: 15px 24px;
        border: 2px solid #f1f5f9;
        font-weight: 700;
        color: #1e293b;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        background: rgba(248, 250, 252, 0.5);
        font-size: 1rem;
    }

    .form-control-auth:focus {
        border-color: var(--auth-primary);
        box-shadow: 0 10px 25px -5px rgba(14, 165, 233, 0.2);
        background: white;
        outline: none;
        transform: translateY(-2px);
    }

    .btn-auth-submit {
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        border: none;
        border-radius: 20px;
        padding: 18px;
        font-weight: 800;
        color: white;
        letter-spacing: 2px;
        text-transform: uppercase;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 25px -5px rgba(14, 165, 233, 0.4);
        width: 100%;
        font-size: 0.95rem;
    }

    .btn-auth-submit:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 20px 45px -10px rgba(14, 165, 233, 0.5);
        color: white;
    }

    .auth-footer {
        padding: 0 50px 50px;
        text-align: center;
    }

    .auth-link {
        color: var(--auth-primary);
        font-weight: 800;
        text-decoration: none;
        transition: 0.3s ease;
    }
    
    .auth-link:hover {
        opacity: 0.7;
        letter-spacing: 0.5px;
        text-decoration: none;
    }

    @keyframes authEntrance {
        from { opacity: 0; transform: translateY(40px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .bubble {
        position: fixed;
        z-index: 1;
        border-radius: 50%;
        filter: blur(100px);
        opacity: 0.4;
        animation: drift 20s infinite linear;
    }

    @keyframes drift {
        0% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, 50px) rotate(10deg); }
        66% { transform: translate(-20px, 80px) rotate(-15deg); }
        100% { transform: translate(0, 0) rotate(0deg); }
    }

    .bubble-1 { width: 600px; height: 600px; background: rgba(14, 165, 233, 0.4); top: -10%; left: -10%; animation-duration: 25s; }
    .bubble-2 { width: 500px; height: 500px; background: rgba(99, 102, 241, 0.4); bottom: -10%; right: -10%; animation-duration: 30s; }

    .stagger-1 { animation: fadeInRight 0.6s ease both 0.2s; }
    .stagger-2 { animation: fadeInRight 0.6s ease both 0.3s; }
    .stagger-3 { animation: fadeInUp 0.6s ease both 0.4s; }
    .stagger-4 { animation: fadeInUp 0.6s ease both 0.5s; }

    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="bubble bubble-1"></div>
<div class="bubble bubble-2"></div>

<div class="premium-auth-wrapper">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <i class="fas fa-user-plus"></i>
                <h2 class="font-weight-800 mb-0" style="letter-spacing: -2px; font-size: 2.8rem;">Tạo tài khoản mới</h2>
                <p class="opacity-75 mt-3 font-weight-500">Bắt đầu trải nghiệm ẩm thực tuyệt vời ngay hôm nay</p>
            </div>
            
            <div class="auth-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger mb-5">
                        <i class="fas fa-exclamation-circle mr-3"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success mb-5 text-center">
                        <i class="fas fa-check-circle mr-3"></i> 
                        <?php echo $success; ?> <br>
                        <a href="/WebDoAn/Auth/login" class="btn btn-sm btn-success mt-3 rounded-pill px-4">Đăng nhập ngay</a>
                    </div>
                <?php else: ?>
                    <form action="/WebDoAn/Auth/register" method="POST">
                        <div class="row">
                            <div class="col-md-6 stagger-1">
                                <div class="form-group mb-4">
                                    <label class="form-label-auth" for="username">Tên đăng nhập *</label>
                                    <input type="text" class="form-control form-control-auth w-100" id="username" name="username" placeholder="nguyenvana" required autofocus>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label-auth" for="password">Mật khẩu *</label>
                                    <input type="password" class="form-control form-control-auth w-100" id="password" name="password" placeholder="••••••••" required>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label-auth" for="confirm_password">Xác nhận mật khẩu *</label>
                                    <input type="password" class="form-control form-control-auth w-100" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
                                </div>
                            </div>
                            <div class="col-md-6 stagger-2">
                                <div class="form-group mb-4">
                                    <label class="form-label-auth" for="full_name">Họ và tên *</label>
                                    <input type="text" class="form-control form-control-auth w-100" id="full_name" name="full_name" placeholder="Nguyễn Văn A" required>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label-auth" for="email">Email liên hệ</label>
                                    <input type="email" class="form-control form-control-auth w-100" id="email" name="email" placeholder="vana@gmail.com">
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label-auth" for="phone">Số điện thoại</label>
                                    <input type="text" class="form-control form-control-auth w-100" id="phone" name="phone" placeholder="0123xxx888">
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-5 stagger-3">
                            <button type="submit" class="btn btn-auth-submit">Tham gia ngay</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
            
            <div class="auth-footer stagger-4">
                <hr class="mb-5 opacity-5">
                <p class="text-muted mb-0 font-weight-500">Đã có tài khoản thành viên? <a href="/WebDoAn/Auth/login" class="auth-link ml-2">Đăng nhập tại đây</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

