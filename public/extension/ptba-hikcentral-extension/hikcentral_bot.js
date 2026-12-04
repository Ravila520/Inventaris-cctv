(function () {
    const LARAVEL_API = 'http://127.0.0.1:8000/api/cctv/upload-snapshot';

    const THERMAL_CAMS = [
        { no: 1, rowIdx: 0, searchKey: "thermal", name: "Gudang HANDAK TAL [Thermal] (Atas)", short: "1. Handak Th 1", targetMatch: "gudang handak", matchIdx: 0, isThermal: true, dbName: "Gudang Handak TAL Thermal [1]", ip: "10.3.3.178" },
        { no: 2, rowIdx: 1, searchKey: "thermal", name: "Gudang HANDAK TAL [Thermal] (Bawah)", short: "2. Handak Th 2", targetMatch: "gudang handak", matchIdx: 1, isThermal: true, dbName: "Gudang Handak TAL Thermal [2]", ip: "10.3.3.178" },
        { no: 3, rowIdx: 2, searchKey: "thermal", name: "MCC TAL [1] [Thermal] (Atas)", short: "3. MCC 1 Th 1", targetMatch: "mcc tal 1 thermal", matchIdx: 0, isThermal: true, dbName: "MCC TAL 1 Thermal 1", ip: "10.3.2.230" },
        { no: 4, rowIdx: 3, searchKey: "thermal", name: "MCC TAL [1] [Thermal] (Bawah)", short: "4. MCC 1 Th 2", targetMatch: "mcc tal 1 thermal", matchIdx: 1, isThermal: true, dbName: "MCC TAL 1 Thermal 2", ip: "10.3.2.230" },
        { no: 5, rowIdx: 4, searchKey: "thermal", name: "MCC TAL [2] [Thermal] (Atas)", short: "5. MCC 2 Th 1", targetMatch: "mcc tal 2 thermal", matchIdx: 0, isThermal: true, dbName: "MCC TAL 2 Thermal 1", ip: "10.3.2.240" },
        { no: 6, rowIdx: 5, searchKey: "thermal", name: "MCC TAL [2] [Thermal] (Bawah)", short: "6. MCC 2 Th 2", targetMatch: "mcc tal 2 thermal", matchIdx: 1, isThermal: true, dbName: "MCC TAL 2 Thermal 2", ip: "10.3.2.240" },
        { no: 7, rowIdx: 6, searchKey: "thermal", name: "Stockpile CHF SS8 [Thermal]", short: "7. CHF SS8 Th", targetMatch: "chf ss8", matchIdx: 0, isThermal: true, dbName: "Stockpile CHF SS8 [Thermal]", ip: "10.4.4.231" },
        { no: 8, rowIdx: 7, searchKey: "thermal", name: "Stockpile LS DH4 [Thermal]", short: "8. LS DH4 Th", targetMatch: "ls dh4", matchIdx: 0, isThermal: true, dbName: "Stockpile LS DH4 [Thermal]", ip: "10.3.5.216" }
    ];

    const NON_THERMAL_CAMS = [
        { no: 9, searchKey: "mcc tal", rowIdx: 0, name: "MCC TAL [1]", short: "9. MCC TAL 1", targetMatch: "mcc tal 1", matchIdx: 0, isNonThermal: true, dbName: "MCC TAL 1", ip: "10.3.2.231" },
        { no: 10, searchKey: "mcc tal", rowIdx: 3, name: "MCC TAL [2]", short: "10. MCC TAL 2", targetMatch: "mcc tal 2", matchIdx: 0, isNonThermal: true, dbName: "MCC TAL 2", ip: "10.3.2.242" },
        { no: 11, searchKey: "dump hopper", rowIdx: 0, name: "Dump Hopper 3", short: "11. DH 3", targetMatch: "dump hopper 3", matchIdx: 0, isNonThermal: true, dbName: "Dump Hopper 3", ip: "10.3.3.70" },
        { no: 12, searchKey: "dump hopper", rowIdx: 1, name: "Dump Hopper 4", short: "12. DH 4", targetMatch: "dump hopper 4", matchIdx: 0, isNonThermal: true, dbName: "Dump Hopper 4", ip: "10.3.5.214" },
        { no: 13, searchKey: "gudang handak", rowIdx: 0, name: "Gudang HANDAK TAL", short: "13. Handak BW", targetMatch: "gudang handak", matchIdx: 0, isNonThermal: true, dbName: "Gudang Handak TAL", ip: "10.3.3.183" },
        { no: 14, searchKey: "1 tal", rowIdx: 0, name: "Stockpile 1 TAL [1]", short: "14. SP 1 TAL", targetMatch: "1 tal", matchIdx: 0, isNonThermal: true, dbName: "Stockpile 1 TAL", ip: "10.3.2.232" },
        { no: 15, searchKey: "1 tal", rowIdx: 1, name: "Stockpile 1 TAL [2]", short: "15. SP TLS 1 Th", targetMatch: "1 tal", matchIdx: 1, dbName: "Stockpile TLS 1 Thermal", ip: "10.3.2.219" },
        { no: 16, searchKey: "2 tal", rowIdx: 0, name: "Stockpile 2 TAL [1]", short: "16. SP 2 TAL 1", targetMatch: "2 tal", matchIdx: 0, isNonThermal: true, dbName: "Stockpile 2 TAL [1]", ip: "10.3.2.238" },
        { no: 17, searchKey: "2 tal", rowIdx: 1, name: "Stockpile 2 TAL [2]", short: "17. SP 2 Th [1]", targetMatch: "2 tal", matchIdx: 1, dbName: "Stockpile 2 TAL Thermal [1]", ip: "10.3.2.237" },
        { no: 18, searchKey: "2 tal", rowIdx: 2, name: "Stockpile 2 TAL [3]", short: "18. SP 2 Th [2]", targetMatch: "2 tal", matchIdx: 2, dbName: "Stockpile 2 TAL Thermal [2]", ip: "10.3.2.237" },
        { no: 19, searchKey: "stockpile 3", rowIdx: 0, name: "Stockpile 3 BANKO [1]", short: "19. SP 3 [1]", targetMatch: "stockpile 3 banko", matchIdx: 0, isNonThermal: true, dbName: "Stockpile 3 BANKO [1]", ip: "10.3.3.201" },
        { no: 20, searchKey: "stockpile 3", rowIdx: 1, name: "Stockpile 3 BANKO [2]", short: "20. SP 3 [2]", targetMatch: "stockpile 3 banko", matchIdx: 1, dbName: "Stockpile 3 BANKO [2]", ip: "10.3.3.201" },
        { no: 21, searchKey: "4 banko", rowIdx: 0, name: "Stockpile 4 BANKO [1]", short: "21. SP 4 BKO 1", targetMatch: "4 banko", matchIdx: 0, isNonThermal: true, dbName: "Stockpile 4 BANKO 1", ip: "10.3.3.211" },
        { no: 22, searchKey: "4 banko", rowIdx: 1, name: "Stockpile 4 BANKO [2]", short: "22. SP 4 Th 2", targetMatch: "4 banko", matchIdx: 1, dbName: "Stockpile 4 BANKO Thermal 2", ip: "10.3.3.210" },
        { no: 23, searchKey: "4 banko", rowIdx: 2, name: "Stockpile 4 BANKO [3]", short: "23. SP 4 Th 1", targetMatch: "4 banko", matchIdx: 2, dbName: "Stockpile 4 BANKO Thermal 1", ip: "10.3.3.210" },
        { no: 24, searchKey: "ls dh4", rowIdx: 0, name: "Stockpile LS DH4", short: "24. SP LS DH4", targetMatch: "ls dh4", matchIdx: 0, isNonThermal: true, dbName: "Stockpile LS DH4", ip: "10.3.5.216" }
    ];

    const ALL_CAMS = [...THERMAL_CAMS, ...NON_THERMAL_CAMS];

    let capturedBlob = null;
    let lastDownloadFilename = '';
    let forceCaptureNow = false;
    let isPaused = false;
    let isStopped = false;
    let waitSecondsConfig = 8;
    let transitionDelayConfig = 3;

    const origCreateObjectURL = window.URL.createObjectURL;
    window.URL.createObjectURL = function (blob) {
        if (blob && (blob.size > 20000 || (blob.type && blob.type.includes('image') && blob.size > 20000))) {
            capturedBlob = blob;
            console.log('%c[PTBA Snapshot]%c Foto Asli Terdeteksi: ' + Math.round(blob.size / 1024) + ' KB', 'color:#10b981;font-weight:bold;', '');
        }
        return origCreateObjectURL.apply(this, arguments);
    };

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
        if (name && name.toLowerCase() === 'download') lastDownloadFilename = value || '';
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

    function sendEnterKeys(target) {
        if (!target) return;
        target.focus();
        ['keydown', 'keypress', 'keyup'].forEach(type => {
            const evt = new KeyboardEvent(type, {
                key: 'Enter',
                code: 'Enter',
                keyCode: 13,
                which: 13,
                charCode: type === 'keypress' ? 13 : 0,
                bubbles: true,
                cancelable: true,
                composed: true,
                view: window
            });
            try { Object.defineProperty(evt, 'keyCode', { get: () => 13 }); } catch (e) {}
            try { Object.defineProperty(evt, 'which', { get: () => 13 }); } catch (e) {}
            try { Object.defineProperty(evt, 'key', { get: () => 'Enter' }); } catch (e) {}
            try { Object.defineProperty(evt, 'code', { get: () => 'Enter' }); } catch (e) {}
            target.dispatchEvent(evt);
        });
        if (target.form) {
            try { target.form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true })); } catch (e) {}
        }
    }

    function clickMagnifierPixel(inp) {
        const rect = inp.getBoundingClientRect();
        const testPoints = [
            { x: rect.right - 28, y: rect.top + rect.height / 2 },
            { x: rect.right - 25, y: rect.top + rect.height / 2 },
            { x: rect.right - 32, y: rect.top + rect.height / 2 },
            { x: rect.right - 18, y: rect.top + rect.height / 2 }
        ];

        for (const pt of testPoints) {
            const el = document.elementFromPoint(pt.x, pt.y);
            if (el && el !== inp && !el.closest('#ptba-quick-box')) {
                const opts = { bubbles: true, cancelable: true, view: window, clientX: pt.x, clientY: pt.y, button: 0, buttons: 1 };
                try { el.dispatchEvent(new PointerEvent('pointerdown', { ...opts, pointerId: 1, pointerType: 'mouse', isPrimary: true })); } catch (e) {}
                el.dispatchEvent(new MouseEvent('mousedown', { ...opts }));
                try { el.dispatchEvent(new PointerEvent('pointerup', { ...opts, pointerId: 1, pointerType: 'mouse', isPrimary: true, buttons: 0 })); } catch (e) {}
                el.dispatchEvent(new MouseEvent('mouseup', { ...opts, buttons: 0 }));
                el.dispatchEvent(new MouseEvent('click', { ...opts, buttons: 0 }));
                try { el.click(); } catch (e) {}
                if (el.parentElement && el.parentElement !== inp && !el.parentElement.closest('#ptba-quick-box')) {
                    try { el.parentElement.click(); } catch (e) {}
                }
                return true;
            }
        }
        return false;
    }

    async function triggerSearch(keyword) {
        const inputs = Array.from(document.querySelectorAll('input')).filter(inp => {
            const r = inp.getBoundingClientRect();
            return r.left < 450 && r.top < 160 && r.width > 50 && r.height > 15 && !inp.closest('#ptba-quick-box');
        });

        if (inputs.length === 0) return false;
        const inp = inputs[0];

        inp.focus();

        const container = inp.closest('.el-input, .search-box') || inp.parentElement;
        if (container) {
            const clearBtn = container.querySelector('.el-input__clear, .el-icon-circle-close, [class*="clear"], [class*="close"]');
            if (clearBtn) {
                try { clearBtn.click(); } catch (e) {}
            }
        }

        const nativeSetter = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, 'value')?.set;
        if (nativeSetter) {
            nativeSetter.call(inp, '');
        } else {
            inp.value = '';
        }
        inp.dispatchEvent(new Event('input', { bubbles: true, cancelable: true }));
        inp.dispatchEvent(new Event('change', { bubbles: true, cancelable: true }));
        await new Promise(r => setTimeout(r, 60));

        if (nativeSetter) {
            nativeSetter.call(inp, keyword);
        } else {
            inp.value = keyword;
        }
        inp.dispatchEvent(new Event('input', { bubbles: true, cancelable: true }));
        inp.dispatchEvent(new Event('change', { bubbles: true, cancelable: true }));

        sendEnterKeys(inp);

        clickMagnifierPixel(inp);

        if (container) {
            const searchBtns = container.querySelectorAll('.el-icon-search, i.icomoon-search, [class*="search"]:not([class*="clear"]):not([class*="close"]), [class*="icon-search"]');
            searchBtns.forEach(b => {
                try {
                    b.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, view: window }));
                    b.click();
                } catch (e) {}
            });
        }

        const searchIcons = Array.from(document.querySelectorAll('.el-icon-search, .search-icon, [class*="icon-search"], i.icomoon-search, svg[class*="search"]')).filter(el => {
            const r = el.getBoundingClientRect();
            return r.left < 450 && r.top < 160 && !el.closest('#ptba-quick-box');
        });
        searchIcons.forEach(ic => {
            try {
                ic.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true, view: window }));
                ic.click();
            } catch (e) {}
        });

        let vm = inp.__vue__ || (container && container.__vue__);
        if (!vm) {
            let p = inp.parentElement;
            for (let i = 0; i < 4 && p; i++) {
                if (p.__vue__) { vm = p.__vue__; break; }
                p = p.parentElement;
            }
        }
        if (vm) {
            try { vm.$emit('keyup', { key: 'Enter', keyCode: 13, which: 13 }); } catch (e) {}
            try { vm.$emit('change', keyword); } catch (e) {}
            try { vm.$emit('search', keyword); } catch (e) {}
            let currVm = vm;
            for (let i = 0; i < 4 && currVm; i++) {
                const methods = ['handleSearch', 'onSearch', 'search', 'query', 'filterCamera', 'onIconClick'];
                for (const m of methods) {
                    if (typeof currVm[m] === 'function') {
                        try { currVm[m](); } catch (e) {}
                    }
                }
                currVm = currVm.$parent;
            }
        }

        await new Promise(r => setTimeout(r, 1100));

        const camTab = Array.from(document.querySelectorAll('*')).find(el => {
            const t = (el.innerText || '').trim();
            const r = el.getBoundingClientRect();
            return r.left < 450 && r.top < 200 && /^Camera\(\d+\)$/i.test(t);
        });
        if (camTab) {
            try { camTab.click(); } catch (e) {}
            await new Promise(r => setTimeout(r, 300));
        }

        return true;
    }

    function getAllCameraTreeNodes() {
        const candidates = Array.from(document.querySelectorAll('*')).filter(el => {
            const r = el.getBoundingClientRect();
            if (r.left > 350 || r.left < 5 || r.top < 95 || r.top > 660) return false;
            if (r.height < 18 || r.height > 45 || r.width < 60) return false;
            if (el.closest('#ptba-quick-box, .el-menu, aside, nav, a[href*="portal"]')) return false;

            const t = (el.innerText || el.textContent || '').trim();
            if (t.toLowerCase().includes('ptz control') || /^Camera\(\d+\)$/i.test(t) || /^Area\(\d+\)$/i.test(t)) {
                return false;
            }

            return el.classList.contains('el-tree-node__content') || 
                   el.classList.contains('search-item') || 
                   el.getAttribute('role') === 'treeitem' ||
                   (el.children.length > 0 && (t.includes('MCC') || t.includes('Stockpile') || t.includes('Dump') || t.includes('Gudang') || t.includes('TAL') || t.includes('BANKO') || t.includes('DH') || t.includes('Thermal')));
        });

        if (candidates.length > 0) {
            const rows = [];
            for (const el of candidates) {
                const row = el.closest('.el-tree-node__content, .search-item, li, div') || el;
                const r = row.getBoundingClientRect();
                if (!rows.includes(row) && r.top >= 95 && r.top <= 660 && !(row.innerText || '').toLowerCase().includes('ptz control')) {
                    rows.push(row);
                }
            }
            rows.sort((a, b) => a.getBoundingClientRect().top - b.getBoundingClientRect().top);

            const unique = [];
            for (const r of rows) {
                const top = r.getBoundingClientRect().top;
                if (!unique.some(u => Math.abs(u.getBoundingClientRect().top - top) < 10)) {
                    unique.push(r);
                }
            }
            if (unique.length > 0) return unique;
        }

        const coordRows = [];
        for (let i = 0; i < 15; i++) {
            const curY = 112 + (i * 30);
            if (curY > 580) break;
            const el = document.elementFromPoint(120, curY);
            if (el && !el.closest('#ptba-quick-box, .el-menu, aside, nav, a[href*="portal"]')) {
                const txt = (el.innerText || '').toLowerCase();
                if (!txt.includes('ptz control')) {
                    const row = el.closest('.el-tree-node__content, .search-item, li, div') || el;
                    if (!coordRows.includes(row)) coordRows.push(row);
                }
            }
        }
        return coordRows;
    }

    async function findPreciseCameraRow(cam, maxRetries = 4) {
        for (let attempt = 0; attempt < maxRetries; attempt++) {
            const rows = getAllCameraTreeNodes();
            if (rows.length > 0) {
                if (cam.targetMatch) {
                    const normTarget = cam.targetMatch.toLowerCase().replace(/[\[\]]/g, '').trim();
                    const matched = rows.filter(r => {
                        const txt = (r.innerText || r.textContent || '').toLowerCase().replace(/[\[\]]/g, '').trim();
                        if (txt.includes('ptz control')) return false;
                        if (cam.isNonThermal && txt.includes('thermal')) return false;
                        if (cam.isThermal && !txt.includes('thermal')) return false;
                        return txt.includes(normTarget);
                    });

                    if (matched.length > 0) {
                        const reqIdx = cam.matchIdx || 0;
                        if (matched.length > reqIdx) return matched[reqIdx];
                    }
                } else if (cam.searchKey === 'thermal') {
                    if (rows.length >= 8) {
                        const idx = Math.min(cam.rowIdx || 0, rows.length - 1);
                        return rows[idx];
                    }
                } else {
                    const idx = Math.min(cam.rowIdx || 0, rows.length - 1);
                    return rows[idx];
                }
            }

            if (attempt < maxRetries - 1) {
                await triggerSearch(cam.searchKey);
                await new Promise(r => setTimeout(r, 900));
            }
        }

        const finalRows = getAllCameraTreeNodes();
        if (finalRows.length > 0) {
            if (cam.targetMatch) {
                const normTarget = cam.targetMatch.toLowerCase().replace(/[\[\]]/g, '').trim();
                const matched = finalRows.filter(r => {
                    const txt = (r.innerText || r.textContent || '').toLowerCase().replace(/[\[\]]/g, '').trim();
                    if (txt.includes('ptz control')) return false;
                    if (cam.isNonThermal && txt.includes('thermal')) return false;
                    if (cam.isThermal && !txt.includes('thermal')) return false;
                    return txt.includes(normTarget);
                });
                if (matched.length > 0) {
                    const reqIdx = cam.matchIdx || 0;
                    if (matched.length > reqIdx) return matched[reqIdx];
                    return matched[Math.min(reqIdx, matched.length - 1)];
                }
                return null;
            }
            return finalRows[Math.min(cam.rowIdx || 0, finalRows.length - 1)];
        }
        return null;
    }

    function ensureActivePlayerCell() {
        const cell = document.querySelector('.player-cell.cell-selected, .player-cell, canvas, .player-container, .video-player-cell');
        if (cell) {
            try {
                cell.click();
            } catch (e) {}
        }
    }

    function triggerDirectVuePlayback(rowEl) {
        let curr = rowEl;
        let nodeVm = null;
        while (curr && curr !== document.body) {
            if (curr.__vue__) {
                nodeVm = curr.__vue__;
                break;
            }
            curr = curr.parentElement;
        }
        if (!nodeVm) return false;

        const nodeData = nodeVm.node ? (nodeVm.node.data || nodeVm.node) : (nodeVm.data || nodeVm.item || null);
        const nodeObj = nodeVm.node || null;
        const dummyEvt = {
            stopPropagation: () => {},
            preventDefault: () => {},
            target: rowEl,
            currentTarget: rowEl,
            bubbles: true,
            cancelable: true
        };

        const tree = nodeVm.tree || (nodeVm.$parent && nodeVm.$parent.tree ? nodeVm.$parent.tree : null);
        if (tree && tree.$listeners) {
            for (const ev of ['node-dblclick', 'node-double-click', 'row-dblclick', 'dblclick']) {
                if (typeof tree.$listeners[ev] === 'function') {
                    try {
                        tree.$listeners[ev](nodeData, nodeObj, nodeVm, dummyEvt);
                    } catch (e) {}
                }
            }
        }

        if (tree && typeof tree.$emit === 'function') {
            try { tree.$emit('node-dblclick', nodeData, nodeObj, nodeVm); } catch (e) {}
            try { tree.$emit('node-double-click', nodeData, nodeObj, nodeVm); } catch (e) {}
            try { tree.$emit('current-change', nodeData, nodeObj); } catch (e) {}
        }

        let p = nodeVm;
        for (let d = 0; d < 5 && p; d++) {
            const methods = ['handleDblClick', 'nodeDblClick', 'handleNodeDblClick', 'onDblClick'];
            for (const m of methods) {
                if (typeof p[m] === 'function') {
                    try {
                        p[m](dummyEvt, nodeObj, nodeData);
                        p[m](nodeData, nodeObj, dummyEvt);
                    } catch (e) {}
                }
            }
            p = p.$parent;
        }

        return true;
    }

    async function executeTrueTripleTap(targetEl) {
        if (!targetEl) return false;

        const target = targetEl.closest('.el-tree-node__content, .search-item, li, div') || targetEl;
        const text = (target.innerText || target.textContent || '').toLowerCase();

        if (text.includes('ptz control') || target.getBoundingClientRect().top > 670 || target.closest('.el-menu-item, .el-menu, aside, nav, a[href*="portal"]')) {
            return false;
        }

        ensureActivePlayerCell();

        target.style.backgroundColor = '#fed7aa';
        target.style.outline = '3px solid #ea580c';
        setTimeout(() => {
            try {
                target.style.backgroundColor = '';
                target.style.outline = '';
            } catch (e) {}
        }, 1500);

        const rect = target.getBoundingClientRect();
        const cx = rect.left + Math.min(85, rect.width - 20);
        const cy = rect.top + rect.height / 2;

        const elAtPoint = document.elementFromPoint(cx, cy) || target;
        const elementsToHit = [elAtPoint, target];
        const innerSpans = target.querySelectorAll('span, div');
        innerSpans.forEach(s => { if (!elementsToHit.includes(s)) elementsToHit.push(s); });

        const mouseOpts = { bubbles: true, cancelable: true, view: window, clientX: cx, clientY: cy, button: 0, buttons: 1 };

        for (const el of elementsToHit) {
            try { el.dispatchEvent(new PointerEvent('pointerdown', { ...mouseOpts, pointerId: 1, pointerType: 'mouse', isPrimary: true })); } catch (e) {}
            el.dispatchEvent(new MouseEvent('mousedown', { ...mouseOpts, detail: 1 }));
            try { el.dispatchEvent(new PointerEvent('pointerup', { ...mouseOpts, pointerId: 1, pointerType: 'mouse', isPrimary: true, buttons: 0 })); } catch (e) {}
            el.dispatchEvent(new MouseEvent('mouseup', { ...mouseOpts, detail: 1, buttons: 0 }));
            el.dispatchEvent(new MouseEvent('click', { ...mouseOpts, detail: 1, buttons: 0 }));
        }
        elAtPoint.click();
        target.click();

        await new Promise(r => setTimeout(r, 70));

        for (const el of elementsToHit) {
            try { el.dispatchEvent(new PointerEvent('pointerdown', { ...mouseOpts, pointerId: 1, pointerType: 'mouse', isPrimary: true })); } catch (e) {}
            el.dispatchEvent(new MouseEvent('mousedown', { ...mouseOpts, detail: 2 }));
            try { el.dispatchEvent(new PointerEvent('pointerup', { ...mouseOpts, pointerId: 1, pointerType: 'mouse', isPrimary: true, buttons: 0 })); } catch (e) {}
            el.dispatchEvent(new MouseEvent('mouseup', { ...mouseOpts, detail: 2, buttons: 0 }));
            el.dispatchEvent(new MouseEvent('click', { ...mouseOpts, detail: 2, buttons: 0 }));
            el.dispatchEvent(new MouseEvent('dblclick', { ...mouseOpts, detail: 2, buttons: 0 }));
        }

        await new Promise(r => setTimeout(r, 70));

        for (const el of elementsToHit) {
            try { el.dispatchEvent(new PointerEvent('pointerdown', { ...mouseOpts, pointerId: 1, pointerType: 'mouse', isPrimary: true })); } catch (e) {}
            el.dispatchEvent(new MouseEvent('mousedown', { ...mouseOpts, detail: 3 }));
            try { el.dispatchEvent(new PointerEvent('pointerup', { ...mouseOpts, pointerId: 1, pointerType: 'mouse', isPrimary: true, buttons: 0 })); } catch (e) {}
            el.dispatchEvent(new MouseEvent('mouseup', { ...mouseOpts, detail: 3, buttons: 0 }));
            el.dispatchEvent(new MouseEvent('click', { ...mouseOpts, detail: 3, buttons: 0 }));
            el.dispatchEvent(new MouseEvent('dblclick', { ...mouseOpts, detail: 3, buttons: 0 }));
        }

        const keyOpts = { key: 'Enter', code: 'Enter', keyCode: 13, which: 13, bubbles: true, cancelable: true };
        target.focus();
        target.dispatchEvent(new KeyboardEvent('keydown', keyOpts));
        target.dispatchEvent(new KeyboardEvent('keypress', keyOpts));
        target.dispatchEvent(new KeyboardEvent('keyup', keyOpts));
        if (document.activeElement && document.activeElement !== target) {
            document.activeElement.dispatchEvent(new KeyboardEvent('keydown', keyOpts));
            document.activeElement.dispatchEvent(new KeyboardEvent('keyup', keyOpts));
        }

        triggerDirectVuePlayback(target);
        return true;
    }

    function clickCaptureButton() {
        capturedBlob = null;
        lastDownloadFilename = '';
        const btn = document.querySelector('.icomoon-toolbar_capture, i[title="Capture"], .player-cell [title="Capture"], .player-cell i.icomoon-toolbar_capture');
        if (btn) {
            btn.click();
            if (btn.parentElement && !btn.parentElement.closest('.el-menu-item, .el-menu, aside, nav, a[href*="portal"]')) {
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
            return false;
        }
    }

    const old = document.getElementById('ptba-quick-box');
    if (old) old.remove();

    const oldLauncher = document.getElementById('ptba-launcher-btn');
    if (oldLauncher) oldLauncher.remove();

    const launcher = document.createElement('button');
    launcher.id = 'ptba-launcher-btn';
    launcher.innerHTML = '🤖 Auto-Capture';
    launcher.style = 'position:fixed;top:45px;right:20px;z-index:9999998;background:#ea580c;color:#ffffff;border:2px solid #ffffff;border-radius:20px;padding:8px 14px;font-size:12px;font-weight:800;cursor:pointer;box-shadow:0 6px 20px rgba(234,88,12,0.45);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;display:none;align-items:center;gap:6px;user-select:none;';
    launcher.onmouseenter = () => { launcher.style.transform = 'scale(1.05)'; };
    launcher.onmouseleave = () => { launcher.style.transform = 'scale(1)'; };
    document.body.appendChild(launcher);

    const box = document.createElement('div');
    box.id = 'ptba-quick-box';
    box.style = `position:fixed;top:45px;right:20px;z-index:9999999;background:#ffffff;border-radius:12px;box-shadow:0 15px 45px rgba(0,0,0,0.35);padding:14px;width:330px;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;border:2px solid #ea580c;color:#1e293b;user-select:none;`;

    box.innerHTML = `
        <div id="ptba-box-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;border-bottom:1.5px solid #fed7aa;padding-bottom:8px;cursor:grab;background:#fff7ed;margin:-14px -14px 10px -14px;padding:10px 14px;border-radius:10px 10px 0 0;">
            <div style="font-weight:800;font-size:13.5px;color:#c2410c;display:flex;align-items:center;gap:6px;">
                <span>⠿</span> Auto-Capture
            </div>
            <button id="p-btn-close-box" style="border:none;background:none;font-weight:bold;font-size:17px;color:#94a3b8;cursor:pointer;line-height:1;padding:0 2px;" title="Tutup / Minimize">✕</button>
        </div>

        <div id="p-status" style="font-size:11.5px;color:#334155;margin-bottom:10px;background:#fff7ed;padding:8px 10px;border-radius:7px;border:1px solid #fed7aa;min-height:42px;line-height:1.4;user-select:text;">
            Siap. Klik "Mulai Seluruh 24 Kamera" untuk menjalankan capture otomatis.
        </div>

        <div id="p-action-bar" style="display:none;margin-bottom:10px;grid-template-columns:1fr 1fr;gap:6px;">
            <button id="p-btn-force-snap" style="padding:8px;background:#059669;color:#fff;border:none;border-radius:6px;font-weight:700;font-size:11.5px;cursor:pointer;">
                📸 Jepret Sekarang!
            </button>
            <button id="p-btn-pause" style="padding:8px;background:#475569;color:#fff;border:none;border-radius:6px;font-weight:700;font-size:11.5px;cursor:pointer;">
                ⏸️ Pause
            </button>
        </div>

        <div style="display:grid;grid-template-columns:1fr 65px;gap:6px;">
            <button id="p-run-all" style="padding:10px;background:#0284c7;color:#fff;border:none;border-radius:7px;font-weight:700;font-size:12px;cursor:pointer;box-shadow:0 2px 8px rgba(2,132,199,0.3);">
                ▶️ Mulai Seluruh 24 Kamera
            </button>
            <button id="p-btn-stop" style="padding:10px;background:#dc2626;color:#fff;border:none;border-radius:7px;font-weight:700;font-size:12px;cursor:pointer;">
                ⏹️ Stop
            </button>
        </div>
    `;
    document.body.appendChild(box);

    launcher.onclick = () => {
        box.style.display = 'block';
        launcher.style.display = 'none';
    };

    const closeBtn = document.getElementById('p-btn-close-box');
    if (closeBtn) {
        closeBtn.onclick = () => {
            box.style.display = 'none';
            launcher.style.display = 'inline-flex';
        };
    }

    setInterval(() => {
        if (!document.getElementById('ptba-quick-box') && document.body) {
            document.body.appendChild(box);
        }
        if (!document.getElementById('ptba-launcher-btn') && document.body) {
            document.body.appendChild(launcher);
        }
    }, 2000);

    const header = document.getElementById('ptba-box-header');
    let isDragging = false;
    let dragStartX = 0, dragStartY = 0;
    let initialBoxLeft = 0, initialBoxTop = 0;

    header.addEventListener('mousedown', (e) => {
        if (e.target.closest('button, select, input, a')) return;
        isDragging = true;
        header.style.cursor = 'grabbing';
        const rect = box.getBoundingClientRect();
        dragStartX = e.clientX;
        dragStartY = e.clientY;
        initialBoxLeft = rect.left;
        initialBoxTop = rect.top;
        box.style.right = 'auto';
        box.style.bottom = 'auto';
        box.style.left = initialBoxLeft + 'px';
        box.style.top = initialBoxTop + 'px';
        e.preventDefault();
    });

    document.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        let newX = initialBoxLeft + (e.clientX - dragStartX);
        let newY = initialBoxTop + (e.clientY - dragStartY);
        const maxX = window.innerWidth - box.offsetWidth - 10;
        const maxY = window.innerHeight - box.offsetHeight - 10;
        newX = Math.max(10, Math.min(maxX, newX));
        newY = Math.max(10, Math.min(maxY, newY));
        box.style.left = newX + 'px';
        box.style.top = newY + 'px';
    });

    document.addEventListener('mouseup', () => {
        if (isDragging) {
            isDragging = false;
            header.style.cursor = 'grab';
        }
    });

    const statusEl = document.getElementById('p-status');
    const runAllBtn = document.getElementById('p-run-all');
    const stopBtn = document.getElementById('p-btn-stop');
    const actionBar = document.getElementById('p-action-bar');
    const forceSnapBtn = document.getElementById('p-btn-force-snap');
    const pauseBtn = document.getElementById('p-btn-pause');
    forceSnapBtn.onclick = () => { forceCaptureNow = true; };
    pauseBtn.onclick = () => {
        isPaused = !isPaused;
        pauseBtn.innerHTML = isPaused ? '▶️ Lanjutkan' : '⏸️ Pause';
        pauseBtn.style.background = isPaused ? '#ea580c' : '#475569';
    };

    stopBtn.onclick = () => {
        isStopped = true;
        isPaused = false;
        actionBar.style.display = 'none';
        pauseBtn.innerHTML = '⏸️ Pause';
        pauseBtn.style.background = '#475569';
        statusEl.innerHTML = '⏹️ <strong>Bot Dihentikan oleh Pengguna.</strong>';
        setButtonsRunning(false);
    };

    function setButtonsRunning(running) {
        runAllBtn.disabled = running;
        runAllBtn.style.opacity = running ? '0.5' : '1';
    }

    runAllBtn.onclick = async () => {
        isStopped = false;
        isPaused = false;
        setButtonsRunning(true);
        let successCount = 0;

        for (let i = 0; i < ALL_CAMS.length; i++) {
            if (isStopped) break;

            const cam = ALL_CAMS[i];
            const progress = `[${i + 1}/${ALL_CAMS.length}]`;
            capturedBlob = null;

            statusEl.innerHTML = `🔍 ${progress} Mencari [<strong>${cam.searchKey}</strong>] & menekan Enter untuk <strong>${cam.name}</strong>...`;
            await triggerSearch(cam.searchKey);

            if (isStopped) break;

            const targetRow = await findPreciseCameraRow(cam);

            if (!targetRow) {
                statusEl.innerHTML = `⚠️ ${progress} Gagal menemukan baris kamera: <strong>${cam.name}</strong>. Melewati...`;
                await new Promise(r => setTimeout(r, 1500));
                continue;
            }

            statusEl.innerHTML = `🔄 ${progress} Membuka <strong>${cam.name}</strong>...`;
            await executeTrueTripleTap(targetRow);

            if (isStopped) break;

            actionBar.style.display = 'grid';
            forceCaptureNow = false;

            for (let s = waitSecondsConfig; s > 0; s--) {
                if (isStopped) break;
                while (isPaused && !isStopped) {
                    statusEl.innerHTML = `⏸️ Bot Dijeda. Klik "Lanjutkan" jika video sudah terlihat.`;
                    await new Promise(r => setTimeout(r, 400));
                }
                if (forceCaptureNow || isStopped) break;
                statusEl.innerHTML = `⏳ ${progress} <strong>Menunggu "${cam.name}" terbuka:</strong> ${s} detik...`;
                await new Promise(r => setTimeout(r, 1000));
            }

            actionBar.style.display = 'none';
            if (isStopped) break;

            statusEl.innerHTML = `📸 ${progress} Menjepret snapshot: <strong>${cam.name}</strong>...`;
            capturedBlob = null;
            clickCaptureButton();
            await new Promise(r => setTimeout(r, 1000));

            if (capturedBlob && capturedBlob.size > 20000) {
                statusEl.innerHTML = `☁️ ${progress} Mengunggah snapshot <strong>${cam.name}</strong> ➔ Laporan: <em>${cam.dbName}</em>...`;
                const base64 = await blobToBase64(capturedBlob);
                const ok = await uploadToLaravel(cam.dbName, cam.ip, base64);
                if (ok) {
                    successCount++;
                    statusEl.innerHTML = `✅ ${progress} <strong>${cam.name}</strong> berhasil tersimpan ke laporan!`;
                } else {
                    statusEl.innerHTML = `⚠️ ${progress} Upload gagal untuk ${cam.name}.`;
                }
            } else {
                statusEl.innerHTML = `⚠️ ${progress} Snapshot belum tertangkap untuk ${cam.name}.`;
            }

            if (i < ALL_CAMS.length - 1 && !isStopped) {
                for (let t = transitionDelayConfig; t > 0; t--) {
                    if (isStopped) break;
                    while (isPaused && !isStopped) {
                        statusEl.innerHTML = `⏸️ Bot Dijeda pada masa transisi. Klik "Lanjutkan" untuk meneruskan.`;
                        await new Promise(r => setTimeout(r, 400));
                    }
                    statusEl.innerHTML = `⏱️ ${progress} <strong>Selesai untuk "${cam.name}".</strong> Jeda: <strong>${t} detik</strong>...`;
                    await new Promise(r => setTimeout(r, 1000));
                }
            }
        }

        if (!isStopped) {
            statusEl.innerHTML = `🎉 <strong>SELESAI!</strong> ${successCount} dari ${ALL_CAMS.length} kamera berhasil diproses!`;
            alert(`Auto-Capture Selesai!\n${successCount} dari ${ALL_CAMS.length} kamera berhasil diproses.`);
        }

        setButtonsRunning(false);
    };
})();
