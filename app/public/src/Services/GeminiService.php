<?php
declare(strict_types=1);

namespace App\Services;

use App\TuVi\TuViEngine;

/**
 * Tích hợp Google Gemini REST API để phân tích lá số Tử Vi chuẩn Tân Biên.
 */
final class GeminiService
{
    private const PRESETS = [
        'overview' => 'Hãy phân tích tổng quan lá số này theo trường phái Tử Vi Đẩu Số Tân Biên (Thái Thứ Lang): đánh giá Cục - Mệnh, Âm Dương thuận nghịch, bố cục Mệnh - Thân - Quan - Tài - Di, cách cục nổi bật, điểm mạnh, điểm cần lưu ý.',
        'year_forecast' => 'Hãy luận giải chi tiết vận hạn năm xem hạn đang chọn: xét sự tương tác giữa Đại vận hiện tại, Tiểu hạn, Lưu Tứ Hóa và 9 Sao Lưu với nguyên cục; chỉ rõ cơ hội, rủi ro và các tháng Âm lịch trọng yếu cần lưu tâm.',
        'career_wealth' => 'Hãy tập trung luận giải chuyên sâu cung Quan Lộc, Tài Bạch và Thiên Di của lá số: định hướng nghề nghiệp phù hợp, cách kiếm và giữ tài lộc, thời điểm thuận lợi phát triển.',
        'love_family' => 'Hãy luận giải cung Phu Thê, Tử Tức và Phúc Đức của lá số: đặc điểm nhân duyên, hôn phối, sự hòa hợp gia đạo và cách hóa giải xung khắc nếu có.',
        'client_draft' => 'Hãy viết một bản "Lời luận giải gửi khách hàng" lịch sự, thấu cảm, súc tích, dễ hiểu (chia gạch đầu dòng rõ ràng: Tổng quan tính cách & thế mạnh, Định hướng công việc & tài chính, Lưu ý vận hạn năm xem và Lời khuyên hành động) để gửi cho đương số.',
    ];

    public static function analyze(array $chartData, string $preset = 'overview', string $customPrompt = ''): array
    {
        $repo = new ChartRepository();
        $apiKey = trim($repo->getRawSetting('gemini_api_key', ''));
        if ($apiKey === '') {
            return [
                'ok' => false,
                'error' => 'Chưa cấu hình Google Gemini API Key. Vui lòng vào mục Cài đặt để nhập API Key.',
            ];
        }

        if (!function_exists('curl_init')) {
            return [
                'ok' => false,
                'error' => 'Máy chủ PHP chưa bật extension cURL.',
            ];
        }

        $model = trim($repo->getRawSetting('gemini_model', 'gemini-2.5-flash'));
        if ($model === '' || !preg_match('/^[a-zA-Z0-9._-]+$/', $model)) {
            $model = 'gemini-2.5-flash';
        }

        $chartContext = TuViEngine::buildPromptContext($chartData);
        $question = trim($customPrompt);
        if ($question === '') {
            $question = self::PRESETS[$preset] ?? self::PRESETS['overview'];
        }

        $systemInstruction = implode("\n", [
            'Bạn là chuyên gia nghiên cứu và tư vấn Tử Vi Đẩu Số theo chuẩn sách "Tử Vi Đẩu Số Tân Biên" (Vân Đằng Thái Thứ Lang).',
            'Nguyên tắc bắt buộc:',
            '1. Chỉ luận giải dựa trên dữ liệu 12 cung, độ sáng sao (M/V/Đ/B/H), Tuần/Triệt, Tứ Hóa, Đại vận, Tiểu hạn, Sao Lưu và Lưu Tứ Hóa được cung cấp bên dưới. Tuyệt đối không bịa thêm sao không có trong lá số.',
            '2. Luận giải theo tư duy Tam phương Tứ chính, Giáp cung, Nhị hợp và sự tương tác giữa Chính tinh - Phụ tinh - Sát tinh.',
            '3. Trình bày tiếng Việt rõ ràng, mạch lạc, có cấu trúc đề mục dễ đọc, khách quan, mang tính định hướng tích cực.',
        ]);

        $userContent = "DỮ LIỆU LÁ SỐ ĐẦY ĐỦ:\n" . $chartContext . "\n\nYÊU CẦU LUẬN GIẢI:\n" . $question;

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            rawurlencode($model),
            rawurlencode($apiKey)
        );

        $body = json_encode([
            'systemInstruction' => [
                'parts' => [['text' => $systemInstruction]],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $userContent]],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.6,
                'maxOutputTokens' => 4096,
            ],
        ], JSON_UNESCAPED_UNICODE);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_CONNECTTIMEOUT => 15,
        ]);

        $responseRaw = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($responseRaw === false) {
            return ['ok' => false, 'error' => 'Lỗi kết nối tới Google Gemini: ' . $curlErr];
        }

        $decoded = json_decode($responseRaw, true);
        if ($httpCode >= 400 || !is_array($decoded)) {
            $apiMsg = $decoded['error']['message'] ?? ('HTTP ' . $httpCode);
            return ['ok' => false, 'error' => 'Gemini API trả lỗi: ' . $apiMsg];
        }

        $parts = $decoded['candidates'][0]['content']['parts'] ?? [];
        $text = '';
        foreach ($parts as $part) {
            if (!empty($part['text'])) {
                $text .= $part['text'];
            }
        }
        $text = trim($text);
        if ($text === '') {
            return ['ok' => false, 'error' => 'Gemini không trả về nội dung luận giải.'];
        }

        return [
            'ok' => true,
            'model' => $model,
            'text' => $text,
        ];
    }
}
