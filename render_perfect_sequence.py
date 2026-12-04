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
    width: 1050px;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    border-radius: 16px;
    padding: 26px 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
  }
  .title-header {
    text-align: center;
    margin-bottom: 22px;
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

  /* Lifelines Container */
  .lifelines {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 12px;
    text-align: center;
    position: relative;
    margin-bottom: 20px;
  }
  .participant {
    background: #eff6ff;
    border: 2px solid #0284c7;
    border-radius: 10px;
    padding: 8px 10px;
    font-size: 11.5px;
    font-weight: 700;
    color: #0369a1;
  }
  .participant.actor {
    background: #f8fafc;
    border-color: #475569;
    color: #1e293b;
  }
  .participant.model {
    background: #f0fdf4;
    border-color: #16a34a;
    color: #15803d;
  }
  .participant.db {
    background: #f5f3ff;
    border-color: #7c3aed;
    color: #6d28d9;
  }

  /* Sequence Steps Table */
  .seq-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11.5px;
    margin-top: 5px;
  }
  .seq-table th {
    background: #f1f5f9;
    padding: 8px 12px;
    text-align: left;
    color: #475569;
    font-weight: 700;
    border-bottom: 2px solid #cbd5e1;
  }
  .seq-table td {
    padding: 8px 12px;
    border-bottom: 1px solid #f1f5f9;
    color: #1e293b;
  }
  .seq-table tr:hover {
    background: #fafafa;
  }
  .step-num {
    background: #0284c7;
    color: #ffffff;
    font-weight: 800;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
  }
  .from-to {
    font-weight: 700;
    color: #0369a1;
  }
  .payload {
    font-family: 'Consolas', monospace;
    font-size: 10.5px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 2px 6px;
    border-radius: 4px;
    color: #0f172a;
  }
  .status-box {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    padding: 6px 12px;
    border-radius: 6px;
    margin-top: 15px;
    font-size: 11px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
  }
</style>
</head>
<body>

<div class="canvas" id="canvas">
  <div class="title-header">
    <h2>Sequence Diagram: Pembaruan Cepat (Quick Update) Status Kamera</h2>
    <p>Alur Komunikasi Pesan Asynchronous AJAX Antara Client, Controller, Model, dan Database</p>
  </div>

  <div class="lifelines">
    <div class="participant actor">👤 Teknisi IT Operations</div>
    <div class="participant">🖥️ View: cctv/index.blade</div>
    <div class="participant">⚙️ Controller: CctvController</div>
    <div class="participant model">📦 Model: CctvDevice</div>
    <div class="participant db">🗄️ Database: MySQL</div>
  </div>

  <table class="seq-table">
    <thead>
      <tr>
        <th style="width: 50px;">No</th>
        <th style="width: 240px;">Aliran Pesan (From → To)</th>
        <th>Deskripsi Pesan / Aksi</th>
        <th>Parameter / Payload</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><span class="step-num">1</span></td>
        <td><span class="from-to">Teknisi → View</span></td>
        <td>Mengubah opsi dropdown status operasional (Online / Offline) pada baris tabel</td>
        <td><span class="payload">event: change</span></td>
      </tr>
      <tr>
        <td><span class="step-num">2</span></td>
        <td><span class="from-to">View (JS) → CctvController</span></td>
        <td>Kirim request HTTP POST asinkron via Fetch API beserta token keamanan CSRF</td>
        <td><span class="payload">POST /cctv/quick-update {id, field, value}</span></td>
      </tr>
      <tr>
        <td><span class="step-num">3</span></td>
        <td><span class="from-to">CctvController</span></td>
        <td>Validasi integritas data: cek ID terdaftar, field valid, dan sanitasi input</td>
        <td><span class="payload">$request->validate([...])</span></td>
      </tr>
      <tr>
        <td><span class="step-num">4</span></td>
        <td><span class="from-to">CctvController → CctvDevice</span></td>
        <td>Memanggil ORM Eloquent untuk mengambil data kamera berdasarkan ID</td>
        <td><span class="payload">CctvDevice::findOrFail($id)</span></td>
      </tr>
      <tr>
        <td><span class="step-num">5</span></td>
        <td><span class="from-to">CctvDevice → MySQL</span></td>
        <td>Eksekusi kueri SELECT data perangkat kamera pada database</td>
        <td><span class="payload">SELECT * FROM cctv_devices WHERE id = ?</span></td>
      </tr>
      <tr>
        <td><span class="step-num">6</span></td>
        <td><span class="from-to">CctvController → CctvDevice</span></td>
        <td>Menetapkan nilai status baru, kalkulasi rate ketersediaan, dan simpan record</td>
        <td><span class="payload">$camera->save()</span></td>
      </tr>
      <tr>
        <td><span class="step-num">7</span></td>
        <td><span class="from-to">CctvDevice → MySQL</span></td>
        <td>Eksekusi kueri UPDATE untuk menyimpan status baru & updated_at</td>
        <td><span class="payload">UPDATE cctv_devices SET status=?, updated_at=?</span></td>
      </tr>
      <tr>
        <td><span class="step-num">8</span></td>
        <td><span class="from-to">CctvController → View (JS)</span></td>
        <td>Mengembalikan respons JSON status 200 keberhasilan pembaruan data</td>
        <td><span class="payload">JSON: {success: true, message: "...", camera: {...}}</span></td>
      </tr>
      <tr>
        <td><span class="step-num">9</span></td>
        <td><span class="from-to">View (JS) → Teknisi</span></td>
        <td>DOM Update: Mengubah warna badge status (Hijau/Merah) & menampilkan toast notifikasi</td>
        <td><span class="payload">UI Toast Notification (Tanpa Page Reload)</span></td>
      </tr>
    </tbody>
  </table>

  <div class="status-box">
    <span>✅</span>
    <span><strong>Keuntungan Mekanisme:</strong> Seluruh proses verifikasi dan pembaruan data status di lapangan tersimpan permanen dalam basis data dengan waktu eksekusi &lt; 0.3 detik tanpa memuat ulang halaman tabel.</span>
  </div>
</div>

</body>
</html>
"""

temp_html = os.path.abspath("doc_images/sequence_canvas.html")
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
    output_png = os.path.abspath("doc_images/gambar_3_4_sequence_quickupdate.png")
    canvas.screenshot(output_png)
    print("Successfully generated high-res Sequence diagram at:", output_png)
finally:
    driver.quit()

