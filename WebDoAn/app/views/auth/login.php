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
        padding: 40px 0;
        position: relative;
    }

    .auth-container {
        width: 100%;
        max-width: 480px;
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
        box-shadow: 0 40px 100px -20px rgba(14, 165, 233, 0.2);
        background: var(--glass-bg);
        backdrop-filter: blur(25px) saturate(180%);
        border: 1px solid var(--glass-border);
        overflow: hidden;
        animation: authEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .auth-header {
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        padding: 50px 30px;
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
        letter-spacing: 1.5px;
        text-transform: uppercase;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 10px 25px -5px rgba(14, 165, 233, 0.4);
        width: 100%;
        font-size: 0.9rem;
    }

    .btn-auth-submit:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 20px 40px -10px rgba(14, 165, 233, 0.5);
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
        text-decoration: none;
        letter-spacing: 0.5px;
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

    .bubble-1 { width: 500px; height: 500px; background: rgba(14, 165, 233, 0.4); top: -10%; left: -10%; animation-duration: 25s; }
    .bubble-2 { width: 400px; height: 400px; background: rgba(99, 102, 241, 0.4); bottom: -10%; right: -10%; animation-duration: 30s; }

    .stagger-1 { animation: fadeInUp 0.5s ease both 0.2s; }
    .stagger-2 { animation: fadeInUp 0.5s ease both 0.3s; }
    .stagger-3 { animation: fadeInUp 0.5s ease both 0.4s; }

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
                <i class="fas fa-user-circle"></i>
                <h2 class="font-weight-800 mb-0" style="letter-spacing: -1.5px;">Chào mừng quay lại</h2>
                <p class="small opacity-75 mt-2 font-weight-500">Vui lòng đăng nhập để tiếp tục</p>
            </div>
            
            <div class="auth-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger border-0 rounded-pill px-4 small font-weight-600 mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form action="/WebDoAn/Auth/login" method="POST">
                    <div class="form-group mb-4 stagger-1">
                        <label class="form-label-auth" for="username">Tên đăng nhập</label>
                        <input type="text" class="form-control form-control-auth w-100" id="username" name="username" placeholder="Nhập tên đăng nhập" required autofocus>
                    </div>
                    <div class="form-group mb-4 stagger-2">
                        <label class="form-label-auth" for="password">Mật khẩu</label>
                        <input type="password" class="form-control form-control-auth w-100" id="password" name="password" placeholder="••••••••" required>
                        <div class="text-right mt-2">
                            <a href="/WebDoAn/Auth/forgot_password" class="small font-weight-700 text-muted auth-link" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">Quên mật khẩu?</a>
                        </div>
                    </div>
                    <div class="text-center mt-5 stagger-3">
                        <button type="submit" class="btn btn-auth-submit">Đăng nhập</button>
                    </div>
                </form>
            </div>
            
            <div class="auth-footer stagger-3">
                <hr class="mb-4 opacity-5">
                <p class="text-muted small mb-0 font-weight-500">Chưa có tài khoản? <a href="/WebDoAn/Auth/register" class="auth-link ml-1">Đăng ký ngay</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

