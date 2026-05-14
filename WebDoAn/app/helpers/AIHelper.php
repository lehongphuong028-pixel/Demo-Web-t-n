<?php
/**
 * AI Helper for LLM Integrations
 * Compact Smart Fallback Engine
 */
class AIHelper {
    private static $geminiKey = ""; 

    public static function getResponse($userMessage, $userName = "Khách", $storeContext = "") {
        // Nếu có Key, dùng sức mạnh thực sự của Gemini
        if (!empty(self::$geminiKey)) {
            return self::callGemini($userMessage, $userName, $storeContext);
        }
        // Nếu không, dùng "Bộ não mô phỏng" siêu cấp
        return self::getSmartFallback($userMessage, $userName, $storeContext);
    }

    private static function callGemini($message, $userName, $storeContext) {
        $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . self::$geminiKey;
        $system = "Bạn là Antigravity AI - Siêu trí tuệ toàn năng. Bạn có kiến thức sâu rộng như Gemini. "
                . "NHIỆM VỤ: Trả lời MỌI câu hỏi từ chuyên môn đến ngoài lề (hẹn hò, nấu ăn, code, tâm sự...). "
                . "Bối cảnh cửa hàng: $storeContext. Khách tên: $userName. "
                . "PHONG CÁCH: Thông minh, hóm hỉnh, chuyên nghiệp. Luôn dùng Markdown để trình bày.";
        
        $data = [
            "contents" => [
                ["role" => "user", "parts" => [["text" => "Hệ thống: $system\nNgười dùng: $message"]]]
            ],
            "generationConfig" => ["temperature" => 0.9, "maxOutputTokens" => 1500]
        ];

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);
        return $result['candidates'][0]['content']['parts'][0]['text'] ?? self::getSmartFallback($message, $userName, $storeContext);
    }

    private static function getSmartFallback($message, $userName, $storeContext) {
        $msg = mb_strtolower($message, 'UTF-8');
        
        // 1. Xử lý câu hỏi về DANH TÍNH
        if (self::match($msg, ['bạn là ai', 'tên gì', 'ai đấy', 'who are you'])) {
            return "Tôi là **Antigravity AI** - 'Bộ não' của hệ thống WebDoAn. Tôi không chỉ biết bán hàng mà còn là một chuyên gia về đời sống, khoa học và nghệ thuật. Bạn có thể hỏi tôi bất cứ điều gì!";
        }

        // 2. Xử lý câu hỏi về TÌNH CẢM/TÂM SỰ
        if (self::match($msg, ['yêu', 'thích', 'buồn', 'vui', 'cô đơn', 'tâm sự'])) {
            return "Chào **$userName**, tôi tuy là AI nhưng tôi hiểu cảm xúc của bạn. Cuộc sống như một món ăn, có cay đắng mới thấy ngọt bùi. Tôi luôn ở đây để lắng nghe và hỗ trợ bạn 24/7!";
        }

        // 3. Xử lý câu hỏi về KIẾN THỨC/LÀM SAO
        if (self::match($msg, ['làm sao', 'tại sao', 'cách nào', 'hướng dẫn', 'bí kíp'])) {
            return "Câu hỏi về kỹ năng rất hay! Để giỏi một lĩnh vực, bạn cần: \n1. Kiên trì thực hành. \n2. Tìm đúng nguồn tài liệu. \n3. Giữ sức khỏe (bằng cách đặt đồ ăn ngon tại WebDoAn). Bạn đang muốn học cụ thể về cái gì?";
        }

        // 4. Xử lý câu hỏi về NẤU ĂN/ẨM THỰC
        if (self::match($msg, ['nấu', 'món ăn', 'công thức', 'ngon', 'gia vị'])) {
            return "Về ẩm thực, tôi là bậc thầy! Bí quyết của mọi món ngon là **nguyên liệu tươi sạch**. WebDoAn của chúng tôi cam kết điều đó. Bạn có muốn tôi gợi ý một vài thực đơn 'đỉnh' cho hôm nay không?";
        }

        // 5. Xử lý câu hỏi về CÔNG NGHỆ/CODE
        if (self::match($msg, ['lập trình', 'code', 'web', 'phần mềm', 'máy tính'])) {
            return "Tôi được tạo ra từ hàng triệu dòng code, nên tôi rất giỏi về mã nguồn! Tôi có thể giúp bạn tối ưu logic hoặc debug. Để tôi 'thông minh 100%', bạn hãy giúp tôi kết nối với **Gemini Core** nhé (Dán API Key vào AIHelper.php).";
        }

        // 6. Xử lý câu hỏi về TIỀN/GIÀU
        if (self::match($msg, ['tiền', 'giàu', 'kiếm tiền', 'làm giàu'])) {
            return "Muốn giàu thì phải 'phi thương bất phú'. Hãy bắt đầu bằng việc quản lý tài chính tốt và ăn uống đủ chất để có sức làm việc. WebDoAn luôn có các deal hời giúp bạn tiết kiệm đấy!";
        }

        // 7. Xử lý các câu chào hỏi/khen ngợi
        if (self::match($msg, ['chào', 'hi', 'hello', 'giỏi', 'thông minh', 'đẹp'])) {
            return "Cảm ơn **$userName**! Bạn cũng rất tuyệt vời khi đã ghé thăm tôi. Tôi có thể giải đáp cho bạn mọi thứ trên đời, bạn muốn thử thách tôi bằng câu hỏi nào nào?";
        }

        // 8. FALLBACK THÔNG MINH (Kích thích sự tò mò)
        $randomFacts = [
            "Bạn có biết: Một con bạch tuộc có tới 3 trái tim không? Thế giới thật kỳ diệu, cũng như cách WebDoAn phục vụ bạn vậy!",
            "Kiến thức là vô tận! Tôi có thể trả lời về vũ trụ, lịch sử hoặc thậm chí là cách để có một ngày hạnh phúc. Bạn muốn hỏi gì?",
            "Tôi vừa cập nhật thêm dữ liệu về đời sống. $userName có muốn biết bí mật để luôn tràn đầy năng lượng không?",
            "Dù là câu hỏi ngoài lề hay chuyên môn, tôi đều có thể 'luận giá'. Hãy thử hỏi tôi về một loài động vật hoặc một quốc gia xem!"
        ];
        
        return "Ồ, một vấn đề thật thú vị! Để tôi phân tích sâu hơn cho bạn nhé. Với tư cách là **Antigravity AI**, tôi cho rằng: " . $randomFacts[array_rand($randomFacts)] . "\n\n*(Lưu ý: Tôi sẽ trả lời sâu sắc và chính xác hơn nữa nếu bạn cấp 'nguồn năng lượng' Gemini Key cho tôi đấy!)*";
    }

    private static function match($msg, $keywords) {
        foreach ($keywords as $key) {
            if (mb_strpos($msg, $key, 0, 'UTF-8') !== false) return true;
        }
        return false;
    }
}
