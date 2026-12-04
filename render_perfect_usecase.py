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

  .main-layout {
    display: grid;
    grid-template-columns: 180px 1fr 180px;
    gap: 20px;
    align-items: center;
  }

  /* Actor Boxes */
  .actor-card {
    background: #eff6ff;
    border: 2px solid #0284c7;
    border-radius: 14px;
    padding: 20px 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.08);
  }
  .actor-icon {
    font-size: 42px;
    margin-bottom: 8px;
  }
  .actor-title {
    font-size: 13.5px;
    font-weight: 800;
    color: #0369a1;
    line-height: 1.3;
  }
  .actor-role {
    font-size: 11px;
    color: #64748b;
    margin-top: 4px;
  }

  /* System Boundary */
  .system-box {
    background: #fafafa;
    border: 2px solid #475569;
    border-radius: 16px;
    padding: 20px 22px;
    position: relative;
  }
  .system-badge {
    position: absolute;
    top: -12px;
    left: 24px;
    background: #0f172a;
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    padding: 2px 14px;
    border-radius: 20px;
    letter-spacing: 0.4px;
  }

  .usecases-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 8px;
  }

  .usecase-pill {
    background: #ffffff;
    border: 1.5px solid #0284c7;
    border-radius: 25px;
    padding: 9px 14px;
    display: flex;
    align-items: center;
    gap: 9px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.03);
  }
  .uc-num {
    background: #e0f2fe;
    color: #0369a1;
    font-size: 10.5px;
    font-weight: 800;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .uc-text {
    font-size: 11.5px;
    font-weight: 600;
    color: #1e293b;
    line-height: 1.25;
  }

  .actor-legend {
    margin-top: 18px;
    display: flex;
    justify-content: center;
    gap: 30px;
    font-size: 11px;
    color: #64748b;
    border-top: 1px solid #e2e8f0;
    padding-top: 12px;
  }
  .legend-tag {
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .tag-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
  }
</style>
</head>
<body>

<div class="canvas" id="canvas">
  <div class="title-header">
    <h2>Use Case Diagram Sistem Monitoring & Inventaris CCTV PTBA</h2>
    <p>Pemetaan Hak Akses Aktor terhadap Fungsionalitas Aplikasi Web</p>
  </div>

  <div class="main-layout">
    <!-- Actor 1: Teknisi -->
    <div class="actor-card">
      <div class="actor-icon">👷‍♂️</div>
      <div class="actor-title">Teknisi IT Operations</div>
      <div class="actor-role">Pengelola Data & Pelaksana PM Lapangan</div>
      <div style="margin-top: 14px; font-size: 10px; color: #0284c7; font-weight: 700; background: #e0f2fe; padding: 4px 8px; border-radius: 6px;">
        Akses Penuh: UC 1 - UC 9
      </div>
    </div>

    <!-- System Boundary -->
    <div class="system-box">
      <div class="system-badge">Batasan Sistem: Web Monitoring & Inventarisasi CCTV PTBA</div>
      
      <div class="usecases-grid">
        <!-- Column 1 -->
        <div style="display: flex; flex-direction: column; gap: 10px;">
          <div class="usecase-pill">
            <span class="uc-num">1</span>
            <span class="uc-text">Melihat Dasbor Ringkasan Aset & Online Rate</span>
          </div>
          <div class="usecase-pill">
            <span class="uc-num">2</span>
            <span class="uc-text">Kelola Data Kamera (Tambah, Edit, Hapus)</span>
          </div>
          <div class="usecase-pill">
            <span class="uc-num">3</span>
            <span class="uc-text">Pembaruan Cepat Status via AJAX (Quick Update)</span>
          </div>
          <div class="usecase-pill">
            <span class="uc-num">4</span>
            <span class="uc-text">Penyaringan Tab (Semua, Biasa, Thermal/PTZ)</span>
          </div>
          <div class="usecase-pill">
            <span class="uc-num">5</span>
            <span class="uc-text">Pencarian Multi-Parameter & Status Kamera</span>
          </div>
        </div>

        <!-- Column 2 -->
        <div style="display: flex; flex-direction: column; gap: 10px;">
          <div class="usecase-pill">
            <span class="uc-num">6</span>
            <span class="uc-text">Impor Data Cerdas (Intelligent Column Mapping)</span>
          </div>
          <div class="usecase-pill">
            <span class="uc-num">7</span>
            <span class="uc-text">Kelola Catatan Log Aktivitas Pemeliharaan</span>
          </div>
          <div class="usecase-pill">
            <span class="uc-num">8</span>
            <span class="uc-text">Otomasi Penjanaan & Cetak Laporan PM (A4 PDF)</span>
          </div>
          <div class="usecase-pill">
            <span class="uc-num">9</span>
            <span class="uc-text">Sinkronisasi Snapshot Kamera via API / Bot VMS</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Actor 2: Supervisor -->
    <div class="actor-card" style="border-color: #8b5cf6; background: #f5f3ff;">
      <div class="actor-icon">👨‍💼</div>
      <div class="actor-title" style="color: #6d28d9;">Supervisor IT Operations</div>
      <div class="actor-role">Monitoring Eksekutif & Validasi Laporan</div>
      <div style="margin-top: 14px; font-size: 10px; color: #6d28d9; font-weight: 700; background: #ede9fe; padding: 4px 8px; border-radius: 6px;">
        Akses: UC 1, UC 4, UC 5, UC 8
      </div>
    </div>
  </div>

  <div class="actor-legend">
    <div class="legend-tag">
      <span class="tag-dot" style="background: #0284c7;"></span>
      <span><strong>Teknisi IT:</strong> Mengakses seluruh 9 Use Case (operasional, inventaris, log kegiatan, impor data, dan cetak)</span>
    </div>
    <div class="legend-tag">
      <span class="tag-dot" style="background: #8b5cf6;"></span>
      <span><strong>Supervisor:</strong> Mengakses monitoring dasbor, filter tab, pencarian kamera, dan validasi Laporan PM A4</span>
    </div>
  </div>
</div>

</body>
</html>
"""

temp_html = os.path.abspath("doc_images/usecase_canvas.html")
os.makedirs(os.path.dirname(temp_html), exist_ok=True)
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
    
    # Save to doc_images
    output_png = os.path.abspath("doc_images/gambar_3_1_usecase.png")
    canvas.screenshot(output_png)
    print("Generated:", output_png)
    
    # Save to D:/laporan/
    for dest in ["D:/laporan/gambar_full_usecase.png", "D:/laporan/gambar_bab3/gambar_3_4_usecase.png"]:
        dest_dir = os.path.dirname(dest)
        if os.path.exists(dest_dir):
            canvas.screenshot(dest)
            print("Generated:", dest)
finally:
    driver.quit()
