const suggestionCache = new Map();

const COMMON_HINDI_WORDS = {
    aaj: 'आज', kal: 'कल', parso: 'परसों', abhi: 'अभी', yah: 'यह', yaha: 'यहाँ', waha: 'वहाँ',
    me: 'में', mein: 'में', mai: 'मैं', main: 'मैं', hai: 'है', hain: 'हैं', tha: 'था', thi: 'थी', the: 'थे',
    ka: 'का', ki: 'की', ke: 'के', ko: 'को', se: 'से', par: 'पर', aur: 'और', ya: 'या', bhi: 'भी',
    kya: 'क्या', kyun: 'क्यों', kaise: 'कैसे', kab: 'कब', kaha: 'कहाँ', kaun: 'कौन',
    nahi: 'नहीं', na: 'न', haan: 'हाँ', ji: 'जी',
    patna: 'पटना', bihar: 'बिहार', jharkhand: 'झारखंड', bharat: 'भारत', india: 'इंडिया', delhi: 'दिल्ली',
    ranchi: 'रांची', gaya: 'गया', muzaffarpur: 'मुजफ्फरपुर', bhagalpur: 'भागलपुर', darbhanga: 'दरभंगा',
    purnia: 'पूर्णिया', dhanbad: 'धनबाद', jamshedpur: 'जमशेदपुर', bokaro: 'बोकारो',
    khabar: 'खबर', khabrein: 'खबरें', samachar: 'समाचार', vishesh: 'विशेष', report: 'रिपोर्ट',
    sarkar: 'सरकार', mantri: 'मंत्री', mukhyamantri: 'मुख्यमंत्री', rajyapal: 'राज्यपाल',
    vidhansabha: 'विधानसभा', chunav: 'चुनाव', rajniti: 'राजनीति', siyast: 'सियासत', siyasat: 'सियासत',
    baithak: 'बैठक', faisla: 'फैसला', ailan: 'ऐलान', yojana: 'योजना', vikas: 'विकास',
    police: 'पुलिस', karwai: 'कार्रवाई', giraftar: 'गिरफ्तार', janch: 'जांच',
    shiksha: 'शिक्षा', shikshak: 'शिक्षक', pariksha: 'परीक्षा', chhatra: 'छात्र', bharti: 'भर्ती',
    khel: 'खेल', cricket: 'क्रिकेट', match: 'मैच', jeet: 'जीत', haar: 'हार',
    kisan: 'किसान', krishi: 'कृषि', fasal: 'फसल', mausam: 'मौसम', barish: 'बारिश',
    metro: 'मेट्रो', railway: 'रेलवे', train: 'ट्रेन', airport: 'एयरपोर्ट', sadak: 'सड़क', pul: 'पुल',
    desh: 'देश', rajya: 'राज्य', zila: 'ज़िला', jila: 'जिला', gaon: 'गाँव', shahar: 'शहर',
    log: 'लोग', logo: 'लोगों', logon: 'लोगों', yuva: 'युवा', mahila: 'महिला',
    badi: 'बड़ी', bada: 'बड़ा', bade: 'बड़े', nayi: 'नयी', naya: 'नया', naye: 'नये',
    pehle: 'पहले', baad: 'बाद', beech: 'बीच', sath: 'साथ', saath: 'साथ',
    hone: 'होने', hoga: 'होगा', hogi: 'होगी', honge: 'होंगे', hua: 'हुआ', hui: 'हुई', huye: 'हुए',
    kar: 'कर', karna: 'करना', karne: 'करने', kiya: 'किया', kiye: 'किये', di: 'दी', diya: 'दिया', diye: 'दिये',
    liya: 'लिया', lekin: 'लेकर', lekar: 'लेकर', pahunch: 'पहुंच', shuru: 'शुरू', khatam: 'खत्म',
    padtal: 'पड़ताल', bharatnama: 'भारतनामा', panchnama: 'पंचनामा',
    nitish: 'नीतीश', tejashwi: 'तेजस्वी', lalu: 'लालू', samrat: 'सम्राट', modi: 'मोदी',
};

function phoneticFallback(word) {
    const lower = word.toLowerCase();
    if (COMMON_HINDI_WORDS[lower]) {
        return COMMON_HINDI_WORDS[lower];
    }

    const consonants = [
        ['ksh', 'क्ष'], ['gya', 'ज्ञ'], ['shr', 'श्र'],
        ['kh', 'ख'], ['gh', 'घ'], ['chh', 'छ'], ['ch', 'च'],
        ['jh', 'झ'], ['th', 'थ'], ['dh', 'ध'], ['ph', 'फ'],
        ['bh', 'भ'], ['sh', 'श'],
        ['k', 'क'], ['g', 'ग'], ['j', 'ज'], ['t', 'त'],
        ['d', 'द'], ['n', 'न'], ['p', 'प'], ['f', 'फ'],
        ['b', 'ब'], ['m', 'म'], ['y', 'य'], ['r', 'र'],
        ['l', 'ल'], ['v', 'व'], ['w', 'व'], ['s', 'स'],
        ['h', 'ह'], ['z', 'ज़'], ['q', 'क'],
    ];

    const vowelsStart = [
        ['aa', 'आ'], ['ai', 'ऐ'], ['au', 'औ'], ['ee', 'ई'],
        ['oo', 'ऊ'], ['a', 'अ'], ['i', 'इ'], ['u', 'उ'],
        ['e', 'ए'], ['o', 'ओ'],
    ];

    const matras = [
        ['aa', 'ा'], ['ai', 'ै'], ['au', 'ौ'], ['ee', 'ी'],
        ['oo', 'ू'], ['a', ''], ['i', 'ि'], ['u', 'ु'],
        ['e', 'े'], ['o', 'ो'],
    ];

    let out = '';
    let i = 0;

    while (i < lower.length) {
        let matchedC = null;
        for (const [rom, dev] of consonants) {
            if (lower.startsWith(rom, i)) {
                matchedC = [rom, dev];
                break;
            }
        }

        if (matchedC) {
            out += matchedC[1];
            i += matchedC[0].length;
            let matchedM = null;
            for (const [vRom, vMatra] of matras) {
                if (lower.startsWith(vRom, i)) {
                    matchedM = [vRom, vMatra];
                    break;
                }
            }
            if (matchedM) {
                out += matchedM[1];
                i += matchedM[0].length;
            }
            continue;
        }

        let matchedV = null;
        for (const [vRom, vDev] of vowelsStart) {
            if (lower.startsWith(vRom, i)) {
                matchedV = [vRom, vDev];
                break;
            }
        }

        if (matchedV) {
            out += matchedV[1];
            i += matchedV[0].length;
        } else {
            out += lower[i];
            i += 1;
        }
    }

    return out;
}

function shouldSkipWord(word) {
    if (!word || !/^[a-zA-Z]+$/.test(word)) {
        return true;
    }
    // Keep ALL-CAPS acronyms (BPSC, JDU, BJP, CM, PM, etc.) as English
    if (word.length >= 2 && word === word.toUpperCase()) {
        return true;
    }
    return false;
}

async function fetchGoogleTranslit(word) {
    const key = word.toLowerCase();
    if (suggestionCache.has(key)) {
        return suggestionCache.get(key);
    }

    const fallback = phoneticFallback(key);
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), 1400);

    try {
        const url = `https://inputtools.google.com/request?text=${encodeURIComponent(key)}&itc=hi-t-i0-und&num=5&cp=0&cs=1&ie=utf-8&oe=utf-8`;
        const res = await fetch(url, { signal: controller.signal });
        clearTimeout(timer);
        const data = await res.json();
        if (Array.isArray(data) && data[0] === 'SUCCESS' && Array.isArray(data[1]?.[0]?.[1])) {
            const list = data[1][0][1];
            if (list.length > 0) {
                suggestionCache.set(key, list);
                return list;
            }
        }
    } catch {
        clearTimeout(timer);
    }

    const fbList = [fallback];
    suggestionCache.set(key, fbList);
    return fbList;
}

function getBestHindiSync(word) {
    const key = word.toLowerCase();
    const cached = suggestionCache.get(key);
    if (cached && cached.length > 0) {
        return cached[0];
    }
    return phoneticFallback(key);
}

export function initHindiTransliteration() {
    const toggleBtn = document.getElementById('hindi-typing-toggle');
    const bar = document.getElementById('hindi-suggestions-bar');
    const listEl = document.getElementById('hindi-suggestions-list');

    if (!toggleBtn) {
        return;
    }

    let enabled = localStorage.getItem('bl_hindi_typing') !== '0';
    let activeReplaceFn = null;
    let debounceTimer = null;

    const updateToggleUI = () => {
        toggleBtn.dataset.enabled = enabled ? '1' : '0';
        const stateLabel = toggleBtn.querySelector('[data-state]');
        if (enabled) {
            toggleBtn.className = 'inline-flex items-center gap-2 px-3 py-1.5 text-xs font-bold border border-emerald-600 bg-emerald-50 text-emerald-800 cursor-pointer transition';
            if (stateLabel) stateLabel.textContent = 'ON';
        } else {
            toggleBtn.className = 'inline-flex items-center gap-2 px-3 py-1.5 text-xs font-bold border border-slate-300 bg-slate-100 text-slate-600 cursor-pointer transition';
            if (stateLabel) stateLabel.textContent = 'OFF';
            if (bar) bar.classList.add('hidden');
        }
    };

    const showSuggestions = (word, suggestions, replaceCallback) => {
        if (!bar || !listEl || !enabled || !suggestions || suggestions.length === 0) {
            bar?.classList.add('hidden');
            return;
        }
        activeReplaceFn = replaceCallback;
        listEl.innerHTML = '';
        suggestions.slice(0, 5).forEach((item, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'px-2.5 py-1 text-xs font-semibold border border-slate-300 bg-white hover:border-[#ce0f2e] hover:text-[#ce0f2e] cursor-pointer transition';
            btn.textContent = `${idx + 1}. ${item}`;
            btn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                if (activeReplaceFn) {
                    activeReplaceFn(item);
                }
                bar.classList.add('hidden');
            });
            listEl.appendChild(btn);
        });
        bar.classList.remove('hidden');
    };

    const prefetchAndShow = (word, replaceCallback) => {
        clearTimeout(debounceTimer);
        if (!enabled || shouldSkipWord(word)) {
            bar?.classList.add('hidden');
            return;
        }
        const immediate = getBestHindiSync(word);
        showSuggestions(word, suggestionCache.get(word.toLowerCase()) || [immediate], replaceCallback);

        debounceTimer = setTimeout(async () => {
            const list = await fetchGoogleTranslit(word);
            showSuggestions(word, list, replaceCallback);
        }, 80);
    };

    toggleBtn.addEventListener('click', () => {
        enabled = !enabled;
        localStorage.setItem('bl_hindi_typing', enabled ? '1' : '0');
        updateToggleUI();
    });

    document.addEventListener('keydown', (e) => {
        if (e.ctrlKey && e.key.toLowerCase() === 'm') {
            e.preventDefault();
            enabled = !enabled;
            localStorage.setItem('bl_hindi_typing', enabled ? '1' : '0');
            updateToggleUI();
        }
    });

    // Bind standard input & textarea elements
    document.querySelectorAll('[data-hindi-translit]').forEach((input) => {
        const extractWordBeforeCaret = () => {
            const pos = input.selectionStart ?? input.value.length;
            const before = input.value.slice(0, pos);
            const match = before.match(/([A-Za-z]+)$/);
            if (!match) return null;
            return { word: match[1], start: pos - match[1].length, end: pos };
        };

        const replaceRange = (start, end, replacement) => {
            const val = input.value;
            input.value = val.slice(0, start) + replacement + val.slice(end);
            const newPos = start + replacement.length;
            input.setSelectionRange(newPos, newPos);
            input.dispatchEvent(new Event('input', { bubbles: true }));
        };

        input.addEventListener('input', () => {
            if (!enabled) return;
            const info = extractWordBeforeCaret();
            if (!info) {
                bar?.classList.add('hidden');
                return;
            }
            prefetchAndShow(info.word, (chosen) => {
                replaceRange(info.start, info.end, chosen + ' ');
            });
        });

        input.addEventListener('keydown', (e) => {
            if (!enabled) return;
            if (e.key === ' ' || e.key === 'Enter' || [',', '.', '?', '!'].includes(e.key)) {
                const info = extractWordBeforeCaret();
                if (info && !shouldSkipWord(info.word)) {
                    const hindi = getBestHindiSync(info.word);
                    if (e.key !== 'Enter') {
                        e.preventDefault();
                        replaceRange(info.start, info.end, hindi + e.key);
                    } else {
                        replaceRange(info.start, info.end, hindi);
                    }
                    bar?.classList.add('hidden');
                }
            }
        });
    });

    // Attach cleanly to CKEditor 5 instance
    window.attachCkEditorHindiTyping = (editor) => {
        if (!editor || editor.__hindiAttached) return;
        editor.__hindiAttached = true;

        const getWordBeforeCaret = () => {
            const selection = editor.model.document.selection;
            const pos = selection.getFirstPosition();
            if (!pos) return null;

            const candidate = pos.textNode || pos.nodeBefore;
            if (!candidate || typeof candidate.data !== 'string') return null;

            const offsetInNode = pos.offset - candidate.startOffset;
            const before = candidate.data.slice(0, Math.max(0, offsetInNode));
            const match = before.match(/([A-Za-z]+)$/);
            if (!match) return null;

            const start = editor.model.createPositionAt(pos.parent, pos.offset - match[1].length);
            const end = editor.model.createPositionAt(pos.parent, pos.offset);
            return { word: match[1], start, end };
        };

        const replaceCkWord = (start, end, replacement) => {
            editor.model.change((writer) => {
                const range = writer.createRange(start, end);
                writer.remove(range);
                const insertedPos = writer.insertText(replacement, start);
                writer.setSelection(insertedPos);
            });
        };

        editor.model.document.on('change:data', () => {
            if (!enabled) return;
            const info = getWordBeforeCaret();
            if (!info) {
                bar?.classList.add('hidden');
                return;
            }
            prefetchAndShow(info.word, (chosen) => {
                const current = getWordBeforeCaret();
                if (current) {
                    replaceCkWord(current.start, current.end, chosen + ' ');
                }
                editor.editing.view.focus();
            });
        });

        editor.editing.view.document.on('keydown', (evt, data) => {
            if (!enabled) return;
            const domKey = data.domEvent?.key || '';
            const isSpace = data.keyCode === 32 || domKey === ' ';
            const isEnter = data.keyCode === 13 || domKey === 'Enter';
            const isPunct = [',', '.', '?', '!'].includes(domKey);
            if (!isSpace && !isEnter && !isPunct) return;

            const info = getWordBeforeCaret();
            if (info && !shouldSkipWord(info.word)) {
                const hindi = getBestHindiSync(info.word);
                if (isSpace || isPunct) {
                    data.preventDefault();
                    evt.stop();
                    replaceCkWord(info.start, info.end, hindi + (isSpace ? ' ' : domKey));
                } else {
                    replaceCkWord(info.start, info.end, hindi);
                }
                bar?.classList.add('hidden');
            }
        }, { priority: 'highest' });
    };

    if (window.__ckEditorInstance) {
        window.attachCkEditorHindiTyping(window.__ckEditorInstance);
    }

    updateToggleUI();
}
