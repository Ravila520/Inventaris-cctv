import json
import os

cameras_path = r"C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\cameras.json"
with open(cameras_path, "r", encoding="utf-8") as f:
    cameras_data = json.load(f)

# Sort cameras case-insensitively by area_zone then camera_name
cameras_data.sort(key=lambda x: (x.get('area_zone', '').lower(), x.get('camera_name', '').lower()))

json_str = json.dumps(cameras_data, ensure_ascii=False, indent=2)

html_content = f"""<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCTV Network Asset System | IT Operations</title>
    <!-- Prototype Custom CSS -->
    <link rel="stylesheet" href="css/style.css?v=20261009">
    <link rel="stylesheet" href="public/css/style.css?v=20261009">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        /* Modern Category Tab Bar Styling */
        .inventory-tab-bar {{
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 16px 20px 12px;
            border-bottom: 1px solid #edf0f4;
            background: #f8fafc;
        }}

        .inventory-tab-bar .tab-pill,
        .inventory-tab-bar a.tab-pill,
        .inventory-tab-bar button.tab-pill {{
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
            padding: 8px 16px !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #475569 !important;
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            text-decoration: none !important;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important;
            cursor: pointer !important;
            font-family: inherit !important;
            line-height: 1.4 !important;
            outline: none !important;
        }}

        .inventory-tab-bar .tab-pill:hover,
        .inventory-tab-bar a.tab-pill:hover,
        .inventory-tab-bar button.tab-pill {{
            background: #ffffff !important;
            color: #0f172a !important;
            border-color: #94a3b8 !important;
            text-decoration: none !important;
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(15, 23, 42, 0.08) !important;
        }}

        .inventory-tab-bar .tab-pill.active,
        .inventory-tab-bar a.tab-pill.active,
        .inventory-tab-bar button.tab-pill.active {{
            background: #187fc3 !important;
            color: #ffffff !important;
            border-color: #1578bc !important;
            box-shadow: 0 3px 10px rgba(24, 127, 195, 0.3) !important;
            text-decoration: none !important;
            transform: none !important;
        }}

        .inventory-tab-bar .tab-pill.thermal.active,
        .inventory-tab-bar a.tab-pill.thermal.active,
        .inventory-tab-bar button.tab-pill.thermal.active {{
            background: #ea580c !important;
            border-color: #c2410c !important;
            box-shadow: 0 3px 10px rgba(234, 88, 12, 0.3) !important;
        }}

        .inventory-tab-bar .tab-pill i,
        .inventory-tab-bar a.tab-pill i,
        .inventory-tab-bar button.tab-pill i {{
            font-size: 14px !important;
        }}

        .inventory-tab-bar .tab-pill .tab-badge,
        .inventory-tab-bar a.tab-pill .tab-badge,
        .inventory-tab-bar button.tab-pill .tab-badge {{
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 2px 7px !important;
            border-radius: 99px !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            background: #e2e8f0 !important;
            color: #334155 !important;
            transition: all 0.2s ease !important;
        }}

        .inventory-tab-bar .tab-pill.active .tab-badge,
        .inventory-tab-bar a.tab-pill.active .tab-badge,
        .inventory-tab-bar button.tab-pill.active .tab-badge {{
            background: rgba(255, 255, 255, 0.25) !important;
            color: #ffffff !important;
        }}

        .inventory-tab-bar .tab-pill.thermal .tab-badge.amber,
        .inventory-tab-bar a.tab-pill.thermal .tab-badge.amber,
        .inventory-tab-bar button.tab-pill.thermal .tab-badge.amber {{
            background: #fef3c7 !important;
            color: #b45309 !important;
        }}

        .inventory-tab-bar .tab-pill.thermal.active .tab-badge.amber,
        .inventory-tab-bar a.tab-pill.thermal.active .tab-badge.amber,
        .inventory-tab-bar button.tab-pill.thermal.active .tab-badge.amber {{
            background: rgba(255, 255, 255, 0.3) !important;
            color: #ffffff !important;
        }}

        .template-button, .template-button:visited {{
            color: #475569 !important;
            text-decoration: none !important;
            font-size: 11px !important;
            font-weight: 600 !important;
            padding: 6px 12px !important;
            border: 1px solid #dce3eb !important;
            border-radius: 8px !important;
            background: #ffffff !important;
            transition: all 0.2s ease !important;
            cursor: pointer !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }}

        .template-button:hover {{
            background: #f8fafc !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }}
    </style>
</head>
<body>
    <div class="app-shell">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">
                    <i class="bi bi-camera-video-fill"></i>
                </div>
                <div>
                    <strong>CCTV<span>Ops</span></strong>
                    <small>IT Operations</small>
                </div>
            </div>

            <nav>
                <p class="nav-label">Workspace</p>
                <button onclick="switchView('dashboard')" id="nav-dashboard" class="nav-item active">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </button>
                <button onclick="switchView('inventory')" id="nav-inventory" class="nav-item">
                    <i class="bi bi-camera-video"></i>
                    <span>Inventaris CCTV</span>
                </button>
                <button onclick="switchView('reports')" id="nav-reports" class="nav-item">
                    <i class="bi bi-journal-check"></i>
                    <span>Laporan PM</span>
                </button>
            </nav>

            <div class="sidebar-footer">
                <div class="support-icon">?</div>
                <div>
                    <strong>Butuh bantuan?</strong>
                    <p>Hubungi IT Service Desk</p>
                </div>
                <i class="bi bi-chevron-right"></i>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="main-area">
            <!-- Topbar Header -->
            <header class="topbar">
                <div class="page-heading">
                    <h1 id="page-title">Dashboard Ringkasan</h1>
                    <p id="page-subtitle">Pantau kondisi jaringan CCTV secara real-time.</p>
                </div>

                <div class="header-actions">
                    <div class="system-live">
                        <span></span> System live
                    </div>
                    <div class="icon-button notification" aria-label="Notifikasi">
                        <i class="bi bi-bell-fill"></i>
                        <i></i>
                    </div>
                    <div class="avatar">AD</div>
                </div>
            </header>

            <!-- Main Content Container -->
            <main class="content">
                <!-- Flash Notification Toast -->
                <div id="toastAlert" style="display: none; padding: 12px 18px; margin-bottom: 20px; border-radius: 8px; background: #e4f6ee; color: #258359; border: 1px solid #c2ebd7; font-size: 12px; font-weight: 600; align-items: center; justify-content: space-between;">
                    <div><i class="bi bi-check-circle-fill me-2"></i> <span id="toastMsg">Data berhasil diperbarui!</span></div>
                    <span onclick="document.getElementById('toastAlert').style.display='none'" style="cursor: pointer; font-size: 14px;">✕</span>
                </div>

                <!-- VIEW 1: DASHBOARD -->
                <div id="view-dashboard">
                    <section class="welcome-row">
                        <div>
                            <span>Senin, 18 November 2024</span>
                            <h2>Selamat pagi, Andi.</h2>
                            <p>Berikut ringkasan kondisi jaringan CCTV hari ini.</p>
                        </div>
                        <button onclick="switchView('reports')" class="primary-button">
                            <i class="bi bi-file-earmark-text me-1"></i> Buat laporan PM
                        </button>
                    </section>

                    <section class="metrics-grid">
                        <article class="metric-card" onclick="switchView('inventory')">
                            <div class="metric-icon blue">
                                <i class="bi bi-camera-video-fill"></i>
                            </div>
                            <div class="metric-copy">
                                <p>Total Kamera</p>
                                <strong id="stat-total">150</strong>
                                <span>perangkat dalam inventaris</span>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </article>

                        <article class="metric-card" onclick="switchView('inventory')">
                            <div class="metric-icon green">
                                <i class="bi bi-activity"></i>
                            </div>
                            <div class="metric-copy">
                                <p>Kamera Online</p>
                                <strong id="stat-online">144</strong>
                                <span id="stat-online-rate">96% beroperasi online</span>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </article>

                        <article class="metric-card" onclick="filterInventoryByStatus('Offline')">
                            <div class="metric-icon amber">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <div class="metric-copy">
                                <p>Perlu Pemeriksaan</p>
                                <strong id="stat-offline">6</strong>
                                <span>offline</span>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </article>
                    </section>

                    <section class="dashboard-grid">
                        <div class="panel incident-panel">
                            <div class="panel-head">
                                <div>
                                    <h3>Kamera perlu pemeriksaan</h3>
                                    <p>Perangkat dalam status offline</p>
                                </div>
                                <button onclick="filterInventoryByStatus('Offline')" class="text-button" style="border:0; background:transparent; color:#187fc3; font-weight:700; font-size:11px;">
                                    Kelola inventaris <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                            <div class="incident-list" id="dashboard-offline-list">
                                <!-- Dynamic Offline List -->
                            </div>
                        </div>

                        <div class="panel health-panel">
                            <div class="panel-head">
                                <div>
                                    <h3>Kesehatan jaringan</h3>
                                    <p>Status perangkat saat ini</p>
                                </div>
                                <button class="more-button">•••</button>
                            </div>
                            <div class="donut-wrap">
                                <div class="donut" id="health-donut">
                                    <div>
                                        <strong id="donut-rate">96%</strong>
                                        <span>Online</span>
                                    </div>
                                </div>
                            </div>
                            <div class="legend">
                                <div>
                                    <span class="legend-dot online"></span>
                                    <p><strong id="legend-online">144</strong>Online</p>
                                    <b id="legend-online-pct">96%</b>
                                </div>
                                <div>
                                    <span class="legend-dot offline"></span>
                                    <p><strong id="legend-offline">6</strong>Offline</p>
                                    <b id="legend-offline-pct">4%</b>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="area-strip">
                        <div class="area-title">
                            <div class="metric-icon blue">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <h3>Performa per area</h3>
                                <p>Persentase kamera online</p>
                            </div>
                        </div>
                        <div class="area-stat">
                            <div><span>Gedung A</span><strong>98%</strong></div>
                            <div class="progress"><i class="good" style="width: 98%;"></i></div>
                        </div>
                        <div class="area-stat">
                            <div><span>Gedung B</span><strong>96%</strong></div>
                            <div class="progress"><i class="good" style="width: 96%;"></i></div>
                        </div>
                        <div class="area-stat">
                            <div><span>Area Luar</span><strong>88%</strong></div>
                            <div class="progress"><i class="warn" style="width: 88%;"></i></div>
                        </div>
                        <div class="area-stat">
                            <div><span>Gudang</span><strong>100%</strong></div>
                            <div class="progress"><i class="good" style="width: 100%;"></i></div>
                        </div>
                    </section>
                </div>

                <!-- VIEW 2: INVENTARIS CCTV -->
                <div id="view-inventory" style="display: none;">
                    <section class="section-intro">
                        <div>
                            <span id="intro-count-label">150 perangkat terdaftar</span>
                            <h2>Seluruh kamera</h2>
                            <p>Kelola data seluruh perangkat kamera CCTV dan ekspor data inventaris ke format Excel (.xlsx).</p>
                        </div>
                        <div class="inventory-actions">
                            <button onclick="exportExcel()" class="secondary-button" style="text-decoration: none; color: #0f172a; border-color: #38bdf8; background: #f0f9ff;">
                                <i class="bi bi-file-earmark-excel-fill me-1" style="color: #166534; font-size: 14px;"></i> Ekspor Excel (.xlsx)
                            </button>

                            <button type="button" class="primary-button" onclick="openAddModal()">
                                <i class="bi bi-plus-lg me-1"></i> Tambah CCTV
                            </button>
                        </div>
                    </section>

                    <section class="table-panel">
                        <!-- Category Tab Bar (Rapi di sebelah KIRI) -->
                        <div class="inventory-tab-bar">
                            <button onclick="setCategoryTab('regular')" id="tab-regular" class="tab-pill active">
                                <i class="bi bi-camera-video-fill"></i>
                                <span>Kamera Biasa</span>
                                <span class="tab-badge" id="badge-regular-count">126</span>
                            </button>

                            <button onclick="setCategoryTab('thermal')" id="tab-thermal" class="tab-pill thermal">
                                <i class="bi bi-fire"></i>
                                <span>Kamera Thermal & PTZ</span>
                                <span class="tab-badge amber" id="badge-thermal-count">24</span>
                            </button>

                            <button onclick="setCategoryTab('all')" id="tab-all" class="tab-pill">
                                <i class="bi bi-grid-fill"></i>
                                <span>Semua Kamera</span>
                                <span class="tab-badge" id="badge-all-count">150</span>
                            </button>
                        </div>

                        <!-- Original Table Tools Form (Search Kiri, Status Kanan) -->
                        <div class="table-tools">
                            <label class="search-field">
                                <i class="bi bi-search"></i>
                                <input type="text" id="searchInput" oninput="renderTable()" placeholder="Cari ID, nama, lokasi, atau IP...">
                            </label>
                            <div class="filter-actions" style="display: flex; align-items: center; gap: 8px;">
                                <label class="select-field">
                                    <span>Status</span>
                                    <select id="statusFilter" onchange="renderTable()">
                                        <option value="">Semua status</option>
                                        <option value="Online">Online</option>
                                        <option value="Offline">Offline</option>
                                    </select>
                                </label>
                            </div>
                        </div>

                        <div class="table-scroll">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama & Lokasi</th>
                                        <th>Alamat IP</th>
                                        <th>Tipe Kamera</th>
                                        <th>Model / Spec</th>
                                        <th>Status</th>
                                        <th>Rate</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="cameraTableBody">
                                    <!-- Dynamic rows -->
                                </tbody>
                            </table>
                        </div>

                        <div class="table-footer">
                            <p id="paginationInfo">Menampilkan <strong>1 - 10</strong> dari 150 kamera</p>
                            <div id="paginationControls" style="display: flex; gap: 5px; align-items: center;">
                                <!-- Dynamic pagination -->
                            </div>
                        </div>
                    </section>
                </div>

                <!-- VIEW 3: LAPORAN PM -->
                <div id="view-reports" style="display: none;">
                    <div class="report-content" style="max-width: 1480px; width: 100%;">
                        <section class="report-hero" style="border-radius: 14px; padding: 24px 26px; color: #ffffff; background: linear-gradient(120deg, #102a4a, #174d76); display: flex; align-items: center; justify-content: space-between; gap: 30px; box-shadow: 0 8px 22px rgba(16, 42, 74, 0.15); margin-bottom: 20px;">
                            <div>
                                <span style="color: #5fc9ef; font-size: 10px; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase;">Report workspace</span>
                                <h2 style="font-size: 22px; margin: 7px 0; letter-spacing: -.5px; color: #ffffff; font-weight: 800;">Buat laporan bulanan tanpa rekap manual.</h2>
                                <p style="color: #b9cada; font-size: 12px; line-height: 1.6; margin: 0;">Data 150 kamera, infrastruktur server host/standby, storage 51,28%, lisensi HCP, dan 8 log aktivitas teknisi dirangkum otomatis ke format laporan PM resmi PTBA & Compnet.</p>
                            </div>
                            <div class="report-period" style="min-width: 350px; padding: 13px; border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 11px; background: rgba(255, 255, 255, 0.08); display: flex; align-items: flex-end; gap: 9px;">
                                <label style="flex: 1; display: flex; flex-direction: column; gap: 6px;">
                                    <span style="color: #acc1d2; font-size: 10px;">Periode laporan</span>
                                    <select id="periodSelect" style="height: 39px; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; color: #ffffff; background: #173d60; padding: 0 10px; outline: 0; font-size: 11px;">
                                        <option value="Agustus 2026">Agustus 2026</option>
                                        <option value="September 2026">September 2026</option>
                                        <option value="Oktober 2026">Oktober 2026</option>
                                        <option value="Juli 2026">Juli 2026</option>
                                    </select>
                                </label>
                                <button type="button" class="primary-button" onclick="alert('Laporan PDF berhasil di-generate!')">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>
                                    <span>Generate laporan</span>
                                </button>
                            </div>
                        </section>

                        <section class="report-metrics">
                            <div>
                                <span>Total kamera PTBA</span>
                                <strong id="rep-total">150</strong>
                                <small>Unit terpasang</small>
                            </div>
                            <div>
                                <span>Kamera normal</span>
                                <strong id="rep-online">144</strong>
                                <small class="positive" id="rep-online-pct">96% beroperasi normal</small>
                            </div>
                            <div>
                                <span>Perlu tindakan</span>
                                <strong id="rep-offline">6</strong>
                                <small class="negative">Offline (perlu perbaikan)</small>
                            </div>
                            <div>
                                <span>Kapasitas storage</span>
                                <strong>51,28%</strong>
                                <small>296,58 dari 578,35 TB</small>
                            </div>
                            <div>
                                <span>Aktivitas bulan ini</span>
                                <strong>8</strong>
                                <small>Log teknisi Compnet</small>
                            </div>
                        </section>

                        <section class="report-workspace">
                            <div class="report-builder panel">
                                <div class="panel-head report-panel-head">
                                    <div>
                                        <h3>Kelengkapan laporan</h3>
                                        <p>Konten diperbarui otomatis dari data periode <span id="periodSubtext">Agustus 2026</span></p>
                                    </div>
                                    <div class="completion" style="display: flex; align-items: center; gap: 8px;">
                                        <strong>100%</strong>
                                    </div>
                                </div>
                                <div class="report-sections">
                                    <button class="report-section-row" type="button">
                                        <span class="section-number complete"><i class="bi bi-check-lg"></i></span>
                                        <span class="section-copy">
                                            <strong>1. Ringkasan Eksekutif</strong>
                                            <small>Status pelayanan, 150 unit kamera, storage 51,28%, lisensi HCP</small>
                                        </span>
                                        <span class="section-state">Lengkap</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                    <button class="report-section-row" type="button">
                                        <span class="section-number complete"><i class="bi bi-check-lg"></i></span>
                                        <span class="section-copy">
                                            <strong>2. Pengertian, Tujuan & Target Maintenance</strong>
                                            <small>Perawatan fisik, software, database & kestabilan server</small>
                                        </span>
                                        <span class="section-state">Lengkap</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                    <button class="report-section-row" type="button" onclick="setCategoryTab('thermal'); switchView('inventory');">
                                        <span class="section-number complete"><i class="bi bi-check-lg"></i></span>
                                        <span class="section-copy">
                                            <strong>5.1 Laporan Monitoring CCTV Kamera Thermal & PTZ</strong>
                                            <small>Pemeriksaan 24 unit kamera thermal & PTZ area pit tambang & suhu tinggi</small>
                                        </span>
                                        <span class="section-state">Lengkap</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                    <button class="report-section-row" type="button" onclick="setCategoryTab('regular'); switchView('inventory');">
                                        <span class="section-number complete"><i class="bi bi-check-lg"></i></span>
                                        <span class="section-copy">
                                            <strong>5.2 Laporan Monitoring Kamera CCTV PTBA</strong>
                                            <small>Pemeriksaan 126 unit kamera fixed/bullet area perkantoran & gudang</small>
                                        </span>
                                        <span class="section-state">Lengkap</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="panel report-preview">
                                <div class="panel-head">
                                    <div>
                                        <h3>Pratinjau Dokumen</h3>
                                        <p>Standardized PTBA & Compnet Document</p>
                                    </div>
                                </div>
                                <div class="paper-wrap">
                                    <div class="report-paper">
                                        <div class="paper-classified">CONFIDENTIAL - PTBA</div>
                                        <div class="paper-brand">
                                            <span>PTBA</span>
                                            <small>CCTV PM REPORT</small>
                                        </div>
                                        <div class="paper-title">
                                            <span>DOKUMEN RESMI</span>
                                            <h4>Laporan PM CCTV PTBA</h4>
                                            <i></i>
                                        </div>
                                        <div class="paper-meta">
                                            <span>Periode: Agustus 2026</span>
                                            <small>Total 150 Unit CCTV (24 Thermal, 126 Biasa)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Overlay & Floating Pop Up -->
    <div id="cameraModal" class="modal-overlay" style="display: none;">
        <div class="camera-modal">
            <form onsubmit="saveCamera(event)">
                <input type="hidden" id="modal_id">
                
                <div class="modal-head">
                    <div>
                        <span id="modal_subtitle">FORM INVENTARIS</span>
                        <h2 id="modal_title">Tambah CCTV</h2>
                    </div>
                    <button type="button" onclick="closeModal()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="modal-fields">
                    <div class="form-field full">
                        <span>Nama Perangkat / Kamera <b>*</b></span>
                        <input type="text" id="modal_camera_name" placeholder="Contoh: Kamera Thermal Pit 1" required>
                    </div>

                    <div class="form-field">
                        <span>Alamat IP <b>*</b></span>
                        <input type="text" id="modal_ip_address" placeholder="Contoh: 10.12.1.45" required>
                    </div>

                    <div class="form-field">
                        <span>Lokasi / Area Zone <b>*</b></span>
                        <input type="text" id="modal_area_zone" placeholder="Contoh: Tambang Pit 1 North" required>
                    </div>

                    <div class="form-field">
                        <span>Tipe Klasifikasi <b>*</b></span>
                        <select id="modal_camera_type" required>
                            <option value="Biasa">Kamera Biasa</option>
                            <option value="Thermal">Thermal & PTZ</option>
                        </select>
                    </div>

                    <div class="form-field">
                        <span>Status Operasional <b>*</b></span>
                        <select id="modal_status" required>
                            <option value="Online">Online</option>
                            <option value="Offline">Offline</option>
                        </select>
                    </div>

                    <div class="form-field full">
                        <span>Model / Merk Perangkat</span>
                        <input type="text" id="modal_device_model" placeholder="Contoh: Hikvision DS-2TD2617-6/PA">
                    </div>
                </div>

                <div class="modal-actions">
                    <button type="button" onclick="closeModal()" class="secondary-button">
                        Batal
                    </button>
                    <button type="submit" class="primary-button">
                        <i class="bi bi-save-fill me-1"></i> Simpan Kamera
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Application Logic Script -->
    <script>
        let cameras = {json_str};
        
        cameras.forEach((c, idx) => {{ if(!c.id) c.id = idx + 1; }});

        let currentCategory = 'regular';
        let currentPage = 1;
        const pageSize = 10;

        function showToast(msg) {{
            const toast = document.getElementById('toastAlert');
            document.getElementById('toastMsg').innerText = msg;
            toast.style.display = 'flex';
            setTimeout(() => {{ toast.style.display = 'none'; }}, 4000);
        }}

        function switchView(viewName) {{
            document.getElementById('view-dashboard').style.display = viewName === 'dashboard' ? 'block' : 'none';
            document.getElementById('view-inventory').style.display = viewName === 'inventory' ? 'block' : 'none';
            document.getElementById('view-reports').style.display = viewName === 'reports' ? 'block' : 'none';

            document.getElementById('nav-dashboard').classList.toggle('active', viewName === 'dashboard');
            document.getElementById('nav-inventory').classList.toggle('active', viewName === 'inventory');
            document.getElementById('nav-reports').classList.toggle('active', viewName === 'reports');

            if(viewName === 'dashboard') {{
                document.getElementById('page-title').innerText = 'Dashboard Ringkasan';
                document.getElementById('page-subtitle').innerText = 'Pantau kondisi jaringan CCTV secara real-time.';
                updateDashboard();
            }} else if(viewName === 'inventory') {{
                document.getElementById('page-title').innerText = 'Inventaris CCTV';
                document.getElementById('page-subtitle').innerText = 'Kelola dan pantau seluruh perangkat kamera.';
                renderTable();
            }} else if(viewName === 'reports') {{
                document.getElementById('page-title').innerText = 'Laporan Preventive Maintenance';
                document.getElementById('page-subtitle').innerText = 'Susun, tinjau, dan terbitkan laporan CCTV secara otomatis sesuai dokumen resmi PTBA.';
            }}
        }}

        function updateDashboard() {{
            const total = cameras.length;
            const online = cameras.filter(c => c.status === 'Online').length;
            const offline = cameras.filter(c => c.status === 'Offline').length;
            const rate = total > 0 ? Math.round((online / total) * 100) : 0;
            const offRate = total > 0 ? Math.round((offline / total) * 100) : 0;

            document.getElementById('stat-total').innerText = total;
            document.getElementById('stat-online').innerText = online;
            document.getElementById('stat-offline').innerText = offline;
            document.getElementById('stat-online-rate').innerText = rate + '% beroperasi online';
            
            document.getElementById('donut-rate').innerText = rate + '%';
            document.getElementById('legend-online').innerText = online;
            document.getElementById('legend-offline').innerText = offline;
            document.getElementById('legend-online-pct').innerText = rate + '%';
            document.getElementById('legend-offline-pct').innerText = offRate + '%';
            document.getElementById('health-donut').style.background = `conic-gradient(#31ad7b 0 ${{rate}}%, #e75c5d ${{rate}}% 100%)`;

            // Render Offline List
            const offlineCams = cameras.filter(c => c.status === 'Offline').slice(0, 5);
            const container = document.getElementById('dashboard-offline-list');
            if(offlineCams.length === 0) {{
                container.innerHTML = `
                    <div style="padding: 30px; text-align: center; color: #64748b;">
                        <i class="bi bi-check-circle-fill" style="font-size: 28px; color: #2ecc71;"></i>
                        <strong style="display:block; margin-top:8px;">Semua kamera normal & online</strong>
                        <p style="margin: 4px 0 0; font-size: 11px;">Tidak ada perangkat yang perlu diperiksa.</p>
                    </div>`;
            }} else {{
                container.innerHTML = offlineCams.map((c, idx) => `
                    <div class="incident-item">
                        <div class="incident-symbol urgent"><i class="bi bi-camera-video"></i></div>
                        <div class="incident-main">
                            <div>
                                <strong>No. ${{idx + 1}}</strong>
                                <span class="badge badge-red"><span class="status-dot"></span> ${{c.status}}</span>
                            </div>
                            <p>${{c.camera_name}}</p>
                            <span>${{c.area_zone}} · ${{c.ip_address}}</span>
                        </div>
                        <div class="incident-time"><i class="bi bi-speedometer2 me-1"></i> Rate: ${{c.last_checked || '100%'}}</div>
                    </div>
                `).join('');
            }}
        }}

        function setCategoryTab(cat) {{
            currentCategory = cat;
            currentPage = 1;
            document.getElementById('tab-all').classList.toggle('active', cat === 'all');
            document.getElementById('tab-regular').classList.toggle('active', cat === 'regular');
            document.getElementById('tab-thermal').classList.toggle('active', cat === 'thermal');
            renderTable();
        }}

        function filterInventoryByStatus(statusVal) {{
            switchView('inventory');
            document.getElementById('statusFilter').value = statusVal;
            renderTable();
        }}

        function renderTable() {{
            const searchQ = document.getElementById('searchInput').value.toLowerCase().trim();
            const statusQ = document.getElementById('statusFilter').value;

            const allCount = cameras.length;
            const regCount = cameras.filter(c => c.camera_type === 'Biasa').length;
            const thermCount = cameras.filter(c => c.camera_type === 'Thermal').length;

            document.getElementById('badge-all-count').innerText = allCount;
            document.getElementById('badge-regular-count').innerText = regCount;
            document.getElementById('badge-thermal-count').innerText = thermCount;

            document.getElementById('intro-count-label').innerText = allCount + ' perangkat terdaftar';

            // Filter logic
            let filtered = cameras.filter(c => {{
                if(currentCategory === 'thermal' && c.camera_type !== 'Thermal') return false;
                if(currentCategory === 'regular' && c.camera_type !== 'Biasa') return false;
                if(statusQ && c.status !== statusQ) return false;
                if(searchQ) {{
                    const matchName = (c.camera_name || '').toLowerCase().includes(searchQ);
                    const matchIp = (c.ip_address || '').toLowerCase().includes(searchQ);
                    const matchArea = (c.area_zone || '').toLowerCase().includes(searchQ);
                    if(!matchName && !matchIp && !matchArea) return false;
                }}
                return true;
            }});

            // Sort case-insensitively by area_zone then camera_name
            filtered.sort((a, b) => {{
                const areaA = (a.area_zone || '').toLowerCase();
                const areaB = (b.area_zone || '').toLowerCase();
                if (areaA < areaB) return -1;
                if (areaA > areaB) return 1;
                const nameA = (a.camera_name || '').toLowerCase();
                const nameB = (b.camera_name || '').toLowerCase();
                return nameA.localeCompare(nameB);
            }});

            const totalFiltered = filtered.length;
            const totalPages = Math.ceil(totalFiltered / pageSize) || 1;
            if(currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * pageSize;
            const pageData = filtered.slice(startIdx, startIdx + pageSize);

            const tbody = document.getElementById('cameraTableBody');
            if(pageData.length === 0) {{
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8">
                            <div class="empty-state" style="padding: 40px; text-align: center; color: #64748b;">
                                <i class="bi bi-search" style="font-size: 28px;"></i>
                                <strong style="display:block; margin-top:8px;">Kamera tidak ditemukan</strong>
                                <p style="margin: 4px 0 0; font-size: 11px;">Coba ubah kata kunci atau filter status.</p>
                            </div>
                        </td>
                    </tr>`;
            }} else {{
                tbody.innerHTML = pageData.map((c, i) => {{
                    const seqNo = startIdx + i + 1;
                    const isThermal = c.camera_type === 'Thermal';
                    const isOnline = c.status === 'Online';
                    return `
                        <tr>
                            <td><strong>${{seqNo}}</strong></td>
                            <td>
                                <div class="camera-cell">
                                    <div><i class="bi ${{isThermal ? 'bi-fire' : 'bi-camera-video'}}"></i></div>
                                    <span>
                                        <strong>${{c.camera_name}}</strong>
                                        <small>${{c.area_zone}}</small>
                                    </span>
                                </div>
                            </td>
                            <td><code>${{c.ip_address}}</code></td>
                            <td>
                                <span class="badge ${{isThermal ? 'badge-amber' : 'badge-blue'}}">
                                    <i class="bi ${{isThermal ? 'bi-fire' : 'bi-camera-video'}}"></i> ${{isThermal ? 'Thermal & PTZ' : 'Kamera Biasa'}}
                                </span>
                            </td>
                            <td><small style="color: #64748b;">${{c.device_model || 'Hikvision Dome'}}</small></td>
                            <td>
                                <span class="badge ${{isOnline ? 'badge-green' : 'badge-red'}}">
                                    <span class="status-dot"></span> ${{c.status}}
                                </span>
                            </td>
                            <td><strong>${{c.last_checked || '100%'}}</strong></td>
                            <td>
                                <div class="crud-actions">
                                    <button type="button" onclick="openEditModal(${{c.id}})">Edit</button>
                                    <button type="button" class="delete-action" onclick="deleteCamera(${{c.id}})">Hapus</button>
                                </div>
                            </td>
                        </tr>`;
                }}).join('');
            }}

            const showingFrom = totalFiltered > 0 ? startIdx + 1 : 0;
            const showingTo = Math.min(startIdx + pageSize, totalFiltered);
            document.getElementById('paginationInfo').innerHTML = `Menampilkan <strong>${{showingFrom}} - ${{showingTo}}</strong> dari ${{totalFiltered}} kamera (Halaman ${{currentPage}} dari ${{totalPages}})`;

            let pageBtns = '';
            for(let p = 1; p <= totalPages; p++) {{
                pageBtns += `<button onclick="goToPage(${{p}})" class="pagination-btn ${{p === currentPage ? 'selected' : ''}}">${{p}}</button>`;
            }}
            document.getElementById('paginationControls').innerHTML = pageBtns;
        }}

        function goToPage(p) {{
            currentPage = p;
            renderTable();
        }}

        function openAddModal() {{
            document.getElementById('modal_id').value = '';
            document.getElementById('modal_title').innerText = 'Tambah CCTV';
            document.getElementById('modal_subtitle').innerText = 'FORM INVENTARIS';
            document.getElementById('modal_camera_name').value = '';
            document.getElementById('modal_ip_address').value = '';
            document.getElementById('modal_area_zone').value = '';
            document.getElementById('modal_camera_type').value = currentCategory === 'thermal' ? 'Thermal' : 'Biasa';
            document.getElementById('modal_status').value = 'Online';
            document.getElementById('modal_device_model').value = '';
            document.getElementById('cameraModal').style.display = 'flex';
        }}

        function openEditModal(id) {{
            const cam = cameras.find(c => c.id === id);
            if(!cam) return;
            document.getElementById('modal_id').value = cam.id;
            document.getElementById('modal_title').innerText = 'Edit CCTV';
            document.getElementById('modal_subtitle').innerText = 'PERBARUI INVENTARIS';
            document.getElementById('modal_camera_name').value = cam.camera_name;
            document.getElementById('modal_ip_address').value = cam.ip_address;
            document.getElementById('modal_area_zone').value = cam.area_zone;
            document.getElementById('modal_camera_type').value = cam.camera_type;
            document.getElementById('modal_status').value = cam.status;
            document.getElementById('modal_device_model').value = cam.device_model || '';
            document.getElementById('cameraModal').style.display = 'flex';
        }}

        function closeModal() {{
            document.getElementById('cameraModal').style.display = 'none';
        }}

        function saveCamera(e) {{
            e.preventDefault();
            const idVal = document.getElementById('modal_id').value;
            const camData = {{
                camera_name: document.getElementById('modal_camera_name').value,
                ip_address: document.getElementById('modal_ip_address').value,
                area_zone: document.getElementById('modal_area_zone').value,
                camera_type: document.getElementById('modal_camera_type').value,
                status: document.getElementById('modal_status').value,
                device_model: document.getElementById('modal_device_model').value || 'Hikvision Dome',
                last_checked: '100%'
            }};

            if(idVal) {{
                const idx = cameras.findIndex(c => c.id == idVal);
                if(idx !== -1) {{
                    cameras[idx] = {{ ...cameras[idx], ...camData }};
                    showToast(`Kamera '${{camData.camera_name}}' berhasil diperbarui!`);
                }}
            }} else {{
                camData.id = Date.now();
                cameras.unshift(camData);
                showToast(`Kamera '${{camData.camera_name}}' berhasil ditambahkan!`);
            }}

            closeModal();
            renderTable();
            updateDashboard();
        }}

        function deleteCamera(id) {{
            const cam = cameras.find(c => c.id === id);
            if(!cam) return;
            if(confirm(`Hapus ${{cam.camera_name}} dari inventaris?`)) {{
                cameras = cameras.filter(c => c.id !== id);
                showToast(`Kamera '${{cam.camera_name}}' telah dihapus dari inventaris.`);
                renderTable();
                updateDashboard();
            }}
        }}

        function exportExcel() {{
            let csvContent = "data:text/csv;charset=utf-8,\\uFEFF";
            csvContent += "No,Nama Kamera,Alamat IP,Lokasi / Area,Tipe Kamera,Model Perangkat,Status Operasional\\n";
            cameras.forEach((c, idx) => {{
                const typeStr = c.camera_type === 'Thermal' ? 'Thermal & PTZ' : 'Kamera Biasa';
                csvContent += `${{idx + 1}},"${{c.camera_name}}","${{c.ip_address}}","${{c.area_zone}}","${{typeStr}}","${{c.device_model || ''}}","${{c.status}}"\\n`;
            }});
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "inventaris-cctv-ptba-lengkap.xlsx");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }}

        // Initialize App
        updateDashboard();
        renderTable();
    </script>
</body>
</html>
"""

dest_paths = [
    r"C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\public\index.html",
    r"C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\index.html"
]

for p in dest_paths:
    with open(p, "w", encoding="utf-8") as f:
        f.write(html_content)

print("Regenerated index.html matching exact Python Django layout!")
