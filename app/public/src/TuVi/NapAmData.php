<?php
declare(strict_types=1);

namespace App\TuVi;

use App\Calendar\VietLunarCalendar;

/**
 * Dữ liệu Lục Thập Hoa Giáp Nạp Âm, Định Cục, Mệnh Chủ, Thân Chủ,
 * Sinh khắc Ngũ hành và Cân Xương Tính Số (Lượng Chỉ).
 */
final class NapAmData
{
    /**
     * 30 cặp Nạp Âm cho 60 Hoa Giáp (index = floor(sexagenaryIndex / 2)).
     */
    private const NAP_AM_30 = [
        ['Hải Trung Kim', 'Kim'],
        ['Lư Trung Hỏa', 'Hỏa'],
        ['Đại Lâm Mộc', 'Mộc'],
        ['Lộ Bàng Thổ', 'Thổ'],
        ['Kiếm Phong Kim', 'Kim'],
        ['Sơn Đầu Hỏa', 'Hỏa'],
        ['Giản Hạ Thủy', 'Thủy'],
        ['Thành Đầu Thổ', 'Thổ'],
        ['Bạch Lạp Kim', 'Kim'],
        ['Dương Liễu Mộc', 'Mộc'],
        ['Tuyền Trung Thủy', 'Thủy'],
        ['Ốc Thượng Thổ', 'Thổ'],
        ['Tích Lịch Hỏa', 'Hỏa'],
        ['Tùng Bách Mộc', 'Mộc'],
        ['Trường Lưu Thủy', 'Thủy'],
        ['Sa Trung Kim', 'Kim'],
        ['Sơn Hạ Hỏa', 'Hỏa'],
        ['Bình Địa Mộc', 'Mộc'],
        ['Bích Thượng Thổ', 'Thổ'],
        ['Kim Bạch Kim', 'Kim'],
        ['Phúc Đăng Hỏa', 'Hỏa'],
        ['Thiên Hà Thủy', 'Thủy'],
        ['Đại Trạch Thổ', 'Thổ'],
        ['Thoa Xuyến Kim', 'Kim'],
        ['Tang Đố Mộc', 'Mộc'],
        ['Đại Khê Thủy', 'Thủy'],
        ['Sa Trung Thổ', 'Thổ'],
        ['Thiên Thượng Hỏa', 'Hỏa'],
        ['Thạch Lựu Mộc', 'Mộc'],
        ['Đại Hải Thủy', 'Thủy'],
    ];

    /**
     * Bảng trọng lượng (đơn vị: Chỉ, 1 Lượng = 10 Chỉ) theo 60 Hoa Giáp (theo chuẩn Cân Xương cổ).
     */
    private const YEAR_WEIGHT_CHI = [
        0 => 12, 1 => 9, 2 => 6, 3 => 7, 4 => 12, 5 => 5, 6 => 9, 7 => 8, 8 => 7, 9 => 8,
        10 => 15, 11 => 9, 12 => 16, 13 => 8, 14 => 8, 15 => 19, 16 => 12, 17 => 6, 18 => 8, 19 => 7,
        20 => 5, 21 => 15, 22 => 6, 23 => 16, 24 => 15, 25 => 7, 26 => 9, 27 => 12, 28 => 10, 29 => 7,
        30 => 15, 31 => 6, 32 => 5, 33 => 14, 34 => 14, 35 => 9, 36 => 7, 37 => 7, 38 => 9, 39 => 12,
        40 => 8, 41 => 7, 42 => 13, 43 => 5, 44 => 14, 45 => 5, 46 => 9, 47 => 17, 48 => 5, 49 => 7,
        50 => 12, 51 => 8, 52 => 8, 53 => 6, 54 => 19, 55 => 6, 56 => 8, 57 => 16, 58 => 10, 59 => 7,
    ];

    private const MONTH_WEIGHT_CHI = [
        1 => 6, 2 => 7, 3 => 18, 4 => 9, 5 => 5, 6 => 16,
        7 => 9, 8 => 15, 9 => 18, 10 => 8, 11 => 9, 12 => 5,
    ];

    private const DAY_WEIGHT_CHI = [
        1 => 5, 2 => 10, 3 => 8, 4 => 15, 5 => 16, 6 => 15, 7 => 8, 8 => 16, 9 => 8, 10 => 16,
        11 => 9, 12 => 17, 13 => 8, 14 => 17, 15 => 10, 16 => 8, 17 => 9, 18 => 18, 19 => 5, 20 => 15,
        21 => 10, 22 => 9, 23 => 8, 24 => 9, 25 => 15, 26 => 18, 27 => 7, 28 => 8, 29 => 16, 30 => 6,
    ];

    private const HOUR_WEIGHT_CHI = [
        0 => 16, 1 => 6, 2 => 7, 3 => 10, 4 => 9, 5 => 16,
        6 => 10, 7 => 8, 8 => 8, 9 => 9, 10 => 6, 11 => 6,
    ];

    /**
     * Chỉ số Lục Thập Hoa Giáp (0..59) từ Can (0..9) và Chi (0..11).
     */
    public static function getSexagenaryIndex(int $stem, int $branch): int
    {
        for ($i = 0; $i < 60; $i++) {
            if (($i % 10) === $stem && ($i % 12) === $branch) {
                return $i;
            }
        }
        return 0;
    }

    public static function getNapAm(int $stem, int $branch): array
    {
        $idx = self::getSexagenaryIndex($stem, $branch);
        $pair = self::NAP_AM_30[intdiv($idx, 2)] ?? ['Hải Trung Kim', 'Kim'];
        return [
            'name' => $pair[0],
            'element' => $pair[1],
        ];
    }

    public static function getCucFromPalace(int $stem, int $branch): array
    {
        $val = ((intdiv($stem, 2) + intdiv($branch % 6, 2)) % 5) + 1;
        return match ($val) {
            1 => ['num' => 4, 'name' => 'Kim Tứ Cục', 'element' => 'Kim'],
            2 => ['num' => 2, 'name' => 'Thủy Nhị Cục', 'element' => 'Thủy'],
            3 => ['num' => 6, 'name' => 'Hỏa Lục Cục', 'element' => 'Hỏa'],
            4 => ['num' => 5, 'name' => 'Thổ Ngũ Cục', 'element' => 'Thổ'],
            default => ['num' => 3, 'name' => 'Mộc Tam Cục', 'element' => 'Mộc'],
        };
    }

    public static function getMenhChu(int $menhBranch): string
    {
        return match (VietLunarCalendar::mod($menhBranch, 12)) {
            0 => 'Tham Lang',
            1, 11 => 'Cự Môn',
            2, 10 => 'Lộc Tồn',
            3, 9 => 'Văn Khúc',
            4, 8 => 'Liêm Trinh',
            5, 7 => 'Vũ Khúc',
            default => 'Phá Quân',
        };
    }

    public static function getThanChu(int $yearBranch): string
    {
        return match (VietLunarCalendar::mod($yearBranch, 12)) {
            0 => 'Linh Tinh',
            1, 7 => 'Thiên Tướng',
            2, 8 => 'Thiên Lương',
            3, 9 => 'Thiên Đồng',
            4, 10 => 'Văn Xương',
            5, 11 => 'Thiên Cơ',
            default => 'Hỏa Tinh',
        };
    }

    public static function compareElements(string $menhEl, string $cucEl): string
    {
        if ($menhEl === $cucEl) {
            return 'Cục Mệnh bình hòa';
        }
        $sinh = [
            'Kim' => 'Thủy',
            'Thủy' => 'Mộc',
            'Mộc' => 'Hỏa',
            'Hỏa' => 'Thổ',
            'Thổ' => 'Kim',
        ];
        $khac = [
            'Kim' => 'Mộc',
            'Mộc' => 'Thổ',
            'Thổ' => 'Thủy',
            'Thủy' => 'Hỏa',
            'Hỏa' => 'Kim',
        ];
        if (($sinh[$cucEl] ?? '') === $menhEl) {
            return 'Cục sinh Mệnh (thuận lợi)';
        }
        if (($sinh[$menhEl] ?? '') === $cucEl) {
            return 'Mệnh sinh Cục (hao lực)';
        }
        if (($khac[$menhEl] ?? '') === $cucEl) {
            return 'Mệnh khắc Cục (chế ngự)';
        }
        if (($khac[$cucEl] ?? '') === $menhEl) {
            return 'Cục khắc Mệnh (áp lực)';
        }
        return 'Cục Mệnh bình hòa';
    }

    public static function calculateCanXuong(
        int $yearStem,
        int $yearBranch,
        int $lunarMonth,
        int $lunarDay,
        int $hourBranch
    ): array {
        $yearIdx = self::getSexagenaryIndex($yearStem, $yearBranch);
        $totalChi = (self::YEAR_WEIGHT_CHI[$yearIdx] ?? 8)
            + (self::MONTH_WEIGHT_CHI[$lunarMonth] ?? 8)
            + (self::DAY_WEIGHT_CHI[$lunarDay] ?? 8)
            + (self::HOUR_WEIGHT_CHI[$hourBranch] ?? 8);

        $luong = intdiv($totalChi, 10);
        $chi = $totalChi % 10;
        $label = $luong . ' lượng ' . $chi . ' chỉ';

        $comment = match (true) {
            $totalChi < 28 => 'Số vất vả buổi thiếu thời, tự lập phương xa mới yên ổn.',
            $totalChi < 36 => 'Số trung bình khá, chăm chỉ tích lũy thì trung vận hanh thông.',
            $totalChi < 45 => 'Số có lộc, khéo xoay sở, hậu vận vững vàng đủ đầy.',
            $totalChi < 55 => 'Số quý hiển, có uy tín và tài lộc dồi dào từ trung vận.',
            default => 'Số đại phú đại quý, phúc thọ song toàn.',
        };

        return [
            'total_chi' => $totalChi,
            'luong' => $luong,
            'chi' => $chi,
            'label' => $label,
            'comment' => $comment,
        ];
    }
}
