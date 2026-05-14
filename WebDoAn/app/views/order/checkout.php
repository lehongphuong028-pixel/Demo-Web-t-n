<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --checkout-primary: #2ecc71;
        --checkout-secondary: #27ae60;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --glass-border: rgba(255, 255, 255, 0.4);
        --card-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }

    body {
        background-color: #f0f2f5;
        font-family: 'Inter', sans-serif;
    }

    .checkout-header {
        text-align: center;
        margin-bottom: 40px;
        animation: fadeInDown 0.8s ease-out;
    }

    .checkout-header h2 {
        font-weight: 800;
        color: #2d3436;
        letter-spacing: -1px;
    }

    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        animation: fadeInUp 0.8s cubic-bezier(0.23, 1, 0.32, 1) backwards;
    }

    .card-header-premium {
        background: #f8f9fa;
        padding: 20px 30px;
        border-bottom: 1px solid #eee;
        font-weight: 700;
        color: #2d3436;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .card-header-premium.bg-success {
        background: linear-gradient(135deg, #2ecc71, #27ae60) !important;
        color: white;
        border: none;
    }

    /* Table styling */
    .summary-table { margin-bottom: 0; }
    .summary-table th { border-top: none; color: #a4b0be; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; font-weight: 800; }
    .summary-table td { vertical-align: middle; padding: 15px 10px; border-top: 1px solid #f1f2f6; }
    .item-name { font-weight: 600; color: #2d3436; }

    /* Form styling */
    .form-label-premium {
        font-weight: 700;
        font-size: 0.85rem;
        color: #636e72;
        margin-bottom: 8px;
        display: block;
    }

    .form-control-premium {
        border-radius: 12px;
        border: 2px solid #f1f2f6;
        padding: 12px 18px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .form-control-premium:focus {
        border-color: var(--checkout-primary);
        box-shadow: 0 0 0 4px rgba(46, 204, 113, 0.1);
        background: white;
    }

    /* Payment Method cards */
    .payment-option {
        border: 2px solid #f1f2f6;
        border-radius: 15px;
        padding: 15px 20px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        align-items: center;
        gap: 15px;
        position: relative;
    }

    .payment-option:hover {
        transform: scale(1.02);
        border-color: #d1d8e0;
    }

    .payment-option input[type="radio"] {
        display: none;
    }

    .payment-option.active {
        border-color: var(--checkout-primary);
        background: rgba(46, 204, 113, 0.05);
    }

    .payment-option .check-mark {
        width: 22px;
        height: 22px;
        border: 2px solid #f1f2f6;
        border-radius: 50%;
        margin-left: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .payment-option.active .check-mark {
        border-color: var(--checkout-primary);
        background: var(--checkout-primary);
    }

    .payment-option.active .check-mark::after {
        content: '\f00c';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        color: white;
        font-size: 10px;
    }

    .btn-checkout {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        color: white;
        border: none;
        border-radius: 15px;
        padding: 18px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 10px 25px rgba(46, 204, 113, 0.3);
        transition: all 0.3s ease;
        margin-top: 20px;
    }

    .btn-checkout:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(46, 204, 113, 0.4);
        color: white;
    }

    /* Animations */
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-40px); } to { opacity: 1; transform: translateY(0); } }
    
    .animate-delay-1 { animation-delay: 0.15s; }
    .animate-delay-2 { animation-delay: 0.3s; }

    .total-price {
        font-size: 2rem;
        font-weight: 900;
        color: var(--checkout-primary);
    }
</style>

<div class="container py-5">
    <div class="checkout-header">
        <h2 class="display-4 text-success">Thanh toán đơn hàng</h2>
        <p class="text-muted lead">Sắp được thưởng thức món ngon rồi, kiểm tra lại một chút nhé!</p>
    </div>

    <div class="row">
        <!-- Order Summary -->
        <div class="col-lg-7 mb-4">
            <div class="glass-card h-100">
                <div class="card-header-premium">
                    <i class="fas fa-shopping-basket text-success"></i>
                    Chi tiết món đã chọn
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table summary-table">
                            <thead>
                                <tr>
                                    <th>Món ăn</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-right">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                            <small class="text-muted"><?php echo number_format($item['price'], 0, ',', '.'); ?>đ / phần</small>
                                        </td>
                                        <td class="text-center font-weight-bold">x<?php echo $item['quantity']; ?></td>
                                        <td class="text-right font-weight-bold"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>đ</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top">
                        <div class="h5 font-weight-bold text-muted mb-0">TỔNG CỘNG:</div>
                        <div class="total-price"><?php echo number_format($total, 0, ',', '.'); ?>đ</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checkout Form -->
        <div class="col-lg-5 mb-4">
            <div class="glass-card animate-delay-1">
                <div class="card-header-premium bg-success">
                    <i class="fas fa-check-double"></i>
                    Xác nhận đơn hàng
                </div>
                <div class="card-body p-4">
                    <form action="/WebDoAn/Order/processCheckout" method="POST">
                        <?php if (in_array($_SESSION['user']['role'], ['admin', 'staff'])): ?>
                            <div class="mb-4">
                                <label class="form-label-premium">GÁN CHO KHÁCH HÀNG</label>
                                <select name="customer_id" class="form-control-premium w-100">
                                    <option value="<?php echo $_SESSION['user']['id']; ?>">-- Đặt tại quầy --</option>
                                    <?php foreach ($customers as $c): ?>
                                        <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars($c->full_name); ?> (<?php echo htmlspecialchars($c->phone); ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php else: ?>
                            <div class="mb-4">
                                <label class="form-label-premium">KHÁCH HÀNG</label>
                                <div class="form-control-premium bg-light"><?php echo htmlspecialchars($_SESSION['user']['full_name']); ?></div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-4">
                            <label class="form-label-premium">HÌNH THỨC PHỤC VỤ</label>
                            <select name="order_type" id="order_type" class="form-control-premium w-100" onchange="toggleTableSelection()" required>
                                <option value="delivery">🚀 Giao tận nơi (Delivery)</option>
                                <option value="takeaway">🥡 Mang đi (Takeaway)</option>
                                <option value="dine-in">🍽️ Dùng tại bàn (Dine-in)</option>
                            </select>
                        </div>

                        <div class="mb-4" id="table_selection" style="display: none;">
                            <label class="form-label-premium text-danger">CHỌN BÀN PHỤC VỤ</label>
                            <select name="table_id" class="form-control-premium w-100">
                                <option value="">-- Chọn bàn trống --</option>
                                <?php foreach ($tables as $t): ?>
                                    <?php if ($t->status == 'empty'): ?>
                                    <option value="<?php echo $t->id; ?>"><?php echo htmlspecialchars($t->name); ?> (Chỗ: <?php echo $t->capacity; ?>)</option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-premium">GHI CHÚ (TÙY CHỌN)</label>
                            <textarea name="note" class="form-control-premium w-100" rows="3" placeholder="Ghi chú thêm cho quán..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-premium">PHƯƠNG THỨC THANH TOÁN</label>
                            <div class="payment-list">
                                <?php $count = 0; foreach ($payment_methods as $pm): $count++; ?>
                                    <label class="payment-option <?php echo $count==1?'active':''; ?>">
                                        <input type="radio" name="payment_method_id" value="<?php echo $pm->id; ?>" <?php echo $count==1?'checked':''; ?> 
                                               class="payment-radio" 
                                               data-qr="<?php echo $pm->qr_code ? '/WebDoAn/public/uploads/qr/' . $pm->qr_code : ''; ?>">
                                        
                                        <?php 
                                            $icon = "fa-money-bill-alt text-success";
                                            if (strpos(strtolower($pm->name), 'chuyển khoản') !== false) $icon = "fa-university text-primary";
                                            if (strpos(strtolower($pm->name), 'thẻ') !== false) $icon = "fa-credit-card text-warning";
                                        ?>
                                        <i class="fas <?php echo $icon; ?> fa-lg"></i>
                                        <span class="font-weight-bold" style="font-size: 0.95rem;"><?php echo htmlspecialchars($pm->name); ?></span>
                                        <div class="check-mark"></div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- QR Code Display Area -->
                        <div id="qr_container" class="mt-4 animate-fadeInUp" style="display: none;">
                            <div class="card border-primary shadow-sm" style="border-radius: 15px; overflow: hidden;">
                                <div class="card-header bg-primary text-white py-2 small font-weight-bold text-center">
                                    <i class="fas fa-qrcode mr-2"></i> MÃ QR THANH TOÁN QUÉT NGAY
                                </div>
                                <div class="card-body p-3 text-center bg-white">
                                    <img id="qr_image" src="" alt="QR Code" class="img-fluid rounded shadow-sm" style="max-height: 250px;">
                                    <p class="mt-2 mb-0 text-muted small">Sau khi chuyển khoản thành công, hãy nhấn nút bên dưới</p>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-checkout w-100">
                            XÁC NHẬN HOÀN TẤT ĐẶT HÀNG <i class="fas fa-check-circle ml-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleTableSelection() {
        var type = document.getElementById("order_type").value;
        var tableDiv = document.getElementById("table_selection");
        if (type === "dine-in") {
            tableDiv.style.display = "block";
            tableDiv.classList.add('animate-fadeInUp');
        } else {
            tableDiv.style.display = "none";
        }
    }

    // Handle Payment Selection UI and QR display
    function handlePaymentChange() {
        const checked = document.querySelector('.payment-radio:checked');
        if (!checked) return;

        // Update active class
        document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('active'));
        checked.closest('.payment-option').classList.add('active');

        // Update QR
        const qrPath = checked.getAttribute('data-qr');
        const container = document.getElementById('qr_container');
        const img = document.getElementById('qr_image');

        if (qrPath) {
            img.src = qrPath;
            container.style.display = 'block';
            container.classList.add('animate-fadeInUp');
        } else {
            container.style.display = 'none';
        }
    }

    document.querySelectorAll('.payment-radio').forEach(radio => {
        radio.addEventListener('change', handlePaymentChange);
    });

    // Init state
    window.addEventListener('DOMContentLoaded', handlePaymentChange);
</script>


<?php include 'app/views/shares/footer.php'; ?>


