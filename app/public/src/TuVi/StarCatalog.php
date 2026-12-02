<?php
declare(strict_types=1);

namespace App\TuVi;

/**
 * Từ điển đầy đủ hơn 105 sao Tử Vi Đẩu Số Tân Biên (Thái Thứ Lang):
 * Ngũ hành, Phân loại Cát/Hung, Độ sáng (M/V/Đ/B/H) tại 12 cung, và Ý nghĩa tra cứu nhanh.
 */
final class StarCatalog
{
    /**
     * Ngũ hành -> Tên hiển thị và CSS class.
     */
    public const ELEMENT_META = [
        'Kim' => ['label' => 'Kim', 'class' => 'el-kim'],
        'Moc' => ['label' => 'Mộc', 'class' => 'el-moc'],
        'Thuy' => ['label' => 'Thủy', 'class' => 'el-thuy'],
        'Hoa' => ['label' => 'Hỏa', 'class' => 'el-hoa'],
        'Tho' => ['label' => 'Thổ', 'class' => 'el-tho'],
    ];

    /**
     * Catalog tất cả sao:
     * [element, group (main|good|bad|trangsinh|hoa|luu_good|luu_bad), brightness[12]|null, nature, meaning]
     */
    private const CATALOG = [
        // === 14 CHÍNH TINH ===
        'Tử Vi' => [
            'element' => 'Tho', 'group' => 'main',
            'brightness' => ['B', 'Đ', 'M', 'B', 'V', 'M', 'M', 'Đ', 'M', 'B', 'V', 'B'],
            'nature' => 'Đế tinh — Chủ uy quyền, phúc thọ, hóa giải tai ương',
            'meaning' => 'Sao chủ của Bắc Đẩu tinh, tượng trưng cho bậc đế vương, sự tôn quý, khả năng lãnh đạo, bao dung và chế hóa sát tinh (nhất là Hỏa Linh, Thất Sát). Miếu/Vượng thì thông minh, đĩnh đạc, có quý nhân phù trợ.',
        ],
        'Thiên Cơ' => [
            'element' => 'Moc', 'group' => 'main',
            'brightness' => ['M', 'H', 'Đ', 'V', 'V', 'B', 'M', 'H', 'Đ', 'V', 'V', 'B'],
            'nature' => 'Thiện tinh — Chủ mưu lược, trí tuệ, biến động',
            'meaning' => 'Sao chủ về trí óc, tính toán, cơ biến, tôn giáo và kỹ thuật. Đắc/Miếu địa người nhanh nhẹn, giỏi tham mưu, hay thay đổi chỗ ở hoặc công việc theo hướng linh hoạt.',
        ],
        'Thái Dương' => [
            'element' => 'Hoa', 'group' => 'main',
            'brightness' => ['H', 'H', 'V', 'M', 'V', 'V', 'M', 'Đ', 'B', 'H', 'H', 'H'],
            'nature' => 'Quý tinh — Chủ công danh, quang minh, phụ thân & nam giới',
            'meaning' => 'Tượng trưng cho mặt trời, sự rạng rỡ, công danh, chính trực và người cha/chồng. Vượng địa từ Dần đến Ngọ rực rỡ, chủ về danh tiếng và năng lượng dồi dào.',
        ],
        'Vũ Khúc' => [
            'element' => 'Kim', 'group' => 'main',
            'brightness' => ['V', 'M', 'V', 'Đ', 'M', 'H', 'V', 'M', 'V', 'Đ', 'M', 'H'],
            'nature' => 'Tài tinh — Chủ tiền bạc, quyết đoán, quả cảm',
            'meaning' => 'Chính tài tinh của Bắc Đẩu, tượng trưng cho tài chính, kinh thương, kỷ luật, tính cách thẳng thắn và đôi khi cô độc. Miếu/Vượng rất vượng về quản trị tài chính và võ nghiệp.',
        ],
        'Thiên Đồng' => [
            'element' => 'Thuy', 'group' => 'main',
            'brightness' => ['V', 'H', 'M', 'Đ', 'H', 'Đ', 'H', 'H', 'M', 'H', 'H', 'Đ'],
            'nature' => 'Phúc tinh — Chủ phúc thọ, ôn hòa, hưởng thụ',
            'meaning' => 'Sao chủ về phúc đức, tính tình hiền lành, thích nghệ thuật, hay thay đổi sở thích và có duyên với an nhàn. Rất tốt khi cư cung Phúc Đức hoặc gặp Văn Xương, Văn Khúc.',
        ],
        'Liêm Trinh' => [
            'element' => 'Hoa', 'group' => 'main',
            'brightness' => ['V', 'Đ', 'V', 'H', 'M', 'H', 'V', 'Đ', 'V', 'H', 'M', 'H'],
            'nature' => 'Tù tinh / Thứ đào hoa — Chủ pháp luật, liêm khiết, đào hoa',
            'meaning' => 'Ngũ hành Âm Hỏa, vừa có tính thanh liêm, kỷ luật vừa có tính đào hoa thứ hai. Miếu/Vượng chủ tài quản trị, chính trị; Hãm gặp sát tinh dễ vướng thị phi hoặc kiện tụng.',
        ],
        'Thiên Phủ' => [
            'element' => 'Tho', 'group' => 'main',
            'brightness' => ['M', 'M', 'M', 'B', 'M', 'Đ', 'V', 'M', 'Đ', 'B', 'M', 'Đ'],
            'nature' => 'Lệnh tinh / Tài khố — Chủ kho tàng, điền sản, ổn định',
            'meaning' => 'Nam Đẩu chủ tinh, tượng trưng cho kho báu và sự che chở vững vàng. Người có Thiên Phủ thủ Mệnh thường cẩn trọng, giữ chữ tín, có năng lực tích lũy tài sản và đất đai.',
        ],
        'Thái Âm' => [
            'element' => 'Thuy', 'group' => 'main',
            'brightness' => ['M', 'M', 'H', 'H', 'H', 'H', 'H', 'H', 'Đ', 'V', 'V', 'M'],
            'nature' => 'Phú tinh — Chủ điền trạch, tài sản âm thầm, mẫu thân & nữ giới',
            'meaning' => 'Tượng trưng cho mặt trăng, sự dịu dàng, nội tâm sâu sắc, bất động sản và người mẹ/vợ. Miếu/Vượng ở Dậu, Tuất, Hợi, Tý, Sửu rất giàu có và thanh nhã.',
        ],
        'Tham Lang' => [
            'element' => 'Thuy', 'group' => 'main',
            'brightness' => ['H', 'M', 'Đ', 'H', 'V', 'H', 'H', 'M', 'Đ', 'H', 'V', 'H'],
            'nature' => 'Chính đào hoa / Dục vọng — Chủ giao tế, đa tài, tham vọng',
            'meaning' => 'Đào hoa đệ nhất tinh, chủ về giao tiếp, nghệ thuật, khéo léo và ham muốn chinh phục. Gặp Hỏa Tinh hay Linh Tinh ở Tứ Mộ thành cách "Hỏa Tham / Linh Tham" bạo phát.',
        ],
        'Cự Môn' => [
            'element' => 'Thuy', 'group' => 'main',
            'brightness' => ['V', 'H', 'M', 'M', 'H', 'H', 'V', 'H', 'M', 'M', 'H', 'V'],
            'nature' => 'Ám tinh — Chủ ngôn ngữ, biện luận, thị phi',
            'meaning' => 'Sao chủ về lời nói, phân tích, tư vấn, giảng dạy, luật pháp. Miếu/Vượng (nhất là cách Thạch Trung Ẩn Ngọc hoặc Cự Nhật) ăn nói sắc bén, giàu uy tín; Hãm dễ vướng khẩu thiệt.',
        ],
        'Thiên Tướng' => [
            'element' => 'Thuy', 'group' => 'main',
            'brightness' => ['V', 'Đ', 'M', 'H', 'V', 'Đ', 'V', 'Đ', 'M', 'H', 'Đ', 'Đ'],
            'nature' => 'Ấn tinh — Chủ quyền bính, y phục, lòng nghĩa hiệp',
            'meaning' => 'Tượng trưng cho chiếc ấn của Tể tướng, chủ sự đoan chính, trọng chữ tín, thích giúp đỡ người khác và có tư cách phò tá. Rất kỵ Triệt hoặc Tuần án ngữ trực tiếp.',
        ],
        'Thiên Lương' => [
            'element' => 'Moc', 'group' => 'main',
            'brightness' => ['M', 'Đ', 'V', 'M', 'V', 'H', 'M', 'Đ', 'V', 'H', 'V', 'H'],
            'nature' => 'Ấm tinh / Thọ tinh — Chủ che chở, y dược, giáo dục',
            'meaning' => 'Chủ về sự bao bọc, thọ trường, đạo đức, nghiên cứu và khả năng giải ách trừ tai. Miếu/Vượng hợp ngành y, giáo dục, tư vấn hoặc giám sát.',
        ],
        'Thất Sát' => [
            'element' => 'Kim', 'group' => 'main',
            'brightness' => ['M', 'Đ', 'M', 'H', 'Đ', 'V', 'M', 'Đ', 'M', 'H', 'Đ', 'V'],
            'nature' => 'Tướng tinh — Chủ sát phạt, quyết liệt, quyền uy',
            'meaning' => 'Chủ về sự gan dạ, quyết đoán, chịu được áp lực lớn và xoay chuyển cục diện mạnh mẽ. Miếu/Vượng (đặc biệt Thất Sát triều đẩu tại Dần Thân Tý Ngọ) lập công lớn.',
        ],
        'Phá Quân' => [
            'element' => 'Thuy', 'group' => 'main',
            'brightness' => ['M', 'V', 'H', 'H', 'Đ', 'H', 'M', 'V', 'H', 'H', 'Đ', 'H'],
            'nature' => 'Hao tinh — Chủ tiên phong, phá cũ lập mới',
            'meaning' => 'Tượng trưng cho tướng tiên phong, dám nghĩ dám làm, thường trải qua biến động lớn rồi mới thành tựu. Gặp Tử Vi hoặc Lộc Tồn / Hóa Lộc sẽ điều tiết được tính phá tán.',
        ],

        // === TỨ HÓA & LƯU TỨ HÓA ===
        'Hóa Lộc' => [
            'element' => 'Moc', 'group' => 'hoa', 'brightness' => null,
            'nature' => 'Phúc lộc — Chủ tài lộc, cơ hội, duyên may',
            'meaning' => 'Biến khí của Tứ Hóa đem lại tiền bạc, thuận lợi, nhân duyên và sự trôi chảy cho chính tinh đi kèm.',
        ],
        'Hóa Quyền' => [
            'element' => 'Moc', 'group' => 'hoa', 'brightness' => null,
            'nature' => 'Quyền uy — Chủ năng lực điều hành, tự chủ, quyết đoán',
            'meaning' => 'Gia tăng uy thế, sự chủ động, tham vọng và quyền quyết định.',
        ],
        'Hóa Khoa' => [
            'element' => 'Moc', 'group' => 'hoa', 'brightness' => null,
            'nature' => 'Danh tiếng — Chủ học vấn, đệ nhất giải thần',
            'meaning' => 'Chủ khoa bảng, thanh danh, quý nhân hóa giải tai ách và bệnh tật.',
        ],
        'Hóa Kỵ' => [
            'element' => 'Thuy', 'group' => 'bad', 'brightness' => null,
            'nature' => 'Ám tinh — Chủ đố kỵ, trắc trở, thị phi, cố chấp',
            'meaning' => 'Biến khí gây trở ngại, nghi ngờ, thị phi hoặc lo âu; tuy nhiên khi đắc địa (như Cự Môn/Thái Âm/Liêm Trinh tùy cách) có thể hóa thành sự chuyên sâu kỹ thuật.',
        ],

        // === LỤC CÁT & QUÝ TINH ===
        'Lộc Tồn' => [
            'element' => 'Tho', 'group' => 'good',
            'brightness' => ['M', 'B', 'M', 'Đ', 'B', 'M', 'V', 'B', 'M', 'Đ', 'B', 'M'],
            'nature' => 'Tài tinh / Thọ tinh — Chủ bổng lộc, tài sản bền vững',
            'meaning' => 'Sao giữ lộc trời ban, luôn đi kèm Kình Dương và Đà La kẹp hai bên (nếu tại Mệnh tạo thế Kình Đà giáp). Đem lại sự chắc chắn, cẩn trọng và tích lũy.',
        ],
        'Tả Phụ' => [
            'element' => 'Tho', 'group' => 'good',
            'brightness' => ['V', 'M', 'V', 'H', 'M', 'B', 'Đ', 'M', 'Đ', 'H', 'M', 'B'],
            'nature' => 'Trợ tinh — Chủ phù trợ, đồng sự, bạn bè tốt',
            'meaning' => 'Một trong Lục Cát tinh, tượng trưng cho cánh tay trái phò tá, giúp tăng lực cho Chính tinh và dễ có người hợp tác đắc lực.',
        ],
        'Hữu Bật' => [
            'element' => 'Thuy', 'group' => 'good',
            'brightness' => ['V', 'M', 'V', 'H', 'M', 'B', 'Đ', 'M', 'Đ', 'H', 'M', 'B'],
            'nature' => 'Trợ tinh — Chủ mưu sĩ, quý nhân, trợ giúp kín đáo',
            'meaning' => 'Cánh tay phải phò tá, đồng bộ với Tả Phụ tạo thế Tả Hữu giáp hoặc đồng cung rất quý.',
        ],
        'Văn Xương' => [
            'element' => 'Kim', 'group' => 'good',
            'brightness' => ['Đ', 'M', 'H', 'V', 'Đ', 'M', 'H', 'Đ', 'V', 'M', 'H', 'Đ'],
            'nature' => 'Văn tinh — Chủ học vấn, văn chương, bằng cấp',
            'meaning' => 'Chủ về tư duy mạch lạc, chữ nghĩa, thi cử, giấy tờ và phong thái nho nhã.',
        ],
        'Văn Khúc' => [
            'element' => 'Thuy', 'group' => 'good',
            'brightness' => ['Đ', 'M', 'H', 'V', 'Đ', 'M', 'H', 'Đ', 'V', 'M', 'H', 'Đ'],
            'nature' => 'Văn tinh — Chủ tài hoa, hùng biện, nghệ thuật',
            'meaning' => 'Chủ về năng khiếu nghệ thuật, ăn nói lưu loát, nhạy bén và đa tài.',
        ],
        'Thiên Khôi' => [
            'element' => 'Hoa', 'group' => 'good',
            'brightness' => ['V', 'M', 'Đ', 'M', 'B', 'B', 'M', 'Đ', 'B', 'B', 'B', 'V'],
            'nature' => 'Quý tinh (Dương Quý) — Chủ quý nhân nâng đỡ ban ngày',
            'meaning' => 'Chủ cơ hội thăng tiến, người đứng đầu giúp đỡ, đỗ đạt cao và tính khí quang minh.',
        ],
        'Thiên Việt' => [
            'element' => 'Hoa', 'group' => 'good',
            'brightness' => ['V', 'Đ', 'M', 'M', 'B', 'B', 'Đ', 'M', 'M', 'Đ', 'B', 'V'],
            'nature' => 'Quý tinh (Âm Quý) — Chủ quý nhân trợ giúp âm thầm',
            'meaning' => 'Cùng Thiên Khôi tạo bộ Khôi Việt rất đẹp trong Tam phương Tứ chính hoặc thế giáp Mệnh.',
        ],
        'Thiên Mã' => [
            'element' => 'Hoa', 'group' => 'good',
            'brightness' => ['', '', 'Đ', '', '', 'Đ', '', '', 'Đ', '', '', 'Đ'],
            'nature' => 'Dịch mã — Chủ di chuyển, nghị lực, xông pha',
            'meaning' => 'Chỉ đóng tại 4 cung Tứ Sinh (Dần Thân Tỵ Hợi). Chủ sự tháo vát, đi xa lập nghiệp, thay đổi nhanh; gặp Lộc Tồn thành "Lộc Mã giao trì" rất quý.',
        ],

        // === LỤC SÁT TINH ===
        'Kình Dương' => [
            'element' => 'Kim', 'group' => 'bad',
            'brightness' => ['H', 'Đ', 'H', 'H', 'Đ', 'H', 'H', 'Đ', 'H', 'H', 'Đ', 'H'],
            'nature' => 'Hình sát tinh — Chủ cương quyết, xung đột, dao kéo',
            'meaning' => 'Tượng trưng cho mũi gươm sắc bén, tính khí nóng nảy, thẳng thắn, dễ va chạm hoặc phẫu thuật. Đắc ở Thìn Tuất Sửu Mùi có thể phát võ nghiệp.',
        ],
        'Đà La' => [
            'element' => 'Kim', 'group' => 'bad',
            'brightness' => ['H', 'Đ', 'H', 'H', 'Đ', 'H', 'H', 'Đ', 'H', 'H', 'Đ', 'H'],
            'nature' => 'Ám sát tinh — Chủ cản trở âm thầm, trì hoãn, cố chấp',
            'meaning' => 'Thường gây sự kéo dài, vướng mắc dai dẳng hoặc bệnh tật ngầm; đắc ở Tứ Mộ chủ sự kiên trì bền bỉ.',
        ],
        'Hỏa Tinh' => [
            'element' => 'Hoa', 'group' => 'bad',
            'brightness' => ['H', 'H', 'Đ', 'Đ', 'H', 'Đ', 'Đ', 'H', 'H', 'H', 'H', 'H'],
            'nature' => 'Bạo sát tinh — Chủ nóng nảy, bộc phát, hỏa hoạn',
            'meaning' => 'Tác động nhanh, đột ngột, dễ nóng giận; nhưng đi cùng Tham Lang đắc địa tạo cách bạo phát.',
        ],
        'Linh Tinh' => [
            'element' => 'Hoa', 'group' => 'bad',
            'brightness' => ['H', 'H', 'Đ', 'Đ', 'H', 'Đ', 'Đ', 'H', 'H', 'H', 'H', 'H'],
            'nature' => 'Âm sát tinh — Chủ uất ức, đột biến, mưu tính ngầm',
            'meaning' => 'Hành động ngấm ngầm hơn Hỏa Tinh, dễ gây căng thẳng tinh thần; gặp Tham Lang tạo cách Linh Tham.',
        ],
        'Địa Không' => [
            'element' => 'Hoa', 'group' => 'bad',
            'brightness' => ['H', 'H', 'Đ', 'H', 'H', 'Đ', 'H', 'H', 'Đ', 'H', 'H', 'Đ'],
            'nature' => 'Không vong sát tinh — Chủ hư hao, đột phá, tư duy khác biệt',
            'meaning' => 'Biến động mạnh về tài chính và tâm lý; đắc ở Dần Thân Tỵ Hợi giúp bùng nổ sáng tạo nhưng vẫn dễ lên xuống thất thường.',
        ],
        'Địa Kiếp' => [
            'element' => 'Hoa', 'group' => 'bad',
            'brightness' => ['H', 'H', 'Đ', 'H', 'H', 'Đ', 'H', 'H', 'Đ', 'H', 'H', 'Đ'],
            'nature' => 'Kiếp sát tinh — Chủ tranh đoạt, biến cố bất ngờ',
            'meaning' => 'Cùng Địa Không tạo bộ Không Kiếp; thường chủ sự táo bạo, phản ứng nhanh nhưng hay gặp trắc trở lớn nếu hãm địa.',
        ],

        // === CÁC BỘ PHỤ TINH KHÁC ===
        'Thái Tuế' => ['element' => 'Hoa', 'group' => 'good', 'brightness' => null, 'nature' => 'Tuế tinh — Chủ lý lẽ, chính danh, pháp lý', 'meaning' => 'Chủ sự đường hoàng, thẳng thắn, quan tâm công bằng xã hội; đi với Tứ Linh tạo thế chính nghĩa.'],
        'Thiếu Dương' => ['element' => 'Hoa', 'group' => 'good', 'brightness' => null, 'nature' => 'Quý tinh — Chủ thông minh, quang minh, giải hung', 'meaning' => 'Giúp tăng sáng suốt, hóa giải phần nào ám tinh và sát tinh.'],
        'Tang Môn' => ['element' => 'Moc', 'group' => 'bad', 'brightness' => ['H','H','Đ','Đ','H','H','H','H','Đ','Đ','H','H'], 'nature' => 'Bại tinh — Chủ lo âu, tang tóc, ưu tư', 'meaning' => 'Chủ tâm lý hay suy tư, chuyện buồn gia đạo hoặc di chuyển bất đắc dĩ.'],
        'Thiếu Âm' => ['element' => 'Thuy', 'group' => 'good', 'brightness' => null, 'nature' => 'Thiện tinh — Chủ nhân hậu, hòa nhã, âm phúc', 'meaning' => 'Giúp tính tình điềm đạm, dễ được âm đức che chở.'],
        'Quan Phù' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Hình tinh — Chủ kiện tụng, giấy tờ, tranh chấp', 'meaning' => 'Lưu ý khi làm thủ tục pháp lý, hợp đồng; nhưng cũng hợp ngành luật.'],
        'Tử Phù' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Hung tinh — Chủ hao tổn, ốm đau', 'meaning' => 'Sao nhỏ thuộc vòng Thái Tuế, chủ sự u ám, hao tốn nhẹ.'],
        'Tuế Phá' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Phá tinh — Chủ bất mãn, phản biện, hao tán', 'meaning' => 'Luôn xung chiếu Thái Tuế, chủ tính cách hay phản kháng, răng miệng dễ kém.'],
        'Long Đức' => ['element' => 'Thuy', 'group' => 'good', 'brightness' => null, 'nature' => 'Đức tinh — Chủ nhân đức, hóa giải', 'meaning' => 'Giảm nhẹ tai ách, giúp người giữ lòng thiện lương.'],
        'Bạch Hổ' => ['element' => 'Kim', 'group' => 'bad', 'brightness' => ['H','H','Đ','Đ','H','H','H','H','Đ','Đ','H','H'], 'nature' => 'Hình tinh — Chủ máu huyết, tang chế, khí phách', 'meaning' => 'Chủ sự mạnh mẽ, kiên cường, nói năng có uy; nhưng dễ gặp chuyện huyết quang, xương khớp nếu hãm.'],
        'Phúc Đức' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Đức tinh — Chủ phúc lành, giải trừ', 'meaning' => 'Mang lại sự thuận hòa và may mắn nhỏ trong đời sống.'],
        'Điếu Khách' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Bại tinh — Chủ tang điếu, ăn nói phóng khoáng, cờ bạc', 'meaning' => 'Cẩn trọng lời nói, chi tiêu giải trí và tai nạn xe cộ khi gặp Mã Khốc.'],
        'Trực Phù' => ['element' => 'Kim', 'group' => 'bad', 'brightness' => null, 'nature' => 'Hung tinh — Chủ buồn phiền, trở ngại', 'meaning' => 'Sao nhỏ vòng Thái Tuế, chủ sự chậm trễ.'],

        // Vòng Bác Sĩ
        'Bác Sĩ' => ['element' => 'Thuy', 'group' => 'good', 'brightness' => null, 'nature' => 'Văn tinh — Chủ thông tuệ, hiểu biết', 'meaning' => 'Đồng cung Lộc Tồn, tăng trí tuệ, chuyên môn và khả năng giải ách.'],
        'Lực Sĩ' => ['element' => 'Hoa', 'group' => 'good', 'brightness' => null, 'nature' => 'Võ tinh — Chủ sức mạnh, cần cù', 'meaning' => 'Tăng thể lực, sự bền bỉ và quyết tâm hành động.'],
        'Thanh Long' => ['element' => 'Thuy', 'group' => 'good', 'brightness' => null, 'nature' => 'Cát tinh — Chủ hỷ sự, may mắn, sinh nở', 'meaning' => 'Đi cùng Kỵ ở Thìn Tuất tạo cách "Thanh Long hóa Kỵ" rất tốt cho công danh.'],
        'Tiểu Hao' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => ['H','H','Đ','Đ','H','H','H','H','Đ','Đ','H','H'], 'nature' => 'Hao tinh — Chủ tiêu pha nhỏ, linh hoạt', 'meaning' => 'Chủ sự chi tiêu lặt vặt, dòng tiền lưu chuyển liên tục.'],
        'Tướng Quân' => ['element' => 'Moc', 'group' => 'good', 'brightness' => null, 'nature' => 'Quyền tinh — Chủ uy dũng, nóng nảy', 'meaning' => 'Tăng khí thế, tự tôn, hợp lãnh đạo nhưng dễ tự ái.'],
        'Tấu Thư' => ['element' => 'Kim', 'group' => 'good', 'brightness' => null, 'nature' => 'Văn tinh — Chủ giấy tờ, thính giác, ăn nói khéo', 'meaning' => 'Thuận lợi về đơn từ, văn bản, thuyết trình, ngoại giao.'],
        'Phi Liêm' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Bại tinh — Chủ thị phi nhanh, cô độc', 'meaning' => 'Chủ tốc độ nhanh, tin đồn hoặc tai nạn bất ngờ nhẹ.'],
        'Hỷ Thần' => ['element' => 'Hoa', 'group' => 'good', 'brightness' => null, 'nature' => 'Hỷ tinh — Chủ tin vui, cưới hỏi', 'meaning' => 'Đem lại niềm vui, tinh thần lạc quan và duyên may.'],
        'Bệnh Phù' => ['element' => 'Tho', 'group' => 'bad', 'brightness' => null, 'nature' => 'Bệnh tinh — Chủ ốm yếu, mệt mỏi', 'meaning' => 'Nhắc nhở giữ gìn sức khỏe, tránh lao lực.'],
        'Đại Hao' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => ['H','H','Đ','Đ','H','H','H','H','Đ','Đ','H','H'], 'nature' => 'Hao tinh — Chủ hao tán lớn, thay đổi mạnh', 'meaning' => 'Dễ chi tiêu khoản lớn hoặc chuyển dịch tài sản; đắc ở Dần Thân Mão Dậu giúp lưu thông tài chính.'],
        'Phục Binh' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Ám tinh — Chủ tiểu nhân rình rập, lừa gạt', 'meaning' => 'Đề phòng người khác ngầm gây khó dễ, mất trộm hoặc bị chơi xấu.'],
        'Quan Phủ' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Hình tinh — Chủ công quyền, kiện cáo', 'meaning' => 'Liên quan đến cơ quan nhà nước, kiện tụng khi hội sát tinh.'],

        // Trung tinh & Trợ tinh khác
        'Thiên Quan' => ['element' => 'Hoa', 'group' => 'good', 'brightness' => null, 'nature' => 'Phúc quý tinh — Chủ thăng tiến, cứu giải', 'meaning' => 'Quý nhân giúp đỡ về công danh và hóa giải bệnh tật.'],
        'Thiên Phúc' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Phúc tinh — Chủ thọ, phúc đức, bình an', 'meaning' => 'Đem lại may mắn bất ngờ, gặp dữ hóa lành.'],
        'Ân Quang' => ['element' => 'Moc', 'group' => 'good', 'brightness' => null, 'nature' => 'Ân tinh — Chủ ân huệ, bằng cấp, tình nghĩa', 'meaning' => 'Tượng trưng cho sự đền đáp, ân nhân và danh dự cao quý.'],
        'Thiên Quý' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Quý tinh — Chủ tôn quý, trọng nghĩa, giải ách', 'meaning' => 'Cùng Ân Quang tạo bộ Quang Quý giúp cứu giải rất mạnh.'],
        'Tam Thai' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Quý tinh — Chủ phẩm trật, phong thái', 'meaning' => 'Tăng sự đĩnh đạc, dễ được đề bạt vị trí.'],
        'Bát Tọa' => ['element' => 'Moc', 'group' => 'good', 'brightness' => null, 'nature' => 'Quý tinh — Chủ chỗ ngồi vững chắc, uy nghi', 'meaning' => 'Cùng Tam Thai tạo bộ Thai Tọa nâng đỡ địa vị xã hội.'],
        'Thai Phụ' => ['element' => 'Kim', 'group' => 'good', 'brightness' => null, 'nature' => 'Văn quý tinh — Chủ bằng cấp, khen thưởng', 'meaning' => 'Hỗ trợ thi cử, danh hiệu và trợ lực từ cấp trên.'],
        'Phong Cáo' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Ấn quý tinh — Chủ sắc phong, quyết định bổ nhiệm', 'meaning' => 'Tốt cho chức vụ, giấy tờ bổ nhiệm và danh dự.'],
        'Quốc Ấn' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Ấn tinh — Chủ con dấu, chức quyền', 'meaning' => 'Thuận lợi giữ chức vụ, ký kết giấy tờ công quyền.'],
        'Đường Phù' => ['element' => 'Moc', 'group' => 'good', 'brightness' => null, 'nature' => 'Cát tinh — Chủ nhà cửa, đường bệ', 'meaning' => 'Hỗ trợ chuyện nhà đất, phong thái đàng hoàng.'],
        'Thiên Giải' => ['element' => 'Hoa', 'group' => 'good', 'brightness' => null, 'nature' => 'Giải tinh — Chủ hóa giải tai ương', 'meaning' => 'Giảm nhẹ bệnh tật, kiện tụng và vận hạn xấu.'],
        'Địa Giải' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Giải tinh — Chủ hóa giải trắc trở', 'meaning' => 'Giúp vượt qua rắc rối đời sống, nhà đất.'],
        'Giải Thần' => ['element' => 'Moc', 'group' => 'good', 'brightness' => null, 'nature' => 'Giải tinh — Chủ trừ hung, hòa giải', 'meaning' => 'Luôn đi cùng Phượng Các, giúp giảm tính hung của sát tinh.'],
        'Long Trì' => ['element' => 'Thuy', 'group' => 'good', 'brightness' => null, 'nature' => 'Tứ linh — Chủ danh dự, mũi, nhà cửa khang trang', 'meaning' => 'Tăng nét thanh tú, tài lộc điền sản và nhân duyên tốt.'],
        'Phượng Các' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Tứ linh — Chủ thanh nhã, thính giác, danh giá', 'meaning' => 'Cùng Long Trì tạo bộ Long Phượng giúp gia đạo sang trọng.'],
        'Thiên Đức' => ['element' => 'Hoa', 'group' => 'good', 'brightness' => null, 'nature' => 'Đức tinh — Chủ nhân hậu, giải ách', 'meaning' => 'Mang lại đức độ và bình an cho bản mệnh.'],
        'Nguyệt Đức' => ['element' => 'Hoa', 'group' => 'good', 'brightness' => null, 'nature' => 'Đức tinh — Chủ hiền hòa, giải tai', 'meaning' => 'Cùng Thiên Đức giúp biến hung thành cát.'],
        'Hồng Loan' => ['element' => 'Thuy', 'group' => 'good', 'brightness' => null, 'nature' => 'Đào hoa tinh — Chủ hôn nhân, duyên dáng, hỷ sự', 'meaning' => 'Chủ nhan sắc, tình duyên sớm, khéo tay và tin vui cưới hỏi.'],
        'Thiên Hỷ' => ['element' => 'Thuy', 'group' => 'good', 'brightness' => null, 'nature' => 'Hỷ tinh — Chủ tin vui, sinh con, hội họp', 'meaning' => 'Luôn xung chiếu Hồng Loan, đem lại hỷ sự và niềm vui.'],
        'Đào Hoa' => ['element' => 'Moc', 'group' => 'good', 'brightness' => null, 'nature' => 'Đào hoa tinh — Chủ sức hút, nghệ thuật, tình cảm', 'meaning' => 'Giúp ngoại hình thu hút, đa tình, dễ được người khác phái mến mộ.'],
        'Hoa Cái' => ['element' => 'Kim', 'group' => 'good', 'brightness' => null, 'nature' => 'Quý tinh — Chủ trưng diện, uy nghi, tâm linh', 'meaning' => 'Tứ linh tinh, chủ sự cầu kỳ về hình thức, có khiếu tôn giáo hoặc nghệ thuật.'],
        'Văn Tinh' => ['element' => 'Hoa', 'group' => 'good', 'brightness' => null, 'nature' => 'Văn tinh — Chủ học vấn, thông minh', 'meaning' => 'Hỗ trợ tư duy sáng suốt và học hành.'],
        'Thiên Trù' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Lộc thực — Chủ ăn uống, lộc thực, khéo bếp núc', 'meaning' => 'Có duyên với ẩm thực, phúc lộc ăn mặc đầy đủ.'],
        'Thiên Tài' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Tài tinh — Chủ tài năng, thiện căn', 'meaning' => 'Đóng Mệnh giúp tăng trí tuệ, đóng đâu dễ có năng khiếu ở đó.'],
        'Thiên Thọ' => ['element' => 'Tho', 'group' => 'good', 'brightness' => null, 'nature' => 'Thọ tinh — Chủ tuổi thọ, điềm tĩnh', 'meaning' => 'Tăng sức bền, sự bình ổn và tuổi thọ.'],
        'Thiên Y' => ['element' => 'Thuy', 'group' => 'good', 'brightness' => null, 'nature' => 'Y tinh — Chủ sạch sẽ, y dược, chữa bệnh', 'meaning' => 'Có duyên với ngành y, chăm sóc sức khỏe, ưa sạch sẽ.'],

        // Hung / Hình / Cô tinh khác
        'Thiên Khốc' => ['element' => 'Kim', 'group' => 'bad', 'brightness' => ['Đ','Đ','H','Đ','H','H','Đ','Đ','H','Đ','H','H'], 'nature' => 'Bại tinh — Chủ tiếng khóc, buồn phiền, danh tiếng nếu đắc', 'meaning' => 'Đắc ở Tý Ngọ Mão Dậu Sửu Mùi chủ tài ăn nói, hùng biện; Hãm dễ sầu muộn.'],
        'Thiên Hư' => ['element' => 'Thuy', 'group' => 'bad', 'brightness' => ['Đ','Đ','H','Đ','H','H','Đ','Đ','H','Đ','H','H'], 'nature' => 'Bại tinh — Chủ hư hao, suy nhược, thiếu thực tế', 'meaning' => 'Thường đi cùng Thiên Khốc, đắc địa mới biến thành tiếng vang danh.'],
        'Thiên Hình' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => ['H','H','Đ','Đ','H','H','H','H','Đ','Đ','H','H'], 'nature' => 'Hình tinh — Chủ kỷ luật, luật pháp, phẫu thuật', 'meaning' => 'Đắc tại Dần Mão Thân Dậu hợp ngành quân đội, công an, bác sĩ, luật sư; Hãm dễ tai nạn dao kéo.'],
        'Thiên Riêu' => ['element' => 'Thuy', 'group' => 'bad', 'brightness' => null, 'nature' => 'Ám đào hoa — Chủ tình ái, huyền học, mê tín', 'meaning' => 'Tăng sức quyến rũ kín đáo, có duyên với tâm linh/nghệ thuật; hội sát tinh dễ vướng tình cảm phức tạp.'],
        'Thiên Không' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Không tinh — Chủ sắc không, thông minh sắc sảo, dễ buông bỏ', 'meaning' => 'Đóng tại cung liền sau Thái Tuế, chủ trí tuệ nhanh nhạy nhưng dễ thất bại nếu quá tham cầu.'],
        'Cô Thần' => ['element' => 'Tho', 'group' => 'bad', 'brightness' => null, 'nature' => 'Cô tinh — Chủ cô độc, tự lập, khó gần', 'meaning' => 'Tính cách khép kín, tự lực cánh sinh, bất lợi nhẹ cho tình cảm nếu thiếu cát tinh.'],
        'Quả Tú' => ['element' => 'Tho', 'group' => 'bad', 'brightness' => null, 'nature' => 'Quả tinh — Chủ cô đơn, giữ của, ít bạn', 'meaning' => 'Đóng Điền/Tài giúp giữ tiền đất tốt, đóng Mệnh/Phu dễ muộn duyên hoặc ít chia sẻ.'],
        'Kiếp Sát' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Sát tinh — Chủ cướp đoạt, tai nạn, táo bạo', 'meaning' => 'Hành động gấp gáp, cần tránh nóng vội và tai nạn bất ngờ.'],
        'Phá Toái' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Toái tinh — Chủ tan vỡ, cổ họng, trở ngại', 'meaning' => 'Dễ làm việc nửa chừng đứt gánh, dễ đau họng hoặc bất hòa.'],
        'Lưu Hà' => ['element' => 'Thuy', 'group' => 'bad', 'brightness' => null, 'nature' => 'Thủy ách — Chủ sông nước, huyết quang, ăn nói lưu loát', 'meaning' => 'Chủ đề phòng tai nạn sông nước, sinh nở; đi với Văn tinh giúp khẩu tài trôi chảy.'],
        'Đẩu Quân' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Hình tinh — Chủ chặt chẽ, tiết kiệm, cô độc', 'meaning' => 'Rất tốt cho việc tính toán tháng hạn (Nguyệt hạn) và sự cẩn trọng giữ tài sản.'],
        'Thiên Thương' => ['element' => 'Tho', 'group' => 'bad', 'brightness' => null, 'nature' => 'Ám hung tinh — Chủ tổn thương, hao mòn', 'meaning' => 'Luôn an tại cung Nô Bộc, nhắc cẩn trọng bạn bè hoặc người dưới quyền.'],
        'Thiên Sứ' => ['element' => 'Thuy', 'group' => 'bad', 'brightness' => null, 'nature' => 'Ám hung tinh — Chủ tai ách, bệnh tật', 'meaning' => 'Luôn an tại cung Tật Ách, cần chú ý sức khỏe khi đại tiểu hạn hội tụ sát tinh.'],
        'Thiên La' => ['element' => 'Tho', 'group' => 'bad', 'brightness' => null, 'nature' => 'La võng — Chủ lưới trời, ràng buộc', 'meaning' => 'Luôn cố định tại cung Thìn, dễ gây cảm giác bị kìm hãm khi gặp sát tinh.'],
        'Địa Võng' => ['element' => 'Tho', 'group' => 'bad', 'brightness' => null, 'nature' => 'La võng — Chủ lưới đất, vướng mắc', 'meaning' => 'Luôn cố định tại cung Tuất, chủ sự trói buộc hoàn cảnh nếu hội Kỵ Hình.'],

        // Vòng Tràng Sinh
        'Tràng Sinh' => ['element' => 'Thuy', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Sinh trưởng, dồi dào', 'meaning' => 'Giai đoạn khởi sinh mạnh mẽ, tăng sức sống, phúc thọ và khả năng phát triển.'],
        'Mộc Dục' => ['element' => 'Thuy', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Tắm gội, thay đổi, đào hoa', 'meaning' => 'Chủ chưng diện, thay đổi hướng đi hoặc dễ dao động tình cảm.'],
        'Quan Đới' => ['element' => 'Kim', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Đội mũ, trưởng thành, danh vọng', 'meaning' => 'Chủ cầu tiến, chuộng danh dự, dễ gặp cơ hội tiến thân.'],
        'Lâm Quan' => ['element' => 'Kim', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Vững vàng, có chức quyền', 'meaning' => 'Giai đoạn sung sức về năng lực, tự tin và có uy tín.'],
        'Đế Vượng' => ['element' => 'Kim', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Cực thịnh, uy quyền, đông đúc', 'meaning' => 'Đỉnh cao sinh khí, tài năng và khả năng sinh sôi phát triển.'],
        'Suy' => ['element' => 'Thuy', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Suy giảm, trầm tĩnh', 'meaning' => 'Bớt bốc đồng, thiên về bảo toàn và suy nghĩ chín chắn.'],
        'Bệnh' => ['element' => 'Hoa', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Mệt mỏi, dễ ốm vặt', 'meaning' => 'Nhắc nhở chăm sóc sức khỏe và tinh thần.'],
        'Tử' => ['element' => 'Thuy', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Trầm tư, bế tắc nếu gặp hung', 'meaning' => 'Chủ sự khép kín, suy nghĩ sâu, cần cát tinh kích hoạt.'],
        'Mộ' => ['element' => 'Tho', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Kho tàng, tích lũy, kín đáo', 'meaning' => 'Thích cất giữ, bảo thủ; rất tốt nếu đóng Điền Trạch hoặc Tài Bạch có Tứ Mộ.'],
        'Tuyệt' => ['element' => 'Tho', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Cạn kiệt rồi chuyển hóa', 'meaning' => 'Dễ gián đoạn chuyện cũ để mở đầu chu kỳ mới; gặp Thiên Tướng dễ cô thế.'],
        'Thai' => ['element' => 'Tho', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Thai nghén, ý tưởng mới', 'meaning' => 'Chủ sự khởi tạo âm thầm, dễ thay đổi ý định hoặc có duyên con cái.'],
        'Dưỡng' => ['element' => 'Moc', 'group' => 'trangsinh', 'brightness' => null, 'nature' => 'Vòng Tràng Sinh — Nuôi dưỡng, cần cù, chờ thời', 'meaning' => 'Chủ sự chăm chút, bền bỉ nuôi dưỡng kế hoạch dài hạn.'],

        // 9 Sao Lưu + 4 Lưu Tứ Hóa
        'L. Thái Tuế' => ['element' => 'Hoa', 'group' => 'luu_bad', 'brightness' => null, 'nature' => 'Sao Lưu — Lưu niên Thái Tuế', 'meaning' => 'Đánh dấu tâm điểm biến động, pháp lý, trách nhiệm trong năm xem hạn.'],
        'L. Tang Môn' => ['element' => 'Moc', 'group' => 'luu_bad', 'brightness' => null, 'nature' => 'Sao Lưu — Lưu Tang Môn', 'meaning' => 'Cần lưu ý chuyện buồn gia đạo, sức khỏe người thân hoặc di chuyển trong năm.'],
        'L. Bạch Hổ' => ['element' => 'Kim', 'group' => 'luu_bad', 'brightness' => null, 'nature' => 'Sao Lưu — Lưu Bạch Hổ', 'meaning' => 'Chú ý sức khỏe, huyết áp, va chạm hoặc áp lực công việc trong năm.'],
        'L. Thiên Khốc' => ['element' => 'Kim', 'group' => 'luu_bad', 'brightness' => null, 'nature' => 'Sao Lưu — Lưu Thiên Khốc', 'meaning' => 'Dễ có chuyện suy tư, xúc động hoặc biến động tin tức trong năm.'],
        'L. Thiên Hư' => ['element' => 'Thuy', 'group' => 'luu_bad', 'brightness' => null, 'nature' => 'Sao Lưu — Lưu Thiên Hư', 'meaning' => 'Đề phòng chuyện không như kỳ vọng hoặc hao tổn tinh thần trong năm.'],
        'L. Thiên Mã' => ['element' => 'Hoa', 'group' => 'luu_good', 'brightness' => null, 'nature' => 'Sao Lưu — Lưu Thiên Mã', 'meaning' => 'Năm có sự dịch chuyển, đi lại nhiều, thay đổi môi trường hoặc xuất hành xa.'],
        'L. Lộc Tồn' => ['element' => 'Tho', 'group' => 'luu_good', 'brightness' => null, 'nature' => 'Sao Lưu — Lưu Lộc Tồn', 'meaning' => 'Điểm tụ tài lộc, thu nhập và cơ hội tài chính trong năm xem hạn.'],
        'L. Kình Dương' => ['element' => 'Kim', 'group' => 'luu_bad', 'brightness' => null, 'nature' => 'Sao Lưu — Lưu Kình Dương', 'meaning' => 'Lưu ý cạnh tranh, va chạm hoặc xây xát cơ thể tại cung đóng trong năm.'],
        'L. Đà La' => ['element' => 'Kim', 'group' => 'luu_bad', 'brightness' => null, 'nature' => 'Sao Lưu — Lưu Đà La', 'meaning' => 'Công việc tại cung đóng dễ chậm tiến độ hoặc vướng mắc nhỏ trong năm.'],
        'L. Hóa Lộc' => ['element' => 'Moc', 'group' => 'luu_good', 'brightness' => null, 'nature' => 'Lưu Tứ Hóa — Lưu Hóa Lộc', 'meaning' => 'Kích hoạt tài lộc, cơ hội làm ăn và nhân duyên thuận lợi trong năm xem.'],
        'L. Hóa Quyền' => ['element' => 'Moc', 'group' => 'luu_good', 'brightness' => null, 'nature' => 'Lưu Tứ Hóa — Lưu Hóa Quyền', 'meaning' => 'Năm tăng quyền hạn, trách nhiệm, sự chủ động bứt phá.'],
        'L. Hóa Khoa' => ['element' => 'Moc', 'group' => 'luu_good', 'brightness' => null, 'nature' => 'Lưu Tứ Hóa — Lưu Hóa Khoa', 'meaning' => 'Năm có quý nhân trợ giúp, thi cử đỗ đạt, uy tín nâng cao hoặc giải hạn.'],
        'L. Hóa Kỵ' => ['element' => 'Thuy', 'group' => 'luu_bad', 'brightness' => null, 'nature' => 'Lưu Tứ Hóa — Lưu Hóa Kỵ', 'meaning' => 'Năm cần thận trọng thị phi, giấy tờ, trục trặc hoặc lo âu tại cung có sao này.'],

        // Tuần - Triệt (Không Vong)
        'Tuần' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Tuần Trung Không Vong — Án ngữ ranh giới 2 cung', 'meaning' => 'Án ngữ tại ranh giới 2 cung, làm giảm bớt độ sáng của chính tinh (nếu hãm có thể giảm bớt hung họa) và gây trì hoãn, chuyển biến từ từ theo thời gian (ảnh hưởng mạnh hơn ở nửa đời trước hoặc hậu vận tùy âm dương).'],
        'Triệt' => ['element' => 'Kim', 'group' => 'bad', 'brightness' => null, 'nature' => 'Triệt Lộ Không Vong — Cắt đứt ranh giới 2 cung', 'meaning' => 'Đóng tại vạch phân cách 2 cung, có lực ngăn trở, cắt đứt mạnh mẽ ở giai đoạn tiền vận (trước 30 tuổi); làm chính tinh tốt giảm lực nhưng cũng chế ngự sát tinh rất mạnh.'],
        'Tuần - Triệt' => ['element' => 'Hoa', 'group' => 'bad', 'brightness' => null, 'nature' => 'Tuần Triệt đồng lâm — Cả Tuần và Triệt cùng án ngữ 2 cung', 'meaning' => 'Hai không vong cùng hội tại ranh giới 2 cung, làm tăng mạnh tính biến động, ngăn trở ban đầu và đòi hỏi sự tự lực vượt khó rất lớn; nếu cung có nhiều sát tinh hãm thì lại hóa giải đáng kể hung họa.'],
    ];

    public static function getStar(string $name, int $palaceBranch): array
    {
        $info = self::CATALOG[$name] ?? [
            'element' => 'Tho',
            'group' => 'good',
            'brightness' => null,
            'nature' => 'Phụ tinh Tử Vi',
            'meaning' => 'Sao phụ trợ trong hệ thống Tử Vi Đẩu Số Tân Biên.',
        ];
        $element = $info['element'];
        $elMeta = self::ELEMENT_META[$element] ?? self::ELEMENT_META['Tho'];
        $brightness = '';
        if (is_array($info['brightness'] ?? null)) {
            $brightness = (string) ($info['brightness'][$palaceBranch] ?? '');
        }

        return [
            'name' => $name,
            'element' => $element,
            'element_label' => $elMeta['label'],
            'element_class' => $elMeta['class'],
            'group' => $info['group'],
            'brightness' => $brightness,
            'nature' => $info['nature'],
            'meaning' => $info['meaning'],
        ];
    }

    public static function getAllCatalogForClient(): array
    {
        $out = [];
        foreach (self::CATALOG as $name => $info) {
            $elMeta = self::ELEMENT_META[$info['element']] ?? self::ELEMENT_META['Tho'];
            $out[$name] = [
                'name' => $name,
                'element' => $elMeta['label'],
                'element_class' => $elMeta['class'],
                'nature' => $info['nature'],
                'meaning' => $info['meaning'],
            ];
        }
        return $out;
    }
}
