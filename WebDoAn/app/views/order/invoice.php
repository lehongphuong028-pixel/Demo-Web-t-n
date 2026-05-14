<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn #<?php echo $order->id; ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; padding: 40px; }
        .invoice-body { max-width: 600px; margin: auto; border: 1px solid #ccc; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .company-name { font-size: 24px; font-weight: bold; margin: 0; }
        .info { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border-bottom: 1px dashed #ccc; padding: 8px; text-align: left; }
        th { border-top: 1px dashed #ccc; }
        .text-right { text-align: right; }
        .total-row th, .total-row td { border-top: 2px solid #000; border-bottom: 0; font-size: 18px; font-weight: bold; }
        .footer { text-align: center; font-size: 14px; margin-top: 30px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
            .invoice-body { border: none; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="no-print text-center" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer; background: #007bff; color: white; border: none; border-radius: 5px;">In hóa đơn</button>
    </div>

    <div class="invoice-body">
        <div class="header">
            <h1 class="company-name">HỆ THỐNG FOOD MANAGER</h1>
            <p style="margin: 5px 0;">123 Võ Văn Ngân, TP. Thủ Đức, HCM</p>
            <p style="margin: 0;">SĐT: 0123.456.789</p>
            <h2 style="margin-top: 20px;">HÓA ĐƠN BÁN HÀNG</h2>
            <p>Mã hóa đơn: #<?php echo str_pad($order->id, 5, "0", STR_PAD_LEFT); ?></p>
        </div>

        <div class="info">
            <div>
                <strong>Khách hàng:</strong> <?php echo htmlspecialchars($order->customer_name); ?><br>
                <strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order->customer_phone ?? 'N/A'); ?><br>
                <strong>Loại phục vụ:</strong> <?php echo ucfirst($order->order_type); ?> 
                <?php if ($order->table_name): ?> (Bàn: <?php echo htmlspecialchars($order->table_name); ?>) <?php endif; ?><br>
                <strong>Thanh toán qua:</strong> <?php echo htmlspecialchars($order->payment_method_name ?? 'Không rõ'); ?>
            </div>
            <div class="text-right">
                <strong>Ngày in:</strong> <?php echo date('d/m/Y H:i'); ?><br>
                <strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order->created_at)); ?>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Tên món</th>
                    <th style="width: 50px; text-align: center;">SL</th>
                    <th class="text-right">Đơn giá</th>
                    <th class="text-right">T.Tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($details as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item->product_name); ?></td>
                    <td style="text-align: center;"><?php echo $item->quantity; ?></td>
                    <td class="text-right"><?php echo number_format($item->unit_price, 0, ',', '.'); ?></td>
                    <td class="text-right"><?php echo number_format($item->quantity * $item->unit_price, 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="3" class="text-right">TỔNG CỘNG:</td>
                    <td class="text-right"><?php echo number_format($order->total_price, 0, ',', '.'); ?>đ</td>
                </tr>
            </tbody>
        </table>

        <?php if (!empty($order->qr_code)): ?>
            <div style="text-align: center; margin-top: 20px; border-top: 1px dashed #ccc; padding-top: 20px;">
                <p style="font-weight: bold; margin-bottom: 15px;">MÃ QR THANH TOÁN CHUYỂN KHOẢN</p>
                <img src="/WebDoAn/public/uploads/qr/<?php echo $order->qr_code; ?>" alt="QR Code" style="max-width: 200px; border: 1px solid #eee; padding: 10px;">
                <p style="font-style: italic; font-size: 13px; color: #666; margin-top: 10px;">
                    Nội dung: <strong>DH<?php echo str_pad($order->id, 5, "0", STR_PAD_LEFT); ?></strong>
                </p>
            </div>
        <?php endif; ?>

        <div class="footer">
            <p><strong>Cảm ơn Quý khách và hẹn gặp lại!</strong></p>
            <p>Powered by FoodManager PHP System</p>
        </div>
    </div>
</body>
</html>

