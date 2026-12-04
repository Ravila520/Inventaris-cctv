/**
 * =========================================================================
 * HIKCENTRAL LIVE SNAPSHOT INTERCEPTOR & AUTO-CAPTURE UNTUK LARAVEL PTBA
 * =========================================================================
 * Menangkap data gambar asli resolusi tinggi langsung dari tombol kamera
 * bawaan HikCentral dan otomatis mengirimkannya ke Laporan PM Laravel.
 * =========================================================================
 */

(async function () {
    const LARAVEL_API = 'http://127.0.0.1:8000/api/cctv/upload-snapshot';
    const WAIT_PER_CAM_MS = 2500;

    console.log('%c[HIKCENTRAL AUTO-CAPTURE PTBA]%c Mengaktifkan Smart Interceptor...', 'background:#059669;color:#fff;font-weight:bold;padding:4px 8px;border-radius:4px;', '');

    // 1. Tampilkan Banner Status di Layar
    let banner = document.getElementById('ptba-capture-banner');
    if (!banner) {
        banner = document.createElement('div');
        banner.id = 'ptba-capture-banner';
        banner.style = 'position:fixed;top:15px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,#065f46,#059669);color:#fff;padding:12px 26px;border-radius:30px;box-shadow:0 10px 25px rgba(0,0,0,0.5);font-family:Segoe UI,sans-serif;font-size:14px;font-weight:bold;z-index:999999;display:flex;align-items:center;gap:10px;';
        document.body.appendChild(banner);
    }
    const update = (txt, isErr) => {
        banner.style.background = isErr ? '#ef4444' : 'linear-gradient(135deg,#065f46,#059669)';
        banner.innerHTML = `<span style="width:10px;height:10px;background:#34d399;border-radius:50%;display:inline-block;box-shadow:0 0 8px #34d399;"></span> ${txt}`;
    };

    // 2. Intercept download Blob HikCentral secara langsung
    let latestCapturedBlob = null;
    let latestCapturedName = '';

    const origCreateObjectURL = window.URL.createObjectURL;
    window.URL.createObjectURL = function (blob) {
        if (blob && (blob.type === 'image/jpeg' || blob.type === 'image/png' || blob.type === '' || blob.size > 1000)) {
            latestCapturedBlob = blob;
        }
        return origCreateObjectURL.apply(this, arguments);
    };

    // Intercept klik link download agar file otomatis terambil tanpa dialog
    const origAnchorClick = HTMLAnchorElement.prototype.click;
    HTMLAnchorElement.prototype.click = function () {
        if (this.download && (this.download.endsWith('.jpg') || this.download.endsWith('.jpeg') || this.download.endsWith('.png'))) {
            latestCapturedName = this.download;
        }
        return origAnchorClick.apply(this, arguments);
    };

    // 3. Fungsi Menemukan Tombol Kamera di Toolbar Bawah Player
    function findCameraIconButton() {
        // Cari tombol kamera di toolbar player (bawah kanan)
        const candidates = document.querySelectorAll('button, i, span, div, a');
        for (const el of candidates) {
            const title = (el.getAttribute('title') || el.getAttribute('aria-label') || '').toLowerCase();
            const cls = (el.className || '').toString().toLowerCase();
            
            if (title.includes('capture') || title.includes('snapshot') || title.includes('tangkapan') || 
                cls.includes('capture') || cls.includes('snapshot') || cls.includes('camera')) {
                const rect = el.getBoundingClientRect();
                // Tombol kamera biasanya ada di dalam player area (y > 400, x > 500)
                if (rect.width > 10 && rect.height > 10 && rect.width < 80 && rect.height < 80) {
                    return el;
                }
            }
        }
        return null;
    }

    // 4. Kumpulkan Daftar Kamera dari Panel Kiri
    const items = [];
    const seen = new Set();
    document.querySelectorAll('*').forEach(el => {
        const r = el.getBoundingClientRect();
        if (r.left < 360 && r.width > 60 && r.height > 15 && r.height < 45) {
            const t = el.innerText ? el.innerText.trim() : '';
            if (t && !t.includes('\n') && t.length > 3 && !seen.has(t) && !['Video','Tanah Putih','Berangau','Search','PTZ Control'].includes(t)) {
                seen.add(t);
                items.push({ name: t, element: el });
            }
        }
    });

    if (items.length === 0) {
        update('Kamera tidak terdeteksi. Buka menu Video Security!', true);
        return;
    }

    update(`Ditemukan ${items.length} kamera. Memulai proses capture...`);

    let done = 0;
    for (let i = 0; i < items.length; i++) {
        const cam = items[i];
        update(`[${i+1}/${items.length}] Mengambil kamera: ${cam.name}...`);
        latestCapturedBlob = null;
        latestCapturedName = '';

        // Klik kamera di sebelah kiri
        try {
            cam.element.scrollIntoView({ behavior: 'smooth', block: 'center' });
            cam.element.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true }));
            cam.element.dispatchEvent(new MouseEvent('dblclick', { bubbles: true, cancelable: true }));
        } catch(e) {}

        // Tunggu video ter-render
        await new Promise(r => setTimeout(r, WAIT_PER_CAM_MS));

        // Trigger klik ikon kamera bawaan
        const camBtn = findCameraIconButton();
        if (camBtn) {
            try {
                camBtn.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true }));
            } catch(e) {}
        }

        // Tunggu 500ms agar blob ter-generate
        await new Promise(r => setTimeout(r, 600));

        if (latestCapturedBlob) {
            // Konversi blob asli ke Base64
            const base64Data = await new Promise(resolve => {
                const reader = new FileReader();
                reader.onloadend = () => resolve(reader.result);
                reader.readAsDataURL(latestCapturedBlob);
            });

            if (base64Data) {
                try {
                    const res = await fetch(LARAVEL_API, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            camera_name: cam.name,
                            image_base64: base64Data
                        })
                    });
                    const d = await res.json();
                    if (d.success) {
                        done++;
                        console.log(`%c[BERHASIL]%c Snapshot live '${cam.name}' tersimpan di Laravel!`, 'color:#10b981;font-weight:bold;', '');
                    }
                } catch(e) {
                    console.error('Gagal kirim ke Laravel:', e);
                }
            }
        }
    }

    update(`🎉 Selesai! ${done} kamera berhasil di-capture & disimpan ke Laravel!`);
    setTimeout(() => banner.remove(), 8000);
})();
