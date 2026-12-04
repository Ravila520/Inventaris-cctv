import os
import time
import shutil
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
    background-color: #f1f5f9;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Helvetica, Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
  }
  
  /* Slide 16:9 Canvas */
  .slide-canvas {
    width: 1280px;
    height: 720px;
    background: #f8fafc;
    border-radius: 20px;
    padding: 50px 60px;
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
  }

  /* Decorative subtle background circle */
  .slide-canvas::before {
    content: '';
    position: absolute;
    top: -120px;
    right: -120px;
    width: 380px;
    height: 380px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(14, 116, 144, 0.06) 0%, rgba(248, 250, 252, 0) 70%);
    pointer-events: none;
  }

  /* Header Section */
  .header-section {
    margin-bottom: 25px;
  }
  .tag-label {
    font-size: 13.5px;
    font-weight: 800;
    color: #1e3a5f;
    letter-spacing: 2px;
    text-transform: uppercase;
    display: block;
    margin-bottom: 8px;
  }
  .main-title {
    font-size: 42px;
    font-weight: 800;
    color: #0b2341;
    letter-spacing: -0.5px;
    line-height: 1.1;
  }
  .title-divider {
    width: 80px;
    height: 4.5px;
    background: #ea580c;
    border-radius: 4px;
    margin-top: 12px;
    margin-bottom: 14px;
  }
  .subtitle {
    font-size: 16px;
    color: #475569;
    font-weight: 500;
    line-height: 1.5;
  }

  /* 3-Layer Diagram Container */
  .layers-container {
    display: flex;
    align-items: stretch;
    justify-content: space-between;
    gap: 16px;
    flex: 1;
    max-height: 460px;
  }

  /* Layer Card Base */
  .layer-card {
    border-radius: 16px;
    padding: 24px 22px;
    display: flex;
    flex-direction: column;
    position: relative;
  }
  
  .layer-card.light {
    flex: 1;
    background: #ffffff;
    border: 2px solid #e2e8f0;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.03);
  }

  .layer-card.dark {
    flex: 1.18;
    background: #0d253f;
    border: 2px solid #0d253f;
    box-shadow: 0 12px 30px rgba(13, 37, 63, 0.25);
  }

  /* Card Headings */
  .layer-tag {
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 4px;
  }
  .light .layer-tag { color: #64748b; }
  .dark .layer-tag { color: #94a3b8; }

  .layer-title {
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 22px;
  }
  .light .layer-title { color: #0b2341; }
  .dark .layer-title { color: #ffffff; }

  /* Content Boxes */
  .card-content {
    display: flex;
    flex-direction: column;
    gap: 14px;
    flex: 1;
    justify-content: center;
  }

  /* Light Inner Item */
  .item-box-light {
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
    transition: all 0.2s ease;
  }
  .item-box-light .item-name {
    font-size: 16.5px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 3px;
  }
  .item-box-light .item-desc {
    font-size: 13px;
    color: #64748b;
    font-weight: 500;
  }

  /* Dark Inner Item */
  .dark-row-double {
    display: flex;
    gap: 12px;
  }
  .item-box-dark-half {
    flex: 1;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 14px;
    text-align: center;
  }
  .item-box-dark-half .item-name {
    font-size: 15.5px;
    font-weight: 700;
    color: #ffffff;
  }
  .item-box-dark-half .item-desc {
    font-size: 11.5px;
    color: #cbd5e1;
    margin-top: 2px;
  }

  .item-box-dark-full {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 15px 18px;
  }
  .item-box-dark-full .item-name {
    font-size: 16px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 2px;
  }
  .item-box-dark-full .item-desc {
    font-size: 12.5px;
    color: #94a3b8;
  }

  /* Connector Arrows */
  .connector {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
  }
  .connector svg {
    width: 28px;
    height: 28px;
    fill: #94a3b8;
  }

  /* Footer watermark / small badge */
  .slide-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    font-size: 11.5px;
    color: #94a3b8;
    border-top: 1px solid #e2e8f0;
    margin-top: 15px;
  }
  .footer-left { font-weight: 600; color: #64748b; }
  .footer-right { font-weight: 500; }
</style>
</head>
<body>

<div class="slide-canvas" id="slide-canvas">
  <!-- Header Section -->
  <div class="header-section">
    <span class="tag-label">ARSITEKTUR &amp; FITUR SISTEM</span>
    <h1 class="main-title">Deskripsi proyek</h1>
    <div class="title-divider"></div>
    <p class="subtitle">Aplikasi web terintegrasi untuk pendataan aset CCTV, sinkronisasi snapshot VMS, dan pelaporan berkala.</p>
  </div>

  <!-- 3-Layer Horizontal Flow -->
  <div class="layers-container">
    <!-- Layer 1: Data Source -->
    <div class="layer-card light">
      <div class="layer-tag">Layer 1</div>
      <div class="layer-title">Data Source</div>
      <div class="card-content">
        <div class="item-box-light">
          <div class="item-name">HikCentral VMS</div>
          <div class="item-desc">(snapshot stream)</div>
        </div>
        <div class="item-box-light">
          <div class="item-name">Field Technicians</div>
          <div class="item-desc">(inspection log)</div>
        </div>
      </div>
    </div>

    <!-- Arrow 1 -> 2 -->
    <div class="connector">
      <svg viewBox="0 0 24 24"><path d="M5 13h11.86l-5.43 5.43 1.42 1.42L21.14 12l-8.29-7.85-1.42 1.42L16.86 11H5v2z"/></svg>
    </div>

    <!-- Layer 2: Core Platform -->
    <div class="layer-card dark">
      <div class="layer-tag">Layer 2</div>
      <div class="layer-title">Core Platform</div>
      <div class="card-content">
        <div class="dark-row-double">
          <div class="item-box-dark-half">
            <div class="item-name">Laravel 11</div>
            <div class="item-desc">Web Framework</div>
          </div>
          <div class="item-box-dark-half">
            <div class="item-name">MySQL</div>
            <div class="item-desc">Database Server</div>
          </div>
        </div>
        <div class="item-box-dark-full">
          <div class="item-name">Inventory Engine</div>
          <div class="item-desc">126 Kamera Biasa &amp; 24 Thermal / PTZ</div>
        </div>
        <div class="item-box-dark-full">
          <div class="item-name">Maintenance Scheduler</div>
          <div class="item-desc">Log Pemeliharaan &amp; Quick Update Status</div>
        </div>
      </div>
    </div>

    <!-- Arrow 2 -> 3 -->
    <div class="connector">
      <svg viewBox="0 0 24 24"><path d="M5 13h11.86l-5.43 5.43 1.42 1.42L21.14 12l-8.29-7.85-1.42 1.42L16.86 11H5v2z"/></svg>
    </div>

    <!-- Layer 3: User Outputs -->
    <div class="layer-card light">
      <div class="layer-tag">Layer 3</div>
      <div class="layer-title">User Outputs</div>
      <div class="card-content">
        <div class="item-box-light">
          <div class="item-name">Monitoring Dashboard</div>
          <div class="item-desc">Rekapitulasi Ketersediaan Aset</div>
        </div>
        <div class="item-box-light">
          <div class="item-name">Excel Import-Export</div>
          <div class="item-desc">Sinkronisasi Data .xlsx Cerdas</div>
        </div>
        <div class="item-box-light">
          <div class="item-name">Ready-to-Print PDF Reports</div>
          <div class="item-desc">Format Resmi PM 5.1 &amp; PM 5.2 (A4)</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Slide Footer -->
  <div class="slide-footer">
    <span class="footer-left">Unit IT Operations &amp; Infrastructure — PT Bukit Asam Tbk</span>
    <span class="footer-right">Sistem Inventarisasi &amp; Pelaporan PM CCTV</span>
  </div>
</div>

</body>
</html>
"""

temp_html = os.path.abspath("doc_images/deskripsi_proyek_canvas.html")
with open(temp_html, "w", encoding="utf-8") as f:
    f.write(html_code)

options = Options()
options.add_argument('--headless=new')
options.add_argument('--window-size=1600,1000')
driver = webdriver.Chrome(options=options)

try:
    driver.get(f"file:///{temp_html.replace(os.sep, '/')}")
    time.sleep(1)
    canvas = driver.find_element(By.ID, "slide-canvas")
    output_png = os.path.abspath("doc_images/slide_deskripsi_proyek.png")
    canvas.screenshot(output_png)
    print("Successfully generated PNG at:", output_png)
    
    # Also save copy to public/images and artifact directory
    pub_png = os.path.abspath("public/images/slide_deskripsi_proyek.png")
    shutil.copyfile(output_png, pub_png)
    print("Copied to:", pub_png)
    
    artifact_dir = r"C:\Users\ravi\.gemini\antigravity\brain\0be2dfe9-d145-42ec-8cec-d6827bcacb9a"
    if os.path.exists(artifact_dir):
        art_png = os.path.join(artifact_dir, "slide_deskripsi_proyek.png")
        shutil.copyfile(output_png, art_png)
        print("Copied to artifact dir:", art_png)
finally:
    driver.quit()
