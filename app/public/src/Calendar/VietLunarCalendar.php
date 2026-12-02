<?php
declare(strict_types=1);

namespace App\Calendar;

/**
 * Chuyển đổi Dương lịch <-> Âm lịch Việt Nam (múi giờ UTC+7)
 * theo thuật toán thiên văn Hồ Ngọc Đức và quy tắc Dạ Tý / Tháng nhuận Thái Thứ Lang.
 */
final class VietLunarCalendar
{
    public const CAN = ['Giáp', 'Ất', 'Bính', 'Đinh', 'Mậu', 'Kỷ', 'Canh', 'Tân', 'Nhâm', 'Quý'];
    public const CHI = ['Tý', 'Sửu', 'Dần', 'Mão', 'Thìn', 'Tỵ', 'Ngọ', 'Mùi', 'Thân', 'Dậu', 'Tuất', 'Hợi'];
    public const HOUR_RANGES = [
        0 => '23:00–00:59',
        1 => '01:00–02:59',
        2 => '03:00–04:59',
        3 => '05:00–06:59',
        4 => '07:00–08:59',
        5 => '09:00–10:59',
        6 => '11:00–12:59',
        7 => '13:00–14:59',
        8 => '15:00–16:59',
        9 => '17:00–18:59',
        10 => '19:00–20:59',
        11 => '21:00–22:59',
    ];

    public static function mod(int $x, int $m): int
    {
        return (($x % $m) + $m) % $m;
    }

    private static function intFloor(float $d): int
    {
        return (int) floor($d);
    }

    public static function jdFromDate(int $dd, int $mm, int $yy): int
    {
        $a = self::intFloor((14 - $mm) / 12);
        $y = $yy + 4800 - $a;
        $m = $mm + 12 * $a - 3;
        $jd = $dd + self::intFloor((153 * $m + 2) / 5) + 365 * $y
            + self::intFloor($y / 4) - self::intFloor($y / 100) + self::intFloor($y / 400) - 32045;
        if ($jd < 2299161) {
            $jd = $dd + self::intFloor((153 * $m + 2) / 5) + 365 * $y + self::intFloor($y / 4) - 32083;
        }
        return $jd;
    }

    public static function jdToDate(int $jd): array
    {
        if ($jd > 2299160) {
            $a = $jd + 32044;
            $b = self::intFloor((4 * $a + 3) / 146097);
            $c = $a - self::intFloor(($b * 146097) / 4);
        } else {
            $b = 0;
            $c = $jd + 32082;
        }
        $d = self::intFloor((4 * $c + 3) / 1461);
        $e = $c - self::intFloor((1461 * $d) / 4);
        $m = self::intFloor((5 * $e + 2) / 153);
        $day = $e - self::intFloor((153 * $m + 2) / 5) + 1;
        $month = $m + 3 - 12 * self::intFloor($m / 10);
        $year = $b * 100 + $d - 4800 + self::intFloor($m / 10);
        return ['day' => $day, 'month' => $month, 'year' => $year];
    }

    private static function newMoon(int $k): float
    {
        $T = $k / 1236.85;
        $T2 = $T * $T;
        $T3 = $T2 * $T;
        $dr = M_PI / 180.0;
        $Jd1 = 2415020.75933 + 29.53058868 * $k + 0.0001178 * $T2 - 0.000000155 * $T3;
        $Jd1 += 0.00033 * sin((166.56 + 132.87 * $T - 0.009173 * $T2) * $dr);
        $M = 359.2242 + 29.10535608 * $k - 0.0000333 * $T2 - 0.00000347 * $T3;
        $Mpr = 306.0253 + 385.81691806 * $k + 0.0107306 * $T2 + 0.00001236 * $T3;
        $F = 21.2964 + 390.67050646 * $k - 0.0016528 * $T2 - 0.00000239 * $T3;
        $C1 = (0.1734 - 0.000393 * $T) * sin($M * $dr) + 0.0021 * sin(2 * $M * $dr);
        $C1 = $C1 - 0.4068 * sin($Mpr * $dr) + 0.0161 * sin(2 * $Mpr * $dr);
        $C1 = $C1 - 0.0004 * sin(3 * $Mpr * $dr);
        $C1 = $C1 + 0.0104 * sin(2 * $F * $dr) - 0.0051 * sin(($M + $Mpr) * $dr);
        $C1 = $C1 - 0.0074 * sin(($M - $Mpr) * $dr) + 0.0004 * sin((2 * $F + $M) * $dr);
        $C1 = $C1 - 0.0004 * sin((2 * $F - $M) * $dr) - 0.0006 * sin((2 * $F + $Mpr) * $dr);
        $C1 = $C1 + 0.0010 * sin((2 * $F - $Mpr) * $dr) + 0.0005 * sin((2 * $Mpr + $M) * $dr);
        if ($T < -11) {
            $deltat = 0.001 + 0.000839 * $T + 0.0002261 * $T2 - 0.00000845 * $T3 - 0.000000081 * $T * $T3;
        } else {
            $deltat = -0.000278 + 0.000265 * $T + 0.000262 * $T2;
        }
        return $Jd1 + $C1 - $deltat;
    }

    public static function getNewMoonDay(int $k, float $timeZone = 7.0): int
    {
        return self::intFloor(self::newMoon($k) + 0.5 + $timeZone / 24.0);
    }

    private static function sunLongitude(float $jdn): float
    {
        $T = ($jdn - 2451545.0) / 36525.0;
        $T2 = $T * $T;
        $dr = M_PI / 180.0;
        $M = 357.52910 + 35999.05030 * $T - 0.0001559 * $T2 - 0.00000048 * $T * $T2;
        $L0 = 280.46645 + 36000.76983 * $T + 0.0003032 * $T2;
        $DL = (1.914600 - 0.004817 * $T - 0.000014 * $T2) * sin($dr * $M);
        $DL += (0.019993 - 0.000101 * $T) * sin($dr * 2 * $M) + 0.000290 * sin($dr * 3 * $M);
        $L = $L0 + $DL;
        $L *= $dr;
        $L -= M_PI * 2 * (self::intFloor($L / (M_PI * 2)));
        return $L;
    }

    public static function getSunLongitude(int $dayNumber, float $timeZone = 7.0): int
    {
        return self::intFloor(self::sunLongitude($dayNumber - 0.5 - $timeZone / 24.0) / M_PI * 6.0);
    }

    public static function getLunarMonth11(int $yy, float $timeZone = 7.0): int
    {
        $off = self::jdFromDate(31, 12, $yy) - 2415021;
        $k = self::intFloor($off / 29.530588853);
        $nm = self::getNewMoonDay($k, $timeZone);
        $sunLong = self::getSunLongitude($nm, $timeZone);
        if ($sunLong >= 9) {
            $nm = self::getNewMoonDay($k - 1, $timeZone);
        }
        return $nm;
    }

    public static function getLeapMonthOffset(int $a11, float $timeZone = 7.0): int
    {
        $k = self::intFloor(($a11 - 2415021.076998695) / 29.530588853 + 0.5);
        $last = 0;
        $i = 1;
        $arc = self::getSunLongitude(self::getNewMoonDay($k + $i, $timeZone), $timeZone);
        do {
            $last = $arc;
            $i++;
            $arc = self::getSunLongitude(self::getNewMoonDay($k + $i, $timeZone), $timeZone);
        } while ($arc !== $last && $i < 14);
        return $i - 1;
    }

    public static function convertSolar2Lunar(int $dd, int $mm, int $yy, float $timeZone = 7.0): array
    {
        $dayNumber = self::jdFromDate($dd, $mm, $yy);
        $k = self::intFloor(($dayNumber - 2415021.076998695) / 29.530588853);
        $monthStart = self::getNewMoonDay($k + 1, $timeZone);
        if ($monthStart > $dayNumber) {
            $monthStart = self::getNewMoonDay($k, $timeZone);
        }
        $a11 = self::getLunarMonth11($yy, $timeZone);
        $b11 = $a11;
        if ($a11 >= $monthStart) {
            $lunarYear = $yy;
            $a11 = self::getLunarMonth11($yy - 1, $timeZone);
        } else {
            $lunarYear = $yy + 1;
            $b11 = self::getLunarMonth11($yy + 1, $timeZone);
        }
        $lunarDay = $dayNumber - $monthStart + 1;
        $diff = self::intFloor(($monthStart - $a11) / 29);
        $lunarLeap = false;
        $lunarMonth = $diff + 11;
        if ($b11 - $a11 > 365) {
            $leapMonthDiff = self::getLeapMonthOffset($a11, $timeZone);
            if ($diff >= $leapMonthDiff) {
                $lunarMonth = $diff + 10;
                if ($diff === $leapMonthDiff) {
                    $lunarLeap = true;
                }
            }
        }
        if ($lunarMonth > 12) {
            $lunarMonth -= 12;
        }
        if ($lunarMonth >= 11 && $diff < 4) {
            $lunarYear -= 1;
        }
        return [
            'day' => $lunarDay,
            'month' => $lunarMonth,
            'year' => $lunarYear,
            'leap' => $lunarLeap,
            'jdn' => $dayNumber,
        ];
    }

    public static function convertLunar2Solar(
        int $lunarDay,
        int $lunarMonth,
        int $lunarYear,
        bool $lunarLeap = false,
        float $timeZone = 7.0
    ): array {
        if ($lunarMonth < 11) {
            $a11 = self::getLunarMonth11($lunarYear - 1, $timeZone);
            $b11 = self::getLunarMonth11($lunarYear, $timeZone);
        } else {
            $a11 = self::getLunarMonth11($lunarYear, $timeZone);
            $b11 = self::getLunarMonth11($lunarYear + 1, $timeZone);
        }
        $off = $lunarMonth - 11;
        if ($off < 0) {
            $off += 12;
        }
        if ($b11 - $a11 > 365) {
            $leapOff = self::getLeapMonthOffset($a11, $timeZone);
            $leapMonth = $leapOff - 2;
            if ($leapMonth < 0) {
                $leapMonth += 12;
            }
            if ($lunarLeap && $lunarMonth !== $leapMonth) {
                return ['day' => 0, 'month' => 0, 'year' => 0, 'valid' => false];
            }
            if ($lunarLeap || $off >= $leapOff) {
                $off += 1;
            }
        }
        $k = self::intFloor(0.5 + ($a11 - 2415021.076998695) / 29.530588853);
        $monthStart = self::getNewMoonDay($k + $off, $timeZone);
        $solar = self::jdToDate($monthStart + $lunarDay - 1);
        $solar['valid'] = true;
        $solar['jdn'] = $monthStart + $lunarDay - 1;
        return $solar;
    }

    /**
     * Kiểm tra năm Âm lịch có tháng nhuận nào hay không.
     */
    public static function getLeapMonthOfYear(int $lunarYear, float $timeZone = 7.0): ?int
    {
        $a11 = self::getLunarMonth11($lunarYear - 1, $timeZone);
        $b11 = self::getLunarMonth11($lunarYear, $timeZone);
        if ($b11 - $a11 <= 365) {
            return null;
        }
        $leapOff = self::getLeapMonthOffset($a11, $timeZone);
        $leapMonth = $leapOff - 2;
        if ($leapMonth < 0) {
            $leapMonth += 12;
        }
        return $leapMonth === 0 ? 12 : $leapMonth;
    }

    /**
     * Quy đổi dữ liệu ngày giờ sinh + áp dụng đúng quy tắc Dạ Tý (23h-23h59) & Tháng Nhuận (Thái Thứ Lang).
     */
    public static function resolveBirthDateTime(array $input): array
    {
        $calendarType = ($input['calendar_type'] ?? 'solar') === 'lunar' ? 'lunar' : 'solar';
        $year = (int) ($input['birth_year'] ?? 1990);
        $month = (int) ($input['birth_month'] ?? 1);
        $day = (int) ($input['birth_day'] ?? 1);
        $hour = max(0, min(23, (int) ($input['birth_hour'] ?? 0)));
        $minute = max(0, min(59, (int) ($input['birth_minute'] ?? 0)));
        $lunarIsLeapInput = !empty($input['lunar_is_leap']);

        $isLateRat = ($hour === 23);
        $hourBranch = $isLateRat ? 0 : ($hour === 0 ? 0 : intdiv($hour + 1, 2));
        $notes = [];

        if ($calendarType === 'solar') {
            $origSolar = ['day' => $day, 'month' => $month, 'year' => $year];
            $origJdn = self::jdFromDate($day, $month, $year);
            $origLunar = self::convertSolar2Lunar($day, $month, $year, 7.0);

            if ($isLateRat) {
                $effectiveJdn = $origJdn + 1;
                $effectiveSolar = self::jdToDate($effectiveJdn);
                $effectiveLunar = self::convertSolar2Lunar(
                    $effectiveSolar['day'],
                    $effectiveSolar['month'],
                    $effectiveSolar['year'],
                    7.0
                );
                $notes[] = 'Sinh giờ Dạ Tý (23:00–23:59): theo Tử Vi Đẩu Số Tân Biên tự động tính sang Giờ Tý ngày hôm sau ('
                    . sprintf('%02d/%02d/%04d DL', $effectiveSolar['day'], $effectiveSolar['month'], $effectiveSolar['year']) . ').';
            } else {
                $effectiveJdn = $origJdn;
                $effectiveSolar = $origSolar;
                $effectiveLunar = $origLunar;
            }
        } else {
            // Input is lunar
            $origSolarConv = self::convertLunar2Solar($day, $month, $year, $lunarIsLeapInput, 7.0);
            if (empty($origSolarConv['valid'])) {
                // Fallback nếu người dùng tick nhầm tháng nhuận ở năm không nhuận
                $lunarIsLeapInput = false;
                $origSolarConv = self::convertLunar2Solar($day, $month, $year, false, 7.0);
            }
            $origSolar = [
                'day' => $origSolarConv['day'],
                'month' => $origSolarConv['month'],
                'year' => $origSolarConv['year'],
            ];
            $origJdn = (int) $origSolarConv['jdn'];
            $origLunar = [
                'day' => $day,
                'month' => $month,
                'year' => $year,
                'leap' => $lunarIsLeapInput,
            ];

            if ($isLateRat) {
                $effectiveJdn = $origJdn + 1;
                $effectiveSolar = self::jdToDate($effectiveJdn);
                $effectiveLunar = self::convertSolar2Lunar(
                    $effectiveSolar['day'],
                    $effectiveSolar['month'],
                    $effectiveSolar['year'],
                    7.0
                );
                $notes[] = 'Sinh giờ Dạ Tý (23:00–23:59): theo Tử Vi Đẩu Số Tân Biên tự động tính sang Giờ Tý ngày hôm sau ('
                    . sprintf('%02d/%02d/%04d ÂL', $effectiveLunar['day'], $effectiveLunar['month'], $effectiveLunar['year']) . ').';
            } else {
                $effectiveJdn = $origJdn;
                $effectiveSolar = $origSolar;
                $effectiveLunar = $origLunar;
            }
        }

        // Quy tắc Tháng Nhuận của Thái Thứ Lang
        $effectiveMonth = (int) $effectiveLunar['month'];
        $effectiveIsLeap = !empty($effectiveLunar['leap']);
        if ($effectiveIsLeap) {
            if ((int) $effectiveLunar['day'] <= 15) {
                $notes[] = sprintf(
                    'Sinh tháng %d nhuận (mùng 1–15): giữ nguyên an sao theo tháng %d.',
                    $effectiveLunar['month'],
                    $effectiveMonth
                );
            } else {
                $effectiveMonth = ($effectiveLunar['month'] === 12) ? 12 : ((int) $effectiveLunar['month'] + 1);
                $notes[] = sprintf(
                    'Sinh tháng %d nhuận (từ 16 trở đi): tính sang tháng %d để an sao.',
                    $effectiveLunar['month'],
                    $effectiveMonth
                );
            }
        }

        // Tính Can Chi Tứ Trụ dựa trên effectiveLunar + effectiveJdn + effectiveMonth
        $lunarYear = (int) $effectiveLunar['year'];
        $yearStem = self::mod($lunarYear + 6, 10);
        $yearBranch = self::mod($lunarYear + 8, 12);

        $janStem = self::mod(($yearStem % 5) * 2 + 2, 10);
        $monthStem = self::mod($janStem + $effectiveMonth - 1, 10);
        $monthBranch = self::mod($effectiveMonth + 1, 12);

        $dayStem = self::mod($effectiveJdn + 9, 10);
        $dayBranch = self::mod($effectiveJdn + 1, 12);

        $ratStem = self::mod(($dayStem % 5) * 2, 10);
        $hourStem = self::mod($ratStem + $hourBranch, 10);

        return [
            'input_calendar_type' => $calendarType,
            'input_hour' => $hour,
            'input_minute' => $minute,
            'is_late_rat' => $isLateRat,
            'orig_solar' => $origSolar,
            'orig_lunar' => $origLunar,
            'solar' => $effectiveSolar,
            'lunar' => [
                'day' => (int) $effectiveLunar['day'],
                'month' => (int) $effectiveLunar['month'],
                'year' => $lunarYear,
                'leap' => $effectiveIsLeap,
                'effective_month' => $effectiveMonth,
            ],
            'jdn' => $effectiveJdn,
            'hour_branch' => $hourBranch,
            'hour_stem' => $hourStem,
            'hour_label' => self::CAN[$hourStem] . ' ' . self::CHI[$hourBranch],
            'hour_range' => self::HOUR_RANGES[$hourBranch] ?? '',
            'day_stem' => $dayStem,
            'day_branch' => $dayBranch,
            'day_label' => self::CAN[$dayStem] . ' ' . self::CHI[$dayBranch],
            'month_stem' => $monthStem,
            'month_branch' => $monthBranch,
            'month_label' => self::CAN[$monthStem] . ' ' . self::CHI[$monthBranch],
            'year_stem' => $yearStem,
            'year_branch' => $yearBranch,
            'year_label' => self::CAN[$yearStem] . ' ' . self::CHI[$yearBranch],
            'jan_stem' => $janStem,
            'special_notes' => $notes,
        ];
    }
}
