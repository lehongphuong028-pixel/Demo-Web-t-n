<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --auth-primary: #e67e22;
        --auth-bg: #fdfaf7;
        --card-radius: 40px;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.7);
    }

    body { 
        background-color: var(--auth-bg) !important;
        font-family: 'Outfit', sans-serif !important;
    }

    .premium-auth-wrapper {
        min-height: calc(100vh - 150px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
    }

    .auth-container {
        width: 100%;
        max-width: 500px;
        position: relative;
        z-index: 10;
    }

    .auth-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: 0 40px 100px rgba(230, 126, 34, 0.15);
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        overflow: hidden;
        animation: authEntrance 1s ease-out;
    }

    .auth-header {
        background: linear-gradient(135deg, #e67e22, #d35400);
        padding: 40px;
        color: white;
        text-align: center;
    }

    .auth-header i { font-size: 3rem; margin-bottom: 15px; display: block; }

    .auth-body { padding: 40px; }

    .form-label-auth {
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #95a5a6;
        margin-bottom: 8px;
        display: block;
    }

    .form-control-auth {
        border-radius: 15px;
        padding: 12px 20px;
        border: 2px solid #edeff2;
        font-weight: 600;
        transition: all 0.3s;
    }

    .form-control-auth:focus {
        border-color: var(--auth-primary);
        box-shadow: 0 10px 20px rgba(230, 126, 34, 0.1);
        outline: none;
    }

    .btn-auth-submit {
        background: linear-gradient(135deg, #e67e22, #d35400);
        border: none;
        border-radius: 15px;
        padding: 15px;
        font-weight: 800;
        color: white;
        text-transform: uppercase;
        width: 100%;
        box-shadow: 0 10px 25px rgba(230, 126, 34, 0.2);
        transition: 0.3s;
    }

    .btn-auth-submit:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(230, 126, 34, 0.3); color: white; }

    @keyframes authEntrance {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="premium-auth-wrapper">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <i class="fas fa-lock-open"></i>
                <h2 class="font-weight-800 mb-0">Quên mật khẩu?</h2>
                <p class="small opacity-75 mt-2">Đừng lo, chúng tôi sẽ giúp bạn lấy lại quyền truy cập</p>
            </div>
            
            <div class="auth-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger rounded-pill px-4 small mb-4"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form action="/WebDoAn/Auth/forgot_password" method="POST">
                    <div class="form-group mb-4">
                        <label class="form-label-auth">Email của bạn</label>
                        <input type="email" class="form-control form-control-auth" name="email" placeholder="email@example.com" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-auth-submit">Gửi mã xác nhận</button>
                    <div class="text-center mt-4">
                        <a href="/WebDoAn/Auth/login" class="text-muted small font-weight-700" style="text-decoration:none;">Quay lại đăng nhập</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

