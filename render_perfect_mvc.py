import os
import time
from selenium import webdriver
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.common.by import By

html_code = """<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    background-color: #ffffff;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px;
  }
  .canvas {
    width: 1100px;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
  }
  .title-header {
    text-align: center;
    margin-bottom: 25px;
  }
  .title-header h2 {
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }
  .title-header p {
    font-size: 13px;
    color: #64748b;
    margin-top: 4px;
  }

  /* Grid Layout */
  .grid-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
    align-items: center;
  }

  /* Top Client Row */
  .client-row {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px;
    width: 100%;
  }
  .client-box {
    background: #f8fafc;
    border: 2px solid #94a3b8;
    border-radius: 12px;
    padding: 12px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.04);
  }
  .client-icon {
    font-size: 26px;
  }
  .client-text h4 {
    font-size: 14px;
    color: #0f172a;
    font-weight: 700;
  }
  .client-text p {
    font-size: 11.5px;
    color: #64748b;
  }

  /* Main Framework Container */
  .framework-box {
    width: 100%;
    background: #fffbeb;
    border: 2px dashed #f59e0b;
    border-radius: 16px;
    padding: 22px;
    position: relative;
  }
  .framework-badge {
    position: absolute;
    top: -13px;
    left: 28px;
    background: #f59e0b;
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 800;
    padding: 3px 14px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  /* Inner Columns in Framework */
  .inner-flow {
    display: grid;
    grid-template-columns: 240px 1fr 240px;
    gap: 20px;
    margin-top: 10px;
  }

  .col-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .col-card.router { border: 2px solid #f59e0b; }
  .col-card.ctrl { border: 2px solid #0284c7; }
  .col-card.view { border: 2px solid #ec4899; }
  .col-card.model { border: 2px solid #10b981; }

  .col-header {
    font-size: 13px;
    font-weight: 800;
    padding-bottom: 6px;
    border-bottom: 2px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .col-card.router .col-header { color: #b45309; }
  .col-card.ctrl .col-header { color: #0284c7; }
  .col-card.view .col-header { color: #db2777; }
  .col-card.model .col-header { color: #059669; }

  .item-node {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 10px 12px;
  }
  .item-node h5 {
    font-size: 12px;
    font-weight: 700;
    color: #1e293b;
  }
  .item-node p {
    font-size: 10.5px;
    color: #64748b;
    margin-top: 2px;
    line-height: 1.3;
  }

  /* Middle Controller & Model Column */
  .mid-stack {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  /* Database Box */
  .db-box {
    background: #f5f3ff;
    border: 2px solid #8b5cf6;
    border-radius: 14px;
    padding: 16px 24px;
    width: 60%;
    margin: 15px auto 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-around;
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.1);
  }
  .db-title {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .db-title h4 {
    font-size: 14px;
    font-weight: 800;
    color: #6d28d9;
  }
  .db-tables {
    display: flex;
    gap: 12px;
  }
  .table-tag {
    background: #ffffff;
    border: 1px solid #c4b5fd;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    color: #5b21b6;
    font-family: 'Consolas', monospace;
  }

  /* Connecting indicators */
  .connector-row {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    font-size: 11px;
    color: #64748b;
    font-weight: 600;
  }
  .arrow {
    display: inline-block;
    color: #0284c7;
    font-weight: 900;
  }
  .legend-box {
    margin-top: 20px;
    display: flex;
    justify-content: center;
    gap: 24px;
    font-size: 11px;
    color: #475569;
    border-top: 1px solid #e2e8f0;
    padding-top: 14px;
  }
  .legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
  }
</style>
</head>
<body>

<div class="canvas" id="canvas">
  <div class="title-header">
    <h2>Arsitektur Model-View-Controller (MVC) Laravel 11</h2>
    <p>Sistem Inventarisasi & Otomasi Pelaporan Preventive Maintenance CCTV PT Bukit Asam Tbk</p>
  </div>

  <div class="grid-container">
    <!-- Client Layer -->
    <div class="client-row">
      <div class="client-box">
        <div class="client-icon">👤</div>
        <div class="client-text">
          <h4>Pengguna (User)</h4>
          <p>Teknisi IT Operations & Supervisor</p>
        </div>
      </div>
      <div style="font-size: 20px; color: #94a3b8;">⇄</div>
      <div class="client-box">
        <div class="client-icon">🌐</div>
        <div class="client-text">
          <h4>Web Browser Client</h4>
          <p>Google Chrome / Microsoft Edge</p>
        </div>
      </div>
    </div>

    <!-- Arrow down -->
    <div class="connector-row">
      <span>HTTP Request (GET / POST / DELETE)</span>
      <span class="arrow">▼</span>
      <span>|</span>
      <span class="arrow">▲</span>
      <span>HTTP Response (HTML / JSON / PDF)</span>
    </div>

    <!-- Laravel Framework Container -->
    <div class="framework-box">
      <div class="framework-badge">Kerangka Kerja Aplikasi Web: Laravel 11 Engine</div>

      <div class="inner-flow">
        <!-- 1. Router Column -->
        <div class="col-card router">
          <div class="col-header">
            <span>🔀</span>
            <span>Routing & Middleware</span>
          </div>
          <div class="item-node">
            <h5>routes/web.php</h5>
            <p>Penjaluran URL rute: Dashboard, Inventaris (/cctv), Laporan (/reports), Log Aktivitas</p>
          </div>
          <div class="item-node">
            <h5>CSRF Protection</h5>
            <p>Verifikasi token keamanan pada request POST / DELETE</p>
          </div>
          <div class="item-node">
            <h5>REST API Endpoints</h5>
            <p>/api/cctv/upload-snapshot untuk sinkronisasi bot HikCentral</p>
          </div>
        </div>

        <!-- 2. Middle Column: Controller, Services, Model -->
        <div class="mid-stack">
          <!-- Controller & Service Card -->
          <div class="col-card ctrl">
            <div class="col-header">
              <span>⚙️</span>
              <span>Controller & Services Layer (Business Logic)</span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
              <div class="item-node">
                <h5>CctvController.php</h5>
                <p>Agregasi statistik dasbor, pagination tabbed-view, CRUD modal, & Quick Update AJAX</p>
              </div>
              <div class="item-node">
                <h5>ActivityLogController.php</h5>
                <p>Pengelolaan log pemeliharaan preventif harian per periode teknisi</p>
              </div>
            </div>
            <div class="item-node" style="background: #f0fdf4; border-color: #bbf7d0;">
              <h5 style="color: #166534;">App\\Services (SimpleExcelWriter & SimpleExcelReader)</h5>
              <p style="color: #15803d;">Modul mandiri OpenXML: ekspor .xlsx resmi & impor data dengan intelligent column mapping</p>
            </div>
          </div>

          <!-- Model Layer Card -->
          <div class="col-card model">
            <div class="col-header">
              <span>📦</span>
              <span>Model Layer (Eloquent ORM & Scopes)</span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
              <div class="item-node">
                <h5>CctvDevice.php</h5>
                <p>Scope scopeOrdered() (LOWER case-insensitive) & kueri mutlak 24 kamera thermal</p>
              </div>
              <div class="item-node">
                <h5>ActivityLog.php</h5>
                <p>Pengarsipan log kronologis aktivitas pemeliharaan per periode kerja</p>
              </div>
            </div>
          </div>
        </div>

        <!-- 3. View Column -->
        <div class="col-card view">
          <div class="col-header">
            <span>🖥️</span>
            <span>Presentation Layer (Views)</span>
          </div>
          <div class="item-node">
            <h5>layouts/app.blade.php</h5>
            <p>Layout shell utama: Sidebar navigasi & Topbar status</p>
          </div>
          <div class="item-node">
            <h5>dashboard.blade.php</h5>
            <p>Kartu metrik online/offline & panel kamera offline</p>
          </div>
          <div class="item-node">
            <h5>cctv/index.blade.php</h5>
            <p>Tab Semua, Biasa, Thermal, & Quick Update AJAX</p>
          </div>
          <div class="item-node">
            <h5>reports/print.blade.php</h5>
            <p>Halaman cetak Laporan PM resmi standar lembar A4</p>
          </div>
        </div>
      </div>

      <!-- Database Layer -->
      <div class="db-box">
        <div class="db-title">
          <span style="font-size: 26px;">🗄️</span>
          <div>
            <h4>Database Server MySQL / MariaDB</h4>
            <p style="font-size: 11px; color: #6b7280;">Penyimpanan data relasional terpusat dengan integritas ACID</p>
          </div>
        </div>
        <div class="db-tables">
          <div class="table-tag">tabel: cctv_devices</div>
          <div class="table-tag">tabel: activity_logs</div>
        </div>
      </div>
    </div>

    <!-- Legend -->
    <div class="legend-box">
      <div class="legend-item"><div class="dot" style="background:#f59e0b;"></div><span>Routing & HTTP Request</span></div>
      <div class="legend-item"><div class="dot" style="background:#0284c7;"></div><span>Controller & Logic</span></div>
      <div class="legend-item"><div class="dot" style="background:#10b981;"></div><span>Model & Database</span></div>
      <div class="legend-item"><div class="dot" style="background:#ec4899;"></div><span>View & Client Presentation</span></div>
    </div>
  </div>
</div>

</body>
</html>
"""

temp_html = os.path.abspath("doc_images/mvc_canvas.html")
with open(temp_html, "w", encoding="utf-8") as f:
    f.write(html_code)

options = Options()
options.add_argument('--headless=new')
options.add_argument('--window-size=1600,1200')
driver = webdriver.Chrome(options=options)

try:
    driver.get(f"file:///{temp_html.replace(os.sep, '/')}")
    time.sleep(1)
    canvas = driver.find_element(By.ID, "canvas")
    output_png = os.path.abspath("doc_images/gambar_3_6_mvc_architecture.png")
    canvas.screenshot(output_png)
    print("Successfully generated full unclipped MVC architecture diagram at:", output_png)
finally:
    driver.quit()

