(function () {
    'use strict';

    const starCatalog = window.STAR_CATALOG || {};
    let selectedBranch = null;

    function mod(x, m) {
        return ((x % m) + m) % m;
    }

    function getPalaceInnerAnchor(palaceEl, boardRect) {
        const b = parseInt(palaceEl.getAttribute('data-branch'), 10);
        const r = palaceEl.getBoundingClientRect();
        const relLeft = r.left - boardRect.left;
        const relTop = r.top - boardRect.top;
        const w = r.width;
        const h = r.height;

        // Xác định điểm neo hướng vào Thiên Bàn (tránh đè lên chữ trong cung)
        switch (b) {
            case 5: return { x: relLeft + w, y: relTop + h }; // Tỵ (góc trên trái -> góc dưới phải)
            case 6:
            case 7: return { x: relLeft + w / 2, y: relTop + h }; // Ngọ, Mùi -> cạnh dưới
            case 8: return { x: relLeft, y: relTop + h }; // Thân (góc trên phải -> góc dưới trái)
            case 4:
            case 3: return { x: relLeft + w, y: relTop + h / 2 }; // Thìn, Mão -> cạnh phải
            case 9:
            case 10: return { x: relLeft, y: relTop + h / 2 }; // Dậu, Tuất -> cạnh trái
            case 2: return { x: relLeft + w, y: relTop }; // Dần (góc dưới trái -> góc trên phải)
            case 1:
            case 0: return { x: relLeft + w / 2, y: relTop }; // Sửu, Tý -> cạnh trên
            case 11: return { x: relLeft, y: relTop }; // Hợi (góc dưới phải -> góc trên trái)
            default: return { x: relLeft + w / 2, y: relTop + h / 2 };
        }
    }

    const MENH_COLORS = {
        hoa:  { dot: '#dc2626', main: 'rgba(220, 38, 38, 0.85)',  sub: 'rgba(220, 38, 38, 0.68)' },
        thuy: { dot: '#1d4ed8', main: 'rgba(29, 78, 216, 0.85)',  sub: 'rgba(29, 78, 216, 0.68)' },
        moc:  { dot: '#15803d', main: 'rgba(21, 128, 61, 0.85)',  sub: 'rgba(21, 128, 61, 0.68)' },
        tho:  { dot: '#d97706', main: 'rgba(217, 119, 6, 0.88)',  sub: 'rgba(217, 119, 6, 0.72)' },
        kim:  { dot: '#111827', main: 'rgba(17, 24, 39, 0.88)',   sub: 'rgba(17, 24, 39, 0.70)' },
    };

    function clearPalaceHighlight() {
        selectedBranch = null;
        const board = document.getElementById('lasoBoard');
        if (!board) return;
        board.classList.remove('has-active-selection');
        board.querySelectorAll('.palace-cell').forEach((cell) => {
            cell.classList.remove('is-selected', 'is-related', 'is-nhi-hop');
        });
        board.querySelectorAll('.tuan-triet-marker').forEach((mk) => {
            mk.classList.remove('is-dimmed');
        });
        const svg = document.getElementById('lasoLinesSvg');
        if (svg) svg.innerHTML = '';
        const clearBtn = document.getElementById('btnClearLines');
        if (clearBtn) clearBtn.style.display = 'none';
    }

    function drawTamPhuongTuChinh(branch) {
        const board = document.getElementById('lasoBoard');
        const svg = document.getElementById('lasoLinesSvg');
        if (!board || !svg) return;

        selectedBranch = branch;
        const opp = mod(branch + 6, 12);
        const tri1 = mod(branch + 4, 12);
        const tri2 = mod(branch + 8, 12);
        const nhiHop = mod(1 - branch, 12);
        const activeSet = new Set([branch, opp, tri1, tri2, nhiHop]);

        board.classList.add('has-active-selection');

        const cells = {};
        board.querySelectorAll('.palace-cell').forEach((cell) => {
            const b = parseInt(cell.getAttribute('data-branch'), 10);
            cells[b] = cell;
            cell.classList.remove('is-selected', 'is-related', 'is-nhi-hop');
            if (b === branch) cell.classList.add('is-selected');
            else if (b === opp || b === tri1 || b === tri2) cell.classList.add('is-related');
            else if (b === nhiHop) cell.classList.add('is-nhi-hop');
        });

        board.querySelectorAll('.tuan-triet-marker').forEach((mk) => {
            const b1 = parseInt(mk.getAttribute('data-b1') || '-1', 10);
            const b2 = parseInt(mk.getAttribute('data-b2') || '-1', 10);
            const isRelatedMarker = activeSet.has(b1) || activeSet.has(b2);
            mk.classList.toggle('is-dimmed', !isRelatedMarker);
        });

        const menhEl = board.getAttribute('data-menh-element') || 'hoa';
        const palette = MENH_COLORS[menhEl] || MENH_COLORS.hoa;

        const boardRect = board.getBoundingClientRect();
        svg.setAttribute('viewBox', `0 0 ${boardRect.width} ${boardRect.height}`);

        const pSel = getPalaceInnerAnchor(cells[branch], boardRect);
        const targets = [
            { b: opp, color: palette.main, width: 2.1, dash: '' },
            { b: tri1, color: palette.sub, width: 1.8, dash: '' },
            { b: tri2, color: palette.sub, width: 1.8, dash: '' },
            { b: nhiHop, color: palette.sub, width: 1.7, dash: '6,4' },
        ];

        const linesHtml = targets.map((t) => {
            const pT = getPalaceInnerAnchor(cells[t.b], boardRect);
            const dashAttr = t.dash ? `stroke-dasharray="${t.dash}"` : '';
            return `<line x1="${pSel.x}" y1="${pSel.y}" x2="${pT.x}" y2="${pT.y}" stroke="${t.color}" stroke-width="${t.width}" ${dashAttr} />`
                + `<circle cx="${pT.x}" cy="${pT.y}" r="3.4" fill="${t.color}" />`;
        }).join('') + `<circle cx="${pSel.x}" cy="${pSel.y}" r="4.5" fill="${palette.dot}" />`;

        svg.innerHTML = linesHtml;
        const clearBtn = document.getElementById('btnClearLines');
        if (clearBtn) clearBtn.style.display = '';
    }

    // Popover tra cứu sao
    const popover = document.getElementById('starPopover');
    function showStarPopover(btn) {
        if (!popover) return;
        const name = btn.getAttribute('data-star-name') || '';
        const br = btn.getAttribute('data-star-br') || '';
        const info = starCatalog[name] || {
            name,
            element: 'Đang cập nhật',
            nature: 'Sao Tử Vi',
            meaning: 'Phụ tinh trong hệ thống Tử Vi Đẩu Số Tân Biên.',
        };

        document.getElementById('spName').textContent = info.name || name;
        document.getElementById('spBrightness').textContent = br ? `(${br})` : '';
        document.getElementById('spElement').textContent = info.element || '';
        document.getElementById('spNature').textContent = info.nature || '';
        document.getElementById('spMeaning').textContent = info.meaning || '';

        popover.classList.remove('hidden');
        popover.setAttribute('aria-hidden', 'false');

        const rect = btn.getBoundingClientRect();
        const popW = popover.offsetWidth || 320;
        const popH = popover.offsetHeight || 160;

        let left = rect.left + 8;
        if (left + popW > window.innerWidth - 12) {
            left = window.innerWidth - popW - 12;
        }
        if (left < 12) left = 12;

        let top = rect.bottom + 8;
        if (top + popH > window.innerHeight - 12) {
            top = rect.top - popH - 8;
        }
        if (top < 12) top = 12;

        popover.style.left = left + 'px';
        popover.style.top = top + 'px';
    }

    function hideStarPopover() {
        if (!popover) return;
        popover.classList.add('hidden');
        popover.setAttribute('aria-hidden', 'true');
    }

    const spClose = document.getElementById('spClose');
    if (spClose) spClose.addEventListener('click', hideStarPopover);

    document.addEventListener('click', (e) => {
        const jumpPill = e.target.closest('.tb-palace-pill[data-jump-branch]');
        if (jumpPill) {
            e.stopPropagation();
            const b = parseInt(jumpPill.getAttribute('data-jump-branch') || '-1', 10);
            if (b >= 0 && b <= 11) {
                drawTamPhuongTuChinh(b);
            }
            return;
        }

        const stepBtn = e.target.closest('[data-inline-year-step]');
        if (stepBtn) {
            e.stopPropagation();
            const step = parseInt(stepBtn.getAttribute('data-inline-year-step') || '0', 10);
            const board = document.getElementById('lasoBoard');
            const curr = parseInt((board && board.getAttribute('data-view-year')) || (yearInput && yearInput.value) || String(new Date().getFullYear()), 10);
            switchViewYear(curr + step);
            return;
        }

        const starBtn = e.target.closest('.star-item[data-star-name], .tuan-triet-marker[data-star-name]');
        if (starBtn) {
            e.stopPropagation();
            showStarPopover(starBtn);
            return;
        }

        if (popover && !popover.contains(e.target)) {
            hideStarPopover();
        }

        const palace = e.target.closest('.palace-cell[data-branch]');
        if (palace) {
            const b = parseInt(palace.getAttribute('data-branch'), 10);
            if (selectedBranch === b) {
                clearPalaceHighlight();
            } else {
                drawTamPhuongTuChinh(b);
            }
            return;
        }

        if (e.target.closest('.thien-ban')) {
            if (e.target.closest('.tb-transit-panel, select, button, input')) {
                return;
            }
            clearPalaceHighlight();
        }
    });

    function syncInlineMonthDay() {
        const board = document.getElementById('lasoBoard');
        const monthSel = document.getElementById('inlineViewMonth');
        const daySel = document.getElementById('inlineViewDay');
        if (!board || !monthSel || !daySel) return;

        const thang1Pos = parseInt(board.getAttribute('data-thang1-pos') || '0', 10);
        const month = Math.max(1, Math.min(12, parseInt(monthSel.value || '1', 10)));
        const day = Math.max(1, Math.min(30, parseInt(daySel.value || '1', 10)));

        const monthBranch = mod(thang1Pos + month - 1, 12);
        const dayBranch = mod(monthBranch + day - 1, 12);

        board.setAttribute('data-view-month', String(month));
        board.setAttribute('data-view-day', String(day));

        const getPalaceLabel = (b) => {
            const cell = board.querySelector(`.palace-cell[data-branch="${b}"]`);
            if (!cell) return '';
            const pName = cell.getAttribute('data-palace-name') || '';
            const bName = cell.getAttribute('data-branch-name') || '';
            return `${pName} (${bName})`;
        };

        const monthPill = document.getElementById('inlineMonthPalace');
        if (monthPill) {
            monthPill.textContent = getPalaceLabel(monthBranch);
            monthPill.setAttribute('data-jump-branch', String(monthBranch));
        }
        const dayPill = document.getElementById('inlineDayPalace');
        if (dayPill) {
            dayPill.textContent = getPalaceLabel(dayBranch);
            dayPill.setAttribute('data-jump-branch', String(dayBranch));
        }

        board.querySelectorAll('.palace-cell[data-branch]').forEach((cell) => {
            const b = parseInt(cell.getAttribute('data-branch'), 10);
            const nhEl = cell.querySelector('.foot-nh');
            if (nhEl) nhEl.classList.toggle('active-nh', b === monthBranch);
            const dayBadge = cell.querySelector('[data-day-badge]');
            if (dayBadge) {
                dayBadge.classList.toggle('hidden', b !== dayBranch);
                if (b === dayBranch) dayBadge.textContent = `Ng.${day}`;
            }
        });

        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('month', String(month));
        nextUrl.searchParams.set('day', String(day));
        window.history.replaceState({}, '', nextUrl.toString());
    }

    document.addEventListener('change', (e) => {
        if (e.target && e.target.id === 'inlineViewYear') {
            switchViewYear(e.target.value);
        } else if (e.target && (e.target.id === 'inlineViewMonth' || e.target.id === 'inlineViewDay')) {
            syncInlineMonthDay();
        }
    });

    window.addEventListener('resize', () => {
        if (selectedBranch !== null) {
            drawTamPhuongTuChinh(selectedBranch);
        }
    });

    const clearBtn = document.getElementById('btnClearLines');
    if (clearBtn) clearBtn.addEventListener('click', clearPalaceHighlight);

    // Toggle Sao Lưu & Lưu Tứ Hóa
    const toggleLuu = document.getElementById('toggleLuuStars');
    function syncLuuVisibility() {
        const wrap = document.getElementById('lasoBoardWrap');
        if (!wrap || !toggleLuu) return;
        wrap.classList.toggle('hide-luu', !toggleLuu.checked);
    }
    if (toggleLuu) {
        toggleLuu.addEventListener('change', syncLuuVisibility);
    }

    // Toggle Theme Giấy cổ điển / Trắng sáng
    const toggleThemeBtn = document.getElementById('btnToggleBoardTheme');
    let currentTheme = (window.APP_CONFIG && window.APP_CONFIG.defaultTheme === 'light') ? 'light' : 'paper';

    function applyBoardTheme() {
        const wrap = document.getElementById('lasoBoardWrap');
        const label = document.getElementById('boardThemeLabel');
        if (wrap) {
            wrap.classList.toggle('theme-paper', currentTheme === 'paper');
            wrap.classList.toggle('theme-light', currentTheme === 'light');
        }
        if (label) {
            label.textContent = currentTheme === 'light' ? 'Trắng sáng' : 'Giấy cổ điển';
        }
    }

    if (toggleThemeBtn) {
        toggleThemeBtn.addEventListener('click', () => {
            currentTheme = currentTheme === 'paper' ? 'light' : 'paper';
            applyBoardTheme();
        });
    }

    // Chuyển Năm xem hạn tức thì
    const workspace = document.getElementById('chartWorkspace');
    const yearInput = document.getElementById('inputViewYear');

    async function switchViewYear(targetYear) {
        const year = Math.max(1900, Math.min(2100, parseInt(targetYear, 10) || new Date().getFullYear()));
        if (yearInput) yearInput.value = year;

        const board = document.getElementById('lasoBoard');
        const monthSel = document.getElementById('inlineViewMonth');
        const daySel = document.getElementById('inlineViewDay');
        const currMonth = monthSel ? parseInt(monthSel.value || '1', 10) : parseInt((board && board.getAttribute('data-view-month')) || '1', 10);
        const currDay = daySel ? parseInt(daySel.value || '1', 10) : parseInt((board && board.getAttribute('data-view-day')) || '1', 10);
        const shareToken = board ? (board.getAttribute('data-share-token') || '') : '';

        if (!workspace && !shareToken) return;
        const isQuick = workspace ? (workspace.getAttribute('data-is-quick') === '1') : false;
        const chartId = workspace ? parseInt(workspace.getAttribute('data-chart-id') || '0', 10) : 0;

        if (isQuick || (chartId <= 0 && !shareToken)) {
            const urlObj = new URL(window.location.href);
            urlObj.searchParams.set('year', String(year));
            urlObj.searchParams.set('month', String(currMonth));
            urlObj.searchParams.set('day', String(currDay));
            window.location.href = urlObj.toString();
            return;
        }

        try {
            let res;
            if (shareToken) {
                const base = (window.APP_CONFIG && window.APP_CONFIG.baseUrl ? window.APP_CONFIG.baseUrl : '/').replace(/\/+$/, '');
                const resp = await fetch(`${base}/api/share/${encodeURIComponent(shareToken)}/compute?year=${year}&month=${currMonth}&day=${currDay}`, {
                    headers: { 'Accept': 'application/json' },
                });
                res = await resp.json();
                if (!resp.ok || !res.ok) throw new Error(res.error || 'Không tính được năm xem hạn.');
            } else {
                res = await window.AppUtils.apiRequest(`/api/charts/${chartId}/compute?year=${year}&month=${currMonth}&day=${currDay}`, 'GET');
            }

            const container = document.getElementById('boardContainer');
            if (container) {
                container.innerHTML = res.board_html;
                selectedBranch = null;
                applyBoardTheme();
                syncLuuVisibility();
            }
            if (workspace) {
                workspace.setAttribute('data-view-year', String(year));
            }
            const yrLabel = document.getElementById('yearNoteLabel');
            if (yrLabel) yrLabel.textContent = String(year);
            const yrNoteInput = document.getElementById('yearNoteInput');
            if (yrNoteInput) yrNoteInput.value = res.year_note || '';
            document.querySelectorAll('.js-sync-year').forEach((el) => {
                el.textContent = String(year);
            });
            const exportBtn = document.getElementById('btnExportPng');
            if (exportBtn) {
                const oldName = (exportBtn.getAttribute('data-export-name') || 'lasotuvi').replace(/-\d{4}$/, '');
                exportBtn.setAttribute('data-export-name', `${oldName}-${year}`);
            }
            const nextUrl = new URL(window.location.href);
            nextUrl.searchParams.set('year', String(year));
            nextUrl.searchParams.set('month', String(currMonth));
            nextUrl.searchParams.set('day', String(currDay));
            window.history.replaceState({}, '', nextUrl.toString());
        } catch (err) {
            if (window.AppUtils) window.AppUtils.showToast(err.message, 'error');
        }
    }

    const prevYearBtn = document.getElementById('btnPrevYear');
    const nextYearBtn = document.getElementById('btnNextYear');
    const applyYearBtn = document.getElementById('btnApplyYear');
    if (prevYearBtn && yearInput) {
        prevYearBtn.addEventListener('click', () => switchViewYear(parseInt(yearInput.value, 10) - 1));
    }
    if (nextYearBtn && yearInput) {
        nextYearBtn.addEventListener('click', () => switchViewYear(parseInt(yearInput.value, 10) + 1));
    }
    if (applyYearBtn && yearInput) {
        applyYearBtn.addEventListener('click', () => switchViewYear(yearInput.value));
        yearInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                switchViewYear(yearInput.value);
            }
        });
    }
    document.querySelectorAll('.js-jump-year').forEach((btn) => {
        btn.addEventListener('click', () => switchViewYear(btn.getAttribute('data-year')));
    });

    // Xuất ảnh PNG nét cao (3x)
    const exportPngBtn = document.getElementById('btnExportPng');
    if (exportPngBtn) {
        exportPngBtn.addEventListener('click', async () => {
            const wrap = document.getElementById('lasoBoardWrap');
            if (!wrap || typeof window.html2canvas !== 'function') {
                alert('Thư viện xuất ảnh chưa sẵn sàng.');
                return;
            }
            const origText = exportPngBtn.textContent;
            exportPngBtn.disabled = true;
            exportPngBtn.textContent = 'Đang xuất ảnh...';
            try {
                const canvas = await window.html2canvas(wrap, {
                    scale: 3,
                    backgroundColor: currentTheme === 'light' ? '#ffffff' : '#fdf8ec',
                    useCORS: true,
                    logging: false,
                });
                const link = document.createElement('a');
                const filename = (exportPngBtn.getAttribute('data-export-name') || 'laso-tuvi') + '.png';
                link.download = filename;
                link.href = canvas.toDataURL('image/png');
                link.click();
                if (window.AppUtils) window.AppUtils.showToast('Đã tải xuống ảnh PNG lá số nét cao.', 'success');
            } catch (err) {
                if (window.AppUtils) window.AppUtils.showToast('Xuất ảnh thất bại: ' + err.message, 'error');
            } finally {
                exportPngBtn.disabled = false;
                exportPngBtn.textContent = origText;
            }
        });
    }

    // In A4
    const printBtn = document.getElementById('btnPrintA4');
    if (printBtn) {
        printBtn.addEventListener('click', () => {
            clearPalaceHighlight();
            window.print();
        });
    }
})();
