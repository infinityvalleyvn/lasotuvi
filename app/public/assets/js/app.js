(function () {
    'use strict';

    const cfg = window.APP_CONFIG || { baseUrl: '/', csrfToken: '' };

    function url(path) {
        const base = (cfg.baseUrl || '/').replace(/\/+$/, '');
        const clean = '/' + String(path || '').replace(/^\/+/, '');
        return base + clean;
    }

    function showToast(message, type = 'info') {
        const container = document.getElementById('toastContainer');
        if (!container) return;
        const el = document.createElement('div');
        el.className = 'toast toast-' + type;
        el.textContent = message;
        container.appendChild(el);
        setTimeout(() => {
            el.remove();
        }, 3500);
    }

    async function apiRequest(path, method = 'GET', data = null) {
        const opts = {
            method,
            headers: {
                'Accept': 'application/json',
                'X-CSRF-Token': cfg.csrfToken || '',
            },
            credentials: 'same-origin',
        };
        if (data !== null && method !== 'GET') {
            opts.headers['Content-Type'] = 'application/json';
            opts.body = JSON.stringify(data);
        }
        const res = await fetch(url(path), opts);
        const json = await res.json().catch(() => ({ ok: false, error: 'Phản hồi máy chủ không hợp lệ.' }));
        if (!res.ok || !json.ok) {
            throw new Error(json.error || ('Lỗi HTTP ' + res.status));
        }
        return json;
    }

    window.AppUtils = { url, showToast, apiRequest };

    // === MODAL LẬP / SỬA LÁ SỐ ===
    const modal = document.getElementById('chartFormModal');
    const chartForm = document.getElementById('chartForm');
    const calendarTypeEl = document.getElementById('cfCalendarType');
    const leapWrapEl = document.getElementById('cfLeapWrap');
    const previewBoxEl = document.getElementById('cfCalendarPreview');
    let previewTimer = null;

    function toggleLeapCheckbox() {
        if (!calendarTypeEl || !leapWrapEl) return;
        const isLunar = calendarTypeEl.value === 'lunar';
        leapWrapEl.classList.toggle('hidden', !isLunar);
        if (!isLunar) {
            const leapInput = document.getElementById('cfLeap');
            if (leapInput) leapInput.checked = false;
        }
    }

    async function updateCalendarPreview() {
        if (!previewBoxEl || !chartForm) return;
        const params = new URLSearchParams({
            calendar_type: document.getElementById('cfCalendarType').value,
            day: document.getElementById('cfDay').value,
            month: document.getElementById('cfMonth').value,
            year: document.getElementById('cfYear').value,
            hour: document.getElementById('cfHour').value,
            minute: document.getElementById('cfMinute').value,
            leap: document.getElementById('cfLeap').checked ? '1' : '0',
        });
        try {
            const res = await apiRequest('/api/calendar/preview?' + params.toString());
            const cal = res.calendar;
            const solarStr = `${String(cal.solar.day).padStart(2, '0')}/${String(cal.solar.month).padStart(2, '0')}/${cal.solar.year}`;
            const lunarStr = `${String(cal.lunar.day).padStart(2, '0')}/${String(cal.lunar.month).padStart(2, '0')}/${cal.lunar.year}${cal.lunar.leap ? ' (Nhuận)' : ''}`;
            let html = `<strong>Quy đổi an sao:</strong> Dương lịch <b>${solarStr}</b> ↔ Âm lịch <b>${lunarStr}</b> · Năm <b>${cal.year_label}</b> · Giờ <b>${cal.hour_label}</b>`;
            if (res.leap_month_of_year) {
                html += ` <span class="muted-text">(Năm ${cal.lunar.year} ÂL nhuận tháng ${res.leap_month_of_year})</span>`;
            }
            if (cal.special_notes && cal.special_notes.length) {
                html += `<div style="color:#b45309;margin-top:4px;">ⓘ ${cal.special_notes.join(' ')}</div>`;
            }
            previewBoxEl.innerHTML = html;
        } catch (err) {
            previewBoxEl.textContent = 'Không thể quy đổi ngày sinh này: ' + err.message;
        }
    }

    function schedulePreview() {
        clearTimeout(previewTimer);
        previewTimer = setTimeout(updateCalendarPreview, 180);
    }

    function openChartModal(editData = null) {
        if (!modal) {
            window.location.href = url('/?new=1');
            return;
        }
        const titleEl = document.getElementById('chartModalTitle');
        const submitBtn = document.getElementById('cfSubmitBtn');
        chartForm.reset();

        if (editData) {
            titleEl.textContent = 'Chỉnh sửa thông tin lá số';
            submitBtn.textContent = 'Cập nhật lá số';
            document.getElementById('cfId').value = editData.id || '';
            document.getElementById('cfFullName').value = editData.full_name || '';
            document.getElementById('cfPhone').value = editData.phone || '';
            document.getElementById('cfGender').value = editData.gender || 'M';
            document.getElementById('cfCalendarType').value = editData.calendar_type || 'solar';
            document.getElementById('cfDay').value = editData.birth_day || 15;
            document.getElementById('cfMonth').value = editData.birth_month || 5;
            document.getElementById('cfYear').value = editData.birth_year || 1992;
            document.getElementById('cfHour').value = editData.birth_hour ?? 9;
            document.getElementById('cfMinute').value = editData.birth_minute ?? 0;
            document.getElementById('cfLeap').checked = !!editData.lunar_is_leap;
            document.getElementById('cfGroupId').value = editData.group_id || '';
            document.getElementById('cfTags').value = editData.tags || '';
            document.getElementById('cfViewYear').value = editData.default_view_year || new Date().getFullYear();
        } else {
            titleEl.textContent = 'Lập Lá Số Tử Vi Mới';
            submitBtn.textContent = 'Lưu & Lập lá số';
            document.getElementById('cfId').value = '';
            document.getElementById('cfViewYear').value = new Date().getFullYear();
        }

        toggleLeapCheckbox();
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        updateCalendarPreview();
    }

    function closeChartModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-open-chart-modal]').forEach((btn) => {
        btn.addEventListener('click', () => openChartModal(null));
    });
    document.querySelectorAll('[data-close-chart-modal]').forEach((btn) => {
        btn.addEventListener('click', closeChartModal);
    });
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeChartModal();
        });
    }

    document.querySelectorAll('[data-edit-chart]').forEach((btn) => {
        btn.addEventListener('click', () => {
            try {
                const payload = JSON.parse(btn.getAttribute('data-edit-chart') || '{}');
                openChartModal(payload);
            } catch (e) {
                showToast('Không đọc được dữ liệu lá số.', 'error');
            }
        });
    });

    if (chartForm) {
        ['cfCalendarType', 'cfDay', 'cfMonth', 'cfYear', 'cfHour', 'cfMinute', 'cfLeap'].forEach((id) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('change', () => {
                if (id === 'cfCalendarType') toggleLeapCheckbox();
                schedulePreview();
            });
            el.addEventListener('input', schedulePreview);
        });

        document.querySelectorAll('[data-set-hour]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('cfHour').value = btn.getAttribute('data-set-hour');
                document.getElementById('cfMinute').value = '0';
                schedulePreview();
            });
        });

        chartForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('cfId').value.trim();
            const payload = {
                full_name: document.getElementById('cfFullName').value.trim(),
                phone: document.getElementById('cfPhone').value.trim(),
                gender: document.getElementById('cfGender').value,
                calendar_type: document.getElementById('cfCalendarType').value,
                birth_day: parseInt(document.getElementById('cfDay').value, 10),
                birth_month: parseInt(document.getElementById('cfMonth').value, 10),
                birth_year: parseInt(document.getElementById('cfYear').value, 10),
                birth_hour: parseInt(document.getElementById('cfHour').value, 10),
                birth_minute: parseInt(document.getElementById('cfMinute').value || '0', 10),
                lunar_is_leap: document.getElementById('cfLeap').checked ? 1 : 0,
                group_id: document.getElementById('cfGroupId').value || null,
                tags: document.getElementById('cfTags').value,
                default_view_year: parseInt(document.getElementById('cfViewYear').value, 10),
            };

            try {
                if (id) {
                    await apiRequest(`/api/charts/${id}/update`, 'POST', payload);
                    showToast('Đã cập nhật lá số thành công.', 'success');
                    window.location.reload();
                } else {
                    const res = await apiRequest('/api/charts', 'POST', payload);
                    window.location.href = res.redirect || url('/chart/' + res.id);
                }
            } catch (err) {
                showToast(err.message, 'error');
            }
        });

        const quickBtn = document.getElementById('btnQuickViewFromModal');
        if (quickBtn) {
            quickBtn.addEventListener('click', () => {
                const params = new URLSearchParams({
                    full_name: document.getElementById('cfFullName').value.trim() || 'Đương số xem nhanh',
                    gender: document.getElementById('cfGender').value,
                    calendar_type: document.getElementById('cfCalendarType').value,
                    birth_day: document.getElementById('cfDay').value,
                    birth_month: document.getElementById('cfMonth').value,
                    birth_year: document.getElementById('cfYear').value,
                    birth_hour: document.getElementById('cfHour').value,
                    birth_minute: document.getElementById('cfMinute').value || '0',
                    lunar_is_leap: document.getElementById('cfLeap').checked ? '1' : '0',
                    year: document.getElementById('cfViewYear').value || String(new Date().getFullYear()),
                });
                window.location.href = url('/quick?' + params.toString());
            });
        }
    }

    if (new URLSearchParams(window.location.search).get('new') === '1' && modal) {
        openChartModal(null);
    }

    // === DASHBOARD ACTIONS ===
    document.querySelectorAll('[data-toggle-fav]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-toggle-fav');
            try {
                const res = await apiRequest(`/api/charts/${id}/favorite`, 'POST', {});
                btn.classList.toggle('active', res.is_favorite);
                btn.textContent = res.is_favorite ? '★' : '☆';
                showToast(res.is_favorite ? 'Đã thêm vào Yêu thích.' : 'Đã bỏ Yêu thích.', 'success');
            } catch (err) {
                showToast(err.message, 'error');
            }
        });
    });

    document.querySelectorAll('[data-delete-chart]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-delete-chart');
            const name = btn.getAttribute('data-chart-name') || 'lá số này';
            if (!confirm(`Bạn có chắc chắn muốn xóa vĩnh viễn lá số "${name}"?`)) return;
            try {
                await apiRequest(`/api/charts/${id}/delete`, 'POST', {});
                const card = btn.closest('.chart-card');
                if (card) card.remove();
                showToast('Đã xóa lá số.', 'success');
            } catch (err) {
                showToast(err.message, 'error');
            }
        });
    });

    // === WORKSPACE TABS & NOTES & SHARE & RELATIONS ===
    const workspace = document.getElementById('chartWorkspace');
    if (workspace) {
        const chartId = parseInt(workspace.getAttribute('data-chart-id') || '0', 10);

        document.querySelectorAll('.side-tab').forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-tab');
                document.querySelectorAll('.side-tab').forEach((t) => t.classList.toggle('active', t === tab));
                document.querySelectorAll('.side-panel').forEach((p) => {
                    p.classList.toggle('active', p.id === 'tabPanel-' + target);
                });
            });
        });

        // Save Quick Chart
        const saveQuickBtn = document.getElementById('btnSaveQuickChart');
        if (saveQuickBtn) {
            saveQuickBtn.addEventListener('click', async () => {
                try {
                    const payload = JSON.parse(saveQuickBtn.getAttribute('data-quick-payload') || '{}');
                    const name = prompt('Nhập họ tên để lưu vào danh bạ:', payload.full_name || 'Đương số mới');
                    if (!name) return;
                    payload.full_name = name;
                    payload.default_view_year = parseInt(workspace.getAttribute('data-view-year') || String(new Date().getFullYear()), 10);
                    const res = await apiRequest('/api/charts', 'POST', payload);
                    window.location.href = res.redirect || url('/chart/' + res.id);
                } catch (err) {
                    showToast(err.message, 'error');
                }
            });
        }

        // Save Notes
        const notesForm = document.getElementById('notesForm');
        if (notesForm && chartId > 0) {
            notesForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const currentYear = workspace.getAttribute('data-view-year') || String(new Date().getFullYear());
                try {
                    await apiRequest(`/api/charts/${chartId}/notes`, 'POST', {
                        client_summary: document.getElementById('clientSummaryInput').value,
                        private_notes: document.getElementById('privateNotesInput').value,
                        year_note_year: currentYear,
                        year_note_text: document.getElementById('yearNoteInput').value,
                        tags: document.getElementById('chartTagsInput').value,
                        default_view_year: parseInt(currentYear, 10),
                    });
                    showToast('Đã lưu Sổ Ghi Chú & Tag.', 'success');
                } catch (err) {
                    showToast(err.message, 'error');
                }
            });
        }

        // Share settings
        const btnSaveShare = document.getElementById('btnSaveShareSettings');
        const btnRegenShare = document.getElementById('btnRegenerateShareToken');
        const btnCopyShare = document.getElementById('btnCopyShareUrl');

        async function updateShare(regenerate = false) {
            const enabled = document.getElementById('shareEnabledCheck').checked;
            const includeSummary = document.getElementById('shareIncludeSummaryCheck').checked;
            try {
                const res = await apiRequest(`/api/charts/${chartId}/share`, 'POST', {
                    share_enabled: enabled,
                    share_include_summary: includeSummary,
                    regenerate,
                });
                const share = res.share;
                document.getElementById('shareUrlBox').classList.toggle('hidden', !share.share_enabled);
                document.getElementById('shareUrlInput').value = share.share_url;
                document.getElementById('btnOpenShareUrl').href = share.share_url;
                showToast(share.share_enabled ? 'Đã bật liên kết chia sẻ.' : 'Đã tắt chia sẻ công khai.', 'success');
            } catch (err) {
                showToast(err.message, 'error');
            }
        }

        if (btnSaveShare) btnSaveShare.addEventListener('click', () => updateShare(false));
        if (btnRegenShare) btnRegenShare.addEventListener('click', () => updateShare(true));
        if (btnCopyShare) {
            btnCopyShare.addEventListener('click', async () => {
                const val = document.getElementById('shareUrlInput').value;
                if (!val) return;
                await navigator.clipboard.writeText(val).catch(() => {});
                showToast('Đã sao chép link chia sẻ gửi khách.', 'success');
            });
        }

        // Family Relations
        const relForm = document.getElementById('addRelationForm');
        const relList = document.getElementById('relationsList');

        function renderRelations(relations) {
            if (!relList) return;
            if (!relations || !relations.length) {
                relList.innerHTML = '<li class="muted-text">Chưa có liên kết người thân nào.</li>';
                return;
            }
            relList.innerHTML = relations.map((r) => `
                <li class="relation-item">
                    <div>
                        <span class="rel-badge">${escapeHtml(r.relation_type)}</span>
                        <a href="${url('/chart/' + r.id)}" class="rel-link"><strong>${escapeHtml(r.full_name)}</strong></a>
                        <div class="rel-sub">${r.birth_year} · ${escapeHtml(r.menh_main_stars || '')}</div>
                    </div>
                    <button type="button" class="btn btn-danger-ghost btn-sm js-remove-relation" data-related-id="${r.id}" title="Gỡ liên kết">×</button>
                </li>
            `).join('');
        }

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, (m) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[m]));
        }

        if (relForm && chartId > 0) {
            relForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const targetId = parseInt(document.getElementById('relTargetChart').value || '0', 10);
                if (!targetId) return;
                try {
                    const res = await apiRequest(`/api/charts/${chartId}/relations`, 'POST', {
                        related_chart_id: targetId,
                        relation_type: document.getElementById('relTypeSelect').value,
                        note: document.getElementById('relNoteInput').value,
                    });
                    renderRelations(res.relations);
                    document.getElementById('relNoteInput').value = '';
                    showToast('Đã liên kết lá số người thân hai chiều.', 'success');
                } catch (err) {
                    showToast(err.message, 'error');
                }
            });
        }

        if (relList && chartId > 0) {
            relList.addEventListener('click', async (e) => {
                const btn = e.target.closest('.js-remove-relation');
                if (!btn) return;
                const relId = btn.getAttribute('data-related-id');
                try {
                    const res = await apiRequest(`/api/charts/${chartId}/relations/${relId}/delete`, 'POST', {});
                    renderRelations(res.relations);
                    showToast('Đã gỡ liên kết.', 'success');
                } catch (err) {
                    showToast(err.message, 'error');
                }
            });
        }
    }

    // === SETTINGS PAGE ===
    const settingsGeneralForm = document.getElementById('settingsGeneralForm');
    if (settingsGeneralForm) {
        settingsGeneralForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            try {
                await apiRequest('/api/settings/general', 'POST', {
                    brand_name: document.getElementById('stBrandName').value,
                    brand_subtitle: document.getElementById('stBrandSubtitle').value,
                    default_theme: document.getElementById('stDefaultTheme').value,
                    gemini_api_key: document.getElementById('stGeminiKey').value,
                    gemini_model: document.getElementById('stGeminiModel').value,
                });
                showToast('Đã lưu cài đặt hệ thống.', 'success');
            } catch (err) {
                showToast(err.message, 'error');
            }
        });
    }

    const settingsPasswordForm = document.getElementById('settingsPasswordForm');
    if (settingsPasswordForm) {
        settingsPasswordForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const pwNew = document.getElementById('pwNew').value;
            const pwConfirm = document.getElementById('pwConfirm').value;
            if (pwNew !== pwConfirm) {
                showToast('Mật khẩu nhập lại không khớp.', 'error');
                return;
            }
            try {
                await apiRequest('/api/settings/password', 'POST', {
                    current_password: document.getElementById('pwCurrent').value,
                    new_password: pwNew,
                });
                settingsPasswordForm.reset();
                showToast('Đã đổi mật khẩu Admin thành công.', 'success');
            } catch (err) {
                showToast(err.message, 'error');
            }
        });
    }

    const createGroupForm = document.getElementById('createGroupForm');
    if (createGroupForm) {
        createGroupForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            try {
                await apiRequest('/api/groups', 'POST', {
                    name: document.getElementById('newGroupName').value,
                    color: document.getElementById('newGroupColor').value,
                });
                window.location.reload();
            } catch (err) {
                showToast(err.message, 'error');
            }
        });
    }

    const groupsTableBody = document.getElementById('groupsTableBody');
    if (groupsTableBody) {
        groupsTableBody.addEventListener('click', async (e) => {
            const tr = e.target.closest('tr[data-group-id]');
            if (!tr) return;
            const gid = tr.getAttribute('data-group-id');
            if (e.target.closest('.js-save-group')) {
                try {
                    await apiRequest(`/api/groups/${gid}/update`, 'POST', {
                        name: tr.querySelector('.js-group-name').value,
                        color: tr.querySelector('.js-group-color').value,
                    });
                    showToast('Đã cập nhật nhóm.', 'success');
                } catch (err) {
                    showToast(err.message, 'error');
                }
            } else if (e.target.closest('.js-delete-group')) {
                if (!confirm('Xóa nhóm này? Các lá số thuộc nhóm sẽ chuyển thành "Chưa phân nhóm".')) return;
                try {
                    await apiRequest(`/api/groups/${gid}/delete`, 'POST', {});
                    tr.remove();
                    showToast('Đã xóa nhóm.', 'success');
                } catch (err) {
                    showToast(err.message, 'error');
                }
            }
        });
    }

    const importInput = document.getElementById('importBackupInput');
    if (importInput) {
        importInput.addEventListener('change', async () => {
            const file = importInput.files && importInput.files[0];
            if (!file) return;
            try {
                const text = await file.text();
                const json = JSON.parse(text);
                const res = await apiRequest('/api/backup/import', 'POST', json);
                showToast(`Đã khôi phục ${res.imported_charts} lá số thành công.`, 'success');
            } catch (err) {
                showToast('Lỗi nhập file JSON: ' + err.message, 'error');
            } finally {
                importInput.value = '';
            }
        });
    }
})();
