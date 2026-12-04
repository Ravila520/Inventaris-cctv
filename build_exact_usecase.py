import os
import time
from selenium import webdriver
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.common.by import By

svg_html = """<!DOCTYPE html>
<html>
<head>
<meta charset='utf-8'>
<style>
  body {
    margin: 0;
    padding: 30px;
    background: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
  }
  #usecase-container {
    background: #ffffff;
    padding: 10px;
    display: inline-block;
  }
  .actor-box {
    fill: #ffffff;
    stroke: #000000;
    stroke-width: 1.5;
  }
  .actor-text {
    font-size: 13px;
    font-weight: bold;
    fill: #000000;
    text-anchor: middle;
    dominant-baseline: central;
    letter-spacing: 0.5px;
  }
  .system-box {
    fill: #ffffff;
    stroke: #000000;
    stroke-width: 1.5;
  }
  .system-title {
    font-size: 13.5px;
    font-weight: normal;
    fill: #000000;
    text-anchor: middle;
  }
  .usecase-oval {
    fill: #ffffff;
    stroke: #000000;
    stroke-width: 1.5;
  }
  .usecase-text {
    font-size: 12px;
    font-weight: normal;
    fill: #000000;
    text-anchor: middle;
    dominant-baseline: central;
    line-height: 1.35;
  }
  .connector {
    fill: none;
    stroke: #000000;
    stroke-width: 1.5;
    stroke-linejoin: round;
  }
</style>
</head>
<body>

<div id='usecase-container'>
<svg id='usecase-svg' width='460' height='780' viewBox='0 0 460 780'>
  <defs>
    <marker id='arrow' viewBox='0 0 10 10' refX='6' refY='5' markerWidth='6' markerHeight='6' orient='auto-start-reverse'>
      <path d='M 0 1 L 10 5 L 0 9 z' fill='#000000'/>
    </marker>
  </defs>

  <!-- Outer canvas border like in user screenshot -->
  <rect x='2' y='2' width='456' height='776' fill='none' stroke='#000000' stroke-width='1.5'/>

  <!-- System Boundary -->
  <rect class='system-box' x='200' y='25' width='235' height='730'/>
  <text class='system-title' x='317' y='52'>Sistem Inventaris CCTV</text>

  <!-- Connector Lines -->
  <!-- Actor center right is at x=135, y=390 -->
  <path class='connector' d='M 135 390 L 152 390 L 152 105 L 235 105' marker-end='url(#arrow)'/>
  <path class='connector' d='M 135 390 L 158 390 L 158 195 L 235 195' marker-end='url(#arrow)'/>
  <path class='connector' d='M 135 390 L 164 390 L 164 285 L 235 285' marker-end='url(#arrow)'/>
  <path class='connector' d='M 135 390 L 170 390 L 170 375 L 235 375' marker-end='url(#arrow)'/>
  <path class='connector' d='M 135 390 L 170 390 L 170 465 L 235 465' marker-end='url(#arrow)'/>
  <path class='connector' d='M 135 390 L 164 390 L 164 555 L 235 555' marker-end='url(#arrow)'/>
  <path class='connector' d='M 135 390 L 152 390 L 152 645 L 235 645' marker-end='url(#arrow)'/>

  <!-- Actor Box -->
  <rect class='actor-box' x='25' y='368' width='110' height='44'/>
  <text class='actor-text' x='80' y='390'>USER</text>

  <!-- 7 Use Cases (Minus Ekspor Data ke Excel) -->

  <!-- 1. Melihat Dasbor Ketersediaan -->
  <g transform='translate(317, 105)'>
    <ellipse class='usecase-oval' cx='0' cy='0' rx='76' ry='28'/>
    <text class='usecase-text' x='0' y='-7'>Melihat Dasbor</text>
    <text class='usecase-text' x='0' y='11'>Ketersediaan</text>
  </g>

  <!-- 2. Kelola Data Kamera -->
  <g transform='translate(317, 195)'>
    <ellipse class='usecase-oval' cx='0' cy='0' rx='76' ry='28'/>
    <text class='usecase-text' x='0' y='-7'>Kelola Data</text>
    <text class='usecase-text' x='0' y='11'>Kamera</text>
  </g>

  <!-- 3. AutoCapture -->
  <g transform='translate(317, 285)'>
    <ellipse class='usecase-oval' cx='0' cy='0' rx='76' ry='24'/>
    <text class='usecase-text' x='0' y='0'>AutoCapture</text>
  </g>

  <!-- 4. Pencarian & Filter Tab Kamera -->
  <g transform='translate(317, 375)'>
    <ellipse class='usecase-oval' cx='0' cy='0' rx='76' ry='28'/>
    <text class='usecase-text' x='0' y='-7'>Pencarian &amp;</text>
    <text class='usecase-text' x='0' y='11'>Filter Tab Kamera</text>
  </g>

  <!-- 5. Impor Data Kamera -->
  <g transform='translate(317, 465)'>
    <ellipse class='usecase-oval' cx='0' cy='0' rx='76' ry='28'/>
    <text class='usecase-text' x='0' y='-7'>Impor Data</text>
    <text class='usecase-text' x='0' y='11'>Kamera</text>
  </g>

  <!-- 6. Kelola Log Aktivitas -->
  <g transform='translate(317, 555)'>
    <ellipse class='usecase-oval' cx='0' cy='0' rx='76' ry='28'/>
    <text class='usecase-text' x='0' y='-7'>Kelola Log</text>
    <text class='usecase-text' x='0' y='11'>Aktivitas</text>
  </g>

  <!-- 7. Cetak Laporan PM -->
  <g transform='translate(317, 645)'>
    <ellipse class='usecase-oval' cx='0' cy='0' rx='76' ry='28'/>
    <text class='usecase-text' x='0' y='-7'>Cetak Laporan</text>
    <text class='usecase-text' x='0' y='11'>PM</text>
  </g>

</svg>
</div>

</body>
</html>
"""

temp_file = os.path.abspath("temp_user_usecase.html")
with open(temp_file, "w", encoding="utf-8") as f:
    f.write(svg_html)

options = Options()
options.add_argument("--headless=new")
options.add_argument("--window-size=1200,1400")
driver = webdriver.Chrome(options=options)

try:
    driver.get("file:///" + temp_file.replace("\\", "/"))
    time.sleep(1)
    container = driver.find_element(By.ID, "usecase-container")
    
    out1 = os.path.abspath("usecase_diagram_ptba.png")
    out2 = r"D:\laporan\usecase_diagram_ptba.png"
    
    container.screenshot(out1)
    print("Saved:", out1)
    
    if os.path.exists(r"D:\laporan"):
        container.screenshot(out2)
        print("Saved:", out2)
finally:
    driver.quit()
