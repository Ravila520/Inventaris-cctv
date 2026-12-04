import os
import time
from selenium import webdriver
from selenium.webdriver.chrome.options import Options
from selenium.webdriver.common.by import By

os.makedirs("doc_images", exist_ok=True)

options = Options()
options.add_argument('--headless=new')
options.add_argument('--window-size=1400,900')
driver = webdriver.Chrome(options=options)

try:
    print("Capturing UI screenshots...")
    # 1. Dashboard
    driver.get("http://127.0.0.1:8000/")
    time.sleep(1)
    driver.save_screenshot("doc_images/gambar_3_7_dashboard.png")
    print("Captured Dashboard")

    # 2. Inventaris Tabbed
    driver.get("http://127.0.0.1:8000/cctv")
    time.sleep(1)
    driver.save_screenshot("doc_images/gambar_3_8_inventaris_tab.png")
    print("Captured Inventaris Tab")

    # 3. Modal Tambah Kamera
    driver.execute_script("if(typeof openModal === 'function'){ openModal(); } else { const m = document.querySelector('.modal') || document.getElementById('cameraModal') || document.getElementById('cctvModal'); if(m){ m.style.display='flex'; m.classList.add('show'); }}")
    time.sleep(0.5)
    driver.save_screenshot("doc_images/gambar_3_9_modal_tambah.png")
    print("Captured Modal Tambah")

    # 4. Log Aktivitas
    driver.get("http://127.0.0.1:8000/activities")
    time.sleep(1)
    driver.save_screenshot("doc_images/gambar_3_10_log_aktivitas.png")
    print("Captured Log Aktivitas")

    # 5. Cetak Laporan PM
    driver.get("http://127.0.0.1:8000/reports/print?period=November+2026")
    time.sleep(1.5)
    # Scroll slightly down to show report pages nicely or top view
    driver.save_screenshot("doc_images/gambar_3_11_laporan_pm_cetak.png")
    print("Captured Cetak Laporan PM")

    # 6. Render Mermaid UML Diagrams
    mermaid_diagrams = {
        "gambar_3_1_usecase.png": """
graph TD
    classDef actor fill:#e0f2fe,stroke:#0284c7,stroke-width:2px,font-weight:bold;
    classDef usecase fill:#f8fafc,stroke:#334155,stroke-width:1.5px,rx:20px,ry:20px;

    Teknisi["fa:fa-user Teknisi IT Operations"]:::actor
    Supervisor["fa:fa-user Supervisor IT"]:::actor

    subgraph "Sistem Inventarisasi & Monitoring CCTV PT Bukit Asam Tbk"
        UC1(["Dasbor Ringkasan Aset CCTV"]):::usecase
        UC2(["Kelola Inventaris CCTV (CRUD)"]):::usecase
        UC3(["Pembaruan Cepat Status (Quick Update)"]):::usecase
        UC4(["Filter Tab (Semua, Biasa, Thermal/PTZ)"]):::usecase
        UC5(["Pencarian Multi-Parameter & Status"]):::usecase
        UC6(["Ekspor Data Inventaris ke Excel (.xlsx)"]):::usecase
        UC7(["Impor Massal Data Cerdas (Smart Import)"]):::usecase
        UC8(["Kelola Log Aktivitas Pemeliharaan"]):::usecase
        UC9(["Otomasi Laporan PM Resmi (Cetak PDF A4)"]):::usecase
        UC10(["Sinkronisasi Snapshot Kamera (API/Bot)"]):::usecase
    end

    Teknisi --> UC1
    Teknisi --> UC2
    Teknisi --> UC3
    Teknisi --> UC4
    Teknisi --> UC5
    Teknisi --> UC6
    Teknisi --> UC7
    Teknisi --> UC8
    Teknisi --> UC9
    Teknisi --> UC10

    Supervisor --> UC1
    Supervisor --> UC4
    Supervisor --> UC6
    Supervisor --> UC9
        """,

        "gambar_3_2_activity_quickupdate.png": """
flowchart TD
    classDef nodeStyle fill:#f8fafc,stroke:#334155,stroke-width:1.5px;
    classDef decisionStyle fill:#fef3c7,stroke:#d97706,stroke-width:1.5px;
    classDef startEnd fill:#0f172a,stroke:#0f172a,color:#fff,font-weight:bold;

    Start([Mulai]):::startEnd --> A[Teknisi mengubah dropdown status kamera pada tabel]:::nodeStyle
    A --> B[JavaScript mendeteksi event change pada select element]:::nodeStyle
    B --> C[Fetch API mengirim POST request ke /cctv/quick-update beserta CSRF token]:::nodeStyle
    C --> D{Validasi Input Controller}:::decisionStyle
    D -- Gagal --> E[Kembalikan JSON error 422 & tampilkan toast gagal]:::nodeStyle
    D -- Berhasil --> F[Eksekusi UPDATE cctv_devices pada MySQL]:::nodeStyle
    F --> G[Simpan status terverifikasi & timestamp updated_at]:::nodeStyle
    G --> H[Kembalikan respons JSON success 200]:::nodeStyle
    H --> I[DOM Update: ganti warna badge status tanpa reload]:::nodeStyle
    I --> J[Tampilkan pop-up toast berhasil]:::nodeStyle
    J --> EndNode([Selesai]):::startEnd
    E --> EndNode
        """,

        "gambar_3_3_activity_report.png": """
flowchart TD
    classDef nodeStyle fill:#f8fafc,stroke:#334155,stroke-width:1.5px;
    classDef startEnd fill:#0f172a,stroke:#0f172a,color:#fff,font-weight:bold;

    Start([Mulai]):::startEnd --> A[Pengguna mengakses halaman Laporan PM]:::nodeStyle
    A --> B[Pilih parameter periode laporan e.g. November 2026]:::nodeStyle
    B --> C[Klik tombol Cetak PDF]:::nodeStyle
    C --> D[Kirim GET request ke /reports/print?period=November+2026]:::nodeStyle
    D --> E[CctvController kueri cctv_devices: 24 Thermal & 126 Biasa]:::nodeStyle
    E --> F[ActivityLogController kueri tabel activity_logs periode terpilih]:::nodeStyle
    F --> G[Suntikkan data ke Blade View reports/print.blade.php]:::nodeStyle
    G --> H[Mesin Blade render dokumen berbasis CSS Paged Media A4 Standard]:::nodeStyle
    H --> I[JavaScript mendeteksi auto=1 & memicu window.print]:::nodeStyle
    I --> J[Dialog cetak sistem operasi muncul Save as PDF / Print fisik]:::nodeStyle
    J --> EndNode([Selesai]):::startEnd
        """,

        "gambar_3_4_sequence_quickupdate.png": """
sequenceDiagram
    autonumber
    actor Teknisi as Teknisi IT
    participant View as cctv/index.blade.php
    participant JS as JavaScript Fetch API
    participant Controller as CctvController
    participant Model as CctvDevice Model
    participant DB as MySQL Database

    Teknisi->>View: Ubah status operasional (Online / Offline)
    View->>JS: Trigger event change
    JS->>Controller: POST /cctv/quick-update (id, field, value, _token)
    Controller->>Controller: Validasi field & value
    alt Validasi Berhasil
        Controller->>Model: findOrFail(id)
        Model->>DB: SELECT * FROM cctv_devices WHERE id = ?
        DB-->>Model: Return record data kamera
        Controller->>Model: Set status/rate & save()
        Model->>DB: UPDATE cctv_devices SET status=?, updated_at=?
        DB-->>Model: Update OK
        Controller-->>JS: JSON { success: true, message: "Berhasil diperbarui" }
        JS-->>View: Update CSS class badge (Hijau / Merah) & munculkan Toast
        View-->>Teknisi: Tampilan tabel terbarui seketika tanpa refresh
    else Validasi Gagal
        Controller-->>JS: JSON { success: false, errors: [...] }
        JS-->>View: Munculkan notifikasi kesalahan
    end
        """,

        "gambar_3_5_erd.png": """
erDiagram
    cctv_devices {
        BIGINT id PK "Auto Increment"
        VARCHAR camera_name "Nama Unit Kamera"
        VARCHAR ip_address "Alamat IP IPv4"
        VARCHAR area_zone "Lokasi / Zona Tambang"
        VARCHAR device_model "Model Perangkat Hikvision"
        ENUM camera_type "'Biasa', 'Thermal'"
        ENUM status "'Online', 'Offline'"
        VARCHAR last_checked "Availability Rate / Waktu"
        VARCHAR image_path "Direktori Foto Snapshot"
        TIMESTAMP created_at "Waktu Input Data"
        TIMESTAMP updated_at "Waktu Update Terakhir"
    }

    activity_logs {
        BIGINT id PK "Auto Increment"
        VARCHAR technician_name "Nama Teknisi Pelaksana"
        DATE activity_date "Tanggal Pelaksanaan PM"
        TEXT activity_description "Uraian Teknis Pemeliharaan"
        TEXT remarks "Hasil Evaluasi / Catatan"
        VARCHAR period "Periode Laporan e.g. November 2026"
        TIMESTAMP created_at "Waktu Pencatatan"
        TIMESTAMP updated_at "Waktu Update Terakhir"
    }

    cctv_devices ||--o{ activity_logs : "didokumentasikan dalam periode PM"
        """,

        "gambar_3_6_mvc_architecture.png": """
graph TD
    classDef client fill:#f1f5f9,stroke:#475569,stroke-width:2px;
    classDef router fill:#fef3c7,stroke:#d97706,stroke-width:2px;
    classDef ctrl fill:#e0f2fe,stroke:#0284c7,stroke-width:2px;
    classDef model fill:#dcfce7,stroke:#16a34a,stroke-width:2px;
    classDef view fill:#fce7f3,stroke:#db2777,stroke-width:2px;
    classDef db fill:#ede9fe,stroke:#7c3aed,stroke-width:2px;

    User["Pengguna (Teknisi / Supervisor)"]:::client
    Browser["Web Browser (Chrome / Edge)"]:::client

    subgraph "Kerangka Kerja Laravel 11 (MVC)"
        Routes["Routing (routes/web.php)"]:::router
        
        subgraph "Controller Layer"
            CctvCtrl["CctvController.php"]:::ctrl
            ActCtrl["ActivityLogController.php"]:::ctrl
            Services["Services: SimpleExcelWriter & Reader"]:::ctrl
        end

        subgraph "Model Layer (Eloquent ORM)"
            ModelCctv["CctvDevice.php (scopeOrdered)"]:::model
            ModelAct["ActivityLog.php"]:::model
        end

        subgraph "Presentation Layer (Blade Views)"
            Layout["layouts/app.blade.php"]:::view
            DashView["dashboard.blade.php"]:::view
            CctvView["cctv/index.blade.php"]:::view
            PrintView["reports/print.blade.php"]:::view
        end
    end

    Database[(Database MySQL / MariaDB)]:::db

    User --> Browser
    Browser -- "HTTP Request (GET/POST/DELETE)" --> Routes
    Routes --> CctvCtrl
    Routes --> ActCtrl

    CctvCtrl <--> ModelCctv
    CctvCtrl <--> Services
    ActCtrl <--> ModelAct

    ModelCctv <--> Database
    ModelAct <--> Database

    CctvCtrl --> DashView
    CctvCtrl --> CctvView
    CctvCtrl --> PrintView
    ActCtrl --> Layout

    DashView --> Browser
    CctvView -- "JSON Response (AJAX Quick Update)" --> Browser
    PrintView -- "A4 Print View / PDF Stream" --> Browser
        """
    }

    # Render each Mermaid diagram via HTML and capture screenshot
    for filename, code in mermaid_diagrams.items():
        html_content = f"""<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <script src="https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.min.js"></script>
    <style>
        body {{
            margin: 0;
            padding: 30px;
            background: #ffffff;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }}
        #container {{
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            display: inline-block;
        }}
    </style>
</head>
<body>
    <div id="container">
        <pre class="mermaid">
{code.strip()}
        </pre>
    </div>
    <script>
        mermaid.initialize({{
            startOnLoad: true,
            theme: 'default',
            flowchart: {{ useMaxWidth: false, htmlLabels: true }},
            sequence: {{ useMaxWidth: false }}
        }});
    </script>
</body>
</html>"""
        temp_html_path = os.path.abspath(f"doc_images/temp_{filename}.html")
        with open(temp_html_path, "w", encoding="utf-8") as f:
            f.write(html_content)

        driver.get(f"file:///{temp_html_path.replace(os.sep, '/')}")
        time.sleep(1.5)
        
        # Find container element to screenshot just the diagram
        try:
            container = driver.find_element(By.ID, "container")
            container.screenshot(os.path.join("doc_images", filename))
            print(f"Rendered Mermaid diagram: {filename}")
        except Exception as e:
            driver.save_screenshot(os.path.join("doc_images", filename))
            print(f"Fallback full screenshot for {filename}: {e}")

finally:
    driver.quit()

print("All figures generated in doc_images/ successfully!")

