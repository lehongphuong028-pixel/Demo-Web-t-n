<?php include 'app/views/shares/header.php'; ?>

<style>
    :root {
        --dash-primary: #0ea5e9;
        --dash-secondary: #6366f1;
        --dash-bg: #f8fafc;
        --card-radius: 30px;
        --glass-bg: rgba(255, 255, 255, 0.95);
    }

    body { 
        background-color: var(--dash-bg); 
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }

    .detail-card {
        border: none;
        border-radius: var(--card-radius);
        box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.04);
        background: white;
        margin-bottom: 30px;
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .detail-header {
        padding: 40px;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Status Dot & Pill Unified */
    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 10px;
    }

    .dot-pending { background: #f59e0b; box-shadow: 0 0 12px #f59e0b; }
    .dot-processing { background: #10b981; box-shadow: 0 0 12px #10b981; }
    .dot-completed { background: #0ea5e9; box-shadow: 0 0 12px #0ea5e9; }
    .dot-cancelled { background: #ef4444; box-shadow: 0 0 12px #ef4444; }

    .status-pill-modern {
        background: white;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.85rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
        border: 1px solid #f1f5f9;
        display: inline-flex;
        align-items: center;
    }

    .info-mini-card {
        background: #f8fafc;
        border-radius: 20px;
        padding: 24px;
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        height: 100%;
    }

    .info-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #94a3b8;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .info-value {
        font-weight: 800;
        color: #1e293b;
        font-size: 1.1rem;
        letter-spacing: -0.5px;
    }

    .qr-section {
        background: linear-gradient(135deg, #f8fafc, #eff6ff);
        border-radius: 30px;
        padding: 40px;
        border: 2px dashed #cbd5e0;
        text-align: center;
        position: relative;
    }

    .item-table th {
        background: #f8fafc;
        border: none;
        font-size: 0.7rem;
        text-transform: uppercase;
        color: #94a3b8;
        padding: 24px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .item-row-animate {
        animation: slideInRight 0.6s cubic-bezier(0.16, 1, 0.3, 1) backwards;
    }

    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .admin-panel {
        background: white;
        border-radius: var(--card-radius);
        padding: 40px;
        box-shadow: 0 20px 50px -15px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
        position: sticky;
        top: 100px;
    }
</style>

<div class="container-fluid py-5 px-lg-5">
    <div class="row">
        <!-- Main Details -->
        <div class="col-lg-8">
            <div class="detail-card">
                <div class="detail-header">
                    <div>
                        <div class="text-muted small font-weight-bold mb-1">MÃ HÓA ĐƠN</div>
                        <h3 class="font-weight-bold mb-1 text-dark" style="letter-spacing: -1.5px;">#<?php echo $order->id; ?></h3>
                        <p class="text-muted small mb-0"><i class="far fa-calendar-alt mr-1"></i> <?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?></p>
                    </div>
                    <?php
                        $dot_cls = 'dot-pending'; $label = $order->status;
                        if ($order->status == 'pending') { $dot_cls = 'dot-pending'; $label = 'Chờ xử lý'; }
                        elseif ($order->status == 'processing') { $dot_cls = 'dot-processing'; $label = 'Đang làm'; }
                        elseif ($order->status == 'shipping') { $dot_cls = 'dot-completed'; $label = 'Đang giao'; }
                        elseif ($order->status == 'completed') { $dot_cls = 'dot-completed'; $label = 'Đã xong'; }
                        elseif ($order->status == 'issue' || $order->status == 'cancelled') { $dot_cls = 'dot-cancelled'; $label = 'Đã hủy'; }
                    ?>
                    <div class="status-pill-modern">
                        <span class="status-dot <?php echo $dot_cls; ?>"></span>
                        <span class="text-dark"><?php echo mb_strtoupper($label, 'UTF-8'); ?></span>
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success rounded-pill border-0 shadow-sm px-4 mb-4">
                            <i class="fas fa-check-circle mr-2"></i> <strong>Tuyệt vời!</strong> Đơn hàng đã được ghi nhận thành công.
                        </div>
                    <?php endif; ?>

                    <!-- Payment QR if needed -->
                    <?php if ($order->status == 'pending' && (stripos($order->payment_method_name, 'chuyển khoản') !== false || stripos($order->payment_method_name, 'bank') !== false)): ?>
                        <div class="qr-section mb-5 animate-up animate-delay-1">
                            <h5 class="font-weight-bold text-primary mb-3">Thanh toán qua mã QR</h5>
                            <p class="text-muted small mb-4">Quét mã dưới đây để tiến hành thanh toán nhanh chóng qua ngân hàng</p>
                            <?php 
                                $qr_url = "https://img.vietqr.io/image/Sacombank-050146459738-print.png?amount={$order->total_price}&addInfo=".rawurlencode('DH'.$order->id)."&accountName=".rawurlencode('LE HONG PHUONG');
                            ?>
                            <div class="bg-white p-3 d-inline-block rounded shadow-sm mb-4">
                                <img src="<?php echo $qr_url; ?>" alt="Scan to pay" class="img-fluid" style="max-width: 250px;">
                            </div>
                            <div class="row text-left justify-content-center">
                                <div class="col-md-8 bg-white rounded p-3 small border">
                                    <div class="d-flex justify-content-between mb-2"><span>Chủ TK:</span> <strong>LÊ HỒNG PHƯƠNG</strong></div>
                                    <div class="d-flex justify-content-between mb-2"><span>Số TK:</span> <strong>050146459738</strong></div>
                                    <div class="d-flex justify-content-between"><span>Ngân hàng:</span> <strong>Sacombank</strong></div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Info Grid -->
                    <div class="row mb-5">
                        <div class="col-md-4 mb-4 mb-md-0">
                            <div class="info-mini-card">
                                <div class="info-label">Khách hàng</div>
                                <div class="info-value"><?php echo htmlspecialchars($order->customer_name); ?></div>
                                <div class="text-muted small"><?php echo htmlspecialchars($order->customer_phone ?? 'Chưa cập nhật SĐT'); ?></div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4 mb-md-0">
                            <div class="info-mini-card">
                                <div class="info-label">Hình thức phục vụ</div>
                                <div class="info-value">
                                    <?php if ($order->order_type == 'dine-in'): ?>
                                        <i class="fas fa-chair text-info mr-2"></i> Tại quán
                                        <?php if ($order->table_name): ?> <span class="badge badge-light px-2 py-1 ml-1" style="border-radius: 8px;">Bàn: <?php echo htmlspecialchars($order->table_name); ?></span> <?php endif; ?>
                                    <?php else: ?>
                                        <i class="fas fa-motorcycle text-warning mr-2"></i> Mang về
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-mini-card">
                                <div class="info-label">Phương thức thanh toán</div>
                                <div class="info-value">
                                    <span class="text-primary"><i class="fas fa-credit-card mr-2"></i><?php echo htmlspecialchars($order->payment_method_name ?? 'Tiền mặt'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($order->note)): ?>
                        <div class="alert alert-light border-0 shadow-sm mb-5 p-4" style="border-radius: 25px; background: #fffcf0; border-left: 6px solid #f59e0b !important;">
                            <div class="info-label text-warning mb-2"><i class="fas fa-sticky-note mr-2"></i> GHI CHÚ TỪ KHÁCH:</div>
                            <div class="mt-2" style="font-size: 1.1rem; color: #475569; font-style: italic; font-weight: 600;">"<?php echo nl2br(htmlspecialchars($order->note)); ?>"</div>
                        </div>
                    <?php endif; ?>

                    <!-- Items Table -->
                    <div class="table-responsive">
                        <table class="table item-table">
                            <thead>
                                <tr>
                                    <th>TÊN MÓN ĂN</th>
                                    <th class="text-center">SỐ LƯỢNG</th>
                                    <th class="text-right">ĐƠN GIÁ</th>
                                    <th class="text-right">THÀNH TIỀN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($details as $idx => $item): ?>
                                <tr class="item-row-animate" style="animation-delay: <?php echo 0.2 + ($idx * 0.1); ?>s;">
                                    <td>
                                        <div class="font-weight-bold text-dark" style="font-size: 1.05rem;"><?php echo htmlspecialchars($item->product_name); ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-pill badge-light px-3 py-2 font-weight-bold" style="font-size: 0.9rem; background: #f1f5f9;"><?php echo $item->quantity; ?></span>
                                    </td>
                                    <td class="text-right text-muted"><?php echo number_format($item->unit_price, 0, ',', '.'); ?>đ</td>
                                    <td class="text-right font-weight-bold text-primary" style="font-size: 1.1rem;"><?php echo number_format($item->quantity * $item->unit_price, 0, ',', '.'); ?>đ</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right border-0 pt-5"><h5 class="font-weight-bold text-muted mb-0">TỔNG CỘNG THANH TOÁN:</h5></td>
                                    <td class="text-right border-0 pt-5 pr-4"><h3 class="font-weight-bold text-danger mb-0" style="font-size: 2rem; letter-spacing: -1px;"><?php echo number_format($order->total_price, 0, ',', '.'); ?>đ</h3></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex gap-3 mt-5">
                        <a href="/WebDoAn/Order/invoice/<?php echo $order->id; ?>" target="_blank" class="btn btn-outline-dark rounded-pill px-4 font-weight-bold">
                            <i class="fas fa-print mr-2"></i> In hóa đơn (PDF)
                        </a>
                        <a href="/WebDoAn/Order/" class="btn btn-light rounded-pill px-4 text-muted border font-weight-bold">
                            <i class="fas fa-chevron-left mr-2"></i> Danh sách
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side Management Panel -->
        <div class="col-lg-4">
            <?php if (in_array($_SESSION['user']['role'], ['admin', 'staff'])): ?>
                <div class="admin-panel animate-up">
                    <h5 class="panel-title"><i class="fas fa-cog"></i> Trung tâm điều hành</h5>
                    
                    <form action="/WebDoAn/Order/updateStatus" method="POST" class="mb-4">
                        <input type="hidden" name="order_id" value="<?php echo $order->id; ?>">
                        <label class="info-label">Cập nhật trạng thái</label>
                        <div class="input-group">
                            <select name="status" class="form-control border-right-0" style="border-radius: 12px 0 0 12px; height: 50px;">
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <option value="pending" <?php echo $order->status == 'pending' ? 'selected' : ''; ?>>Pending (Chờ)</option>
                                    <option value="processing" <?php echo $order->status == 'processing' ? 'selected' : ''; ?>>Processing (Làm)</option>
                                    <option value="shipping" <?php echo $order->status == 'shipping' ? 'selected' : ''; ?>>Shipping (Giao)</option>
                                    <option value="completed" <?php echo $order->status == 'completed' ? 'selected' : ''; ?>>Completed (Xong)</option>
                                    <option value="cancelled" <?php echo $order->status == 'cancelled' ? 'selected' : ''; ?>>Cancelled (Hủy)</option>
                                <?php else: ?>
                                    <option value="processing" <?php echo $order->status == 'processing' ? 'selected' : ''; ?>>Processing (Đang nấu)</option>
                                    <option value="shipping" <?php echo $order->status == 'shipping' ? 'selected' : ''; ?>>Shipping (Đang giao)</option>
                                <?php endif; ?>
                            </select>
                            <button type="submit" class="btn btn-primary px-4" style="border-radius: 0 12px 12px 0;"><i class="fas fa-save"></i></button>
                        </div>
                    </form>

                    <?php if ($order->order_type == 'delivery'): ?>
                    <form action="/WebDoAn/Order/updateStatus" method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $order->id; ?>">
                        <label class="info-label">Phân công Shipper</label>
                        <div class="input-group">
                            <select name="shipper_id" class="form-control border-right-0" style="border-radius: 12px 0 0 12px; height: 50px;" required>
                                <option value="">-- Chọn Shipper --</option>
                                <?php 
                                    $shipperList = (new UserModel((new Database())->getConnection()))->getAllUsers();
                                    foreach ($shipperList as $s) {
                                        if ($s->role == 'shipper') {
                                            $v = ($s->vehicle_type ?? 'motorbike') == 'car' ? '🚗' : '🛵';
                                            echo "<option value='{$s->id}' ".($order->shipper_id == $s->id ? 'selected':'').">{$v} ".htmlspecialchars($s->full_name)."</option>";
                                        }
                                    }
                                ?>
                            </select>
                            <button type="submit" class="btn btn-warning px-4" style="border-radius: 0 12px 12px 0;"><i class="fas fa-shuttle-van"></i></button>
                        </div>
                        <p class="text-muted small mt-2 ml-2">Hiện tại: <strong><?php echo htmlspecialchars($order->shipper_name ?? 'Chưa có'); ?></strong></p>
                    </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($_SESSION['user']['role'] == 'shipper'): ?>
                <div class="detail-card bg-warning p-4 border-0 animate-up">
                    <h5 class="font-weight-bold text-dark mb-3"><i class="fas fa-shipping-fast mr-1"></i> Bảng tin Shipper</h5>
                    <form action="/WebDoAn/Order/updateStatus" method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $order->id; ?>">
                        <select name="status" class="form-control mb-3" style="border-radius: 10px;">
                            <option value="shipping" <?php echo $order->status == 'shipping' ? 'selected' : ''; ?>>📞 Bắt đầu giao</option>
                            <option value="completed" <?php echo $order->status == 'completed' ? 'selected' : ''; ?>>✅ Đã giao & Nhận tiền</option>
                            <option value="issue" <?php echo $order->status == 'issue' ? 'selected' : ''; ?>>⚠️ Báo cáo sự cố</option>
                        </select>
                        <button type="submit" class="btn btn-dark w-100 font-weight-bold py-3" style="border-radius: 10px;">CẬP NHẬT TIẾN ĐỘ</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>

