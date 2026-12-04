/**
 * ============================================================================
 * PTBA AUTO-CAPTURE BOT v3.4 (DOUBLE TAP PRESISI PADA LIST HASIL SEARCH)
 * ============================================================================
 * Fitur Utama:
 * 1. Double tap sinkron (tanpa jeda timeout yang bisa membatalkan virtual DOM Vue).
 * 2. Deteksi baris kamera berbasis Teks + Titik Pixel di bawah tab "Camera(...)".
 * 3. Eksekusi double-click lengkap: native click + mousedown/up (detail: 1 & 2) + dblclick.
 * 4. Tombol uji coba langsung: "👉 Tekan 2x Baris Kamera Sekarang".
 * ============================================================================
 */

(function () {
    const LARAVEL_API = 'http://127.0.0.1:8000/api/cctv/upload-snapshot';

    const TRIAL_CAMS = [
        { no: 1,  name: "Dump Hopper 3",               searchKey: "Dump Hopper 3",       channelIdx: 0, ip: "10.3.3.70" },
        { no: 2,  name: "Stockpile 3 BANKO [1]",       searchKey: "Stockpile 3 BANKO",   channelIdx: 0, ip: "10.3.3.201" },
        { no: 3,  name: "Stockpile 3 BANKO [2]",       searchKey: "Stockpile 3 BANKO",   channelIdx: 1, ip: "10.3.3.201" },
        { no: 4,  name: "Dump Hopper 4",               searchKey: "Dump Hopper 4",       channelIdx: 0, ip: "10.3.5.214" },
        { no: 5,  name: "Stockpile LS DH4",            searchKey: "Stockpile LS DH4",    channelIdx: 0, ip: "10.3.5.216" },
        { no: 6,  name: "Stockpile LS DH4 [Thermal]",  searchKey: "Stockpile LS DH4",    channelIdx: 1, ip: "10.3.5.216" },
        { no: 7,  name: "Gudang Handak TAL",           searchKey: "Gudang Handak",       channelIdx: 0, ip: "10.3.3.183" },
        { no: 8,  name: "Gudang Handak TAL Thermal [1]", searchKey: "Gudang Handak",     channelIdx: 1, ip: "10.3.3.178" },
        { no: 9,  name: "Gudang Handak TAL Thermal [2]", searchKey: "Gudang Handak",     channelIdx: 2, ip: "10.3.3.178" },
        { no: 10, name: "MCC TAL 1",                   searchKey: "MCC TAL",             channelIdx: 0, ip: "10.3.2.231" },
        { no: 11, name: "MCC TAL 1 Thermal 1",         searchKey: "MCC TAL",             channelIdx: 1, ip: "10.3.2.230" },
        { no: 12, name: "MCC TAL 1 Thermal 2",         searchKey: "MCC TAL",             channelIdx: 2, ip: "10.3.2.230" },
        { no: 13, name: "MCC TAL 2",                   searchKey: "MCC TAL",             channelIdx: 3, ip: "10.3.2.242" },
        { no: 14, name: "MCC TAL 2 Thermal 1",         searchKey: "MCC TAL",             channelIdx: 4, ip: "10.3.2.240" },
        { no: 15, name: "MCC TAL 2 Thermal 2",         searchKey: "MCC TAL",             channelIdx: 5, ip: "10.3.2.240" },
        { no: 16, name: "Stockpile 4 BANKO 1",         searchKey: "Stockpile 4 BANKO",   channelIdx: 0, ip: "10.3.3.211" },
        { no: 17, name: "Stockpile 4 BANKO Thermal 1", searchKey: "Stockpile 4 BANKO",   channelIdx: 1, ip: "10.3.3.210" },
        { no: 18, name: "Stockpile 4 BANKO Thermal 2", searchKey: "Stockpile 4 BANKO",   channelIdx: 2, ip: "10.3.3.210" },
        { no: 19, name: "Stockpile 1 TAL",             searchKey: "Stockpile 1 TAL",     channelIdx: 0, ip: "10.3.2.232" },
        { no: 20, name: "Stockpile TLS 1 Thermal",     searchKey: "Stockpile TLS 1",     channelIdx: 0, ip: "10.3.2.219" },
        { no: 21, name: "Stockpile TLS 1 BW",          searchKey: "Stockpile TLS 1",     channelIdx: 1, ip: "10.3.2.236" },
        { no: 22, name: "Stockpile 2 TAL [1]",         searchKey: "Stockpile 2 TAL",     channelIdx: 0, ip: "10.3.2.238" },
        { no: 23, name: "Stockpile 2 TAL Thermal [1]", searchKey: "Stockpile 2 TAL",     channelIdx: 1, ip: "10.3.2.237" },
        { no: 24, name: "Stockpile 2 TAL Thermal [2]", searchKey: "Stockpile 2 TAL",     channelIdx: 2, ip: "10.3.2.237" },
    ];

    let capturedBlob = null;
    let lastDownloadFilename = '';
    let forceCaptureNow = false;
    let isPaused = false;
    let waitSecondsConfig = 8;

    // 1. Intercept Blob Foto Asli (> 20 KB)
    const origCreateObjectURL = window.URL.createObjectURL;
    window.URL.createObjectURL = function (blob) {
        if (blob && (blob.size > 20000 || (blob.type && blob.type.includes('image') && blob.size > 20000))) {
            capturedBlob = blob;
            console.log('%c[PTBA Snapshot]%c Foto Asli Terdeteksi: ' + Math.round(blob.size / 1024) + ' KB', 'color:#10b981;font-weight:bold;', '');
        }
        return origCreateObjectURL.apply(this, arguments);
    };

    // 2. Intercept Nama File Download
    const origAnchorClick = HTMLAnchorElement.prototype.click;
    HTMLAnchorElement.prototype.click = function () {
        if (this.download) {
            lastDownloadFilename = this.download;
            console.log('%c[PTBA Download Name]%c ' + this.download, 'color:#0284c7;font-weight:bold;', '');
        }
        return origAnchorClick.apply(this, arguments);
    };

    const origSetAttribute = HTMLAnchorElement.prototype.setAttribute;
    HTMLAnchorElement.prototype.setAttribute = function (name, value) {
        if (name && name.toLowerCase() === 'download') {
            lastDownloadFilename = value || '';
        }
        return origSetAttribute.apply(this, arguments);
    };

    function blobToBase64(blob) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onloadend = () => resolve(reader.result);
            reader.onerror = reject;
            reader.readAsDataURL(blob);
        });
    }

    // ========================================================================
    // KLIK KACA PEMBESAR
    // ========================================================================
    function clickMagnifierPixel(inp) {
        const rect = inp.getBoundingClientRect();
        const testPoints = [
            { x: rect.right - 28, y: rect.top + rect.height / 2 },
            { x: rect.right - 25, y: rect.top + rect.height / 2 },
            { x: rect.right - 32, y: rect.top + rect.height / 2 }
        ];

        for (const pt of testPoints) {
            const el = document.elementFromPoint(pt.x, pt.y);
            if (el && el !== inp) {
                const opts = { bubbles: true, cancelable: true, view: window, clientX: pt.x, clientY: pt.y, button: 0, buttons: 1 };
                try { el.dispatchEvent(new PointerEvent('pointerdown', { ...opts, pointerId: 1, pointerType: 'mouse', isPrimary: true })); } catch(e){}
                el.dispatchEvent(new MouseEvent('mousedown', { ...opts }));
                try { el.dispatchEvent(new PointerEvent('pointerup', { ...opts, pointerId: 1, pointerType: 'mouse', isPrimary: true, buttons: 0 })); } catch(e){}
                el.dispatchEvent(new MouseEvent('mouseup', { ...opts, buttons: 0 }));
                el.dispatchEvent(new MouseEvent('click', { ...opts, buttons: 0 }));
                el.click();
                if (el.parentElement && el.parentElement !== inp) el.parentElement.click();
                return true;
            }
        }
        return false;
    }

    async function triggerSearch(keyword) {
        const inputs = Array.from(document.querySelectorAll('input')).filter(inp => {
            const r = inp.getBoundingClientRect();
            return r.left < 450 && r.top < 160 && r.width > 50 && r.height > 15;
        });

        if (inputs.length === 0) return false;
        const inp = inputs[0];

        inp.focus();
        const nativeSetter = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, 'value')?.set;
        if (nativeSetter) nativeSetter.call(inp, keyword);
        else inp.value = keyword;
        inp.dispatchEvent(new Event('input', { bubbles: true }));
        inp.dispatchEvent(new Event('change', { bubbles: true }));

        inp.dispatchEvent(new KeyboardEvent('keydown', { key: 'Enter', code: 'Enter', keyCode: 13, which: 13, bubbles: true }));
        inp.dispatchEvent(new KeyboardEvent('keyup', { key: 'Enter', code: 'Enter', keyCode: 13, which: 13, bubbles: true }));

        clickMagnifierPixel(inp);

        const container = inp.closest('.el-input, .search-box') || inp.parentElement;
        if (container) {
            const searchIcons = Array.from(container.querySelectorAll('i, span, svg, button')).filter(el => {
                const cls = (el.className || '').toString().toLowerCase();
                return !cls.includes('clear') && !cls.includes('close') && (cls.includes('search') || el.title?.toLowerCase().includes('search'));
            });
            if (searchIcons.length > 0) searchIcons[0].click();
        }

        await new Promise(r => setTimeout(r, 600));

        const camTab = Array.from(document.querySelectorAll('*')).find(el => {
            const t = (el.innerText || '').trim();
            const r = el.getBoundingClientRect();
            return r.left < 450 && r.top < 200 && t.startsWith('Camera(');
        });
        if (camTab && !camTab.classList.contains('is-active')) {
            camTab.click();
            await new Promise(r => setTimeout(r, 200));
        }

        return true;
    }

    // ========================================================================
    // MENCARI ELEMEN BARIS KAMERA DI LIST HASIL PENCARIAN
    // ========================================================================
    function getCameraRowInList(channelIdx = 0, targetName = '') {
        const cleanTarget = targetName ? targetName.toLowerCase().replace(/[\[\]]/g, '').trim() : '';

        // 1. CARI DARI TAB "Camera(...)" KE BAWAH (METODE PALING AKURAT & BEBAS NAMA)
        const camTab = Array.from(document.querySelectorAll('*')).find(el => {
            const t = (el.innerText || '').trim();
            return t.startsWith('Camera(') && el.getBoundingClientRect().left < 450;
        });

        if (camTab) {
            const tabRect = camTab.getBoundingClientRect();
            const rowHeight = 28; // jarak vertikal tiap item list
            const targetY = tabRect.bottom + 14 + (channelIdx * rowHeight);
            const targetX = tabRect.left + 60; // area teks nama kamera
            const elAtPoint = document.elementFromPoint(targetX, targetY);
            if (elAtPoint) {
                console.log(`[PTBA] Elemen ditemukan via koordinat list (ch ${channelIdx + 1}):`, elAtPoint);
                return elAtPoint;
            }
        }

        // 2. FALLBACK: CARI BERDASARKAN TEKS COCOK
        if (cleanTarget) {
            const candidates = Array.from(document.querySelectorAll('*')).filter(el => {
                const r = el.getBoundingClientRect();
                if (r.left > 450 || r.top < 70 || r.width === 0 || r.height === 0 || r.height > 55) return false;
                if (el.tagName === 'INPUT' || (el.tagName === 'BUTTON' && !el.innerText.includes('Stockpile') && !el.innerText.includes('Dump'))) return false;

                const text = (el.innerText || el.textContent || '').toLowerCase().replace(/[\[\]]/g, '').trim();
                return text.includes(cleanTarget);
            });

            if (candidates.length > 0) {
                const rows = [];
                for (const c of candidates) {
                    const row = c.closest('.el-tree-node__content, .search-item, li, div[class*="item"], div[class*="node"]') || c;
                    if (!rows.includes(row) && row.getBoundingClientRect().height <= 55 && row.getBoundingClientRect().top > 70) {
                        rows.push(row);
                    }
                }
                if (rows.length > 0) return rows[Math.min(channelIdx, rows.length - 1)];
                return candidates[0];
            }
        }

        return null;
    }

    // ========================================================================
    // TEKAN 2 KALI (DOUBLE CLICK) SECARA SINKRON & PARALEL
    // ========================================================================
    function executeTrueDoubleTap(el) {
        if (!el) return false;

        const target = el.closest('.el-tree-node__content, .search-item, li, div') || el;
        target.scrollIntoView({ behavior: 'auto', block: 'center' });

        const rect = target.getBoundingClientRect();
        const cx = rect.left + 50;
        const cy = rect.top + rect.height / 2;

        // Beri highlight oranye terang
        target.style.backgroundColor = '#fed7aa';
        target.style.outline = '3px solid #ea580c';
        setTimeout(() => {
            if (target) {
                target.style.backgroundColor = '';
                target.style.outline = '';
            }
        }, 1500);

        const opts = { bubbles: true, cancelable: true, view: window, clientX: cx, clientY: cy, button: 0, buttons: 1 };

        // 1. KLIK PERTAMA (Seleksi baris)
        try { target.dispatchEvent(new PointerEvent('pointerdown', { ...opts, pointerId: 1, pointerType: 'mouse', isPrimary: true })); } catch(e){}
        target.dispatchEvent(new MouseEvent('mousedown', { ...opts, detail: 1 }));
        try { target.dispatchEvent(new PointerEvent('pointerup', { ...opts, pointerId: 1, pointerType: 'mouse', isPrimary: true, buttons: 0 })); } catch(e){}
        target.dispatchEvent(new MouseEvent('mouseup', { ...opts, detail: 1, buttons: 0 }));
        target.dispatchEvent(new MouseEvent('click', { ...opts, detail: 1, buttons: 0 }));
        target.click();

        // 2. KLIK KEDUA & DOUBLE CLICK (Buka Video ke Layar)
        try { target.dispatchEvent(new PointerEvent('pointerdown', { ...opts, pointerId: 1, pointerType: 'mouse', isPrimary: true })); } catch(e){}
        target.dispatchEvent(new MouseEvent('mousedown', { ...opts, detail: 2 }));
        try { target.dispatchEvent(new PointerEvent('pointerup', { ...opts, pointerId: 1, pointerType: 'mouse', isPrimary: true, buttons: 0 })); } catch(e){}
        target.dispatchEvent(new MouseEvent('mouseup', { ...opts, detail: 2, buttons: 0 }));
        target.dispatchEvent(new MouseEvent('click', { ...opts, detail: 2, buttons: 0 }));
        target.dispatchEvent(new MouseEvent('dblclick', { ...opts, detail: 2, buttons: 0 }));
        target.click();

        // 3. Juga tembakkan ke elemen yang ada di titik pixel tersebut (jika Vue me-render ulang DOM barisnya)
        const currentAtPoint = document.elementFromPoint(cx, cy);
        if (currentAtPoint && currentAtPoint !== target) {
            currentAtPoint.click();
            currentAtPoint.dispatchEvent(new MouseEvent('dblclick', { ...opts, detail: 2, buttons: 0 }));
        }

        // 4. Klik juga label teks / icon di dalamnya
        const innerItems = target.querySelectorAll('span, i, div');
        for (const item of innerItems) {
            item.dispatchEvent(new MouseEvent('dblclick', { ...opts, detail: 2, buttons: 0 }));
        }

        // 5. Panggil method Vue jika tersedia
        let vueObj = target.__vue__ || currentAtPoint?.__vue__;
        let p = target;
        while (!vueObj && p && p !== document.body) {
            p = p.parentElement;
            vueObj = p ? p.__vue__ : null;
        }
        if (vueObj) {
            try {
                if (typeof vueObj.handleDblClick === 'function') vueObj.handleDblClick();
                if (typeof vueObj.nodeDblClick === 'function') vueObj.nodeDblClick();
                if (typeof vueObj.startPlay === 'function') vueObj.startPlay();
                if (typeof vueObj.handleClick === 'function') vueObj.handleClick();
            } catch(e) {}
        }

        console.log('[PTBA] ✅ Double tap berhasil ditembakkan ke:', target);
        return true;
    }

    // Pindah Kamera Lengkap (Cari ➔ Ambil Baris ➔ Double Tap)
    async function switchCameraFull(searchKey, targetName, channelIdx = 0) {
        // 1. Ketik & Klik Kaca Pembesar
        await triggerSearch(searchKey);
        await new Promise(r => setTimeout(r, 400));

        // 2. Ambil elemen baris kamera hasil pencarian
        const row = getCameraRowInList(channelIdx, targetName || searchKey);
        if (row) {
            console.log('[PTBA] Baris kamera ditemukan, melakukan double tap...');
            executeTrueDoubleTap(row);
            return true;
        } else {
            console.warn('[PTBA] Gagal menemukan baris kamera untuk:', targetName || searchKey);
            return false;
        }
    }

    function clickCaptureButton() {
        capturedBlob = null;
        lastDownloadFilename = '';
        const btn = document.querySelector('.icomoon-toolbar_capture, i[title="Capture"], .player-cell [title="Capture"], .player-cell i.icomoon-toolbar_capture');
        if (btn) {
            btn.click();
            if (btn.parentElement && !btn.parentElement.classList.contains('el-menu-item')) {
                btn.parentElement.click();
            }
            return true;
        }
        return false;
    }

    async function uploadToLaravel(cameraName, ipAddress, base64Data) {
        try {
            const res = await fetch(LARAVEL_API, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ camera_name: cameraName, ip_address: ipAddress, image_base64: base64Data })
            });
            const data = await res.json();
            return data.success;
        } catch (err) {
            console.error('[PTBA] Upload error:', err);
            return false;
        }
    }

    // ========================================================================
    // TAMPILAN PANEL WIDGET v3.4
    // ========================================================================
    const old = document.getElementById('ptba-quick-box');
    if (old) old.remove();

    const box = document.createElement('div');
    box.id = 'ptba-quick-box';
    box.style = `position:fixed;top:55px;right:25px;z-index:9999999;background:#ffffff;border-radius:14px;box-shadow:0 16px 45px rgba(0,0,0,0.35);padding:18px;width:390px;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;border:2.5px solid #ea580c;color:#1e293b;`;

    box.innerHTML = `
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;border-bottom:1.5px solid #fed7aa;padding-bottom:10px;">
            <div style="font-weight:800;font-size:14.5px;color:#c2410c;display:flex;align-items:center;gap:6px;">
                <span>🎯</span> PTBA Auto-Capture v3.4
            </div>
            <button onclick="this.closest('#ptba-quick-box').remove()" style="border:none;background:none;font-weight:bold;font-size:18px;color:#94a3b8;cursor:pointer;line-height:1;">✕</button>
        </div>

        <div style="background:#f8fafc;padding:10px;border-radius:8px;border:1px solid #e2e8f0;margin-bottom:12px;font-size:12px;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-weight:700;color:#334155;">⏱️ Jeda Buka Video:</span>
                <select id="p-wait-select" style="padding:3px 8px;border-radius:6px;border:1px solid #cbd5e1;font-size:11.5px;font-weight:600;background:#fff;cursor:pointer;">
                    <option value="6">6 Detik</option>
                    <option value="8" selected>8 Detik (Rekomendasi)</option>
                    <option value="12">12 Detik (Koneksi Lemah)</option>
                </select>
            </div>
        </div>

        <!-- Status Box -->
        <div id="p-status" style="font-size:12.5px;color:#334155;margin-bottom:12px;background:#fff7ed;padding:10px 12px;border-radius:8px;border:1.5px solid #fed7aa;min-height:48px;line-height:1.45;">
            Siap digunakan. Uji coba tombol satuan di bawah untuk memastikan kamera berganti.
        </div>

        <!-- Action Bar Saat Menunggu Video -->
        <div id="p-action-bar" style="display:none;margin-bottom:12px;grid-template-columns:1fr 1fr;gap:6px;">
            <button id="p-btn-force-snap" style="padding:9px;background:#059669;color:#fff;border:none;border-radius:7px;font-weight:700;font-size:12px;cursor:pointer;">
                📸 Jepret Sekarang!
            </button>
            <button id="p-btn-pause" style="padding:9px;background:#475569;color:#fff;border:none;border-radius:7px;font-weight:700;font-size:12px;cursor:pointer;">
                ⏸️ Pause
            </button>
        </div>

        <!-- Tombol Utama Otomatis 24 Kamera -->
        <button id="p-run-trial" style="width:100%;padding:12px;background:#ea580c;color:#fff;border:none;border-radius:8px;font-weight:700;font-size:13px;cursor:pointer;box-shadow:0 2px 8px rgba(234,88,12,0.35);margin-bottom:10px;">
            ▶️ Mulai Auto Capture 24 Kamera (Otomatis)
        </button>

        <!-- Tes Satuan Cepat -->
        <div style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:6px;">
            Tes Pindah Kamera Satuan (Ketik ➔ Klik 🔍 ➔ Tekan 2x):
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:5px;margin-bottom:10px;">
            <button id="p-test-1" style="padding:8px 4px;background:#f1f5f9;color:#1e293b;border:1.5px solid #cbd5e1;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;">
                1. DH 3
            </button>
            <button id="p-test-2" style="padding:8px 4px;background:#f1f5f9;color:#1e293b;border:1.5px solid #cbd5e1;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;">
                2. SP 3 [Ch 1]
            </button>
            <button id="p-test-3" style="padding:8px 4px;background:#f1f5f9;color:#1e293b;border:1.5px solid #cbd5e1;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;">
                3. SP 3 [Ch 2]
            </button>
        </div>

        <!-- Tombol Uji Langsung Double Tap pada Baris yang Sedang Muncul -->
        <button id="p-btn-manual-tap" style="width:100%;padding:8px;background:#0284c7;color:#fff;border:none;border-radius:7px;font-size:11.5px;font-weight:700;cursor:pointer;margin-bottom:10px;">
            👉 Tekan 2x Baris Kamera Pertama Sekarang
        </button>

        <div style="text-align:center;border-top:1px solid #e2e8f0;padding-top:10px;">
            <a href="http://127.0.0.1:8000/reports/print" target="_blank" style="color:#0284c7;font-size:12px;text-decoration:none;font-weight:700;">
                📄 Buka Preview Laporan PM (Bab 5.1) ↗
            </a>
        </div>
    `;
    document.body.appendChild(box);

    const statusEl = document.getElementById('p-status');
    const runTrialBtn = document.getElementById('p-run-trial');
    const actionBar = document.getElementById('p-action-bar');
    const forceSnapBtn = document.getElementById('p-btn-force-snap');
    const pauseBtn = document.getElementById('p-btn-pause');
    const waitSelect = document.getElementById('p-wait-select');

    waitSelect.onchange = () => { waitSecondsConfig = parseInt(waitSelect.value, 10) || 8; };
    forceSnapBtn.onclick = () => { forceCaptureNow = true; };
    pauseBtn.onclick = () => {
        isPaused = !isPaused;
        pauseBtn.innerHTML = isPaused ? '▶️ Lanjutkan' : '⏸️ Pause';
        pauseBtn.style.background = isPaused ? '#ea580c' : '#475569';
    };

    // Tombol Uji Langsung Double Tap
    document.getElementById('p-btn-manual-tap').onclick = () => {
        const row = getCameraRowInList(0, '');
        if (row) {
            executeTrueDoubleTap(row);
            statusEl.innerHTML = "👉 Baris kamera pertama berhasil ditekan 2x! Perhatikan apakah video mulai berputar.";
        } else {
            statusEl.innerHTML = "⚠️ Baris kamera tidak ditemukan di bawah tab Camera.";
        }
    };

    // Handler Tes Satuan
    document.getElementById('p-test-1').onclick = async () => {
        statusEl.innerHTML = "🔍 Mencari <strong>Dump Hopper 3</strong> ➔ Klik 🔍 ➔ Menekan 2x...";
        const ok = await switchCameraFull("Dump Hopper 3", "Dump Hopper 3", 0);
        statusEl.innerHTML = ok ? "✅ Berhasil menekan 2x pada <strong>Dump Hopper 3</strong>! Perhatikan video berganti." : "⚠️ Gagal menemukan baris Dump Hopper 3.";
    };
    document.getElementById('p-test-2').onclick = async () => {
        statusEl.innerHTML = "🔍 Mencari <strong>Stockpile 3 BANKO</strong> ➔ Klik 🔍 ➔ Menekan 2x Ch 1...";
        const ok = await switchCameraFull("Stockpile 3 BANKO", "Stockpile 3 BANKO [1]", 0);
        statusEl.innerHTML = ok ? "✅ Berhasil menekan 2x pada <strong>Stockpile 3 BANKO [1]</strong>! Perhatikan video berganti." : "⚠️ Gagal menemukan baris Stockpile 3 BANKO [1].";
    };
    document.getElementById('p-test-3').onclick = async () => {
        statusEl.innerHTML = "🔍 Mencari <strong>Stockpile 3 BANKO</strong> ➔ Klik 🔍 ➔ Menekan 2x Ch 2...";
        const ok = await switchCameraFull("Stockpile 3 BANKO", "Stockpile 3 BANKO [2]", 1);
        statusEl.innerHTML = ok ? "✅ Berhasil menekan 2x pada <strong>Stockpile 3 BANKO [2]</strong>! Perhatikan video berganti." : "⚠️ Gagal menemukan baris Stockpile 3 BANKO [2].";
    };

    // Runner Otomatis 3 Kamera
    runTrialBtn.onclick = async () => {
        runTrialBtn.disabled = true;
        runTrialBtn.style.opacity = '0.5';
        let successCount = 0;

        for (let i = 0; i < TRIAL_CAMS.length; i++) {
            const cam = TRIAL_CAMS[i];
            const progress = `[${i + 1}/${TRIAL_CAMS.length}]`;

            statusEl.innerHTML = `🔄 ${progress} Mencari <strong>${cam.searchKey}</strong> ➔ Klik 🔍 ➔ Buka list ➔ Tekan 2x...`;
            await switchCameraFull(cam.searchKey, cam.name, cam.channelIdx);

            actionBar.style.display = 'grid';
            forceCaptureNow = false;

            for (let s = waitSecondsConfig; s > 0; s--) {
                while (isPaused) {
                    statusEl.innerHTML = `⏸️ Bot Dijeda. Klik "Lanjutkan" untuk melanjutkan.`;
                    await new Promise(r => setTimeout(r, 400));
                }
                if (forceCaptureNow) break;
                statusEl.innerHTML = `⏳ ${progress} <strong>Menunggu "${cam.name}" terbuka:</strong> ${s} detik...<br><span style="font-size:11px;color:#64748b;">(Klik "Jepret Sekarang" jika video sudah tampak jelas)</span>`;
                await new Promise(r => setTimeout(r, 1000));
            }

            actionBar.style.display = 'none';

            statusEl.innerHTML = `📸 ${progress} Menjepret snapshot: <strong>${cam.name}</strong>...`;
            clickCaptureButton();
            await new Promise(r => setTimeout(r, 900));

            if (capturedBlob && capturedBlob.size > 20000) {
                statusEl.innerHTML = `☁️ ${progress} Mengunggah snapshot <strong>${cam.name}</strong> (${Math.round(capturedBlob.size / 1024)} KB)...`;
                const base64 = await blobToBase64(capturedBlob);
                const ok = await uploadToLaravel(cam.name, cam.ip, base64);
                if (ok) {
                    successCount++;
                    statusEl.innerHTML = `✅ ${progress} <strong>${cam.name}</strong> berhasil tersimpan!`;
                } else {
                    statusEl.innerHTML = `⚠️ ${progress} Upload gagal untuk ${cam.name}.`;
                }
            } else {
                statusEl.innerHTML = `⚠️ ${progress} Snapshot tidak tertangkap untuk ${cam.name}.`;
            }

            await new Promise(r => setTimeout(r, 1000));
        }

        statusEl.innerHTML = `🎉 <strong>SELESAI!</strong> ${successCount} dari 3 kamera berhasil diproses!`;
        alert(`Percobaan Selesai!\n${successCount} kamera berhasil diproses.`);
        runTrialBtn.disabled = false;
        runTrialBtn.style.opacity = '1';
    };

    console.log('%c[PTBA Bot v3.4]%c Siap digunakan!', 'background:#ea580c;color:#fff;font-weight:bold;padding:4px 8px;border-radius:4px;', '');
})();
