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

def create_bab3_tmj_document(output_paths):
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
    # JUDUL BAB SESUAI STANDAR TMJ: BAB III HASIL PELAKSANAAN MAGANG
    # =========================================================================
    add_p("BAB III", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=12, space_after=3, size=14)
    add_p("HASIL PELAKSANAAN MAGANG", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=0, space_after=18, size=14)

    # -------------------------------------------------------------------------
    # 3.1 PROFIL DUDI DAN INFRASTRUKTUR JARINGAN PT BUKIT ASAM TBK
    # -------------------------------------------------------------------------
    add_p("3.1 Profil DUDI dan Infrastruktur Jaringan PT Bukit Asam Tbk", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_figure("public/images/logo_bukit_asam.png", "Gambar 3.1 Logo Resmi PT Bukit Asam Tbk", width_cm=6.5)

    add_p(
        "PT Bukit Asam Tbk (PTBA) merupakan Badan Usaha Milik Negara (BUMN) terkemuka di sektor pertambangan batubara dan industri penyediaan energi nasional. Berdiri sejak tahun 1919 pada masa kolonial Belanda di Tambang Air Laya, Tanjung Enim, Sumatera Selatan, perusahaan dinasionalisasi dan bertransformasi menjadi Perusahaan Perseroan (Persero) pada tahun 1981, hingga mencatatkan sahamnya di Bursa Efek Indonesia pada tahun 2002. Saat ini, PTBA memegang peran strategis dalam holding industri pertambangan Indonesia (MIND ID) dengan visi utama menjadi 'Perusahaan energi kelas dunia yang peduli lingkungan' dan menjunjung tinggi nilai budaya kerja AKHLAK (Amanah, Kompeten, Harmonis, Loyal, Adaptif, dan Kolaboratif).",
        first_line_indent=1.0
    )

    add_p(
        "Pelaksanaan Praktik Kerja Lapangan / Magang Industri berlokasi di Unit IT Operations & Infrastructure, Divisi Teknologi Informasi PT Bukit Asam Tbk, yang berkedudukan di Gedung PC Support / GRHA, Jalan Parigi No. 1, Tanjung Enim, Sumatera Selatan. Unit IT Operations bertanggung jawab atas operasional dan pemeliharaan seluruh infrastruktur jaringan komunikasi data, mencakup tulang punggung serat optik (Fiber Optic Backbone), sakelar distribusi (managed switch Layer 2 dan Layer 3), jaringan nirkabel industri, serta sistem pengawasan kamera berbasis jaringan (IP Surveillance System) yang memonitor seluruh kawasan tambang dan perkantoran.",
        first_line_indent=1.0
    )

    add_figure("public/images/topologi_jaringan.jpg", "Gambar 3.2 Diagram Topologi Jaringan IP Surveillance CCTV PT Bukit Asam Tbk", width_cm=13.5)

    add_p(
        "Berdasarkan topologi jaringan pada Gambar 3.2, sistem pengawasan video PTBA mengintegrasikan 150 unit IP Camera yang terdistribusi di kawasan penambangan terbuka (open-pit tambang UPTE), instalasi peremukan batubara (crusher), area timbunan (Stockpile 1-4 Banko dan TAL), gudang bahan peledak (Gudang Handak), fasilitas transfer batubara (Train Loading Station / TLS), hingga pelabuhan muat Dermaga Kertapati. Seluruh aliran video (video stream) disalurkan melalui switch akses PoE (Power over Ethernet), dikonversikan melalui media converter serat optik, dan diteruskan ke Core Switch pusat menuju server Video Management System (VMS) HikCentral Professional.",
        first_line_indent=1.0
    )

    # -------------------------------------------------------------------------
    # 3.2 URAIAN KEGIATAN MAGANG (PEMELIHARAAN JARINGAN & IP SURVEILLANCE)
    # -------------------------------------------------------------------------
    add_p("3.2 Uraian Kegiatan Magang (Pemeliharaan Jaringan & IP Surveillance)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Kegiatan magang berlangsung selama 3 bulan purna waktu, terhitung sejak 10 Agustus 2026 hingga 10 November 2026. Mahasiswa ditempatkan di bawah bimbingan langsung Bapak Firman Febryan (NRK. 198504122010011002) dan Saudara Phaedra Aldimo selaku pembimbing lapangan. Selama masa magang, mahasiswa terlibat aktif dalam kegiatan operasional jaringan dan pemeliharaan preventif (Preventive Maintenance / PM) dengan rincian kegiatan sebagai berikut:",
        first_line_indent=1.0
    )

    kegiatan_items = [
        ("1. Pemetaan dan Manajemen Jalur Jaringan Fiber Optic: ", True, "Mengamati dan mendokumentasikan jalur distribusi kabel serat optik (Single Mode FO) serta konfigurasi port managed switch penghubung kamera di area tambang UPTE, Stockpile, Gudang Handak, MCC TAL, dan dermaga."),
        ("2. Pemeliharaan Preventif (Preventive Maintenance / PM) Fisik & PoE: ", True, "Melakukan inspeksi berkala terhadap 150 unit kamera pengawas di lapangan, mencakup pembersihan debu batubara pekat pada kaca pelindung kamera, pengecekan konektor waterproof RJ45, pengukuran tegangan injektor PoE (Power over Ethernet), serta me-restart converter jaringan yang mengalami degradasi sinyal optik."),
        ("3. Pengawasan Server VMS dan Redundansi Failover: ", True, "Memantau performa Host Server (IP 10.3.2.239) dan Standby Server (IP 10.3.2.240) yang dikonfigurasi secara kluster menggunakan perangkat lunak Rose Replicator Plus untuk menjamin ketersediaan tinggi (High Availability) rekaman VMS HikCentral Professional."),
        ("4. Inventarisasi dan Parameterisasi 150 Unit IP Camera: ", True, "Mengidentifikasi detail Layer 3 (pengalamatan IP), nama perangkat, zona lokasi, dan karakteristik fungsional 150 unit CCTV, yang terbagi atas 126 unit Kamera Biasa (optical visual) dan 24 unit Kamera Thermal & PTZ (radiometrik inframerah untuk pengawasan titik panas batubara)."),
        ("5. Identifikasi Kendala Pengelolaan Berkas Eksisting: ", True, "Menemukan kendala operasional bahwa data teknis 150 kamera masih tercatat secara parsial di berbagai file spreadsheet terpisah tanpa adanya dasbor metrik ketersediaan jaringan, serta proses kompilasi Laporan PM bulanan yang memakan waktu berhari-hari."),
        ("6. Pengembangan Perangkat Lunak Solusi: ", True, "Merancang dan membangun aplikasi web terpadu 'Sistem Inventarisasi dan Otomasi Pelaporan Preventive Maintenance CCTV' menggunakan framework Laravel 11 dan basis data MySQL guna mengotomasi manajemen inventaris dan penerbitan laporan berkala.")
    ]
    for jdl, bld, txt in kegiatan_items:
        add_rich_p([(jdl, bld, False), (txt, False, False)], space_before=2, space_after=4, left_indent=0.5)

    # -------------------------------------------------------------------------
    # 3.3 PEMBAHASAN HASIL MAGANG DAN ANALISIS PERMASALAHAN OPERASIONAL
    # -------------------------------------------------------------------------
    add_p("3.3 Pembahasan Hasil Magang dan Analisis Permasalahan Operasional", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Pelaksanaan magang di unit IT Operations PTBA memberikan pemahaman komprehensif mengenai dinamika infrastruktur telekomunikasi dan pengawasan multimedia di industri pertambangan. Beberapa hasil evaluasi dan pembahasan teknis meliputi:",
        first_line_indent=1.0
    )

    add_rich_p([
        ("1. Paradigma Status Terverifikasi (Verified Status vs Network Ping): ", True, False),
        ("Dalam operasional surveillance di tambang batubara terbuka, ketersediaan jaringan (ICMP Ping) tidak dapat dijadikan tolok ukur tunggal bahwa kamera beroperasi optimal. Sebuah kamera pengawas dapat merespons paket ping dengan latensi rendah (round-trip time normal), namun secara fungsional multimedia tayangan videonya buram atau gelap total akibat lensa optik tertutup debu batubara pekat. Oleh sebab itu, sistem monitoring yang dibangun menerapkan konsep 'Verified Status' (Status Terverifikasi) yang dicatat dan diperbarui berdasarkan hasil inspeksi fisik langsung oleh teknisi lapangan, bukan sekadar deteksi soket jaringan otomatis.", False, False)
    ], space_before=2, space_after=4, left_indent=0.5)

    add_rich_p([
        ("2. Karakteristik Beban Bandwidth dan Efisiensi Kompresi Video: ", True, False),
        ("Pengoperasian 150 unit kamera video secara serempak menimbulkan lalu lintas data masif pada jaringan backbone serat optik PTBA. Pemanfaatan standar kompresi video modern (H.265 / HEVC) pada kamera generasi baru mampu mereduksi kebutuhan bandwidth hingga 50% dibandingkan codec H.264 lama tanpa menurunkan kualitas visual rekaman, sehingga menjaga stabilitas transmisi data streaming ke server penyimpanan SAN Storage.", False, False)
    ], space_before=2, space_after=4, left_indent=0.5)

    add_rich_p([
        ("3. Redundansi Failover Server Video Management: ", True, False),
        ("Penerapan sistem kluster Rose Replicator Plus antara Host Server (239) dan Standby Server (240) memastikan bahwa apabila host server mengalami gangguan hardware atau pemeliharaan sistem, seluruh layanan penerimaan stream video dan database HikCentral secara otomatis dialihkan ke standby server dalam waktu singkat, sehingga mencegah terjadinya data loss pada rekaman bukti operasional tambang.", False, False)
    ], space_before=2, space_after=4, left_indent=0.5)

    add_rich_p([
        ("4. Efisiensi Pelaporan Pemeliharaan Berkala dari Hari ke Menit: ", True, False),
        ("Kompilasi berkas Laporan Preventive Maintenance (PM) bulanan setebal puluhan halaman yang sebelumnya menyita waktu kerja 3 hingga 5 hari berhasil dipangkas menjadi kurang dari 1 menit. Aplikasi web yang dikembangkan mampu menarik seluruh data teknis, memfilter 24 unit kamera thermal dan 126 kamera biasa, menyertakan foto snapshot visual aktual, serta menyusun tabel rekapitulasi log pemeliharaan ke dalam format siap cetak A4.", False, False)
    ], space_before=2, space_after=4, left_indent=0.5)

    # -------------------------------------------------------------------------
    # 3.4 DESKRIPSI PROJECT/PRODUK (ARSITEKTUR JARINGAN, VMS, DAN SISTEM MONITORING)
    # -------------------------------------------------------------------------
    add_p("3.4 Deskripsi Project/Produk (Arsitektur Jaringan, VMS, dan Sistem Monitoring)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Project yang dikembangkan selama masa magang adalah 'Sistem Inventarisasi dan Otomasi Pelaporan Preventive Maintenance CCTV pada IT Operations PT Bukit Asam Tbk'. Perangkat lunak ini bertindak sebagai network operations management tool berbasis web yang memadukan manajemen data aset perangkat jaringan kamera dengan otomasi pelaporan pemeliharaan berkala.",
        first_line_indent=1.0
    )

    add_p(
        "Aplikasi dibangun menggunakan pola arsitektur Model-View-Controller (MVC) pada kerangka kerja Laravel 11. Arsitektur sistem memisahkan logika pengelolaan data (Model Eloquent), pemrosesan bisnis dan transmisi data (Controller & Services), serta antarmuka visual dinamis (Blade Templates) sebagaimana divisualisasikan pada Gambar 3.3.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_6_mvc_architecture.png", "Gambar 3.3 Pola Arsitektur Model-View-Controller (MVC) pada Sistem Monitoring", width_cm=13.0)

    add_p(
        "Pemodelan interaksi fungsional antara pengguna dan sistem dituangkan ke dalam Use Case Diagram pada Gambar 3.4. Aktor sistem terdiri atas Teknisi IT Operations yang bertugas memperbarui status jaringan dan mencetak laporan, serta Supervisor IT yang memantau ketersediaan perangkat melalui dasbor eksekutif.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_1_usecase.png", "Gambar 3.4 Use Case Diagram Sistem Monitoring & Inventarisasi CCTV PTBA", width_cm=13.0)

    add_p(
        "Alur kerja pembaruan cepat (Quick Update) status operasional perangkat kamera dimodelkan pada Activity Diagram Gambar 3.5, sementara alur kerja kompilasi dan penjanaan dokumen resmi Laporan PM berstandar media cetak A4 dimodelkan pada Gambar 3.6.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_2_activity_quickupdate.png", "Gambar 3.5 Activity Diagram Pembaruan Cepat (Quick Update) Status Perangkat Kamera", width_cm=11.5)
    add_figure("doc_images/gambar_3_3_activity_report.png", "Gambar 3.6 Activity Diagram Otomasi Penjanaan Laporan Preventive Maintenance", width_cm=11.5)

    # -------------------------------------------------------------------------
    # 3.5 SPESIFIKASI KEBUTUHAN SISTEM DAN PARAMETER MULTIMEDIA (RESOLUSI, IP, & CODEC)
    # -------------------------------------------------------------------------
    add_p("3.5 Spesifikasi Kebutuhan Sistem dan Parameter Multimedia (Resolusi, IP, & Codec)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Dalam lingkup keilmuan Teknik Multimedia dan Jaringan (TMJ), perancangan sistem pengawasan video menuntut keterpaduan parameter transmisi jaringan komunikasi data dan spesifikasi multimedia streaming. Parameter teknis IP Surveillance PTBA dirangkum pada Tabel 3.1 berikut.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.1 Parameter Multimedia Streaming dan Jaringan IP Surveillance PTBA", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_params = ["Parameter Teknis", "Kamera Biasa (126 Unit)", "Kamera Thermal & PTZ (24 Unit)"]
    rows_params = [
        ["Tipe Sensor", "CMOS Progressive Scan Optical", "Vanadium Oxide Uncooled Focal Plane Arrays (Thermal) + Optical PTZ"],
        ["Fungsi Operasional", "Pengawasan visual keamanan area kerja", "Monitoring radiometrik suhu batubara (> 60°C) & patroli sudut fleksibel"],
        ["Resolusi Video", "Full HD (1920 x 1080) / 4 MP", "Thermal: 384 x 288 (Upscaled) | Optical PTZ: Full HD 1080p"],
        ["Standar Kompresi", "H.264 / H.265 (High Efficiency Video Coding)", "H.264 / H.265 Dual-Stream"],
        ["Frame Rate (FPS)", "25 fps (Real-time video PAL)", "25 fps Optical / 25 fps Thermal Stream"],
        ["Protokol Streaming", "RTSP (Real-Time Streaming Protocol), ONVIF Profile S", "RTSP, ONVIF Profile S/G, ISAPI Hikvision"],
        ["Pengalamatan Jaringan", "IPv4 Private (Subnet 10.3.x.x, /24 per area)", "IPv4 Private Dedicated VLAN Tambang (10.3.2.x, 10.3.3.x, 10.3.5.x)"],
        ["Catu Daya (Powering)", "PoE IEEE 802.3af (15.4 W)", "PoE+ IEEE 802.3at (30 W) / High-PoE untuk motor gerak PTZ"],
        ["Media Transmisi", "UTP Cat6 (Edge) + Single Mode FO (Backbone)", "Shielded STP Outdoor + Single Mode FO Armor Tambang"]
    ]
    add_table_styled(headers_params, rows_params, [3.5, 5.0, 5.5])

    add_p(
        "Berdasarkan parameter operasional di atas, didefinisikan kebutuhan fungsional perangkat lunak sistem monitoring dan pelaporan PM CCTV pada Tabel 3.2.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.2 Kebutuhan Fungsional Sistem Monitoring dan Pelaporan PM CCTV", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_1 = ["Kode", "Kebutuhan Fungsional", "Deskripsi Fitur / Layanan Sistem"]
    rows_3_1 = [
        ["SKF-01", "Dasbor Ketersediaan Jaringan", "Menampilkan ringkasan eksekutif total kamera (150 unit), status online, offline, availability rate %, serta panel peringatan kamera padam."],
        ["SKF-02", "Inventarisasi Berbasis Tab", "Menyajikan data dalam 3 tab: 'Semua Kamera' (150 unit), 'Kamera Biasa' (126 unit), dan 'Kamera Thermal & PTZ' (24 unit berurutan mutlak)."],
        ["SKF-03", "Pencarian Multi-Parameter", "Pencarian dinamis case-insensitive berdasarkan nama kamera, alamat IP (IPv4), maupun lokasi/area penempatan."],
        ["SKF-04", "Penyaringan & Pengurutan Alfabetis", "Menyaring status operasional serta menyortir lokasi dan nama kamera dari A-Z menggunakan standardisasi query database."],
        ["SKF-05", "Manajemen Data Kamera (CRUD)", "Memfasilitasi tambah, edit data teknis, upload foto snapshot inspeksi, dan hapus kamera melalui form modal interaktif."],
        ["SKF-06", "Pembaruan Cepat (Quick Update)", "Memperbarui status dan rate ketersediaan langsung dari baris tabel menggunakan teknologi AJAX tanpa reload."],
        ["SKF-07", "Impor Data Cerdas (Smart Import)", "Mengimpor data massal dari file Excel lapangan dengan algoritma intelligent column mapping yang otomatis mencocokkan kolom."],
        ["SKF-08", "Manajemen Log Aktivitas Teknisi", "Mencatat kronologi pemeliharaan teknisi lapangan (nama personil, tanggal kegiatan, uraian teknis, dan periode bulan)."],
        ["SKF-09", "Otomasi Laporan PM Siap Cetak", "Menghasilkan dokumen resmi Laporan PM berstandar A4 yang mencakup cover, ringkasan eksekutif, tabel pemeliharaan 5.1 & 5.2 dengan snapshot kamera, dan log kegiatan."],
        ["SKF-10", "Integrasi Snapshot Otomatis", "Menyediakan endpoint REST API dan bot penangkap snapshot untuk sinkronisasi snapshot live view kamera dari HikCentral VMS."]
    ]
    add_table_styled(headers_3_1, rows_3_1, [2.0, 4.0, 8.0])

    add_p(
        "Kebutuhan non-fungsional sistem mencakup respons waktu muat halaman di bawah 2 detik, keamanan terhadap serangan CSRF dan XSS, integritas basis data dengan prinsip transaksi ACID, kemudahan penggunaan (usability) dengan desain tata letak responsif, serta presisi format dokumen cetak berbasis media A4 portrait.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.3 Spesifikasi Lingkungan Perangkat Keras dan Perangkat Lunak Pengembangan", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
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
    # 3.6 PERANCANGAN BASIS DATA DAN ALUR SISTEM (ERD, SEQUENCE, & ANTARMUKA)
    # -------------------------------------------------------------------------
    add_p("3.6 Perancangan Basis Data dan Alur Sistem (ERD, Sequence, & Antarmuka)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Perancangan sistem memvisualisasikan struktur basis data, runtutan interaksi antar-objek, dan tata letak antarmuka pengguna (UI/UX) sebelum tahap implementasi kode program dilakukan.",
        first_line_indent=1.0
    )

    # 3.6.1 Desain Basis Data
    add_p("3.6.1 Desain Basis Data (Entity Relationship Diagram & Kamus Data)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=11)
    add_p(
        "Basis data relasional sistem tersusun atas dua entitas utama: entitas cctv_devices yang menyimpan konfigurasi pengalamatan IP dan kondisi fisik 150 kamera, serta entitas activity_logs yang mendokumentasikan rekaman tindakan pemeliharaan teknisi lapangan (Gambar 3.7).",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_5_erd.png", "Gambar 3.7 Entity Relationship Diagram (ERD) Basis Data Sistem Monitoring CCTV", width_cm=13.0)

    add_p("Tabel 3.4 Skema Kamus Data Tabel cctv_devices", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_3 = ["Nama Kolom", "Tipe Data", "Panjang", "Keterangan / Constraint"]
    rows_3_3 = [
        ["id", "BIGINT", "20", "Primary Key, Auto Increment, Not Null"],
        ["camera_name", "VARCHAR", "100", "Nama identitas unit kamera CCTV, Not Null"],
        ["ip_address", "VARCHAR", "100", "Alamat IP jaringan (IPv4 Layer 3), Non-unique, Not Null"],
        ["area_zone", "VARCHAR", "100", "Nama lokasi / zona penempatan kamera, Not Null"],
        ["device_model", "VARCHAR", "100", "Model perangkat keras kamera Hikvision, Nullable"],
        ["camera_type", "ENUM", "'Biasa','Thermal'", "Kategori fungsional kamera, Default 'Biasa', Not Null"],
        ["status", "ENUM", "'Online','Offline'", "Status operasional terverifikasi, Default 'Online', Not Null"],
        ["last_checked", "VARCHAR", "50", "Persentase ketersediaan / waktu cek terakhir, Default '100%'"],
        ["image_path", "VARCHAR", "255", "Direktori penyimpanan foto snapshot kamera, Nullable"],
        ["created_at, updated_at", "TIMESTAMP", "-", "Waktu pembuatan dan modifikasi record data kamera"]
    ]
    add_table_styled(headers_3_3, rows_3_3, [3.0, 2.5, 2.5, 6.0])

    add_p("Tabel 3.5 Skema Kamus Data Tabel activity_logs", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_4 = ["Nama Kolom", "Tipe Data", "Panjang", "Keterangan / Constraint"]
    rows_3_4 = [
        ["id", "BIGINT", "20", "Primary Key, Auto Increment, Not Null"],
        ["technician_name", "VARCHAR", "255", "Nama teknisi / personil pelaksana kegiatan PM, Not Null"],
        ["activity_date", "DATE", "-", "Tanggal pelaksanaan inspeksi fisik / perbaikan, Not Null"],
        ["activity_description", "TEXT", "-", "Deskripsi rinci tindakan teknis pemeliharaan, Not Null"],
        ["remarks", "TEXT", "-", "Catatan evaluasi / hasil akhir pemeliharaan, Nullable"],
        ["period", "VARCHAR", "100", "Periode bulan dan tahun laporan PM, Nullable"],
        ["created_at, updated_at", "TIMESTAMP", "-", "Waktu pencatatan log kegiatan teknisi"]
    ]
    add_table_styled(headers_3_4, rows_3_4, [3.5, 2.5, 2.5, 5.5])

    # 3.6.2 Desain Sequence Diagram
    add_p("3.6.2 Desain Sequence Diagram", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=11)
    add_p(
        "Sequence Diagram pada Gambar 3.8 mendeskripsikan pertukaran pesan antar-objek saat teknisi memperbarui status kamera secara instan dari antarmuka tabel menggunakan JavaScript Fetch API tanpa memuat ulang seluruh halaman web.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_4_sequence_quickupdate.png", "Gambar 3.8 Sequence Diagram Pembaruan Cepat (Quick Update) Status Perangkat Kamera", width_cm=13.0)

    # 3.6.3 Desain Antarmuka Pengguna (UI)
    add_p("3.6.3 Desain Antarmuka Pengguna (UI / Mockup)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=11)
    add_p(
        "Antarmuka aplikasi dirancang mengadopsi palet warna korporat PT Bukit Asam Tbk (Navy Blue dan aksen oranye). Gambar 3.9 memperlihatkan desain Dasbor Monitoring Ketersediaan Jaringan, Gambar 3.10 memperlihatkan antarmuka Tabel Inventarisasi CCTV dengan tab kiri, Gambar 3.11 memperlihatkan formulir modal tambah/ubah kamera, Gambar 3.12 memperlihatkan antarmuka log aktivitas pemeliharaan, dan Gambar 3.13 memperlihatkan format cetak dokumen resmi Laporan PM berstandar kertas A4.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_7_dashboard.png", "Gambar 3.9 Desain Antarmuka Dasbor Ketersediaan Jaringan CCTV", width_cm=13.5)
    add_figure("doc_images/gambar_3_8_inventaris_tab.png", "Gambar 3.10 Desain Antarmuka Tabel Inventarisasi CCTV dengan Tabbed-View", width_cm=13.5)
    add_figure("doc_images/gambar_3_9_modal_tambah.png", "Gambar 3.11 Desain Formulir Modal Tambah/Ubah Data Kamera & Upload Snapshot", width_cm=13.0)
    add_figure("doc_images/gambar_3_10_log_aktivitas.png", "Gambar 3.12 Desain Halaman Log Aktivitas Pemeliharaan Teknisi Lapangan", width_cm=13.5)
    add_figure("doc_images/gambar_3_11_laporan_pm_cetak.png", "Gambar 3.13 Format Dokumen Laporan Preventive Maintenance Resmi Standar Cetak A4", width_cm=13.5)

    # -------------------------------------------------------------------------
    # 3.7 IMPLEMENTASI SISTEM MONITORING DAN OTOMASI PELAPORAN PM CCTV
    # -------------------------------------------------------------------------
    add_p("3.7 Implementasi Sistem Monitoring dan Otomasi Pelaporan PM CCTV", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Tahap implementasi merealisasikan rancangan perangkat lunak ke dalam kode program fungsional pada lingkungan pengembangan intranet PT Bukit Asam Tbk. Tahapan implementasi meliputi:",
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
    # 3.8 PENGUJIAN DAN PEMBAHASAN (BLACK BOX TESTING, EVALUASI KINERJA, DAN KENDALA)
    # -------------------------------------------------------------------------
    add_p("3.8 Pengujian dan Pembahasan (Black Box Testing, Evaluasi Kinerja, dan Kendala)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    add_p(
        "Pengujian perangkat lunak dilakukan menggunakan metode Black Box Testing untuk menguji fungsionalitas sistem dari sudut pandang pengguna akhir (teknisi dan supervisor) tanpa mengevaluasi struktur kode internal. Hasil pengujian fungsional dirangkum pada Tabel 3.6.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.6 Hasil Pengujian Fungsionalitas Sistem (Black Box Testing)", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_5 = ["No", "Skenario Pengujian", "Aksi / Masukan", "Hasil yang Diharapkan", "Hasil Aktual", "Kesimpulan"]
    rows_3_5 = [
        ["1", "Pengujian Dasbor", "Membuka URL /", "Menampilkan metrik 150 kamera, chart online rate, dan tabel kamera offline.", "Tampil sesuai dengan data riil database.", "Valid"],
        ["2", "Pemisahan Tab Inventaris", "Mengklik tab 'Semua', 'Biasa', dan 'Thermal'", "Menampilkan data sesuai filter kategori (150, 126, dan 24 unit).", "Data terfilter rapi sesuai tab yang dipilih.", "Valid"],
        ["3", "Pencarian Multi-Parameter", "Memasukkan kata kunci 'Banko' atau IP pada search box", "Tabel menyaring baris kamera yang cocok secara case-insensitive.", "Data tersaring akurat seketika.", "Valid"],
        ["4", "Pembaruan Cepat (Quick Update)", "Mengubah dropdown status kamera dari Online ke Offline", "Nilai tersimpan di database via AJAX, badge warna berubah tanpa reload.", "Tersimpan seketika dan badge berubah merah.", "Valid"],
        ["5", "Tambah / Edit Kamera", "Mengisi formulir modal dan mengunggah foto snapshot", "Data kamera baru tersimpan dan foto tersimpan di public/images/cameras/.", "Data tersimpan dan foto muncul di tabel.", "Valid"],
        ["6", "Impor Excel Cerdas", "Mengunggah file spreadsheet kamera eksternal", "Algoritma mencocokkan kolom secara cerdas dan menyimpan data kamera.", "Data berhasil diekstrak dan masuk ke database.", "Valid"],
        ["7", "Kelola Log Aktivitas", "Memasukkan catatan kegiatan pemeliharaan teknisi", "Catatan tersimpan ke tabel activity_logs terkelompok per periode.", "Data tersimpan dan tampil kronologis.", "Valid"],
        ["8", "Cetak Laporan PM Resmi", "Mengklik 'Cetak PDF' pada menu Laporan PM", "Membuka halaman print layout A4 dan memicu dialog window.print().", "Dokumen A4 terformat presisi siap cetak/save PDF.", "Valid"],
        ["9", "Upload Snapshot API", "Bot mengirimkan gambar snapshot ke /api/cctv/upload-snapshot", "Gambar tersimpan dan langsung terasosiasi ke kamera bersangkutan.", "Snapshot kamera otomatis terbarui di laporan.", "Valid"]
    ]
    add_table_styled(headers_3_5, rows_3_5, [1.0, 3.0, 3.0, 3.5, 3.5, 1.5])

    # Pembahasan Evaluasi Kinerja (Discussion)
    add_p("Pembahasan dan Evaluasi Kinerja (Discussion)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=8, space_after=4, size=11)
    add_p(
        "Berdasarkan hasil pengujian Black Box Testing pada Tabel 3.6, seluruh fitur sistem memperoleh hasil 100% Valid. Dari evaluasi penerapannya pada unit IT Operations PTBA, diperoleh capaian kinerja operasional sebagai berikut:",
        first_line_indent=1.0
    )

    disc_items = [
        ("a. Peningkatan Efisiensi Waktu Pemeliharaan: ", True, "Proses rekapitulasi data inventaris dan penerbitan Laporan Preventive Maintenance resmi terpangkas drastis dari 3–5 hari kerja menjadi di bawah 1 menit, sehingga teknisi dapat mengalokasikan waktu lebih banyak untuk inspeksi fisik keandalan jaringan di lapangan tambang."),
        ("b. Presisi Urutan Monitoring Kamera Suhu Timbunan Batubara: ", True, "Sebanyak 24 kamera thermal yang memantau titik-titik rawan kebakaran spontan (self-combustion) batubara berhasil dikunci pada urutan mutlak 8 area x 3 kamera secara konsisten pada antarmuka web maupun hasil cetak dokumen."),
        ("c. Penghematan Sumber Daya Server (Low Footprint): ", True, "Pembangunan modul mandiri SimpleExcelWriter dan SimpleExcelReader terbukti sangat efisien, mampu memproses 150 baris data spreadsheet hanya dengan konsumsi memori di bawah 15 MB, jauh lebih ringan dibandingkan pustaka pihak ketiga.")
    ]
    for jd, bd, tx in disc_items:
        add_rich_p([(jd, bd, False), (tx, False, False)], space_before=2, space_after=4, left_indent=0.5)

    # Kendala dan Solusi
    add_p("Kendala Operasional Jaringan Tambang dan Solusi Penanganannya", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=8, space_after=4, size=11)
    add_p(
        "Selama proses pelaksanaan magang dan pengembangan sistem, dijumpai beberapa kendala teknis dan operasional yang berhasil diatasi melalui solusi sistematis:",
        first_line_indent=1.0
    )

    kendala_items = [
        ("1. Kendala Inkonsistensi Header File Excel Lapangan: ", True, "Data kamera dari tim teknisi memiliki variasi penamaan kolom (misal: 'IP', 'Alamat IP', atau 'IP Address'). Solusi: Dibangun algoritma intelligent column mapping pada SimpleExcelReader yang menghitung bobot kemiripan kata kunci (string scoring) sehingga sistem otomatis mendeteksi kolom yang sesuai tanpa membatasi format input pengguna."),
        ("2. Kendala Lingkungan Berdebu Ekstrem Tambang Batubara: ", True, "Kamera di area crusher dan open-pit sering kali masih merespons ping jaringan (ICMP normal) namun pandangannya buram tertutup debu pekat batubara. Solusi: Menerapkan konsep 'Verified Status', di mana status operasional diverifikasi berkala oleh teknisi lapangan secara langsung melalui fitur Quick Update, bukan mengandalkan deteksi ping otomatis."),
        ("3. Kendala Tata Letak Cetak Halaman Dokumen A4: ", True, "Pencetakan dokumen web ke kertas fisik kerap kali menghasilkan pemotongan tabel atau foto di perbatasan halaman. Solusi: Menggunakan standar CSS Paged Media (@page { size: A4 portrait; margin: 0; }) dengan pembagian kontainer kaku per lembar halaman (page-sheet), sehingga dokumen tampil simetris dan rapi saat dicetak atau disimpan sebagai PDF."),
        ("4. Kendala Bandwidth Aliran Video di Jaringan Tambang: ", True, "Transmisi 150 aliran video IP Camera beresolusi tinggi berpotensi membebani switch distribusi dan jalur fiber optic. Solusi: Mengoptimalkan penggunaan codec kompresi video H.265 (HEVC) pada perangkat kamera serta menggunakan kompresi gambar berkualitas tinggi pada modul bot penangkap snapshot agar tidak membebani jaringan intranet saat sinkronisasi laporan.")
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
            alt_path = os.path.join(dir_name, f"{base_name}_TMJ{ext}")
            doc.save(alt_path)
            print(f"File locked. Saved to alternate path: {alt_path}")

if __name__ == "__main__":
    paths = [
        r"D:\laporan\BAB_3_Hasil_Pelaksanaan_Magang.docx",
        r"D:\laporan\BAB_3_Laporan_PKL_Bergambar.docx",
        r"C:\Users\ravi\.gemini\antigravity-ide\scratch\ptba-cctv-report\BAB_3_Hasil_Pelaksanaan_Magang.docx",
        r"C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\BAB_3_Hasil_Pelaksanaan_Magang.docx"
    ]
    create_bab3_tmj_document(paths)

