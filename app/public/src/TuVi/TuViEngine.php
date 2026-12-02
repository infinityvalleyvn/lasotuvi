<?php
declare(strict_types=1);

namespace App\TuVi;

use App\Calendar\VietLunarCalendar;

/**
 * Động cơ An Sao Tử Vi chuẩn 100% Tử Vi Đẩu Số Tân Biên (Thái Thứ Lang):
 * - 14 Chính tinh + toàn bộ Phụ tinh, Vòng Thái Tuế, Vòng Lộc Tồn/Bác Sĩ, Vòng Tràng Sinh, Tứ Hóa, Tuần/Triệt
 * - Đại vận, Tiểu hạn, 12 Nguyệt hạn, 9 Sao Lưu + 4 Lưu Tứ Hóa theo năm xem hạn.
 */
final class TuViEngine
{
    public const PALACE_NAMES = [
        'MỆNH', 'PHỤ MẪU', 'PHÚC ĐỨC', 'ĐIỀN TRẠCH', 'QUAN LỘC', 'NÔ BỘC',
        'THIÊN DI', 'TẬT ÁCH', 'TÀI BẠCH', 'TỬ TỨC', 'PHU THÊ', 'HUYNH ĐỆ',
    ];

    public const TU_HOA_TABLE = [
        0 => ['Liêm Trinh', 'Phá Quân', 'Vũ Khúc', 'Thái Dương'], // Giáp
        1 => ['Thiên Cơ', 'Thiên Lương', 'Tử Vi', 'Thái Âm'],     // Ất
        2 => ['Thiên Đồng', 'Thiên Cơ', 'Văn Xương', 'Liêm Trinh'], // Bính
        3 => ['Thái Âm', 'Thiên Đồng', 'Thiên Cơ', 'Cự Môn'],     // Đinh
        4 => ['Tham Lang', 'Thái Âm', 'Hữu Bật', 'Thiên Cơ'],     // Mậu
        5 => ['Vũ Khúc', 'Tham Lang', 'Thiên Lương', 'Văn Khúc'], // Kỷ
        6 => ['Thái Dương', 'Vũ Khúc', 'Thái Âm', 'Thiên Đồng'],  // Canh
        7 => ['Cự Môn', 'Thái Dương', 'Văn Khúc', 'Văn Xương'],   // Tân
        8 => ['Thiên Lương', 'Tử Vi', 'Tả Phụ', 'Vũ Khúc'],       // Nhâm
        9 => ['Phá Quân', 'Cự Môn', 'Thái Âm', 'Tham Lang'],      // Quý
    ];

    public static function generate(array $input, ?int $viewYear = null, ?int $viewMonth = null, ?int $viewDay = null): array
    {
        $gender = strtoupper((string) ($input['gender'] ?? 'M')) === 'F' ? 'F' : 'M';
        $isMale = ($gender === 'M');
        $fullName = trim((string) ($input['full_name'] ?? 'Vô Danh'));
        if ($fullName === '') {
            $fullName = 'Vô Danh';
        }

        $cal = VietLunarCalendar::resolveBirthDateTime($input);
        $lunarDay = $cal['lunar']['day'];
        $lunarYear = $cal['lunar']['year'];
        $effectiveMonth = $cal['lunar']['effective_month'];
        $yearStem = $cal['year_stem'];
        $yearBranch = $cal['year_branch'];
        $hourBranch = $cal['hour_branch'];
        $janStem = $cal['jan_stem'];

        if ($viewYear === null || $viewYear <= 0) {
            $viewYear = (int) ($input['default_view_year'] ?? date('Y'));
        }

        if ($viewMonth === null || $viewDay === null) {
            $todayLunar = VietLunarCalendar::convertSolar2Lunar((int) date('d'), (int) date('m'), (int) date('Y'), 7.0);
            if ($viewMonth === null) {
                $viewMonth = (int) $todayLunar['month'];
            }
            if ($viewDay === null) {
                $viewDay = (int) $todayLunar['day'];
            }
        }
        $viewMonth = max(1, min(12, (int) $viewMonth));
        $viewDay = max(1, min(30, (int) $viewDay));

        // Âm Dương thuận nghịch lý
        $isYangStem = ($yearStem % 2 === 0);
        $direction = (($isYangStem && $isMale) || (!$isYangStem && !$isMale)) ? 1 : -1;
        $amDuongLabel = ($isYangStem ? 'Dương ' : 'Âm ') . ($isMale ? 'Nam' : 'Nữ');
        $amDuongFlow = ($direction === 1) ? 'Âm Dương thuận lý' : 'Âm Dương nghịch lý';

        // Mệnh & Thân
        $menhPos = VietLunarCalendar::mod(2 + ($effectiveMonth - 1) - $hourBranch, 12);
        $thanPos = VietLunarCalendar::mod(2 + ($effectiveMonth - 1) + $hourBranch, 12);

        // Thiên Can 12 cung Địa bàn
        $palaceStems = [];
        for ($b = 0; $b < 12; $b++) {
            $palaceStems[$b] = VietLunarCalendar::mod($janStem + VietLunarCalendar::mod($b - 2, 12), 10);
        }

        // Nạp Âm & Định Cục
        $napAm = NapAmData::getNapAm($yearStem, $yearBranch);
        $cuc = NapAmData::getCucFromPalace($palaceStems[$menhPos], $menhPos);
        $cucNum = $cuc['num'];
        $elementRelation = NapAmData::compareElements($napAm['element'], $cuc['element']);
        $menhChu = NapAmData::getMenhChu($menhPos);
        $thanChu = NapAmData::getThanChu($yearBranch);
        $canXuong = NapAmData::calculateCanXuong($yearStem, $yearBranch, $effectiveMonth, $lunarDay, $hourBranch);

        // Khởi tạo 12 cung
        $palaces = [];
        for ($b = 0; $b < 12; $b++) {
            $palaces[$b] = [
                'branch' => $b,
                'branch_name' => VietLunarCalendar::CHI[$b],
                'stem' => $palaceStems[$b],
                'stem_name' => VietLunarCalendar::CAN[$palaceStems[$b]],
                'stem_branch' => VietLunarCalendar::CAN[$palaceStems[$b]] . ' ' . VietLunarCalendar::CHI[$b],
                'name' => '',
                'is_menh' => ($b === $menhPos),
                'is_than' => ($b === $thanPos),
                'dai_van' => 0,
                'is_current_dai_van' => false,
                'is_tieu_han' => false,
                'tieu_han_chi' => '',
                'nguyet_han' => 0,
                'is_selected_month' => false,
                'is_selected_day' => false,
                'main_stars' => [],
                'good_stars' => [],
                'bad_stars' => [],
                'trang_sinh' => '',
                'trang_sinh_obj' => null,
                'luu_stars' => [],
            ];
        }

        // Đặt tên 12 cung & Đại vận
        for ($i = 0; $i < 12; $i++) {
            $b = VietLunarCalendar::mod($menhPos + $i, 12);
            $palaces[$b]['name'] = self::PALACE_NAMES[$i];

            $dvBranch = VietLunarCalendar::mod($menhPos + $direction * $i, 12);
            $palaces[$dvBranch]['dai_van'] = $cucNum + 10 * $i;
        }

        $addStar = static function (int $branch, string $starName, ?string $forceBucket = null) use (&$palaces): void {
            $b = VietLunarCalendar::mod($branch, 12);
            $star = StarCatalog::getStar($starName, $b);
            $bucket = $forceBucket ?? $star['group'];
            if ($bucket === 'main') {
                $palaces[$b]['main_stars'][] = $star;
            } elseif ($bucket === 'trangsinh') {
                $palaces[$b]['trang_sinh'] = $starName;
                $palaces[$b]['trang_sinh_obj'] = $star;
            } elseif ($bucket === 'luu_good' || $bucket === 'luu_bad') {
                $palaces[$b]['luu_stars'][] = $star;
            } elseif ($bucket === 'bad') {
                $palaces[$b]['bad_stars'][] = $star;
            } else {
                $palaces[$b]['good_stars'][] = $star;
            }
        };

        // 1. An 14 Chính tinh
        if ($lunarDay % $cucNum === 0) {
            $q = intdiv($lunarDay, $cucNum);
            $tuViPos = VietLunarCalendar::mod(2 + $q - 1, 12);
        } else {
            $x = $cucNum - ($lunarDay % $cucNum);
            $q = intdiv($lunarDay + $x, $cucNum);
            $base = 2 + $q - 1;
            $tuViPos = ($x % 2 === 1)
                ? VietLunarCalendar::mod($base - $x, 12)
                : VietLunarCalendar::mod($base + $x, 12);
        }

        $tuViGroup = [
            0 => 'Tử Vi',
            -1 => 'Thiên Cơ',
            -3 => 'Thái Dương',
            -4 => 'Vũ Khúc',
            -5 => 'Thiên Đồng',
            -8 => 'Liêm Trinh',
        ];
        $starPositions = [];
        foreach ($tuViGroup as $offset => $name) {
            $pos = VietLunarCalendar::mod($tuViPos + $offset, 12);
            $starPositions[$name] = $pos;
            $addStar($pos, $name, 'main');
        }

        $thienPhuPos = VietLunarCalendar::mod(4 - $tuViPos, 12);
        $thienPhuGroup = [
            0 => 'Thiên Phủ',
            1 => 'Thái Âm',
            2 => 'Tham Lang',
            3 => 'Cự Môn',
            4 => 'Thiên Tướng',
            5 => 'Thiên Lương',
            6 => 'Thất Sát',
            10 => 'Phá Quân',
        ];
        foreach ($thienPhuGroup as $offset => $name) {
            $pos = VietLunarCalendar::mod($thienPhuPos + $offset, 12);
            $starPositions[$name] = $pos;
            $addStar($pos, $name, 'main');
        }

        // 2. An Phụ tinh theo Tháng
        $mOff = $effectiveMonth - 1;
        $taPhuPos = VietLunarCalendar::mod(4 + $mOff, 12);
        $huuBatPos = VietLunarCalendar::mod(10 - $mOff, 12);
        $starPositions['Tả Phụ'] = $taPhuPos;
        $starPositions['Hữu Bật'] = $huuBatPos;
        $addStar($taPhuPos, 'Tả Phụ');
        $addStar($huuBatPos, 'Hữu Bật');
        $addStar(VietLunarCalendar::mod(9 + $mOff, 12), 'Thiên Hình');
        $addStar(VietLunarCalendar::mod(1 + $mOff, 12), 'Thiên Riêu');
        $addStar(VietLunarCalendar::mod(1 + $mOff, 12), 'Thiên Y');
        $addStar(VietLunarCalendar::mod(8 + $mOff, 12), 'Thiên Giải');
        $addStar(VietLunarCalendar::mod(7 + $mOff, 12), 'Địa Giải');

        // 3. An Phụ tinh theo Giờ
        $vanXuongPos = VietLunarCalendar::mod(10 - $hourBranch, 12);
        $vanKhucPos = VietLunarCalendar::mod(4 + $hourBranch, 12);
        $starPositions['Văn Xương'] = $vanXuongPos;
        $starPositions['Văn Khúc'] = $vanKhucPos;
        $addStar($vanXuongPos, 'Văn Xương');
        $addStar($vanKhucPos, 'Văn Khúc');
        $addStar(VietLunarCalendar::mod(11 - $hourBranch, 12), 'Địa Không');
        $addStar(VietLunarCalendar::mod(11 + $hourBranch, 12), 'Địa Kiếp');
        $addStar(VietLunarCalendar::mod(6 + $hourBranch, 12), 'Thai Phụ');
        $addStar(VietLunarCalendar::mod(2 + $hourBranch, 12), 'Phong Cáo');

        // Hỏa Tinh & Linh Tinh
        if (in_array($yearBranch, [2, 6, 10], true)) {
            $hoaStart = 1; $linhStart = 3;
        } elseif (in_array($yearBranch, [8, 0, 4], true)) {
            $hoaStart = 2; $linhStart = 10;
        } elseif (in_array($yearBranch, [5, 9, 1], true)) {
            $hoaStart = 3; $linhStart = 10;
        } else {
            $hoaStart = 9; $linhStart = 10;
        }
        $addStar(VietLunarCalendar::mod($hoaStart + $direction * $hourBranch, 12), 'Hỏa Tinh');
        $addStar(VietLunarCalendar::mod($linhStart - $direction * $hourBranch, 12), 'Linh Tinh');

        // 4. An Phụ tinh theo Ngày
        $addStar(VietLunarCalendar::mod($taPhuPos + $lunarDay - 1, 12), 'Tam Thai');
        $addStar(VietLunarCalendar::mod($huuBatPos - ($lunarDay - 1), 12), 'Bát Tọa');
        $addStar(VietLunarCalendar::mod($vanXuongPos + $lunarDay - 2, 12), 'Ân Quang');
        $addStar(VietLunarCalendar::mod($vanKhucPos - $lunarDay + 2, 12), 'Thiên Quý');

        // 5. An Phụ tinh theo Thiên Can năm sinh
        $locTonMap = [2, 3, 5, 6, 5, 6, 8, 9, 11, 0];
        $locTonPos = $locTonMap[$yearStem];
        $addStar($locTonPos, 'Lộc Tồn');
        $addStar(VietLunarCalendar::mod($locTonPos + 1, 12), 'Kình Dương');
        $addStar(VietLunarCalendar::mod($locTonPos - 1, 12), 'Đà La');
        $addStar(VietLunarCalendar::mod($locTonPos + 8, 12), 'Quốc Ấn');
        $addStar(VietLunarCalendar::mod($locTonPos - 7, 12), 'Đường Phù');

        $bacSiRing = [
            'Bác Sĩ', 'Lực Sĩ', 'Thanh Long', 'Tiểu Hao', 'Tướng Quân', 'Tấu Thư',
            'Phi Liêm', 'Hỷ Thần', 'Bệnh Phù', 'Đại Hao', 'Phục Binh', 'Quan Phủ',
        ];
        foreach ($bacSiRing as $i => $starName) {
            $addStar(VietLunarCalendar::mod($locTonPos + $direction * $i, 12), $starName);
        }

        $khoiMap = [1, 0, 11, 11, 1, 0, 6, 6, 5, 5];
        $vietMap = [7, 8, 9, 9, 7, 8, 2, 2, 3, 3];
        $quanMap = [7, 4, 5, 2, 3, 9, 11, 9, 10, 6];
        $phucMap = [9, 8, 0, 11, 3, 2, 6, 5, 6, 5];
        $luuHaMap = [9, 10, 7, 8, 5, 6, 3, 4, 11, 2];
        $thienTruMap = [5, 6, 0, 5, 6, 8, 2, 6, 9, 10];
        $vanTinhMap = [5, 6, 8, 9, 8, 9, 11, 0, 2, 3];

        $addStar($khoiMap[$yearStem], 'Thiên Khôi');
        $addStar($vietMap[$yearStem], 'Thiên Việt');
        $addStar($quanMap[$yearStem], 'Thiên Quan');
        $addStar($phucMap[$yearStem], 'Thiên Phúc');
        $addStar($luuHaMap[$yearStem], 'Lưu Hà');
        $addStar($thienTruMap[$yearStem], 'Thiên Trù');
        $addStar($vanTinhMap[$yearStem], 'Văn Tinh');

        // Tứ Hóa bản mệnh
        $tuHoaStars = self::TU_HOA_TABLE[$yearStem];
        $tuHoaLabels = ['Hóa Lộc', 'Hóa Quyền', 'Hóa Khoa', 'Hóa Kỵ'];
        foreach ($tuHoaStars as $idx => $targetStar) {
            if (isset($starPositions[$targetStar])) {
                $addStar($starPositions[$targetStar], $tuHoaLabels[$idx]);
            }
        }

        // 6. An Phụ tinh theo Địa Chi năm sinh
        $thaiTueRing = [
            'Thái Tuế', 'Thiếu Dương', 'Tang Môn', 'Thiếu Âm', 'Quan Phù', 'Tử Phù',
            'Tuế Phá', 'Long Đức', 'Bạch Hổ', 'Phúc Đức', 'Điếu Khách', 'Trực Phù',
        ];
        foreach ($thaiTueRing as $i => $starName) {
            $addStar(VietLunarCalendar::mod($yearBranch + $i, 12), $starName);
        }

        $addStar(VietLunarCalendar::mod($yearBranch + 1, 12), 'Thiên Không');
        $addStar(VietLunarCalendar::mod(4 + $yearBranch, 12), 'Long Trì');
        $addStar(VietLunarCalendar::mod(10 - $yearBranch, 12), 'Phượng Các');
        $addStar(VietLunarCalendar::mod(10 - $yearBranch, 12), 'Giải Thần');
        $addStar(VietLunarCalendar::mod(6 - $yearBranch, 12), 'Thiên Khốc');
        $addStar(VietLunarCalendar::mod(6 + $yearBranch, 12), 'Thiên Hư');
        $addStar(VietLunarCalendar::mod(9 + $yearBranch, 12), 'Thiên Đức');
        $addStar(VietLunarCalendar::mod(5 + $yearBranch, 12), 'Nguyệt Đức');
        $addStar(VietLunarCalendar::mod(3 - $yearBranch, 12), 'Hồng Loan');
        $addStar(VietLunarCalendar::mod(9 - $yearBranch, 12), 'Thiên Hỷ');

        // Cô Thần, Quả Tú
        if (in_array($yearBranch, [11, 0, 1], true)) {
            $coPos = 2; $quaPos = 10;
        } elseif (in_array($yearBranch, [2, 3, 4], true)) {
            $coPos = 5; $quaPos = 1;
        } elseif (in_array($yearBranch, [5, 6, 7], true)) {
            $coPos = 8; $quaPos = 4;
        } else {
            $coPos = 11; $quaPos = 7;
        }
        $addStar($coPos, 'Cô Thần');
        $addStar($quaPos, 'Quả Tú');

        // Đào Hoa, Thiên Mã, Kiếp Sát, Hoa Cái theo Tam hợp Chi năm
        if (in_array($yearBranch, [2, 6, 10], true)) {
            $daoPos = 3; $maPos = 8; $kiepSatPos = 11; $hoaCaiPos = 10;
        } elseif (in_array($yearBranch, [8, 0, 4], true)) {
            $daoPos = 9; $maPos = 2; $kiepSatPos = 5; $hoaCaiPos = 4;
        } elseif (in_array($yearBranch, [5, 9, 1], true)) {
            $daoPos = 6; $maPos = 11; $kiepSatPos = 2; $hoaCaiPos = 1;
        } else {
            $daoPos = 0; $maPos = 5; $kiepSatPos = 8; $hoaCaiPos = 7;
        }
        $addStar($daoPos, 'Đào Hoa');
        $addStar($maPos, 'Thiên Mã');
        $addStar($kiepSatPos, 'Kiếp Sát');
        $addStar($hoaCaiPos, 'Hoa Cái');

        // Phá Toái
        if (in_array($yearBranch, [2, 8, 5, 11], true)) {
            $phaToaiPos = 9;
        } elseif (in_array($yearBranch, [0, 6, 3, 9], true)) {
            $phaToaiPos = 5;
        } else {
            $phaToaiPos = 1;
        }
        $addStar($phaToaiPos, 'Phá Toái');

        // Thiên Tài, Thiên Thọ, Đẩu Quân, Thiên Thương, Thiên Sứ, Thiên La, Địa Võng
        $addStar(VietLunarCalendar::mod($menhPos + $yearBranch, 12), 'Thiên Tài');
        $addStar(VietLunarCalendar::mod($thanPos + $yearBranch, 12), 'Thiên Thọ');
        $addStar(VietLunarCalendar::mod($yearBranch - ($effectiveMonth - 1) + $hourBranch, 12), 'Đẩu Quân');
        $addStar(VietLunarCalendar::mod($menhPos + 5, 12), 'Thiên Thương');
        $addStar(VietLunarCalendar::mod($menhPos + 7, 12), 'Thiên Sứ');
        $addStar(4, 'Thiên La');
        $addStar(10, 'Địa Võng');

        // 7. Vòng Tràng Sinh
        $tsStart = match ($cucNum) {
            2, 5 => 8,
            3 => 11,
            4 => 5,
            default => 2,
        };
        $tsRing = [
            'Tràng Sinh', 'Mộc Dục', 'Quan Đới', 'Lâm Quan', 'Đế Vượng', 'Suy',
            'Bệnh', 'Tử', 'Mộ', 'Tuyệt', 'Thai', 'Dưỡng',
        ];
        foreach ($tsRing as $i => $starName) {
            $addStar(VietLunarCalendar::mod($tsStart + $direction * $i, 12), $starName, 'trangsinh');
        }

        // 8. Tuần & Triệt
        $trietPairs = [[8, 9], [6, 7], [4, 5], [2, 3], [0, 1]];
        $triet = $trietPairs[$yearStem % 5];
        $tuanStart = VietLunarCalendar::mod($yearBranch + (10 - $yearStem), 12);
        $tuan = [$tuanStart, VietLunarCalendar::mod($tuanStart + 1, 12)];

        // 9. Vận hạn theo Năm xem hạn ($viewYear)
        $viewYearStem = VietLunarCalendar::mod($viewYear + 6, 10);
        $viewYearBranch = VietLunarCalendar::mod($viewYear + 8, 12);
        $lunarAge = $viewYear - $lunarYear + 1;

        // Đánh dấu Đại vận hiện tại
        $currentDaiVanPalace = null;
        foreach ($palaces as $b => $p) {
            if ($lunarAge >= $p['dai_van'] && $lunarAge < ($p['dai_van'] + 10)) {
                $palaces[$b]['is_current_dai_van'] = true;
                $currentDaiVanPalace = $b;
                break;
            }
        }

        // Tiểu hạn
        if (in_array($yearBranch, [2, 6, 10], true)) {
            $thStart = 4;
        } elseif (in_array($yearBranch, [8, 0, 4], true)) {
            $thStart = 10;
        } elseif (in_array($yearBranch, [5, 9, 1], true)) {
            $thStart = 7;
        } else {
            $thStart = 1;
        }
        $thSteps = VietLunarCalendar::mod($viewYearBranch - $yearBranch, 12);
        $tieuHanPos = VietLunarCalendar::mod($thStart + ($isMale ? $thSteps : -$thSteps), 12);
        $palaces[$tieuHanPos]['is_tieu_han'] = true;

        // Gắn nhãn Chi Tiểu hạn cho cả 12 cung (dễ tra cứu mọi năm)
        for ($i = 0; $i < 12; $i++) {
            $targetChi = VietLunarCalendar::mod($yearBranch + $i, 12);
            $targetPalace = VietLunarCalendar::mod($thStart + ($isMale ? $i : -$i), 12);
            $palaces[$targetPalace]['tieu_han_chi'] = VietLunarCalendar::CHI[$targetChi];
        }

        // 12 Nguyệt hạn (Tháng 1 tại vị trí Tiểu hạn - (Tháng - 1) + Giờ)
        $thang1Pos = VietLunarCalendar::mod($tieuHanPos - ($effectiveMonth - 1) + $hourBranch, 12);
        for ($m = 1; $m <= 12; $m++) {
            $mPos = VietLunarCalendar::mod($thang1Pos + $m - 1, 12);
            $palaces[$mPos]['nguyet_han'] = $m;
        }
        $nguyetHanPos = VietLunarCalendar::mod($thang1Pos + ($viewMonth - 1), 12);
        $palaces[$nguyetHanPos]['is_selected_month'] = true;

        // Nhật hạn (Khởi Mùng 1 tại cung Nguyệt hạn, đi thuận chiều kim đồng hồ mỗi cung 1 ngày)
        $nhatHanPos = VietLunarCalendar::mod($nguyetHanPos + ($viewDay - 1), 12);
        $palaces[$nhatHanPos]['is_selected_day'] = true;

        $formatPalaceLabel = static function (int $branch) use ($palaces): string {
            $p = $palaces[$branch];
            return $p['name'] . ' (' . $p['branch_name'] . ')';
        };
        if ($currentDaiVanPalace !== null) {
            $dvStart = (int) $palaces[$currentDaiVanPalace]['dai_van'];
            $currentDaiVanLabel = $formatPalaceLabel($currentDaiVanPalace);
            $currentDaiVanRange = $dvStart . '–' . ($dvStart + 9) . 't';
        } else {
            $currentDaiVanLabel = 'Đồng hạn';
            $currentDaiVanRange = '< ' . $cucNum . 't';
        }
        $tieuHanLabel = $formatPalaceLabel($tieuHanPos);
        $nguyetHanLabel = $formatPalaceLabel($nguyetHanPos);
        $nhatHanLabel = $formatPalaceLabel($nhatHanPos);

        // 10. 9 Sao Lưu theo năm xem hạn
        $addStar($viewYearBranch, 'L. Thái Tuế', 'luu_bad');
        $addStar(VietLunarCalendar::mod($viewYearBranch + 2, 12), 'L. Tang Môn', 'luu_bad');
        $addStar(VietLunarCalendar::mod($viewYearBranch + 8, 12), 'L. Bạch Hổ', 'luu_bad');
        $addStar(VietLunarCalendar::mod(6 - $viewYearBranch, 12), 'L. Thiên Khốc', 'luu_bad');
        $addStar(VietLunarCalendar::mod(6 + $viewYearBranch, 12), 'L. Thiên Hư', 'luu_bad');

        if (in_array($viewYearBranch, [2, 6, 10], true)) {
            $luuMaPos = 8;
        } elseif (in_array($viewYearBranch, [8, 0, 4], true)) {
            $luuMaPos = 2;
        } elseif (in_array($viewYearBranch, [5, 9, 1], true)) {
            $luuMaPos = 11;
        } else {
            $luuMaPos = 5;
        }
        $addStar($luuMaPos, 'L. Thiên Mã', 'luu_good');

        $luuLocPos = $locTonMap[$viewYearStem];
        $addStar($luuLocPos, 'L. Lộc Tồn', 'luu_good');
        $addStar(VietLunarCalendar::mod($luuLocPos + 1, 12), 'L. Kình Dương', 'luu_bad');
        $addStar(VietLunarCalendar::mod($luuLocPos - 1, 12), 'L. Đà La', 'luu_bad');

        // 11. 4 Lưu Tứ Hóa theo Thiên Can năm xem hạn
        $luuTuHoaStars = self::TU_HOA_TABLE[$viewYearStem];
        $luuTuHoaLabels = ['L. Hóa Lộc', 'L. Hóa Quyền', 'L. Hóa Khoa', 'L. Hóa Kỵ'];
        foreach ($luuTuHoaStars as $idx => $targetStar) {
            if (isset($starPositions[$targetStar])) {
                $bucket = ($idx === 3) ? 'luu_bad' : 'luu_good';
                $addStar($starPositions[$targetStar], $luuTuHoaLabels[$idx], $bucket);
            }
        }

        // Chính tinh thủ Mệnh
        $menhMainNames = array_map(
            static fn(array $s): string => $s['name'] . ($s['brightness'] !== '' ? " ({$s['brightness']})" : ''),
            $palaces[$menhPos]['main_stars']
        );
        $menhMainText = !empty($menhMainNames) ? implode(', ', $menhMainNames) : 'Vô Chính Diệu';

        return [
            'meta' => [
                'full_name' => $fullName,
                'gender' => $gender,
                'gender_label' => $isMale ? 'Nam' : 'Nữ',
                'am_duong_label' => $amDuongLabel,
                'am_duong_flow' => $amDuongFlow,
                'direction' => $direction,
                'solar' => $cal['solar'],
                'orig_solar' => $cal['orig_solar'],
                'orig_lunar' => $cal['orig_lunar'],
                'lunar' => $cal['lunar'],
                'is_late_rat' => $cal['is_late_rat'],
                'input_time_text' => sprintf('%02d:%02d', $cal['input_hour'], $cal['input_minute']),
                'hour_label' => $cal['hour_label'],
                'hour_range' => $cal['hour_range'],
                'day_label' => $cal['day_label'],
                'month_label' => $cal['month_label'],
                'year_label' => $cal['year_label'],
                'nap_am' => $napAm['name'],
                'nap_am_element' => $napAm['element'],
                'cuc_num' => $cucNum,
                'cuc_name' => $cuc['name'],
                'cuc_element' => $cuc['element'],
                'element_relation' => $elementRelation,
                'menh_chu' => $menhChu,
                'than_chu' => $thanChu,
                'can_xuong' => $canXuong,
                'menh_pos' => $menhPos,
                'than_pos' => $thanPos,
                'menh_main_stars_text' => $menhMainText,
                'special_notes' => $cal['special_notes'],
                'view_year' => $viewYear,
                'view_year_label' => VietLunarCalendar::CAN[$viewYearStem] . ' ' . VietLunarCalendar::CHI[$viewYearBranch],
                'view_month' => $viewMonth,
                'view_day' => $viewDay,
                'lunar_age' => $lunarAge,
                'current_dai_van_pos' => $currentDaiVanPalace,
                'current_dai_van_label' => $currentDaiVanLabel,
                'current_dai_van_range' => $currentDaiVanRange,
                'tieu_han_pos' => $tieuHanPos,
                'tieu_han_label' => $tieuHanLabel,
                'thang1_pos' => $thang1Pos,
                'nguyet_han_pos' => $nguyetHanPos,
                'nguyet_han_label' => $nguyetHanLabel,
                'nhat_han_pos' => $nhatHanPos,
                'nhat_han_label' => $nhatHanLabel,
                'tuan' => $tuan,
                'triet' => $triet,
            ],
            'palaces' => $palaces,
        ];
    }

    /**
     * Tóm tắt dữ liệu lá số thành JSON/Text gọn sạch để gửi cho Gemini phân tích chính xác.
     */
    public static function buildPromptContext(array $chart): string
    {
        $m = $chart['meta'];
        $lines = [];
        $lines[] = "HỌ TÊN: {$m['full_name']} | GIỚI TÍNH: {$m['gender_label']} ({$m['am_duong_label']}, {$m['am_duong_flow']})";
        $lines[] = sprintf(
            "SINH DƯƠNG LỊCH: %02d/%02d/%04d lúc %s | ÂM LỊCH AN SAO: %02d/%02d/%04d%s (Tháng an sao: %d)",
            $m['orig_solar']['day'], $m['orig_solar']['month'], $m['orig_solar']['year'], $m['input_time_text'],
            $m['lunar']['day'], $m['lunar']['month'], $m['lunar']['year'],
            $m['lunar']['leap'] ? ' (Nhuận)' : '',
            $m['lunar']['effective_month']
        );
        $lines[] = "TỨ TRỤ: Năm {$m['year_label']}, Tháng {$m['month_label']}, Ngày {$m['day_label']}, Giờ {$m['hour_label']}";
        $lines[] = "BẢN MỆNH: {$m['nap_am']} | CỤC: {$m['cuc_name']} | QUAN HỆ: {$m['element_relation']}";
        $lines[] = "MỆNH CHỦ: {$m['menh_chu']} | THÂN CHỦ: {$m['than_chu']} | MỆNH TẠI: " . VietLunarCalendar::CHI[$m['menh_pos']] . " | THÂN TẠI: " . VietLunarCalendar::CHI[$m['than_pos']];
        $lines[] = "NĂM XEM HẠN: {$m['view_year']} ({$m['view_year_label']}) - {$m['lunar_age']} tuổi Âm lịch";
        $lines[] = "TUẦN TẠI: " . VietLunarCalendar::CHI[$m['tuan'][0]] . '-' . VietLunarCalendar::CHI[$m['tuan'][1]]
            . " | TRIỆT TẠI: " . VietLunarCalendar::CHI[$m['triet'][0]] . '-' . VietLunarCalendar::CHI[$m['triet'][1]];
        if (!empty($m['special_notes'])) {
            $lines[] = "GHI CHÚ ĐẶC BIỆT: " . implode(' ; ', $m['special_notes']);
        }
        $lines[] = "--- CHI TIẾT 12 CUNG ---";

        for ($i = 0; $i < 12; $i++) {
            $b = VietLunarCalendar::mod($m['menh_pos'] + $i, 12);
            $p = $chart['palaces'][$b];
            $tags = [];
            if ($p['is_than']) {
                $tags[] = 'Cư THÂN';
            }
            if ($p['is_current_dai_van']) {
                $tags[] = 'ĐẠI VẬN HIỆN TẠI';
            }
            if ($p['is_tieu_han']) {
                $tags[] = 'TIỂU HẠN NĂM ' . $m['view_year'];
            }
            if (in_array($b, $m['tuan'], true)) {
                $tags[] = 'Tuần';
            }
            if (in_array($b, $m['triet'], true)) {
                $tags[] = 'Triệt';
            }
            $tagStr = !empty($tags) ? ' [' . implode(', ', $tags) . ']' : '';

            $main = array_map(
                static fn(array $s): string => $s['name'] . ($s['brightness'] !== '' ? "({$s['brightness']})" : ''),
                $p['main_stars']
            );
            $good = array_map(
                static fn(array $s): string => $s['name'] . ($s['brightness'] !== '' ? "({$s['brightness']})" : ''),
                $p['good_stars']
            );
            $bad = array_map(
                static fn(array $s): string => $s['name'] . ($s['brightness'] !== '' ? "({$s['brightness']})" : ''),
                $p['bad_stars']
            );
            $luu = array_map(static fn(array $s): string => $s['name'], $p['luu_stars']);

            $lines[] = sprintf(
                "• %s (%s) | ĐV %d | Nguyệt hạn Th.%d%s:\n  Chính tinh: %s\n  Cát tinh: %s\n  Hung/Sát tinh: %s\n  Tràng Sinh: %s | Sao Lưu %d: %s",
                $p['name'],
                $p['stem_branch'],
                $p['dai_van'],
                $p['nguyet_han'],
                $tagStr,
                !empty($main) ? implode(', ', $main) : 'Vô Chính Diệu',
                !empty($good) ? implode(', ', $good) : 'Không',
                !empty($bad) ? implode(', ', $bad) : 'Không',
                $p['trang_sinh'],
                $m['view_year'],
                !empty($luu) ? implode(', ', $luu) : 'Không'
            );
        }

        return implode("\n", $lines);
    }
}
