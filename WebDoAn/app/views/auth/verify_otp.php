<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --auth-primary: #9b59b6;
        --auth-bg: #f8f5fa;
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
        box-shadow: 0 40px 100px rgba(155, 89, 182, 0.15);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        overflow: hidden;
        animation: authEntrance 1s ease-out;
    }

    .auth-header { background: linear-gradient(135deg, #9b59b6, #8e44ad); padding: 40px; color: white; text-align: center; }

    .otp-input-container { display: flex; justify-content: space-between; gap: 10px; margin: 30px 0; }

    .otp-field {
        width: 100%;
        height: 60px;
        border-radius: 12px;
        border: 2px solid #edeff2;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 800;
        color: #2c3e50;
        transition: all 0.3s;
    }

    .otp-field:focus { border-color: var(--auth-primary); box-shadow: 0 10px 20px rgba(155, 89, 182, 0.1); outline: none; transform: scale(1.05); }

    .btn-auth-submit {
        background: linear-gradient(135deg, #9b59b6, #8e44ad);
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
                <i class="fas fa-shield-alt fa-3x mb-3 d-block"></i>
                <h2 class="font-weight-800 mb-0">Xác thực OTP</h2>
                <p class="small opacity-75 mt-2">Mã xác thực đã được gửi đến email: <strong><?php echo $_SESSION['reset_email']; ?></strong></p>
            </div>
            
            <div class="auth-body" style="padding: 40px;">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger rounded-pill px-4 small mb-4"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="/WebDoAn/Auth/verify_otp" method="POST" id="otpForm">
                    <div class="otp-input-container">
                        <?php for($i=1; $i<=6; $i++): ?>
                            <input type="text" class="otp-field" maxlength="1" pattern="\d*" inputmode="numeric">
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="otp" id="fullOtp">
                    <button type="submit" class="btn btn-auth-submit">Xác nhận</button>
                    <div class="text-center mt-4">
                        <p class="small text-muted mb-0">Không nhận được mã? <a href="/WebDoAn/Auth/forgot_password" class="font-weight-700 text-primary" style="text-decoration:none;">Gửi lại</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const fields = document.querySelectorAll('.otp-field');
    const fullOtp = document.getElementById('fullOtp');
    const form = document.getElementById('otpForm');

    fields.forEach((field, index) => {
        field.addEventListener('input', (e) => {
            if (e.target.value.length === 1 && index < fields.length - 1) fields[index + 1].focus();
            updateFullOtp();
        });

        field.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) fields[index - 1].focus();
        });
    });

    function updateFullOtp() {
        let code = "";
        fields.forEach(f => code += f.value);
        fullOtp.value = code;
    }

    form.addEventListener('submit', (e) => {
        updateFullOtp();
        if (fullOtp.value.length < 6) { e.preventDefault(); alert("Vui lòng nhập đủ 6 chữ số"); }
    });
</script>

<?php include 'app/views/shares/footer.php'; ?>

