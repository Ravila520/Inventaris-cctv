import os
import docx
from docx.shared import Cm, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_ALIGN_VERTICAL, WD_TABLE_ALIGNMENT
from docx.oxml import parse_xml, OxmlElement
from docx.oxml.ns import nsdecls, qn

def set_cell_border(cell, **kwargs):
    tcPr = cell._tc.get_or_add_tcPr()
    tcBorders = tcPr.first_child_found_in("w:tcBorders")
    if tcBorders is None:
        tcBorders = OxmlElement('w:tcBorders')
        tcPr.append(tcBorders)

    for edge in ('top', 'left', 'bottom', 'right', 'insideH', 'insideV'):
        edge_data = kwargs.get(edge)
        if edge_data:
            tag = f'w:{edge}'
            element = tcBorders.find(qn(tag))
            if element is None:
                element = OxmlElement(tag)
                tcBorders.append(element)
            for key in ["sz", "val", "color", "space", "shadow"]:
                if key in edge_data:
                    element.set(qn(f'w:{key}'), str(edge_data[key]))

def set_cell_background(cell, fill_hex):
    shading_elm = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{fill_hex}"/>')
    cell._tc.get_or_add_tcPr().append(shading_elm)

def create_bab3_magang_document(output_paths):
    doc = docx.Document()

    # Margin Standar PNJ (Top: 3 cm, Bottom: 3 cm, Left: 4 cm, Right: 3 cm)
    for section in doc.sections:
        section.top_margin = Cm(3)
        section.bottom_margin = Cm(3)
        section.left_margin = Cm(4)
        section.right_margin = Cm(3)
        section.page_width = Cm(21)      # A4
        section.page_height = Cm(29.7)   # A4

    def add_p(text="", bold=False, italic=False, align=WD_ALIGN_PARAGRAPH.JUSTIFY, space_before=0, space_after=6, line_spacing=1.5, size=12, left_indent=0, first_line_indent=0):
        p = doc.add_paragraph()
        p.alignment = align
        p.paragraph_format.space_before = Pt(space_before)
        p.paragraph_format.space_after = Pt(space_after)
        p.paragraph_format.line_spacing = line_spacing
        if left_indent > 0:
            p.paragraph_format.left_indent = Cm(left_indent)
        if first_line_indent > 0:
            p.paragraph_format.first_line_indent = Cm(first_line_indent)
        
        if text:
            run = p.add_run(text)
            run.font.name = 'Times New Roman'
            run.font.size = Pt(size)
            run.font.bold = bold
            run.font.italic = italic
            run.font.color.rgb = RGBColor(0, 0, 0)
        return p

    def add_rich_p(runs_data, align=WD_ALIGN_PARAGRAPH.JUSTIFY, space_before=0, space_after=6, line_spacing=1.5, left_indent=0, first_line_indent=0, size=12):
        p = doc.add_paragraph()
        p.alignment = align
        p.paragraph_format.space_before = Pt(space_before)
        p.paragraph_format.space_after = Pt(space_after)
        p.paragraph_format.line_spacing = line_spacing
        if left_indent > 0:
            p.paragraph_format.left_indent = Cm(left_indent)
        if first_line_indent > 0:
            p.paragraph_format.first_line_indent = Cm(first_line_indent)
        
        for text, bold, italic in runs_data:
            run = p.add_run(text)
            run.font.name = 'Times New Roman'
            run.font.size = Pt(size)
            run.font.bold = bold
            run.font.italic = italic
            run.font.color.rgb = RGBColor(0, 0, 0)
        return p

    def add_figure(img_rel_path, caption, width_cm=13.0):
        img_full_path = os.path.abspath(img_rel_path)
        if os.path.exists(img_full_path):
            p_img = doc.add_paragraph()
            p_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
            p_img.paragraph_format.space_before = Pt(8)
            p_img.paragraph_format.space_after = Pt(3)
            p_img.paragraph_format.line_spacing = 1.0
            run_img = p_img.add_run()
            run_img.add_picture(img_full_path, width=Cm(width_cm))

            p_cap = doc.add_paragraph()
            p_cap.alignment = WD_ALIGN_PARAGRAPH.CENTER
            p_cap.paragraph_format.space_before = Pt(2)
            p_cap.paragraph_format.space_after = Pt(8)
            p_cap.paragraph_format.line_spacing = 1.0
            run_cap = p_cap.add_run(caption)
            run_cap.font.name = 'Times New Roman'
            run_cap.font.size = Pt(11)
            run_cap.font.bold = True
        else:
            print(f"Warning: Image file not found: {img_full_path}")

    def add_table_styled(headers, rows, col_widths=None):
        table = doc.add_table(rows=len(rows) + 1, cols=len(headers))
        table.alignment = WD_TABLE_ALIGNMENT.CENTER
        border_kwargs = {
            "top": {"sz": 4, "val": "single", "color": "000000"},
            "bottom": {"sz": 4, "val": "single", "color": "000000"},
            "left": {"sz": 4, "val": "single", "color": "000000"},
            "right": {"sz": 4, "val": "single", "color": "000000"},
            "insideH": {"sz": 4, "val": "single", "color": "CCCCCC"},
            "insideV": {"sz": 4, "val": "single", "color": "CCCCCC"}
        }

        # Header Row
        hdr_cells = table.rows[0].cells
        for i, header_text in enumerate(headers):
            hdr_cells[i].text = header_text
            set_cell_border(hdr_cells[i], **border_kwargs)
            set_cell_background(hdr_cells[i], "F1F5F9")
            p = hdr_cells[i].paragraphs[0]
            p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            p.paragraph_format.space_before = Pt(4)
            p.paragraph_format.space_after = Pt(4)
            p.paragraph_format.line_spacing = 1.0
            for r in p.runs:
                r.font.name = 'Times New Roman'
                r.font.size = Pt(11)
                r.font.bold = True

        # Data Rows
        for r_idx, row_data in enumerate(rows):
            row_cells = table.rows[r_idx + 1].cells
            for c_idx, cell_value in enumerate(row_data):
                row_cells[c_idx].text = str(cell_value)
                set_cell_border(row_cells[c_idx], **border_kwargs)
                p = row_cells[c_idx].paragraphs[0]
                p.paragraph_format.space_before = Pt(3)
                p.paragraph_format.space_after = Pt(3)
                p.paragraph_format.line_spacing = 1.15
                if c_idx == 0:
                    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
                else:
                    p.alignment = WD_ALIGN_PARAGRAPH.LEFT
                for r in p.runs:
                    r.font.name = 'Times New Roman'
                    r.font.size = Pt(10.5)

        if col_widths:
            for row in table.rows:
                for idx, width in enumerate(col_widths):
                    row.cells[idx].width = Cm(width)

        p_sp = doc.add_paragraph()
        p_sp.paragraph_format.space_before = Pt(0)
        p_sp.paragraph_format.space_after = Pt(6)
        p_sp.paragraph_format.line_spacing = 1.0

    # =========================================================================
    # JUDUL BAB SESUAI TEMPLATE: BAB III HASIL PELAKSANAAN MAGANG
    # =========================================================================
    add_p("BAB III", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=12, space_after=3, size=14)
    add_p("HASIL PELAKSANAAN MAGANG", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=0, space_after=18, size=14)

    # -------------------------------------------------------------------------
    # 3.1 PROFIL DUDI
    # -------------------------------------------------------------------------
    add_p("3.1 Profil DUDI", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_figure("public/images/logo_bukit_asam.png", "Gambar 3.1 Logo Resmi PT Bukit Asam Tbk", width_cm=6.5)

    add_p(
        "PT Bukit Asam Tbk (PTBA) merupakan Badan Usaha Milik Negara (BUMN) terkemuka di Indonesia yang bergerak di bidang pertambangan batubara dan penyediaan energi terintegrasi. Perusahaan memiliki sejarah panjang yang bermula sejak era kolonial Belanda pada tahun 1919 di Tambang Air Laya, Tanjung Enim, Sumatera Selatan. Pada tanggal 2 Maret 1981, status perusahaan bertransformasi menjadi Perusahaan Perseroan (Persero), dan pada tahun 2002 mencatatkan saham perdananya di Bursa Efek Indonesia sebagai perusahaan terbuka. Saat ini, PTBA menjadi salah satu pilar utama holding industri pertambangan Indonesia (MIND ID).",
        first_line_indent=1.0
    )

    add_p(
        "Visi PT Bukit Asam Tbk adalah menjadi 'Perusahaan energi kelas dunia yang peduli lingkungan'. Visi ini diwujudkan melalui misi korporasi untuk mengelola sumber energi dengan mengembangkan kompetensi korporasi dan keunggulan insani guna memberikan nilai tambah maksimal bagi pemangku kepentingan dan keberlanjutan lingkungan hidup. Dalam aktivitas kesehariannya, seluruh insan PTBA mengadopsi tata nilai budaya BUMN yaitu AKHLAK (Amanah, Kompeten, Harmonis, Loyal, Adaptif, dan Kolaboratif).",
        first_line_indent=1.0
    )

    add_p(
        "Kegiatan Praktik Kerja Lapangan / Magang Industri ini dilaksanakan pada Sub-unit IT Operations & Infrastructure, Divisi Teknologi Informasi, PT Bukit Asam Tbk, yang berpusat di Gedung PC Support / GRHA, Jalan Parigi No. 1, Tanjung Enim, Sumatera Selatan. Unit IT Operations bertanggung jawab atas pemeliharaan dan keandalan seluruh infrastruktur teknologi informasi, mencakup jaringan data fiber optic, sakelar distribusi (managed switch), server Video Management System (VMS), serta 150 unit kamera pengawas (IP Camera) yang terpasang di seluruh kawasan industri pertambangan dan perkantoran.",
        first_line_indent=1.0
    )

    add_figure("public/images/topologi_jaringan.jpg", "Gambar 3.2 Diagram Topologi Jaringan IP Surveillance CCTV PT Bukit Asam Tbk", width_cm=13.0)

    # -------------------------------------------------------------------------
    # 3.2 URAIAN KEGIATAN MAGANG
    # -------------------------------------------------------------------------
    add_p("3.2 Uraian Kegiatan Magang", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Kegiatan magang berlangsung selama 3 bulan purna waktu, terhitung sejak 10 Agustus 2026 sampai dengan 10 November 2026. Selama pelaksanaan kegiatan magang, mahasiswa dilibatkan secara langsung dalam tugas operasional harian dan pemeliharaan berkala (Preventive Maintenance / PM) infrastruktur jaringan pengawas bersama teknisi senior unit IT Operations PTBA. Rincian kegiatan yang dilaksanakan meliputi:",
        first_line_indent=1.0
    )

    kegiatan_items = [
        ("1. Orientasi Lapangan dan Pemetaan Jalur CCTV Tambang: ", True, "Mempelajari jalur distribusi kabel fiber optic dan penempatan switch jaringan di titik-titik krusial, meliputi area penambangan terbuka (open-pit mining UPTE), fasilitas peremukan batubara (crusher), area timbunan (Stockpile Banko dan TAL), gudang bahan peledak (Gudang Handak), serta pelabuhan muat Dermaga Kertapati."),
        ("2. Pemeliharaan Preventif (Preventive Maintenance / PM) Fisik: ", True, "Melakukan inspeksi berkala terhadap 150 unit kamera pengawas bersama teknisi lapangan, meliputi pembersihan debu batubara pekat yang menempel pada kaca pelindung kamera, pengetesan kekencangan konektor tahan air (waterproof connector), verifikasi suplai tegangan Power over Ethernet (PoE), dan restart perangkat converter jaringan."),
        ("3. Pengawasan Server VMS dan Redundansi Failover: ", True, "Memeriksa stabilitas server Video Management System (HikCentral Professional) pada Host Server (10.3.2.239) dan Standby Server (10.3.2.240) yang dihubungkan melalui sistem failover otomatis Rose Replicator Plus."),
        ("4. Pendataan Inventarisasi 150 Unit CCTV: ", True, "Mengidentifikasi dan mendokumentasikan parameter teknis 150 unit kamera, yang terdiri dari 126 unit Kamera Biasa (Regular Surveillance Camera) dan 24 unit Kamera Thermal & PTZ khusus pengawasan suhu timbunan batubara (pencegahan self-combustion)."),
        ("5. Identifikasi Masalah Pengelolaan Berkas Eksisting: ", True, "Menemukan kendala teknisi yang masih mencatat data kamera pada dokumen spreadsheet terpisah-pisah, ketiadaan dasbor pemantauan ketersediaan, serta proses kompilasi Laporan PM bulanan yang memakan waktu berhari-hari."),
        ("6. Pengembangan Perangkat Lunak Solusi: ", True, "Merancang dan membangun aplikasi web terpadu 'Sistem Inventarisasi dan Otomasi Pelaporan Preventive Maintenance CCTV' menggunakan framework Laravel dan MySQL.")
    ]
    for jdl, bld, txt in kegiatan_items:
        add_rich_p([(jdl, bld, False), (txt, False, False)], space_before=2, space_after=4, left_indent=0.5)

    # -------------------------------------------------------------------------
    # 3.3 PEMBAHASAN HASIL MAGANG
    # -------------------------------------------------------------------------
    add_p("3.3 Pembahasan Hasil Magang", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Pelaksanaan magang di unit IT Operations PT Bukit Asam Tbk memberikan pengalaman komprehensif dalam mengkorelasikan teori rekayasa perangkat lunak dan jaringan komputer dengan tantangan operasional nyata di industri pertambangan berskala besar. Beberapa poin penting hasil pembahasan magang antara lain:",
        first_line_indent=1.0
    )

    add_rich_p([
        ("1. Pendekatan Status Terverifikasi (Verified Status): ", True, False),
        ("Hasil inspeksi lapangan membuktikan bahwa pemantauan otomatis (automated ping) tidak dapat dijadikan tolok ukur tunggal operasional kamera di tambang batubara. Sebuah kamera dapat merespons paket ICMP (ping normal) namun secara fungsional gagal beroperasi karena lensanya tertutup debu batubara pekat atau gambarnya buram. Oleh sebab itu, sistem yang dikembangkan menerapkan konsep status terverifikasi (verified status), di mana status Online atau Offline dicatat dan diperbarui berdasarkan hasil pengecekan fisik berkala langsung oleh teknisi.", False, False)
    ], space_before=2, space_after=4, left_indent=0.5)

    add_rich_p([
        ("2. Efisiensi Pelaporan PM dari Berhari-hari Menjadi Hitungan Detik: ", True, False),
        ("Sebelum sistem ini dibangun, teknisi memerlukan waktu 3 hingga 5 hari kerja di setiap akhir bulan untuk menyalin data dari file Excel, merapikan format, menyusun tabel monitoring kamera thermal dan biasa, serta menyatukannya ke dalam dokumen laporan. Dengan hadirnya sistem ini, Laporan Preventive Maintenance resmi berstandar A4 dapat langsung di-generate dan dicetak ke PDF secara otomatis dalam hitungan detik.", False, False)
    ], space_before=2, space_after=4, left_indent=0.5)

    add_rich_p([
        ("3. Sentralisasi Data Aset CCTV 150 Unit: ", True, False),
        ("Sistem berhasil menyatukan seluruh data teknis (IP address, nama, lokasi/zona, model, tipe kamera, rate, dan riwayat snapshot) ke dalam satu basis data relasional MySQL terpusat dengan navigasi tab kiri yang rapi, meniadakan ketergantungan pada lembar sebar manual yang tersebar.", False, False)
    ], space_before=2, space_after=4, left_indent=0.5)

    # -------------------------------------------------------------------------
    # 3.4 DESKRIPSI PROJECT/PRODUK (DALAM BENTUK DIAGRAM DAN URAIAN)
    # -------------------------------------------------------------------------
    add_p("3.4 Deskripsi Project/Produk (dalam Bentuk Diagram dan Uraian)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Project yang dikembangkan selama masa magang berjudul 'Rancang Bangun Sistem Inventarisasi dan Otomasi Pelaporan Preventive Maintenance CCTV pada IT Operations PT Bukit Asam Tbk'. Produk perangkat lunak ini berupa aplikasi berbasis web yang dibangun menggunakan pola arsitektur Model-View-Controller (MVC) pada kerangka kerja Laravel 11 dan basis data MySQL.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_6_mvc_architecture.png", "Gambar 3.3 Pola Arsitektur Model-View-Controller (MVC) pada Aplikasi", width_cm=13.0)

    add_p(
        "Interaksi pengguna dengan fungsionalitas sistem dimodelkan melalui Use Case Diagram pada Gambar 3.4. Sistem memfasilitasi dua peran pengguna: Teknisi IT Operations yang memiliki kewenangan penuh mengelola data inventaris, memperbarui status lapangan, mengisi log aktivitas, dan mencetak laporan; serta Supervisor IT yang dapat memantau ringkasan dasbor ketersediaan dan memvalidasi dokumen laporan akhir.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_1_usecase.png", "Gambar 3.4 Use Case Diagram Sistem Inventarisasi & Monitoring CCTV PTBA", width_cm=13.0)

    add_p(
        "Alur kerja pembaruan cepat status kamera (Quick Update) berbasis teknologi asynchronous AJAX dimodelkan pada Activity Diagram Gambar 3.5, sedangkan alur otomasi penjanaan Laporan Preventive Maintenance resmi berstandar A4 dimodelkan pada Gambar 3.6.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_2_activity_quickupdate.png", "Gambar 3.5 Activity Diagram Pembaruan Cepat (Quick Update) Status Kamera", width_cm=11.5)
    add_figure("doc_images/gambar_3_3_activity_report.png", "Gambar 3.6 Activity Diagram Otomasi Penjanaan Laporan Preventive Maintenance", width_cm=11.5)

    # -------------------------------------------------------------------------
    # 3.5 REQUIREMENT / SPESIFIKASI PROJECT/PRODUK / DESAIN BRIEF (TMD)
    # -------------------------------------------------------------------------
    add_p("3.5 Requirement / Spesifikasi Project/Produk / Desain Brief", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Analisis kebutuhan mendefinisikan batasan, kapabilitas, dan spesifikasi yang wajib dipenuhi oleh sistem inventarisasi dan pelaporan PM CCTV ini. Spesifikasi kebutuhan fungsional dirangkum pada Tabel 3.1.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.1 Kebutuhan Fungsional Sistem Inventarisasi dan Pelaporan PM CCTV", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_1 = ["Kode", "Kebutuhan Fungsional", "Deskripsi Fitur / Layanan Sistem"]
    rows_3_1 = [
        ["SKF-01", "Dasbor Ringkasan Aset", "Menampilkan ringkasan eksekutif total kamera (150 unit), status online, offline, availability rate %, serta panel peringatan kamera offline."],
        ["SKF-02", "Inventarisasi Berbasis Tab", "Menyajikan data dalam 3 tab: 'Semua Kamera' (150 unit), 'Kamera Biasa' (126 unit), dan 'Kamera Thermal & PTZ' (24 unit berurutan mutlak)."],
        ["SKF-03", "Pencarian Multi-Parameter", "Menyediakan pencarian case-insensitive berdasarkan nama kamera, IP address (IPv4), maupun lokasi/area penempatan."],
        ["SKF-04", "Penyaringan & Pengurutan Alfabetis", "Menyaring status operasional serta menyortir lokasi dan nama kamera dari A-Z menggunakan standardisasi query database."],
        ["SKF-05", "Manajemen Data Kamera (CRUD)", "Memfasilitasi tambah, edit data teknis, upload foto snapshot inspeksi, dan hapus kamera melalui form modal interaktif."],
        ["SKF-06", "Pembaruan Cepat (Quick Update)", "Memungkinkan teknisi memperbarui status dan rate ketersediaan langsung dari baris tabel menggunakan teknologi AJAX tanpa reload."],
        ["SKF-07", "Ekspor Berkas Excel (.xlsx)", "Mengekspor seluruh data inventaris kamera ke file spreadsheet Microsoft Excel (.xlsx murni) lengkap dengan header korporat PTBA."],
        ["SKF-08", "Impor Data Cerdas (Smart Import)", "Mengimpor data massal dari file Excel dengan algoritma intelligent column mapping yang otomatis mencocokkan kolom."],
        ["SKF-09", "Manajemen Log Aktivitas Teknisi", "Mencatat kronologi pemeliharaan teknisi lapangan (nama personil, tanggal kegiatan, uraian teknis, dan periode bulan)."],
        ["SKF-10", "Otomasi Laporan PM Siap Cetak", "Menghasilkan dokumen resmi Laporan PM berstandar A4 yang mencakup cover korporat, ringkasan eksekutif, tabel pemeliharaan 5.1 & 5.2 dengan snapshot kamera, dan log kegiatan."],
        ["SKF-11", "Integrasi Snapshot Otomatis", "Menyediakan endpoint REST API dan bot Selenium/Bookmarklet untuk sinkronisasi snapshot live view kamera dari HikCentral VMS."]
    ]
    add_table_styled(headers_3_1, rows_3_1, [2.0, 4.0, 8.0])

    add_p(
        "Kebutuhan non-fungsional menitikberatkan pada aspek performa pemuatan halaman di bawah 2 detik, keamanan terhadap serangan CSRF dan XSS, integritas transaksi basis data dengan kaidah ACID, antarmuka responsif ramah pengguna (usability), serta kepatuhan tata letak cetak dokumen terhadap standar media A4 portrait.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.2 Spesifikasi Lingkungan Perangkat Keras dan Perangkat Lunak", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_2 = ["Kategori", "Komponen", "Spesifikasi Lingkungan"]
    rows_3_2 = [
        ["Perangkat Keras", "Processor (CPU)", "AMD Ryzen 7 5700U / Intel Core i5 Generasi ke-11 ke atas"],
        ["Perangkat Keras", "Memori RAM", "16 GB DDR4 (Minimal 8 GB)"],
        ["Perangkat Keras", "Penyimpanan (Storage)", "512 GB SSD NVMe M.2"],
        ["Perangkat Lunak", "Sistem Operasi", "Microsoft Windows 11 64-bit / Linux Ubuntu 22.04 LTS"],
        ["Perangkat Lunak", "Bahasa Pemrograman", "PHP versi 8.2.x dan JavaScript (ECMAScript 6+)"],
        ["Perangkat Lunak", "Web Framework", "Laravel Framework versi 11.x"],
        ["Perangkat Lunak", "Basis Data (DBMS)", "MySQL Server versi 8.0 / MariaDB 10.4"],
        ["Perangkat Lunak", "Web Server", "Apache HTTP Server / Laravel Artisan Server"],
        ["Perangkat Lunak", "Manajer Dependensi", "Composer versi 2.7.x"]
    ]
    add_table_styled(headers_3_2, rows_3_2, [3.0, 3.5, 7.5])

    # -------------------------------------------------------------------------
    # 3.6 DESAIN PROJECT/PRODUK / PROJECT BRIEF (TMD)
    # -------------------------------------------------------------------------
    add_p("3.6 Desain Project/Produk / Project Brief", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Desain sistem memvisualisasikan struktur basis data, runtutan interaksi antar-objek, dan tata letak antarmuka pengguna (UI/UX) sebelum tahap pengkodean dilaksanakan.",
        first_line_indent=1.0
    )

    # 3.6.1 Desain Basis Data
    add_p("3.6.1 Desain Basis Data (Entity Relationship Diagram & Kamus Data)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=11)
    add_p(
        "Sistem menggunakan dua entitas basis data relasional: entitas cctv_devices yang menyimpan spesifikasi teknis dan kondisi operasional 150 kamera, serta entitas activity_logs yang mendokumentasikan log pemeliharaan berkala teknisi (Gambar 3.7).",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_5_erd.png", "Gambar 3.7 Entity Relationship Diagram (ERD) Basis Data Sistem CCTV", width_cm=13.0)

    add_p("Tabel 3.3 Skema Kamus Data Tabel cctv_devices", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_3 = ["Nama Kolom", "Tipe Data", "Panjang", "Keterangan / Constraint"]
    rows_3_3 = [
        ["id", "BIGINT", "20", "Primary Key, Auto Increment, Not Null"],
        ["camera_name", "VARCHAR", "100", "Nama identitas unit kamera CCTV, Not Null"],
        ["ip_address", "VARCHAR", "100", "Alamat IP jaringan (IPv4), Non-unique, Not Null"],
        ["area_zone", "VARCHAR", "100", "Nama lokasi / zona penempatan kamera, Not Null"],
        ["device_model", "VARCHAR", "100", "Model perangkat keras kamera (Hikvision), Nullable"],
        ["camera_type", "ENUM", "'Biasa','Thermal'", "Kategori fungsional kamera, Default 'Biasa', Not Null"],
        ["status", "ENUM", "'Online','Offline'", "Status operasional terverifikasi, Default 'Online', Not Null"],
        ["last_checked", "VARCHAR", "50", "Persentase ketersediaan / waktu cek terakhir, Default '100%'"],
        ["image_path", "VARCHAR", "255", "Direktori penyimpanan foto snapshot kamera, Nullable"],
        ["created_at, updated_at", "TIMESTAMP", "-", "Waktu pencatatan dan modifikasi data kamera"]
    ]
    add_table_styled(headers_3_3, rows_3_3, [3.0, 2.5, 2.5, 6.0])

    add_p("Tabel 3.4 Skema Kamus Data Tabel activity_logs", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_4 = ["Nama Kolom", "Tipe Data", "Panjang", "Keterangan / Constraint"]
    rows_3_4 = [
        ["id", "BIGINT", "20", "Primary Key, Auto Increment, Not Null"],
        ["technician_name", "VARCHAR", "255", "Nama teknisi pelaksana kegiatan PM, Not Null"],
        ["activity_date", "DATE", "-", "Tanggal pelaksanaan inspeksi / perbaikan, Not Null"],
        ["activity_description", "TEXT", "-", "Deskripsi rinci tindakan teknis pemeliharaan, Not Null"],
        ["remarks", "TEXT", "-", "Catatan evaluasi / hasil akhir pemeliharaan, Nullable"],
        ["period", "VARCHAR", "100", "Periode bulan dan tahun laporan PM, Nullable"],
        ["created_at, updated_at", "TIMESTAMP", "-", "Waktu pencatatan log kegiatan teknisi"]
    ]
    add_table_styled(headers_3_4, rows_3_4, [3.5, 2.5, 2.5, 5.5])

    # 3.6.2 Desain Sequence Diagram
    add_p("3.6.2 Desain Sequence Diagram", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=11)
    add_p(
        "Sequence Diagram pada Gambar 3.8 mendeskripsikan runtutan komunikasi objek saat teknisi memperbarui status operasional kamera secara langsung dari baris tabel menggunakan AJAX tanpa reload.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_4_sequence_quickupdate.png", "Gambar 3.8 Sequence Diagram Pembaruan Cepat (Quick Update) Status Kamera", width_cm=13.0)

    # 3.6.3 Desain Antarmuka Pengguna (UI)
    add_p("3.6.3 Desain Antarmuka Pengguna (UI / Mockup)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=11)
    add_p(
        "Desain antarmuka dirancang bersih dan ergonomis dengan palet warna korporat PT Bukit Asam Tbk. Gambar 3.9 memperlihatkan desain Dashboard Monitoring, Gambar 3.10 memperlihatkan antarmuka Tabel Inventarisasi CCTV dengan tab kiri, Gambar 3.11 memperlihatkan formulir modal tambah/ubah kamera, Gambar 3.12 memperlihatkan antarmuka log aktivitas pemeliharaan, dan Gambar 3.13 memperlihatkan format cetak dokumen resmi Laporan PM berstandar kertas A4.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_7_dashboard.png", "Gambar 3.9 Desain Antarmuka Dashboard Ringkasan Aset CCTV", width_cm=13.5)
    add_figure("doc_images/gambar_3_8_inventaris_tab.png", "Gambar 3.10 Desain Antarmuka Tabel Inventarisasi CCTV dengan Tabbed-View", width_cm=13.5)
    add_figure("doc_images/gambar_3_9_modal_tambah.png", "Gambar 3.11 Desain Formulir Modal Tambah/Ubah Data Kamera", width_cm=13.0)
    add_figure("doc_images/gambar_3_10_log_aktivitas.png", "Gambar 3.12 Desain Halaman Log Aktivitas Pemeliharaan Teknisi", width_cm=13.5)
    add_figure("doc_images/gambar_3_11_laporan_pm_cetak.png", "Gambar 3.13 Format Dokumen Laporan Preventive Maintenance Resmi Standar Cetak A4", width_cm=13.5)

    # -------------------------------------------------------------------------
    # 3.7 IMPLEMENTASI
    # -------------------------------------------------------------------------
    add_p("3.7 Implementasi", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Tahap implementasi merealisasikan seluruh rancangan sistem ke dalam kode program yang siap dijalankan pada lingkungan operasional intranet PT Bukit Asam Tbk. Langkah-langkah implementasi meliputi:",
        first_line_indent=1.0
    )

    impl_items = [
        ("1. Implementasi Migrasi dan Data Seeder: ", True, "Mendeklarasikan tabel cctv_devices dan activity_logs menggunakan Laravel Migration, serta menyusun seeder CctvDeviceSeeder.php yang memuat data riil 150 kamera CCTV PTBA (24 kamera thermal mutlak dan 126 kamera biasa) sehingga sistem langsung terisi data operasional valid."),
        ("2. Implementasi Model Eloquent dan Scopes: ", True, "Membangun model CctvDevice.php dengan Query Scope scopeOrdered() menggunakan kueri SQL LOWER(area_zone) dan LOWER(camera_name) agar daftar tersortir alfabetis dari A-Z secara case-insensitive. Khusus kategori kamera thermal, diterapkan kueri CASE WHEN mutlak sesuai 24 titik resmi PTBA."),
        ("3. Implementasi Controller dan Layanan Pustaka Excel Mandiri: ", True, "Membangun CctvController.php untuk mengelola dashboard, inventarisasi, ekspor-impor, dan penjanaan laporan. Untuk meminimalisir beban memori server, dibangun modul layanan independen SimpleExcelWriter.php dan SimpleExcelReader.php pada namespace App\\Services yang mengolah berkas .xlsx murni standar OpenXML tanpa pustaka pihak ketiga yang berat."),
        ("4. Implementasi Antarmuka Blade dan AJAX Interactivity: ", True, "Menyusun tampilan modular dengan Blade templating engine, Bootstrap Icons, dan stylesheet kustom style.css. Pembaruan status cepat (Quick Update) dihubungkan dengan JavaScript Fetch API asynchronous sehingga status kamera langsung tersimpan tanpa reload halaman."),
        ("5. Integrasi Otomasi Snapshot HikCentral VMS: ", True, "Membangun skrip bot berbasis Python Selenium (auto_capture_ptba.py) dan skrip injeksi browser (hikcentral_bot.js) yang membuka platform VMS HikCentral secara otomatis, menangkap snapshot live view, dan mengirimkannya ke endpoint API /api/cctv/upload-snapshot pada Laravel.")
    ]
    for j_imp, b_imp, t_imp in impl_items:
        add_rich_p([(j_imp, b_imp, False), (t_imp, False, False)], space_before=2, space_after=4, left_indent=0.5)

    # -------------------------------------------------------------------------
    # 3.8 PENGUJIAN DAN PEMBAHASAN (DISCUSSION DAN KENDALA)
    # -------------------------------------------------------------------------
    add_p("3.8 Pengujian dan Pembahasan (Discussion dan Kendala)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Pengujian perangkat lunak dilakukan menggunakan metode Black Box Testing, yaitu pengujian yang berfokus pada evaluasi fungsionalitas fitur aplikasi tanpa melihat struktur internal kode program. Pengujian dilakukan bersama teknisi unit IT Operations PTBA dengan skenario pengujian yang dirangkum pada Tabel 3.5.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.5 Hasil Pengujian Fungsionalitas Sistem (Black Box Testing)", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_5 = ["No", "Skenario Pengujian", "Aksi / Masukan", "Hasil yang Diharapkan", "Hasil Aktual", "Kesimpulan"]
    rows_3_5 = [
        ["1", "Pengujian Dasbor", "Membuka URL /", "Menampilkan metrik 150 kamera, chart online rate, dan tabel kamera offline.", "Tampil sesuai dengan data riil database.", "Valid"],
        ["2", "Pemisahan Tab Inventaris", "Mengklik tab 'Semua', 'Biasa', dan 'Thermal'", "Menampilkan data sesuai filter kategori (150, 126, dan 24 unit).", "Data terfilter rapi sesuai tab yang dipilih.", "Valid"],
        ["3", "Pencarian Multi-Parameter", "Memasukkan kata kunci 'Banko' atau IP pada search box", "Tabel menyaring baris kamera yang cocok secara case-insensitive.", "Data tersaring akurat seketika.", "Valid"],
        ["4", "Pembaruan Cepat (Quick Update)", "Mengubah dropdown status kamera dari Online ke Offline", "Nilai tersimpan di database via AJAX, badge warna berubah tanpa reload.", "Tersimpan seketika dan badge berubah merah.", "Valid"],
        ["5", "Tambah / Edit Kamera", "Mengisi formulir modal dan mengunggah foto snapshot", "Data kamera baru tersimpan dan foto tersimpan di public/images/cameras/.", "Data tersimpan dan foto muncul di tabel.", "Valid"],
        ["6", "Ekspor Excel (.xlsx)", "Mengklik tombol 'Ekspor Excel'", "Mengunduh file inventaris-cctv-ptba-lengkap.xlsx standar OpenXML.", "File terunduh dan dapat dibuka sempurna di Excel.", "Valid"],
        ["7", "Impor Excel Cerdas", "Mengunggah file spreadsheet kamera eksternal", "Algoritma mencocokkan kolom secara cerdas dan menyimpan data kamera.", "Data berhasil diekstrak dan masuk ke database.", "Valid"],
        ["8", "Kelola Log Aktivitas", "Memasukkan catatan kegiatan pemeliharaan teknisi", "Catatan tersimpan ke tabel activity_logs terkelompok per periode.", "Data tersimpan dan tampil kronologis.", "Valid"],
        ["9", "Cetak Laporan PM Resmi", "Mengklik 'Cetak PDF' pada menu Laporan PM", "Membuka halaman print layout A4 dan memicu dialog window.print().", "Dokumen A4 terformat presisi siap cetak/save PDF.", "Valid"],
        ["10", "Upload Snapshot API", "Bot mengirimkan gambar snapshot ke /api/cctv/upload-snapshot", "Gambar tersimpan dan langsung terasosiasi ke kamera bersangkutan.", "Snapshot kamera otomatis terbarui di laporan.", "Valid"]
    ]
    add_table_styled(headers_3_5, rows_3_5, [1.0, 3.0, 3.0, 3.5, 3.5, 1.5])

    # Pembahasan Hasil (Discussion)
    add_p("Pembahasan Hasil Pengujian (Discussion)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=8, space_after=4, size=11)
    add_p(
        "Berdasarkan hasil pengujian Black Box Testing pada Tabel 3.5, seluruh fitur fungsional sistem inventarisasi dan otomasi pelaporan PM CCTV telah berjalan dengan tingkat keberhasilan 100% (Valid). Dari hasil evaluasi penerapan di unit IT Operations PTBA, diperoleh beberapa poin pembahasan utama:",
        first_line_indent=1.0
    )

    disc_items = [
        ("a. Peningkatan Efisiensi Operasional yang Signifikan: ", True, "Waktu yang dibutuhkan teknisi untuk menyusun berkas Laporan Preventive Maintenance bulanan terpangkas drastis dari sebelumnya 3–5 hari kerja menjadi kurang dari 1 menit. Hal ini memberikan ruang lebih luas bagi teknisi untuk berfokus pada pekerjaan fisik di lapangan."),
        ("b. Ketepatan Urutan Mutlak Kamera Thermal: ", True, "Kategori Kamera Thermal & PTZ di area tambang dan stockpile memerlukan urutan monitoring yang baku (8 area x 3 kamera). Penerapan kueri kustom SQL pada sistem menjamin urutan data tidak berantakan saat diekspor maupun dicetak ke dokumen resmi."),
        ("c. Reduksi Beban Memori Server: ", True, "Penggunaan pustaka mandiri SimpleExcelWriter dan SimpleExcelReader terbukti sangat efisien, mampu mengekspor dan mengimpor data 150 kamera dengan konsumsi RAM di bawah 15 MB, jauh lebih ringan dibandingkan pustaka pihak ketiga seperti PhpSpreadsheet.")
    ]
    for jd, bd, tx in disc_items:
        add_rich_p([(jd, bd, False), (tx, False, False)], space_before=2, space_after=4, left_indent=0.5)

    # Kendala dan Solusi
    add_p("Kendala yang Dihadapi dan Solusi Penanganannya", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=8, space_after=4, size=11)
    add_p(
        "Selama proses pelaksanaan magang dan pembangunan sistem, ditemukan beberapa kendala teknis dan operasional yang berhasil diatasi melalui solusi berikut:",
        first_line_indent=1.0
    )

    kendala_items = [
        ("1. Kendala Variasi Format File Excel Eksisting: ", True, "Data kamera dari tim lapangan memiliki penamaan header kolom yang berbeda-beda (misalnya ada yang menulis 'IP Address', 'Alamat IP', atau hanya 'IP'). Solusi: Dibuat algoritma intelligent column mapping pada SimpleExcelReader yang menghitung bobot kemiripan kata kunci (string scoring) sehingga sistem otomatis mendeteksi kolom yang sesuai tanpa membatasi format pengguna."),
        ("2. Kendala Lingkungan Berdebu Ekstrem Tambang Batubara: ", True, "Kamera di area crusher dan pit sering kali masih merespons ping jaringan namun gambarnya buram tertutup debu pekat. Solusi: Diterapkan konsep 'Verified Status', di mana status operasional wajib diverifikasi secara berkala oleh teknisi lapangan melalui fitur Quick Update, bukan mengandalkan ping otomatis latar belakang."),
        ("3. Kendala Tata Letak Halaman Cetak Laporan A4: ", True, "Pencetakan dokumen web ke kertas fisik kerap kali menghasilkan pemotongan tabel atau gambar di tengah halaman. Solusi: Diterapkan standar CSS Paged Media (@page { size: A4 portrait; margin: 0; }) dengan kontainer kaku page-sheet berukuran 210 mm x 297 mm, sehingga setiap lembar laporan terbagi secara presisi dan rapi saat dikonversi ke PDF.")
    ]
    for jk, bk, tk in kendala_items:
        add_rich_p([(jk, bk, False), (tk, False, False)], space_before=2, space_after=4, left_indent=0.5)

    # Save to all target paths
    for path in output_paths:
        os.makedirs(os.path.dirname(path), exist_ok=True)
        try:
            doc.save(path)
            print(f"Successfully generated DOCX at: {path}")
        except PermissionError:
            dir_name = os.path.dirname(path)
            base_name, ext = os.path.splitext(os.path.basename(path))
            alt_path = os.path.join(dir_name, f"{base_name}_Baru{ext}")
            doc.save(alt_path)
            print(f"File locked. Saved to alternate path: {alt_path}")

if __name__ == "__main__":
    paths = [
        r"D:\laporan\BAB_3_Hasil_Pelaksanaan_Magang.docx",
        r"D:\laporan\BAB_3_Laporan_PKL_Bergambar.docx",
        r"C:\Users\ravi\.gemini\antigravity-ide\scratch\ptba-cctv-report\BAB_3_Hasil_Pelaksanaan_Magang.docx",
        r"C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\BAB_3_Hasil_Pelaksanaan_Magang.docx"
    ]
    create_bab3_magang_document(paths)

