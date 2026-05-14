<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --dash-primary: #0ea5e9;
        --dash-secondary: #6366f1;
        --dash-bg: #f8fafc;
        --card-radius: 30px;
        --glass-bg: rgba(255, 255, 255, 0.95);
        --shadow-premium: 0 20px 40px -15px rgba(0, 0, 0, 0.05);
        --primary-gradient: linear-gradient(135deg, #0ea5e9, #6366f1);
    }

    body {
        background: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    .premium-container {
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); filter: blur(10px); }
        to { opacity: 1; transform: translateY(0); filter: blur(0); }
    }

    .glass-card {
        background: white;
        border-radius: var(--card-radius);
        box-shadow: var(--shadow-premium);
        border: 1px solid #f1f5f9;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .cart-table thead {
        background: #f8fafc;
        color: #64748b;
    }

    .cart-table thead th {
        border-bottom: 2px solid #f1f5f9 !important;
        padding: 24px;
        text-transform: uppercase;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .item-row {
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        border-bottom: 1px solid #f1f5f9;
        opacity: 0;
        transform: translateX(30px);
    }

    .item-row:hover {
        background: #fcfdfe;
    }

    .product-img {
        width: 100px;
        height: 75px;
        object-fit: cover;
        border-radius: 18px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.04);
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .item-row:hover .product-img {
        transform: scale(1.1) rotate(2deg);
    }

    /* Summary Card Premium */
    .summary-card {
        background: white;
        border-radius: var(--card-radius);
        padding: 40px;
        box-shadow: var(--shadow-premium);
        border: 1px solid #f1f5f9;
        position: sticky;
        top: 100px;
        transition: all 0.4s ease;
    }

    .checkout-btn {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 22px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 10px 25px rgba(14, 165, 233, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .checkout-btn:hover:not(:disabled) {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 20px 40px rgba(14, 165, 233, 0.4);
    }

    .checkout-btn i {
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .checkout-btn:hover:not(:disabled) i {
        transform: translateX(8px) scale(1.2);
    }

    /* Quantity Controls Modern */
    .q-control {
        display: flex;
        align-items: center;
        background: #f1f5f9;
        border-radius: 50px;
        padding: 5px;
        width: fit-content;
        transition: all 0.3s ease;
    }

    .q-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: none;
        background: white;
        color: var(--dash-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .q-btn:hover {
        background: var(--primary-gradient);
        color: white;
        transform: scale(1.15);
    }

    .q-btn:active {
        transform: scale(0.9);
    }

    .q-display {
        padding: 0 15px;
        font-size: 1rem;
        min-width: 35px;
        text-align: center;
    }

    /* Selection UI */
    .custom-checkbox-container {
        width: 24px;
        height: 24px;
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .custom-checkbox-container.checked {
        background: var(--primary-gradient);
        border-color: transparent;
        transform: scale(1.1);
        box-shadow: 0 5px 15px rgba(14, 165, 233, 0.3);
    }

    .custom-checkbox-container.checked::after {
        content: '\f00c';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        color: white;
        font-size: 12px;
    }

    .custom-checkbox-container input {
        display: none;
    }

    .item-row.checked-row {
        background: rgba(14, 165, 233, 0.05);
        transform: scale(1.005) translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(0,0,0,0.03);
    }

    .text-premium {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
        letter-spacing: -1.5px;
    }

    @keyframes floating {
        0%, 100% { transform: translateY(0) rotate(0); }
        50% { transform: translateY(-15px) rotate(5deg); }
    }

    .floating-basket {
        animation: floating 4s infinite ease-in-out;
        color: var(--dash-primary);
        display: inline-block;
        margin-bottom: 30px;
    }

</style>

<div class="container mt-5 premium-container">
    <form id="cart-form" action="/WebDoAn/Order/checkout" method="POST">
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <h1 class="font-weight-bold mb-0 text-premium">Giỏ hàng của bạn</h1>
                        <p class="text-muted mt-2">Chọn những món ăn tuyệt nhất để tận hưởng ngay!</p>
                    </div>
                    <?php if (!empty($cart)): ?>
                        <div class="d-flex align-items-center bg-white p-3 rounded-pill shadow-sm border">
                            <label class="font-weight-bold mb-0 mr-3 text-dark" for="select-all">Chọn tất cả</label>
                            <div class="custom-checkbox-container <?php echo count($cart) > 0 ? 'checked' : ''; ?>" id="select-all-ui">
                                <input type="checkbox" id="select-all" checked>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <?php if (empty($cart)): ?>
            <div class="text-center py-5 glass-card bg-white mt-4" style="border-radius: 40px;">
                <div class="floating-basket">
                    <i class="fas fa-shopping-basket fa-6x opacity-25"></i>
                </div>
                <h2 class="font-weight-bold text-dark mt-4">Giỏ hàng đang trống</h2>
                <p class="text-muted lead px-4">Đừng để chiếc bụng đói của bạn phải chờ đợi lâu nữa!<br>Hãy quay lại thực đơn để chọn những món ăn ngon nhất nhé!</p>
                <a href="/WebDoAn/Product" class="btn btn-primary btn-lg mt-4 px-5 rounded-pill shadow-lg border-0" style="background: var(--primary-gradient); font-weight: 800;">
                    BẮT ĐẦU CHỌN MÓN <i class="fas fa-chevron-right ml-2 small"></i>
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="glass-card mb-4">
                        <table class="table mb-0 align-middle text-center cart-table">
                            <thead>
                                <tr>
                                    <th style="width: 8%">#</th>
                                    <th style="width: 15%">Hình ảnh</th>
                                    <th style="width: 32%">Tên món</th>
                                    <th>Đơn giá</th>
                                    <th style="width: 20%">Số lượng</th>
                                    <th style="width: 5%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $id => $item): ?>
                                    <tr class="item-row" data-id="<?php echo $id; ?>" data-price="<?php echo $item['price']; ?>" data-quantity="<?php echo $item['quantity']; ?>">
                                        <td class="align-middle">
                                            <div class="custom-checkbox-container item-checkbox-ui checked" data-target="check-<?php echo $id; ?>">
                                                <input type="checkbox" name="selected_items[]" value="<?php echo $id; ?>" class="item-checkbox" id="check-<?php echo $id; ?>" checked>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div class="position-relative">
                                                <?php if ($item['image']): ?>
                                                    <img src="/WebDoAn/<?php echo $item['image']; ?>" class="product-img">
                                                <?php else: ?>
                                                    <div class="bg-light text-muted rounded d-flex align-items-center justify-content-center product-img"><i class="fas fa-image"></i></div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="align-middle text-left">
                                            <div class="font-weight-bold h5 mb-0 text-dark"><?php echo htmlspecialchars($item['name']); ?></div>
                                            <div class="text-primary font-weight-bold mt-1">
                                                <span class="item-subtotal"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></span>đ
                                            </div>
                                        </td>
                                        <td class="align-middle text-muted"><?php echo number_format($item['price'], 0, ',', '.'); ?>đ</td>
                                        <td class="align-middle">
                                            <div class="q-control mx-auto" style="max-width: 120px;">
                                                <button type="button" class="q-btn" data-action="decrease"><i class="fas fa-minus small"></i></button>
                                                <span class="q-display font-weight-bold"><?php echo $item['quantity']; ?></span>
                                                <button type="button" class="q-btn" data-action="increase"><i class="fas fa-plus small"></i></button>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <a href="/WebDoAn/Order/removeFromCart/<?php echo $id; ?>" class="btn btn-sm text-danger hover-scale" onclick="return confirm('Xóa món này khỏi giỏ hàng?');">
                                                <i class="fas fa-trash-alt fa-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center px-2">
                        <a href="/WebDoAn/Product" class="btn btn-link text-muted font-weight-bold text-decoration-none">
                            <i class="fas fa-long-arrow-alt-left mr-2"></i>Tiếp tục chọn món
                        </a>
                        <span class="text-muted small">Mọi giao dịch đều được bảo mật an toàn <i class="fas fa-shield-alt text-success ml-1"></i></span>
                    </div>
                </div>
                
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="summary-card">
                        <h4 class="font-weight-bold mb-4 text-dark border-bottom pb-3">Chi tiết thanh toán</h4>
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <span class="text-muted">Tạm tính (<span id="selected-count" class="font-weight-bold text-dark"><?php echo count($cart); ?></span> món):</span>
                            <span class="h5 mb-0 font-weight-bold text-dark"><span id="display-total"><?php echo number_format($total, 0, ',', '.'); ?></span>đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <span class="text-muted">Phí phục vụ & Giao hàng:</span>
                            <span class="font-weight-bold text-success">MIỄN PHÍ</span>
                        </div>
                        <div class="bg-light p-3 rounded-lg mb-4 text-center small text-muted">
                            <i class="fas fa-info-circle mr-1"></i> Giá đã bao gồm thuế và các loại phí.
                        </div>
                        <hr class="my-4">
                        <div class="d-flex justify-content-between mb-5 align-items-end">
                            <h4 class="font-weight-bold mb-0 text-dark">Tổng cộng:</h4>
                            <div class="text-right">
                                <span class="d-block text-muted small text-uppercase">Số tiền cần trả</span>
                                <h2 class="font-weight-bold text-danger mb-0"><span id="final-total"><?php echo number_format($total, 0, ',', '.'); ?></span>đ</h2>
                            </div>
                        </div>
                        <button type="submit" id="checkout-btn" class="checkout-btn w-100 shadow-lg active-pulse">
                            TIẾN HÀNH THANH TOÁN <i class="fas fa-arrow-right ml-2 h6 mb-0"></i>
                        </button>
                        <p class="text-center text-muted small mt-4">Vui lòng kiểm tra lại món trước khi hoàn tất</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </form>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllInput = document.getElementById('select-all');
        const selectAllUI = document.getElementById('select-all-ui');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const itemCheckboxUIs = document.querySelectorAll('.item-checkbox-ui');
        const checkoutBtn = document.getElementById('checkout-btn');
        const displayTotal = document.getElementById('display-total');
        const finalTotal = document.getElementById('final-total');
        const selectedCountLabel = document.getElementById('selected-count');

        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function updateTotal() {
            let total = 0;
            let count = 0;

            itemCheckboxes.forEach(checkbox => {
                const row = checkbox.closest('.item-row');
                const ui = row.querySelector('.item-checkbox-ui');
                if (checkbox.checked) {
                    const price = parseFloat(row.dataset.price);
                    const quantity = parseInt(row.dataset.quantity);
                    total += price * quantity;
                    count++;
                    row.classList.remove('unselected');
                    ui.classList.add('checked');
                } else {
                    row.classList.add('unselected');
                    ui.classList.remove('checked');
                }
            });

            displayTotal.innerText = formatNumber(total);
            finalTotal.innerText = formatNumber(total);
            selectedCountLabel.innerText = count;

            checkoutBtn.disabled = (count === 0);
            if (count > 0) {
                checkoutBtn.classList.add('active-pulse');
            } else {
                checkoutBtn.classList.remove('active-pulse');
            }
        }

        // Custom checkbox interactions
        selectAllUI.addEventListener('click', function() {
            selectAllInput.checked = !selectAllInput.checked;
            this.classList.toggle('checked', selectAllInput.checked);
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = selectAllInput.checked;
            });
            updateTotal();
        });

        itemCheckboxUIs.forEach(ui => {
            ui.addEventListener('click', function() {
                const input = document.getElementById(this.dataset.target);
                input.checked = !input.checked;
                this.classList.toggle('checked', input.checked);
                
                if (!input.checked) {
                    selectAllInput.checked = false;
                    selectAllUI.classList.remove('checked');
                } else if (Array.from(itemCheckboxes).every(c => c.checked)) {
                    selectAllInput.checked = true;
                    selectAllUI.classList.add('checked');
                }
                updateTotal();
            });
        });

        // Quantity handlers
        document.querySelectorAll('.q-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('.item-row');
                const id = row.dataset.id;
                const action = this.dataset.action;
                const display = row.querySelector('.q-display');
                
                // Visual feedback
                this.style.transform = 'scale(0.8)';
                setTimeout(() => this.style.transform = '', 100);

                fetch(`/WebDoAn/Order/updateQuantity/${id}?action=${action}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            row.dataset.quantity = data.new_quantity;
                            display.innerText = data.new_quantity;
                            row.querySelector('.item-subtotal').innerText = data.new_item_total;
                            updateTotal();
                        }
                    });
            });
        });

        // Entrance animation stagger
        document.querySelectorAll('.item-row').forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';
            setTimeout(() => {
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            }, 100 + (index * 100));
        });

        updateTotal();
    });
</script>

<?php include 'app/views/shares/footer.php'; ?>

