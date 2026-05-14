<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --auth-primary: #2ecc71;
        --auth-bg: #f5faf7;
        --card-radius: 40px;
    }

    body { background-color: var(--auth-bg) !important; font-family: 'Outfit', sans-serif !important; }

    .premium-auth-wrapper {
        min-height: calc(100vh - 150px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 0;
    }

    .auth-container { width: 100%; max-width: 500px; position: relative; z-index: 10; }

    .auth-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: 0 40px 100px rgba(46, 204, 113, 0.15);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        overflow: hidden;
        animation: authEntrance 1s ease-out;
    }

    .auth-header { background: linear-gradient(135deg, #2ecc71, #27ae60); padding: 40px; color: white; text-align: center; }

    .form-control-auth { border-radius: 15px; padding: 12px 20px; border: 2px solid #edeff2; font-weight: 600; transition: 0.3s; }

    .btn-auth-submit {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        border: none;
        border-radius: 15px;
        padding: 15px;
        font-weight: 800;
        color: white;
        text-transform: uppercase;
        width: 100%;
        transition: 0.3s;
    }

    @keyframes authEntrance { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="premium-auth-wrapper">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <i class="fas fa-key fa-3x mb-3 d-block"></i>
                <h2 class="font-weight-800 mb-0">Đặt lại mật khẩu</h2>
                <p class="small opacity-75 mt-2">Mã xác thực đã đúng, hãy thiết lập mật khẩu mới</p>
            </div>
            
            <div class="auth-body" style="padding: 40px;">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger rounded-pill px-4 small mb-4"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="/WebDoAn/Auth/reset_password" method="POST">
                    <div class="form-group mb-4">
                        <label class="font-weight-700 small text-uppercase" style="letter-spacing: 1px; color: #95a5a6;">Mật khẩu mới</label>
                        <input type="password" class="form-control form-control-auth" name="password" placeholder="••••••••" required autofocus>
                    </div>
                    <div class="form-group mb-4">
                        <label class="font-weight-700 small text-uppercase" style="letter-spacing: 1px; color: #95a5a6;">Xác nhận mật khẩu</label>
                        <input type="password" class="form-control form-control-auth" name="confirm_password" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-auth-submit">Lưu mật khẩu mới</button>
                    <div class="text-center mt-4">
                        <p class="small text-muted mb-0">Bạn nhớ mật khẩu? <a href="/WebDoAn/Auth/login" class="font-weight-700 text-primary" style="text-decoration:none;">Đăng nhập</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

