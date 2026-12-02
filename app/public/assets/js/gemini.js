(function () {
    'use strict';

    const workspace = document.getElementById('chartWorkspace');
    if (!workspace) return;

    const loadingEl = document.getElementById('geminiLoading');
    const errorEl = document.getElementById('geminiError');
    const resultBox = document.getElementById('geminiResultBox');
    const resultContent = document.getElementById('geminiResultContent');
    const customPromptEl = document.getElementById('geminiCustomPrompt');
    const askBtn = document.getElementById('btnGeminiAsk');

    let latestAiText = '';

    async function runGemini(preset, customPrompt = '') {
        if (!window.AppUtils) return;
        const chartId = parseInt(workspace.getAttribute('data-chart-id') || '0', 10);
        const viewYear = parseInt(workspace.getAttribute('data-view-year') || String(new Date().getFullYear()), 10);
        const isQuick = workspace.getAttribute('data-is-quick') === '1';

        const payload = {
            chart_id: chartId,
            view_year: viewYear,
            preset: preset || 'overview',
            prompt: customPrompt,
        };

        if (isQuick) {
            const quickBtn = document.getElementById('btnSaveQuickChart');
            if (quickBtn) {
                try {
                    payload.quick_input = JSON.parse(quickBtn.getAttribute('data-quick-payload') || '{}');
                } catch (e) {}
            }
        }

        errorEl.classList.add('hidden');
        loadingEl.classList.remove('hidden');

        try {
            const res = await window.AppUtils.apiRequest('/api/ai/analyze', 'POST', payload);
            latestAiText = res.text || '';
            resultContent.textContent = latestAiText;
            resultBox.classList.remove('hidden');
        } catch (err) {
            errorEl.textContent = err.message;
            errorEl.classList.remove('hidden');
        } finally {
            loadingEl.classList.add('hidden');
        }
    }

    document.querySelectorAll('.js-gemini-preset').forEach((btn) => {
        btn.addEventListener('click', () => {
            const preset = btn.getAttribute('data-preset') || 'overview';
            runGemini(preset, '');
        });
    });

    if (askBtn && customPromptEl) {
        askBtn.addEventListener('click', () => {
            const q = customPromptEl.value.trim();
            if (!q) return;
            runGemini('custom', q);
        });
    }

    function insertIntoNote(targetId, label) {
        if (!latestAiText) return;
        const textarea = document.getElementById(targetId);
        if (!textarea) return;
        const existing = textarea.value.trim();
        textarea.value = existing ? (existing + '\n\n' + latestAiText) : latestAiText;

        const notesTab = document.querySelector('.side-tab[data-tab="notes"]');
        if (notesTab) notesTab.click();
        textarea.focus();
        window.AppUtils.showToast(`Đã chèn kết quả AI vào "${label}". Hãy bấm Lưu Sổ Ghi Chú.`, 'success');
    }

    const insertClientBtn = document.getElementById('btnInsertToClient');
    const insertPrivateBtn = document.getElementById('btnInsertToPrivate');
    if (insertClientBtn) {
        insertClientBtn.addEventListener('click', () => insertIntoNote('clientSummaryInput', 'Lời luận giải gửi khách'));
    }
    if (insertPrivateBtn) {
        insertPrivateBtn.addEventListener('click', () => insertIntoNote('privateNotesInput', 'Ghi chú nghiệm lý mật'));
    }
})();
