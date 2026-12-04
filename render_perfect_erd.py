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
    width: 950px;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    border-radius: 16px;
    padding: 26px 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
  }
  .title-header {
    text-align: center;
    margin-bottom: 24px;
  }
  .title-header h2 {
    font-size: 19px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: 0.5px;
  }
  .title-header p {
    font-size: 12.5px;
    color: #64748b;
    margin-top: 3px;
  }

  .erd-layout {
    display: grid;
    grid-template-columns: 1fr 60px 1fr;
    gap: 15px;
    align-items: center;
  }

  .entity-card {
    background: #ffffff;
    border: 2px solid #0284c7;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(2, 132, 199, 0.08);
  }
  .entity-header {
    background: #0284c7;
    color: #ffffff;
    padding: 10px 16px;
    font-size: 14px;
    font-weight: 800;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .entity-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
  }
  .entity-table th {
    background: #f1f5f9;
    color: #475569;
    font-weight: 700;
    padding: 7px 10px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
  }
  .entity-table td {
    padding: 6px 10px;
    border-bottom: 1px solid #f1f5f9;
    color: #1e293b;
  }
  .entity-table tr:last-child td {
    border-bottom: none;
  }
  .pk {
    font-weight: 800;
    color: #b45309;
    background: #fef3c7;
    padding: 1px 5px;
    border-radius: 4px;
    font-size: 9.5px;
  }
  .col-type {
    color: #64748b;
    font-family: 'Consolas', monospace;
    font-size: 10.5px;
  }

  /* Relationship connector */
  .rel-connector {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }
  .rel-line {
    width: 100%;
    height: 3px;
    background: #94a3b8;
    position: relative;
  }
  .rel-text {
    font-size: 10px;
    font-weight: 700;
    color: #475569;
    background: #f1f5f9;
    padding: 4px 6px;
    border-radius: 6px;
    text-align: center;
    border: 1px solid #cbd5e1;
    white-space: nowrap;
  }
  .crow {
    font-size: 14px;
    color: #64748b;
    font-weight: 900;
  }
</style>
</head>
<body>

<div class="canvas" id="canvas">
  <div class="title-header">
    <h2>Entity Relationship Diagram (ERD) Basis Data</h2>
    <p>Skema Relasi Tabel Sistem Inventarisasi & Pemeliharaan CCTV PT Bukit Asam Tbk</p>
  </div>

  <div class="erd-layout">
    <!-- Entity 1: cctv_devices -->
    <div class="entity-card">
      <div class="entity-header">
        <span>📹 cctv_devices</span>
        <span style="font-size: 11px; font-weight: 400; opacity: 0.9;">Tabel Master Perangkat</span>
      </div>
      <table class="entity-table">
        <thead>
          <tr>
            <th>Atribut / Kolom</th>
            <th>Tipe Data</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>id</strong> <span class="pk">PK</span></td>
            <td class="col-type">BIGINT (20)</td>
            <td>Auto Increment</td>
          </tr>
          <tr>
            <td>camera_name</td>
            <td class="col-type">VARCHAR (100)</td>
            <td>Nama unit kamera CCTV</td>
          </tr>
          <tr>
            <td>ip_address</td>
            <td class="col-type">VARCHAR (100)</td>
            <td>Alamat IP IPv4 Layer 3</td>
          </tr>
          <tr>
            <td>area_zone</td>
            <td class="col-type">VARCHAR (100)</td>
            <td>Zona tambang / gedung</td>
          </tr>
          <tr>
            <td>device_model</td>
            <td class="col-type">VARCHAR (100)</td>
            <td>Model perangkat Hikvision</td>
          </tr>
          <tr>
            <td>camera_type</td>
            <td class="col-type">ENUM ('Biasa','Thermal')</td>
            <td>Kategori fungsional</td>
          </tr>
          <tr>
            <td>status</td>
            <td class="col-type">ENUM ('Online','Offline')</td>
            <td>Status fisik terverifikasi</td>
          </tr>
          <tr>
            <td>last_checked</td>
            <td class="col-type">VARCHAR (50)</td>
            <td>Availability rate (%) / waktu</td>
          </tr>
          <tr>
            <td>image_path</td>
            <td class="col-type">VARCHAR (255)</td>
            <td>Jalur file foto snapshot</td>
          </tr>
          <tr>
            <td>created_at, updated_at</td>
            <td class="col-type">TIMESTAMP</td>
            <td>Waktu sistem</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Relationship Symbol -->
    <div class="rel-connector">
      <span class="crow">1</span>
      <div class="rel-line"></div>
      <div class="rel-text">terdokumentasi<br>dalam PM</div>
      <div class="rel-line"></div>
      <span class="crow">N</span>
    </div>

    <!-- Entity 2: activity_logs -->
    <div class="entity-card" style="border-color: #059669;">
      <div class="entity-header" style="background: #059669;">
        <span>📋 activity_logs</span>
        <span style="font-size: 11px; font-weight: 400; opacity: 0.9;">Tabel Log Pemeliharaan</span>
      </div>
      <table class="entity-table">
        <thead>
          <tr>
            <th>Atribut / Kolom</th>
            <th>Tipe Data</th>
            <th>Keterangan</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>id</strong> <span class="pk" style="background:#dcfce7; color:#15803d;">PK</span></td>
            <td class="col-type">BIGINT (20)</td>
            <td>Auto Increment</td>
          </tr>
          <tr>
            <td>technician_name</td>
            <td class="col-type">VARCHAR (255)</td>
            <td>Nama teknisi pelaksana PM</td>
          </tr>
          <tr>
            <td>activity_date</td>
            <td class="col-type">DATE</td>
            <td>Tanggal inspeksi / perbaikan</td>
          </tr>
          <tr>
            <td>activity_description</td>
            <td class="col-type">TEXT</td>
            <td>Uraian teknis pemeliharaan</td>
          </tr>
          <tr>
            <td>remarks</td>
            <td class="col-type">TEXT</td>
            <td>Hasil evaluasi / catatan akhir</td>
          </tr>
          <tr>
            <td>period</td>
            <td class="col-type">VARCHAR (100)</td>
            <td>Periode laporan e.g. Nov 2026</td>
          </tr>
          <tr>
            <td>created_at</td>
            <td class="col-type">TIMESTAMP</td>
            <td>Waktu input pencatatan</td>
          </tr>
          <tr>
            <td>updated_at</td>
            <td class="col-type">TIMESTAMP</td>
            <td>Waktu update terakhir</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
"""

temp_html = os.path.abspath("doc_images/erd_canvas.html")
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
    output_png = os.path.abspath("doc_images/gambar_3_5_erd.png")
    canvas.screenshot(output_png)
    print("Successfully generated high-res ERD diagram at:", output_png)
finally:
    driver.quit()

