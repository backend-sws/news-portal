import './bootstrap';
import { initHindiTransliteration } from './hindi-transliterate';

const previewUrls = new WeakMap();

function formatBytes(bytes) {
    if (!Number.isFinite(bytes) || bytes <= 0) {
        return '';
    }
    if (bytes < 1024) {
        return `${bytes} B`;
    }
    const kb = bytes / 1024;
    if (kb < 1024) {
        return `${kb.toFixed(1)} KB`;
    }
    return `${(kb / 1024).toFixed(2)} MB`;
}

function revokePreviewUrl(el) {
    const prev = previewUrls.get(el);
    if (prev) {
        URL.revokeObjectURL(prev);
        previewUrls.delete(el);
    }
}

function setStatus(statusEl, message, isError = false) {
    if (!statusEl) {
        return;
    }
    if (!message) {
        statusEl.textContent = '';
        statusEl.classList.add('hidden');
        statusEl.classList.remove('text-emerald-700', 'bg-emerald-50', 'border-emerald-200', 'text-[#ce0f2e]', 'bg-rose-50', 'border-rose-200');
        return;
    }
    statusEl.textContent = message;
    statusEl.classList.remove('hidden', 'text-emerald-700', 'bg-emerald-50', 'border-emerald-200', 'text-[#ce0f2e]', 'bg-rose-50', 'border-rose-200');
    if (isError) {
        statusEl.classList.add('text-[#ce0f2e]', 'bg-rose-50', 'border-rose-200');
    } else {
        statusEl.classList.add('text-emerald-700', 'bg-emerald-50', 'border-emerald-200');
    }
}

function resolveTargets(el) {
    return {
        boxEl: el.dataset.previewBox ? document.querySelector(el.dataset.previewBox) : null,
        imgEl: el.dataset.previewImg ? document.querySelector(el.dataset.previewImg) : null,
        audioEl: el.dataset.previewAudio ? document.querySelector(el.dataset.previewAudio) : null,
        statusEl: el.dataset.previewStatus ? document.querySelector(el.dataset.previewStatus) : null,
        clearBtn: el.dataset.previewClear ? document.querySelector(el.dataset.previewClear) : null,
        urlInput: el.dataset.urlInput ? document.querySelector(el.dataset.urlInput) : null,
    };
}

function applyUrlPreview(url, targets, labelText = '✓ Image URL preview ready') {
    const { boxEl, imgEl, audioEl, statusEl } = targets;
    const cleanUrl = (url || '').trim();

    if (!cleanUrl) {
        return false;
    }

    if (imgEl) {
        imgEl.src = cleanUrl;
        imgEl.classList.remove('hidden');
    }
    if (audioEl) {
        audioEl.src = cleanUrl;
        audioEl.load();
    }
    if (boxEl) {
        boxEl.classList.remove('hidden');
    }
    setStatus(statusEl, labelText, false);
    return true;
}

function resetInputPreview(input) {
    const targets = resolveTargets(input);
    const { boxEl, imgEl, audioEl, statusEl, clearBtn, urlInput } = targets;

    revokePreviewUrl(input);
    input.value = '';
    input.setCustomValidity('');
    input.removeAttribute('aria-invalid');
    if (clearBtn) {
        clearBtn.classList.add('hidden');
    }

    if (urlInput && urlInput.value.trim()) {
        applyUrlPreview(urlInput.value, targets, '✓ Existing / URL preview active');
        return;
    }

    const initialSrc = imgEl?.dataset.initialSrc || audioEl?.dataset.initialSrc || '';
    if (initialSrc) {
        if (imgEl) {
            imgEl.src = initialSrc;
            imgEl.classList.remove('hidden');
        }
        if (audioEl) {
            audioEl.src = initialSrc;
            audioEl.load();
        }
        if (boxEl) {
            boxEl.classList.remove('hidden');
        }
        setStatus(statusEl, '', false);
        return;
    }

    if (imgEl) {
        imgEl.removeAttribute('src');
    }
    if (audioEl) {
        audioEl.removeAttribute('src');
    }
    if (boxEl) {
        boxEl.classList.add('hidden');
    }
    setStatus(statusEl, '', false);
}

function bindMediaPreviewInput(input) {
    const targets = resolveTargets(input);
    const { boxEl, imgEl, audioEl, statusEl, clearBtn, urlInput } = targets;

    if (imgEl && imgEl.dataset.initialSrc === undefined) {
        const attrSrc = imgEl.getAttribute('src') || '';
        imgEl.dataset.initialSrc = attrSrc;
    }
    if (audioEl && audioEl.dataset.initialSrc === undefined) {
        const sourceEl = audioEl.querySelector('source');
        audioEl.dataset.initialSrc = audioEl.getAttribute('src') || sourceEl?.getAttribute('src') || '';
    }

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) {
            resetInputPreview(input);
            return;
        }

        revokePreviewUrl(input);
        const maxMb = Number(input.dataset.maxMb || 0);
        const sizeLabel = formatBytes(file.size);

        if (maxMb > 0 && file.size > maxMb * 1024 * 1024) {
            const msg = `! "${file.name}" (${sizeLabel}) exceeds max ${maxMb} MB limit.`;
            input.setCustomValidity(msg);
            input.setAttribute('aria-invalid', 'true');
            setStatus(statusEl, msg, true);
        } else {
            input.setCustomValidity('');
            input.removeAttribute('aria-invalid');
            setStatus(statusEl, `✓ Ready: ${file.name} (${sizeLabel})`, false);
        }

        const objectUrl = URL.createObjectURL(file);
        previewUrls.set(input, objectUrl);

        if (imgEl) {
            imgEl.src = objectUrl;
            imgEl.classList.remove('hidden');
        }
        if (audioEl) {
            audioEl.src = objectUrl;
            audioEl.load();
        }
        if (boxEl) {
            boxEl.classList.remove('hidden');
        }
        if (clearBtn) {
            clearBtn.classList.remove('hidden');
        }
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            resetInputPreview(input);
        });
    }

    if (urlInput) {
        const handleUrlChange = () => {
            if (input.files && input.files.length > 0) {
                return;
            }
            const val = urlInput.value.trim();
            if (val) {
                applyUrlPreview(val, targets, audioEl ? '✓ Audio URL loaded' : '✓ URL preview loaded');
            } else {
                resetInputPreview(input);
            }
        };
        urlInput.addEventListener('input', handleUrlChange);
        urlInput.addEventListener('change', handleUrlChange);
    }
}

function bindUrlOnlyPreview(urlInput) {
    const targets = resolveTargets(urlInput);
    const { boxEl, imgEl, statusEl } = targets;

    const refresh = () => {
        const val = urlInput.value.trim();
        if (val) {
            applyUrlPreview(val, targets, '✓ Cover image preview loaded');
        } else {
            if (imgEl) {
                imgEl.removeAttribute('src');
            }
            if (boxEl) {
                boxEl.classList.add('hidden');
            }
            setStatus(statusEl, '', false);
        }
    };

    urlInput.addEventListener('input', refresh);
    urlInput.addEventListener('change', refresh);
}

function initMediaPreviews() {
    document.querySelectorAll('input[type="file"][data-media-preview]').forEach(bindMediaPreviewInput);
    document.querySelectorAll('input[data-url-preview]').forEach(bindUrlOnlyPreview);
}

window.resetMediaPreview = (selectorOrEl) => {
    const el = typeof selectorOrEl === 'string' ? document.querySelector(selectorOrEl) : selectorOrEl;
    if (el) {
        resetInputPreview(el);
    }
};

function initAll() {
    initMediaPreviews();
    initHindiTransliteration();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
} else {
    initAll();
}
