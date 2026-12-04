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

def create_bab3_document(output_paths):
    doc = docx.Document()

    # Set Margins (Top: 3 cm, Bottom: 3 cm, Left: 4 cm, Right: 3 cm)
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
    # JUDUL BAB
    # =========================================================================
    add_p("BAB III", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=12, space_after=3, size=14)
    add_p("PERANCANGAN DAN PEMBUATAN WEB", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=0, space_after=18, size=14)

    # 3.1 ANALISIS SISTEM
    add_p("3.1 Analisis Sistem", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    # 3.1.1 Analisis Masalah dan Solusi Terpilih
    add_p("3.1.1 Analisis Masalah dan Solusi Terpilih", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    
    add_p(
        "Unit IT Operations & Infrastructure pada Divisi Teknologi Informasi PT Bukit Asam Tbk bertanggung jawab terhadap kelancaran operasional 150 unit kamera pengawas (IP Camera) yang tersebar di seluruh area penambangan terbuka, fasilitas peremukan batubara, jalur stockpile, serta gedung perkantoran. Seluruh perangkat kamera tersebut terbagi menjadi 126 unit Kamera Biasa (Regular Surveillance Camera) dan 24 unit Kamera Thermal & PTZ yang memantau titik-titik krusial seperti potensi kebakaran spontan batubara (self-combustion). Berdasarkan observasi dan wawancara dengan pembimbing lapangan serta teknisi IT, ditemukan kendala utama bahwa pengelolaan data teknis inventarisasi perangkat dan rekapitulasi Laporan Pemeliharaan Berkala (Preventive Maintenance / PM) masih dilakukan secara konvensional menggunakan beberapa dokumen lembar sebar (spreadsheet) terpisah.",
        first_line_indent=1.0
    )

    add_p(
        "Pengelolaan manual berbasis spreadsheet menimbulkan beberapa kelemahan kritis: (1) data teknis 150 kamera tersebar di berbagai berkas terpisah tanpa adanya standarisasi penamaan dan pengurutan data terpusat; (2) teknisi harus menyalin dan merapikan data satu per satu setiap akhir bulan untuk menyusun Laporan Preventive Maintenance resmi, yang membutuhkan waktu berhari-hari serta rentan terhadap kesalahan manusia (human error); dan (3) ketiadaan dasbor pemantauan ringkas untuk melihat tingkat ketersediaan (availability rate) dan mendeteksi secara cepat kamera yang membutuhkan tindakan perbaikan.",
        first_line_indent=1.0
    )

    add_rich_p([
        ("Untuk mengatasi permasalahan tersebut, dirancang dan dibangun sebuah aplikasi berbasis web dengan arsitektur ", False, False),
        ("Model-View-Controller (MVC) ", True, False),
        ("menggunakan framework ", False, False),
        ("Laravel ", True, False),
        ("dan basis data ", False, False),
        ("MySQL", True, False),
        (". Sistem ini mengintegrasikan seluruh data aset 150 unit kamera ke dalam satu basis data terpusat, menyediakan dasbor pemantauan performa real-time, memfasilitasi pembaruan cepat (", False, False),
        ("quick update", False, True),
        (") status operasional berbasis verifikasi fisik teknisi di lapangan, menyediakan fitur impor dan ekspor data ke format berkas Microsoft Excel (.xlsx murni), serta mengotomasi penerbitan dokumen resmi ", False, False),
        ("Laporan Preventive Maintenance ", True, False),
        ("berstandar format cetak A4 siap tanda tangan.", False, False)
    ], first_line_indent=1.0)

    # 3.1.2 Analisis Kebutuhan Fungsional
    add_p("3.1.2 Analisis Kebutuhan Fungsional", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Kebutuhan fungsional mendefinisikan kapabilitas, proses, dan layanan yang harus disediakan oleh sistem informasi inventarisasi dan pelaporan PM CCTV ini bagi pengguna akhir (teknisi IT dan supervisor). Analisis kebutuhan fungsional disusun secara sistematis pada Tabel 3.1 berikut.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.1 Kebutuhan Fungsional Sistem Inventarisasi dan Pelaporan PM CCTV", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_1 = ["Kode", "Nama Kebutuhan Fungsional", "Deskripsi Fitur / Layanan Sistem"]
    rows_3_1 = [
        ["SKF-01", "Dasbor Ringkasan Aset", "Menampilkan ringkasan eksekutif total kamera (150 unit), jumlah kamera online, offline, rasio ketersediaan (online rate %), serta panel peringatan dini kamera padam."],
        ["SKF-02", "Inventarisasi Berbasis Tab", "Menyajikan data inventaris dalam 3 tab navigasi terpisah: 'Semua Kamera' (150 unit), 'Kamera Biasa' (126 unit), dan 'Kamera Thermal & PTZ' (24 unit berurutan mutlak)."],
        ["SKF-03", "Pencarian Multi-Parameter", "Menyediakan fungsi pencarian dinamis case-insensitive berdasarkan nama kamera, alamat IP (IPv4), maupun lokasi/area penempatan."],
        ["SKF-04", "Penyaringan & Pengurutan Alfabetis", "Menyaring data berdasarkan status (Semua, Online, Offline) dan menyortir lokasi serta nama kamera secara alfabetis A-Z menggunakan standardisasi query database."],
        ["SKF-05", "Manajemen Data Kamera (CRUD)", "Memfasilitasi penambahan, pengubahan data teknis (IP, lokasi, model, tipe, status), pengunggahan foto snapshot bukti inspeksi, serta penghapusan data kamera melalui modal pop-up interaktif."],
        ["SKF-06", "Pembaruan Cepat (Quick Update)", "Memungkinkan teknisi memperbarui status (Online/Offline), tingkat keandalan (rate %), dan atribut kamera langsung dari baris tabel menggunakan teknologi AJAX tanpa memuat ulang halaman."],
        ["SKF-07", "Ekspor Berkas Excel (.xlsx)", "Mengekspor seluruh data inventaris kamera ke dalam berkas resmi spreadsheet Microsoft Excel (.xlsx murni) lengkap dengan header institusi PTBA secara dinamis."],
        ["SKF-08", "Impor Data Cerdas (Smart Import)", "Mengimpor data massal dari file Excel (.xlsx/.csv) dilengkapi algoritma intelligent column mapping yang otomatis mendeteksi kolom nama, IP, area, dan status."],
        ["SKF-09", "Manajemen Log Aktivitas Teknisi", "Mencatat riwayat pekerjaan pemeliharaan teknisi lapangan (nama personil, tanggal kegiatan, uraian teknis, catatan hasil, dan periode bulan) yang terarsip secara historis."],
        ["SKF-10", "Otomasi Laporan PM Siap Cetak", "Menghasilkan format dokumen Laporan Preventive Maintenance resmi berstandar A4 yang mencakup cover korporat, ringkasan eksekutif, bab pemeliharaan, matriks monitoring 5.1 & 5.2 dengan snapshot kamera, serta log aktivitas teknisi."],
        ["SKF-11", "Integrasi Snapshot Otomatis", "Menyediakan endpoint API dan kompatibilitas bot (Selenium/Bookmarklet) untuk memperbarui dan mengunggah snapshot tayangan langsung kamera dari HikCentral VMS."]
    ]
    add_table_styled(headers_3_1, rows_3_1, [2.0, 4.0, 8.0])

    # 3.1.3 Analisis Kebutuhan Non-Fungsional
    add_p("3.1.3 Analisis Kebutuhan Non-Fungsional", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Kebutuhan non-fungsional menitikberatkan pada karakteristik operasional, kualitas perangkat lunak, keandalan, dan aspek keamanan sistem, yang meliputi:",
        first_line_indent=1.0
    )
    non_fungsional_items = [
        ("a. Aspek Performa (Performance): ", True, "Sistem memiliki waktu respons pemuatan halaman rata-rata di bawah 2 detik untuk kueri 150 data kamera berkat implementasi penomoran halaman (pagination) dan optimasi query indeks basis data."),
        ("b. Aspek Keamanan (Security): ", True, "Dilengkapi proteksi terhadap Cross-Site Scripting (XSS) melalui Blade templating automatic escaping, pencegahan Cross-Site Request Forgery (CSRF) menggunakan token acak pada setiap form transaksi POST/DELETE, serta sanitasi ketat pada berkas unggahan gambar dan dokumen Excel."),
        ("c. Aspek Keandalan dan Integritas Data (Reliability & Integrity): ", True, "Mempertahankan integritas relasional basis data dengan constraint ACID, serta menyediakan error handling (blok try-catch) pada modul pembacaan file Excel guna mencegah kegagalan aplikasi akibat format file yang korup."),
        ("d. Aspek Kemudahan Penggunaan (Usability): ", True, "Antarmuka dirancang bersih, intuitif, dan responsif dengan navigasi tab kiri yang ergonomis, mengadopsi palet warna identitas korporat PT Bukit Asam Tbk (Navy Blue dan sentuhan aksen oranye tambang)."),
        ("e. Aspek Portabilitas dan Standarisasi Cetak: ", True, "Antarmuka modul cetak laporan dirancang presisi berbasis CSS Paged Media (@page { size: A4 portrait; margin: 0; }) sehingga tampilan pada layar peramban identik dengan hasil cetak fisik kertas A4 atau konversi PDF.")
    ]
    for judul, bold_flag, isi in non_fungsional_items:
        add_rich_p([(judul, bold_flag, False), (isi, False, False)], space_before=2, space_after=4, left_indent=0.5)

    # 3.1.4 Lingkungan Pengembangan dan Spesifikasi Sistem
    add_p("3.1.4 Lingkungan Pengembangan dan Spesifikasi Sistem", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Pengembangan sistem inventarisasi dan otomasi pelaporan PM CCTV ini didukung oleh perangkat keras dan perangkat lunak yang memadai guna memastikan kestabilan pengujian lokal maupun penerapan pada intranet perusahaan. Spesifikasi lingkungan pengembangan dirangkum pada Tabel 3.2.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.2 Spesifikasi Lingkungan Perangkat Lunak dan Perangkat Keras Pengembangan", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_2 = ["Kategori", "Komponen", "Spesifikasi / Versi Lingkungan"]
    rows_3_2 = [
        ["Perangkat Keras", "Processor (CPU)", "AMD Ryzen 7 5700U / Intel Core i5 Generasi ke-11 ke atas"],
        ["Perangkat Keras", "Memori RAM", "16 GB DDR4 (Minimal 8 GB)"],
        ["Perangkat Keras", "Penyimpanan (Storage)", "512 GB SSD NVMe M.2"],
        ["Perangkat Keras", "Layar Monitor", "Resolusi Full HD (1920 x 1080 piksel)"],
        ["Perangkat Lunak", "Sistem Operasi", "Microsoft Windows 11 64-bit / Linux Ubuntu 22.04 LTS"],
        ["Perangkat Lunak", "Bahasa Pemrograman", "PHP versi 8.2.x dan JavaScript (ECMAScript 6+)"],
        ["Perangkat Lunak", "Web Framework", "Laravel Framework versi 11.x"],
        ["Perangkat Lunak", "Basis Data (DBMS)", "MySQL Server versi 8.0 / MariaDB 10.4"],
        ["Perangkat Lunak", "Web Server", "Apache HTTP Server / Laravel Artisan Development Server"],
        ["Perangkat Lunak", "Manajer Dependensi", "Composer versi 2.7.x"],
        ["Perangkat Lunak", "Text Editor / IDE", "Visual Studio Code"],
        ["Perangkat Lunak", "Peramban Web (Browser)", "Google Chrome versi 125+ dan Microsoft Edge"]
    ]
    add_table_styled(headers_3_2, rows_3_2, [3.0, 3.5, 7.5])

    # =========================================================================
    # 3.2 PERANCANGAN SISTEM (SYSTEM MODELING)
    # =========================================================================
    add_p("3.2 Perancangan Sistem", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    # 3.2.1 Use Case Diagram
    add_p("3.2.1 Use Case Diagram", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Use Case Diagram menggambarkan fungsionalitas sistem dari sudut pandang interaksi antara pengguna (aktor) dengan kasus penggunaan (use case) yang tersedia di dalam sistem. Pada sistem ini, aktor utama adalah Teknisi IT Operations yang bertugas melakukan pendataan, pembaruan status lapangan, serta penyusunan laporan, dan Supervisor IT yang dapat meninjau statistik dasbor serta memvalidasi laporan akhir. Hubungan antarmuka use case disajikan pada Gambar 3.1.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_1_usecase.png", "Gambar 3.1 Use Case Diagram Sistem Inventarisasi dan Pelaporan PM CCTV PTBA", width_cm=13.0)

    # 3.2.2 Skenario Use Case
    add_p("3.2.2 Skenario Use Case", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Skenario use case merinci interaksi langkah demi langkah antara aktor dan sistem pada proses-proses inti aplikasi, diuraikan sebagai berikut:",
        first_line_indent=1.0
    )

    scenarios = [
        ("a. Skenario Use Case: Pembaruan Cepat Status Operasional (Quick Update)", [
            ("Aktor: ", True, "Teknisi IT Operations."),
            ("Deskripsi: ", True, "Memperbarui status kamera (Online/Offline) atau nilai rate (%) hasil inspeksi berkala teknisi di lapangan secara langsung dari baris tabel."),
            ("Kondisi Awal: ", True, "Pengguna berada pada halaman Inventaris CCTV (/cctv)."),
            ("Alur Utama: ", True, "(1) Pengguna memilih baris kamera yang ingin diperbarui; (2) Pengguna mengubah nilai dropdown status atau mengklik cell data; (3) Sistem mengirimkan permintaan AJAX POST ke endpoint /cctv/quick-update membawa parameter id, field, dan value; (4) Controller memvalidasi masukan dan memperbarui record pada model CctvDevice; (5) Sistem mengembalikan respons JSON berupa notifikasi sukses; (6) Antarmuka memperbarui tampilan visual baris kamera tanpa memuat ulang seluruh halaman."),
            ("Kondisi Akhir: ", True, "Status operasional dan rate kamera terbarui secara instan pada basis data dan antarmuka.")
        ]),
        ("b. Skenario Use Case: Ekspor Data Inventaris ke Format Excel (.xlsx)", [
            ("Aktor: ", True, "Teknisi IT Operations / Supervisor."),
            ("Deskripsi: ", True, "Mengunduh seluruh daftar inventaris 150 kamera ke dalam format lembar kerja Excel murni (.xlsx)."),
            ("Kondisi Awal: ", True, "Pengguna membuka menu Inventaris CCTV."),
            ("Alur Utama: ", True, "(1) Pengguna menekan tombol 'Ekspor Excel'; (2) Sistem memicu route /cctv/export-excel; (3) CctvController memanggil kueri terurut seluruh data CctvDevice; (4) Layanan SimpleExcelWriter memformat data ke dalam struktur OpenXML XML (.xlsx) lengkap dengan judul resmi PTBA; (5) Sistem mengalirkan binary file unduhan ke peramban pengguna; (6) Berkas tersimpan di perangkat lokal pengguna."),
            ("Kondisi Akhir: ", True, "Pengguna memperoleh berkas inventaris-cctv-ptba-lengkap.xlsx yang siap dibuka pada Microsoft Excel.")
        ]),
        ("c. Skenario Use Case: Impor Data Massal Cerdas (Smart Import)", [
            ("Aktor: ", True, "Teknisi IT Operations."),
            ("Deskripsi: ", True, "Mengunggah data inventaris banyak kamera sekaligus dari berkas spreadsheet luar."),
            ("Kondisi Awal: ", True, "Pengguna memiliki berkas Excel data kamera."),
            ("Alur Utama: ", True, "(1) Pengguna menekan tombol 'Import Excel' pada halaman inventaris; (2) Pengguna memilih berkas spreadsheet (.xlsx/.xls/.csv); (3) Sistem memproses berkas via SimpleExcelReader; (4) Sistem menjalankan algoritma pencocokan kolom cerdas berdasarkan bobot kata kunci; (5) Sistem mengekstrak baris data dan memperbarui/menambahkan data kamera ke tabel basis data; (6) Pengguna diarahkan kembali ke tabel dengan pesan rekapitulasi data yang berhasil diimpor."),
            ("Kondisi Akhir: ", True, "Data kamera terdaftar secara otomatis di sistem.")
        ]),
        ("d. Skenario Use Case: Otomasi Penerbitan dan Pencetakan Laporan PM", [
            ("Aktor: ", True, "Teknisi IT Operations / Supervisor."),
            ("Deskripsi: ", True, "Menyusun dan mencetak dokumen resmi Laporan Preventive Maintenance bulanan."),
            ("Kondisi Awal: ", True, "Data inventaris kamera dan log aktivitas pada periode bersangkutan telah terisi."),
            ("Alur Utama: ", True, "(1) Pengguna membuka menu Laporan PM (/reports); (2) Pengguna memilih periode pelaporan (misal: November 2026); (3) Pengguna menekan tombol 'Cetak PDF'; (4) Sistem membuka jendela baru (/reports/print) dan merender template blade A4 lengkap dengan cover, bab 1 hingga bab 6, tabel 5.1 & 5.2 dengan snapshot kamera, serta log kegiatan teknisi; (5) Sistem memicu kotak dialog cetak peramban (window.print()) secara otomatis; (6) Pengguna memilih simpan sebagai PDF atau cetak ke printer fisik."),
            ("Kondisi Akhir: ", True, "Dokumen laporan resmi PM berhasil diterbitkan dalam bentuk cetak fisik atau file PDF.")
        ])
    ]

    for judul_sc, items_sc in scenarios:
        add_p(judul_sc, bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=4, space_after=3, size=11)
        for label, bold_f, teks in items_sc:
            add_rich_p([(label, bold_f, False), (teks, False, False)], space_before=1, space_after=3, left_indent=0.5, size=11)

    # 3.2.3 Activity Diagram
    add_p("3.2.3 Activity Diagram", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Activity Diagram memodelkan aliran kerja (workflow) prosedural dari suatu aktivitas bisnis di dalam sistem. Pada Gambar 3.2 dan Gambar 3.3 diuraikan alur aktivitas pembaruan cepat data kamera dan proses otomasi penerbitan laporan PM.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_2_activity_quickupdate.png", "Gambar 3.2 Activity Diagram Pembaruan Cepat (Quick Update) Status Kamera", width_cm=11.5)
    add_figure("doc_images/gambar_3_3_activity_report.png", "Gambar 3.3 Activity Diagram Otomasi Penjanaan Laporan Preventive Maintenance", width_cm=11.5)

    # 3.2.4 Sequence Diagram
    add_p("3.2.4 Sequence Diagram", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Sequence Diagram memodelkan urutan interaksi pesan antar-komponen sistem dalam rentang waktu eksekusi. Gambar 3.4 mendeskripsikan runtutan pertukaran pesan saat teknisi memperbarui status kamera secara langsung dari antarmuka tabel.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_4_sequence_quickupdate.png", "Gambar 3.4 Sequence Diagram Pembaruan Cepat (Quick Update) Status Kamera", width_cm=13.0)

    # =========================================================================
    # 3.3 PERANCANGAN BASIS DATA (DATABASE DESIGN)
    # =========================================================================
    add_p("3.3 Perancangan Basis Data", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    # 3.3.1 Entity Relationship Diagram (ERD)
    add_p("3.3.1 Entity Relationship Diagram (ERD)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Perancangan basis data relasional sistem ini dirancang dengan prinsip normalisasi data tingkat ketiga (3NF) guna menghilangkan anomali redundansi data dan menjaga integritas referensial. Sistem memiliki dua entitas utama yang saling menopang operasional inventarisasi dan pelaporan PM, yaitu entitas cctv_devices yang menyimpan spesifikasi teknis dan kondisi fisik perangkat kamera, serta entitas activity_logs yang mendokumentasikan catatan kronologis pemeliharaan teknisi per periode kerja. Skema konseptual ERD disajikan pada Gambar 3.5.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_5_erd.png", "Gambar 3.5 Entity Relationship Diagram (ERD) Sistem Basis Data", width_cm=13.0)

    # 3.3.2 Struktur Fisik Tabel Basis Data
    add_p("3.3.2 Struktur Fisik Tabel Basis Data", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Spesifikasi rinci kamus data (data dictionary) dari tabel cctv_devices dan activity_logs diuraikan pada Tabel 3.3 dan Tabel 3.4 berikut.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.3 Skema Struktur Tabel Basis Data cctv_devices", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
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
        ["created_at", "TIMESTAMP", "-", "Waktu pembuatan record data kamera, Nullable"],
        ["updated_at", "TIMESTAMP", "-", "Waktu modifikasi terakhir data kamera, Nullable"]
    ]
    add_table_styled(headers_3_3, rows_3_3, [3.0, 2.5, 2.5, 6.0])

    add_p("Tabel 3.4 Skema Struktur Tabel Basis Data activity_logs", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_4 = ["Nama Kolom", "Tipe Data", "Panjang", "Keterangan / Constraint"]
    rows_3_4 = [
        ["id", "BIGINT", "20", "Primary Key, Auto Increment, Not Null"],
        ["technician_name", "VARCHAR", "255", "Nama teknisi / personil pelaksana kegiatan PM, Not Null"],
        ["activity_date", "DATE", "-", "Tanggal pelaksanaan inspeksi / perbaikan, Not Null"],
        ["activity_description", "TEXT", "-", "Deskripsi rinci tindakan teknis pemeliharaan, Not Null"],
        ["remarks", "TEXT", "-", "Catatan tambahan / hasil akhir pemeliharaan, Nullable"],
        ["period", "VARCHAR", "100", "Periode bulan dan tahun laporan PM, Nullable"],
        ["created_at", "TIMESTAMP", "-", "Waktu pencatatan log kegiatan, Nullable"],
        ["updated_at", "TIMESTAMP", "-", "Waktu perubahan terakhir log kegiatan, Nullable"]
    ]
    add_table_styled(headers_3_4, rows_3_4, [3.5, 2.5, 2.5, 5.5])

    # =========================================================================
    # 3.4 PERANCANGAN ARSITEKTUR PERANGKAT LUNAK DAN ROUTING
    # =========================================================================
    add_p("3.4 Perancangan Arsitektur Perangkat Lunak dan Routing", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    # 3.4.1 Penerapan Pola Arsitektur MVC
    add_p("3.4.1 Penerapan Pola Arsitektur Model-View-Controller (MVC)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Aplikasi dibangun menggunakan prinsip pemisahan tanggung jawab (separation of concerns) berbasis pola Model-View-Controller (MVC) yang diusung oleh Laravel 11. Arsitektur ini membagi alur kerja aplikasi ke dalam tiga lapisan utama sebagaimana divisualisasikan pada Gambar 3.6:",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_6_mvc_architecture.png", "Gambar 3.6 Pola Arsitektur Model-View-Controller (MVC) pada Sistem", width_cm=13.0)

    mvc_desc = [
        ("1. Lapisan Model (Data Layer): ", True, "Direpresentasikan oleh kelas CctvDevice.php dan ActivityLog.php yang mengimplementasikan Eloquent ORM. Model bertugas melakukan pemetaan objek ke tabel basis data, menerapkan enkapsulasi aturan bisnis, serta mendefinisikan query scope khusus (seperti scopeOrdered()) untuk menyortir data kamera secara case-insensitive menggunakan fungsi bawaan SQL LOWER()."),
        ("2. Lapisan Controller (Business Logic Layer): ", True, "Ditangani oleh CctvController.php dan ActivityLogController.php. Controller bertindak sebagai orkestrator yang menerima HTTP Request dari klien, memvalidasi integritas data masukan, mengeksekusi logika pemrosesan, memanggil model, serta menentukan representasi keluaran (rendering view Blade, JSON response untuk AJAX, atau streaming file unduhan Excel/PDF)."),
        ("3. Lapisan View (Presentation Layer): ", True, "Tersusun atas template Blade modular pada folder resources/views. View bertanggung jawab menampilkan antarmuka visual kepada pengguna melalui hierarki layout utama (layouts/app.blade.php), partial view tabel, form modal interaktif, dan halaman khusus cetak dokumen laporan (reports/print.blade.php)."),
        ("4. Lapisan Service Khusus (Utility Layer): ", True, "Untuk meminimalisir ketergantungan pada pustaka pihak ketiga berukuran besar (seperti PhpSpreadsheet yang berat pada memory footprint), dibangun modul layanan independen SimpleExcelWriter.php dan SimpleExcelReader.php. Layanan ini menyusun dan membaca berkas XML spreadsheet (.xlsx) standar OpenXML secara murni, ringan, dan cepat.")
    ]
    for jdl, b_flag, isi_txt in mvc_desc:
        add_rich_p([(jdl, b_flag, False), (isi_txt, False, False)], space_before=2, space_after=4, left_indent=0.5)

    # 3.4.2 Struktur Routing dan Endpoints
    add_p("3.4.2 Struktur Routing dan Endpoints Sistem", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Struktur penjaluran URL (routing) pada file routes/web.php menghubungkan antarmuka pengguna dan permintaan API eksternal dengan metode pengontrol yang bersesuaian. Pemetaan endpoint sistem dirangkum pada Tabel 3.5.",
        first_line_indent=1.0
    )

    add_p("Tabel 3.5 Struktur Penjaluran (Routing) dan Endpoints Aplikasi Web", bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, space_before=6, space_after=4, size=11)
    headers_3_5 = ["Metode HTTP", "URI Endpoint", "Controller & Aksi", "Deskripsi Fungsional"]
    rows_3_5 = [
        ["GET", "/", "CctvController@dashboard", "Menampilkan dasbor statistik ringkasan aset CCTV PTBA"],
        ["GET", "/cctv", "CctvController@index", "Menampilkan tabel inventaris kamera dengan tab filtering dan pencarian"],
        ["POST", "/cctv/store", "CctvController@store", "Menyimpan data kamera baru atau memperbarui data kamera eksisting"],
        ["POST", "/cctv/quick-update", "CctvController@quickUpdate", "Pembaruan cepat field kamera (status/rate) berbasis JSON AJAX"],
        ["DELETE", "/cctv/{id}", "CctvController@destroy", "Menghapus rekaman kamera dari basis data berdasarkan ID"],
        ["GET", "/cctv/export-excel", "CctvController@exportExcel", "Menghasilkan dan mengunduh berkas spreadsheet .xlsx inventaris"],
        ["POST", "/cctv/import-excel", "CctvController@importExcel", "Memproses unggahan file Excel dan mengimpor data secara cerdas"],
        ["GET", "/cctv/download-template", "CctvController@downloadTemplate", "Mengunduh file template format resmi untuk impor data CCTV"],
        ["POST", "/api/cctv/upload-snapshot", "CctvController@uploadSnapshot", "Endpoint API penerima unggahan foto snapshot otomatis dari bot"],
        ["GET", "/activities", "ActivityLogController@index", "Menampilkan daftar riwayat log aktivitas pemeliharaan teknisi"],
        ["POST", "/activities/store", "ActivityLogController@store", "Menyimpan catatan kegiatan teknisi harian pada periode tertentu"],
        ["DELETE", "/activities/{id}", "ActivityLogController@destroy", "Menghapus entri log kegiatan teknisi dari basis data"],
        ["GET", "/reports", "CctvController@reports", "Menampilkan panel penerbitan dan arsip laporan PM bulanan"],
        ["GET", "/reports/print", "CctvController@printReport", "Merender dokumen resmi Laporan PM berstandar A4 siap cetak PDF"]
    ]
    add_table_styled(headers_3_5, rows_3_5, [2.0, 3.5, 4.0, 4.5])

    # =========================================================================
    # 3.5 PERANCANGAN ANTARMUKA PENGGUNA (USER INTERFACE DESIGN)
    # =========================================================================
    add_p("3.5 Perancangan Antarmuka Pengguna", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    # 3.5.1 Perancangan Tata Letak Utama (Layout Shell)
    add_p("3.5.1 Perancangan Tata Letak Utama (Layout Shell)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Antarmuka pengguna dirancang menggunakan tata letak modern berbasis dashboard responsif (resources/views/layouts/app.blade.php) yang membagi ruang kerja menjadi dua komponen permanen: (1) Bilah Sisi (Sidebar) di sebelah kiri yang memuat identitas aplikasi, logo PT Bukit Asam Tbk, navigasi halaman (Dashboard, Inventaris CCTV, Laporan PM, dan Log Aktivitas), serta status sesi operasional; dan (2) Area Konten Utama (Main Workspace) di sisi kanan yang dilengkapi topbar ringkas penunjuk judul halaman aktif, tanggal kerja, serta penanda profil teknisi aktif.",
        first_line_indent=1.0
    )

    # 3.5.2 Perancangan Dashboard Monitoring
    add_p("3.5.2 Perancangan Dashboard Monitoring Eksekutif", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Halaman Dashboard (dashboard.blade.php) dirancang untuk menyajikan informasi status menyeluruh secara cepat dan informatif melalui empat kartu metrik utama (metric cards): (1) Total Kamera Terpasang (150 Unit); (2) Kamera Online dengan lencana warna hijau segar; (3) Kamera Offline dengan indikator peringatan warna oranye/merah; dan (4) Rasio Keandalan Jaringan (Online Rate %) dengan diagram donat visual. Selain itu, dashboard dilengkapi tabel peringatan 'Kamera Butuh Perhatian' yang menyaring khusus perangkat yang berstatus offline agar segera ditindaklanjuti oleh teknisi bertugas (Gambar 3.7).",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_7_dashboard.png", "Gambar 3.7 Antarmuka Dashboard Ringkasan Aset CCTV", width_cm=13.5)

    # 3.5.3 Perancangan Antarmuka Inventarisasi CCTV dengan Tabbed-View
    add_p("3.5.3 Perancangan Antarmuka Inventarisasi CCTV dengan Tabbed-View", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Antarmuka Inventarisasi CCTV (cctv/index.blade.php) dirancang khusus untuk memecahkan kendala terpecahnya data spreadsheet sebagaimana disajikan pada Gambar 3.8. Halaman ini memiliki fitur-fitur antarmuka unggulan:",
        first_line_indent=1.0
    )
    ui_inv_items = [
        ("a. Tab Kategori Kiri yang Rapi: ", True, "Memisahkan inventaris menjadi 3 tab navigasi vertikal di sisi kiri tabel: 'Semua Kamera' (150 unit), 'Kamera Biasa' (126 unit), dan 'Kamera Thermal & PTZ' (24 unit mutlak yang dipatok pada 8 area strategis tambang)."),
        ("b. Baris Kontrol Interaktif: ", True, "Menyediakan input pencarian instan multi-kolom, dropdown penyaring status operasional (Semua, Online, Offline), tombol 'Tambah Kamera' pemicu form modal, tombol 'Import Excel', dan tombol 'Ekspor Excel'."),
        ("c. Tabel Data Kaya Informasi: ", True, "Menampilkan kolom penomoran urut pagination (1-150), pratinjau thumbnail snapshot kamera, nama perangkat, alamat IP, lokasi/area, model, dropdown status dengan warna badge dinamis, input persentase rate keandalan, dan tombol aksi (edit/hapus)."),
        ("d. Kontrol Paginasi Terpadu: ", True, "Menyajikan 15 baris per halaman untuk Kamera Biasa dan 10 baris per halaman untuk Kamera Thermal, lengkap dengan keterangan jumlah baris dan tautan navigasi halaman.")
    ]
    for j_ui, b_ui, txt_ui in ui_inv_items:
        add_rich_p([(j_ui, b_ui, False), (txt_ui, False, False)], space_before=2, space_after=4, left_indent=0.5)

    add_figure("doc_images/gambar_3_8_inventaris_tab.png", "Gambar 3.8 Antarmuka Tabel Inventarisasi CCTV dengan Tabbed-View", width_cm=13.5)

    # 3.5.4 Perancangan Modal Tambah/Ubah dan Quick Update
    add_p("3.5.4 Perancangan Modal Tambah/Ubah dan Quick Update", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Untuk memudahkan pengelolaan data tanpa meninggalkan konteks halaman, dirancang formulir modal interaktif Tambah/Ubah Kamera (Gambar 3.9). Formulir ini memuat field input teks nama kamera, alamat IP dengan validasi format, penentuan zona area, tipe kamera (Biasa/Thermal), pemilihan status awal (Online/Offline), serta komponen unggah berkas gambar foto snapshot kamera (JPEG/PNG). Sementara itu, fitur Quick Update dirancang secara inline pada tabel di mana perubahan status melalui elemen select langsung memicu pembaruan latar belakang berbasis AJAX.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_9_modal_tambah.png", "Gambar 3.9 Antarmuka Formulir Modal Tambah/Ubah Data Kamera", width_cm=13.0)

    # 3.5.5 Perancangan Antarmuka Log Aktivitas
    add_p("3.5.5 Perancangan Antarmuka Log Aktivitas Pemeliharaan", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Halaman Log Aktivitas (activities/index.blade.php) memfasilitasi pendataan kegiatan teknisi secara kronologis per periode pemeliharaan berkala sebagaimana disajikan pada Gambar 3.10. Form entri data memungkinkan teknisi mencatat nama personil, tanggal inspeksi, uraian pekerjaan lapangan, serta catatan evaluasi kendala.",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_10_log_aktivitas.png", "Gambar 3.10 Antarmuka Halaman Log Aktivitas Pemeliharaan Teknisi", width_cm=13.5)

    # 3.5.6 Perancangan Tata Letak Dokumen Laporan PM (A4 Standard)
    add_p("3.5.6 Perancangan Format Tata Letak Dokumen Laporan PM (A4 Standard)", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Modul cetak laporan (reports/print.blade.php) merupakan inovasi utama sistem dalam menggantikan penyusunan dokumen manual berhari-hari menjadi hitungan detik. Halaman cetak ini dirancang mengikuti tata letak resmi laporan Preventive Maintenance PT Bukit Asam Tbk dengan spesifikasi presisi lembar kerja A4 portrait (210 mm x 297 mm) dan margin standar 20 mm (Gambar 3.11).",
        first_line_indent=1.0
    )

    add_figure("doc_images/gambar_3_11_laporan_pm_cetak.png", "Gambar 3.11 Format Dokumen Laporan Preventive Maintenance Resmi Standar Cetak A4", width_cm=13.5)

    doc_sections = [
        ("1. Halaman Cover Resmi (Sampul): ", True, "Memuat banner grafis ruang server (rack server), judul dokumen 'Preventive Maintenance Report', periode pelaporan terpilih, logo resmi PT Bukit Asam (Persero) Tbk beserta alamat kantor Divisi TI Tanjung Enim, dan logo mitra pelaksana PT. Nusantara Compnet Integrator."),
        ("2. Halaman Record of Document & Review List: ", True, "Menyajikan tabel histori revisi dokumen, nama penyusun, nomor revisi, tanggal terbit, serta matriks paraf persetujuan pejabat berwenang."),
        ("3. Bab 1 Ringkasan Eksekutif: ", True, "Menyajikan status pelayanan program, temuan utama kondisi sistem aktual, ringkasan jumlah perangkat terpasang, serta kesimpulan performa keandalan jaringan."),
        ("4. Bab 2 dan Bab 3 Landasan Operasional & Topologi: ", True, "Memuat pengertian, tujuan, dan target pemeliharaan preventif, daftar perangkat, serta visualisasi diagram skematik topologi jaringan CCTV."),
        ("5. Bab 4 Spesifikasi Server dan Sistem VMS: ", True, "Menjelaskan status teknis Host Server, Standby Server dengan redundansi Rose Replicator Plus, aplikasi HikCentral Professional, Storage SAN/NAS, dan NVR perekam video."),
        ("6. Bab 5 Matriks Rekapitulasi Pemeliharaan CCTV: ", True, "Sub-bab 5.1 memuat tabel pemantauan 24 unit kamera Thermal & PTZ lengkap dengan hasil potret foto snapshot aktual (3 kamera per halaman A4); sub-bab 5.2 memuat tabel pemantauan 126 unit kamera biasa lengkap dengan alamat IP, lokasi, dan status operasionalnya."),
        ("7. Bab 6 Log Aktivitas Teknisi & Lembar Pengesahan: ", True, "Menampilkan rekapitulasi kronologis seluruh pekerjaan lapangan teknisi pada periode berjalan, diakhiri kolom tanda tangan resmi antara Tim Pelaksana Pemeliharaan dan Supervisor IT Operations PTBA.")
    ]
    for j_doc, b_doc, t_doc in doc_sections:
        add_rich_p([(j_doc, b_doc, False), (t_doc, False, False)], space_before=2, space_after=4, left_indent=0.5)

    # =========================================================================
    # 3.6 TAHAPAN PEMBUATAN APLIKASI WEB (IMPLEMENTATION STEPS)
    # =========================================================================
    add_p("3.6 Tahapan Pembuatan Aplikasi Web", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=12, space_after=6, size=12)

    # 3.6.1 Pembuatan Skema Migrasi dan Seeder Basis Data
    add_p("3.6.1 Pembuatan Skema Migrasi dan Seeder Basis Data", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Tahap awal pembangunan aplikasi dimulai dengan mendeklarasikan skema tabel basis data menggunakan fitur Laravel Migration. File migrasi database/migrations/2026_10_09_000000_create_cctv_devices_table.php dibuat untuk mendefinisikan kolom-kolom inti, kemudian disusul migrasi 2026_10_16_000000_create_activity_logs_table.php untuk log aktivitas, serta migrasi penambahan kolom image_path. Selanjutnya, dibuat kelas Seeder (CctvDeviceSeeder.php) yang memuat kumpulan data riil 150 unit CCTV PT Bukit Asam Tbk sehingga lingkungan pengembangan langsung memiliki data operasional yang akurat sejak perintah artisan migrate:fresh --seed dijalankan.",
        first_line_indent=1.0
    )

    # 3.6.2 Implementasi Model Eloquent dan Scopes
    add_p("3.6.2 Implementasi Model Eloquent dan Query Scope Pengurutan", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Model CctvDevice.php dikonfigurasi dengan atribut $fillable untuk melindungi aplikasi dari kerentanan mass-assignment. Guna menjamin tampilan tabel selalu tersusun rapi dari A sampai Z tanpa terganggu oleh perbedaan huruf besar/kecil pada penamaan lokasi tambang, didefinisikan sebuah Query Scope khusus yaitu scopeOrdered():",
        first_line_indent=1.0
    )
    scope_code = (
        "public function scopeOrdered($query)\n"
        "{\n"
        "    return $query->orderByRaw('LOWER(area_zone) ASC')\n"
        "                 ->orderByRaw('LOWER(camera_name) ASC');\n"
        "}"
    )
    add_p(scope_code, align=WD_ALIGN_PARAGRAPH.LEFT, left_indent=1.0, space_before=3, space_after=4, size=10)
    add_p(
        "Sedangkan pada kategori khusus 'Kamera Thermal & PTZ', pengurutan data diatur secara mutlak (strict ordering) menggunakan konstruksi kueri CASE WHEN SQL yang mengacu pada susunan 24 titik pemantauan resmi PTBA (8 area x 3 kamera, dimulai dari Dump Hopper 3 hingga Stockpile 2 TAL Thermal).",
        first_line_indent=1.0
    )

    # 3.6.3 Implementasi Controller dan Layanan Pustaka Excel Mandiri
    add_p("3.6.3 Implementasi Controller dan Layanan Pustaka Excel Mandiri", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Logika bisnis aplikasi dipusatkan pada CctvController.php. Controller ini mengimplementasikan metode dashboard() untuk mengolah agregasi status kamera, index() untuk menangani paginasi dinamis beserta filter pencarian, store() untuk validasi input dan penyimpanan berkas unggahan gambar ke direktori public/images/cameras/, serta quickUpdate() untuk menerima permintaan AJAX. Selain itu, dibuat kelas layanan SimpleExcelWriter.php dan SimpleExcelReader.php pada namespace App\\Services. SimpleExcelWriter bertugas mengompresi struktur XML OpenXML menjadi berkas biner .xlsx yang sah secara langsung, sementara SimpleExcelReader membaca struktur baris dan kolom file spreadsheet eksternal dengan algoritma pencocokan kemiripan kata kunci (string scoring) untuk mendeteksi header secara otomatis.",
        first_line_indent=1.0
    )

    # 3.6.4 Implementasi Antarmuka Pengguna Berbasis Blade dan AJAX
    add_p("3.6.4 Implementasi Antarmuka Pengguna Berbasis Blade dan AJAX", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Antarmuka pengguna disusun menggunakan komponen Blade templating engine yang dipadukan dengan pustaka ikon Bootstrap Icons dan berkas stylesheet kustom public/css/style.css. Untuk memberikan kenyamanan interaksi pengguna tanpa jeda waktu pemuatan ulang halaman (page refresh), interaksi formulir pembaruan cepat (Quick Update) dihubungkan dengan JavaScript Fetch API asynchronous. Ketika nilai elemen dropdown status diubah oleh teknisi, skrip seketika mengirimkan objek JSON ke server, menerima konfirmasi keberhasilan, dan memperbarui badge status visual di layar dalam waktu sepersekian detik.",
        first_line_indent=1.0
    )

    # 3.6.5 Integrasi Otomasi Snapshot HikCentral VMS
    add_p("3.6.5 Integrasi Otomasi Snapshot HikCentral VMS", bold=True, align=WD_ALIGN_PARAGRAPH.LEFT, space_before=6, space_after=4, size=12)
    add_p(
        "Sebagai pelengkap otomatisasi, dibangun skrip otomasi penangkap layar berbasis Python Selenium (auto_capture_ptba.py) dan skrip injeksi browser (hikcentral_bot.js). Skrip ini dirancang untuk membuka platform HikCentral Professional VMS secara otomatis, mencari 24 kamera thermal target, menangkap gambar video langsung (live view snapshot), dan mengirimkan berkas gambar dalam format base64 multipart form-data ke REST API endpoint /api/cctv/upload-snapshot pada aplikasi Laravel. Dengan mekanisme ini, bukti visual pemantauan kamera selalu terbarui secara mutakhir di dalam Laporan Preventive Maintenance tanpa memerlukan tangkapan layar manual satu per satu oleh teknisi.",
        first_line_indent=1.0
    )

    # Save to all target paths
    for path in output_paths:
        os.makedirs(os.path.dirname(path), exist_ok=True)
        try:
            doc.save(path)
            print(f"Successfully generated DOCX at: {path}")
        except PermissionError:
            # If the user has the file open in Microsoft Word, save with a descriptive suffix
            dir_name = os.path.dirname(path)
            base_name, ext = os.path.splitext(os.path.basename(path))
            alt_path = os.path.join(dir_name, f"{base_name}_Bergambar{ext}")
            doc.save(alt_path)
            print(f"File was locked by Word. Successfully saved to alternate path: {alt_path}")

if __name__ == "__main__":
    paths = [
        r"D:\laporan\BAB_3_Laporan_PKL.docx",
        r"D:\laporan\BAB_3_Laporan_PKL_Bergambar.docx",
        r"C:\Users\ravi\.gemini\antigravity-ide\scratch\ptba-cctv-report\BAB_3_Laporan_PKL.docx",
        r"C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\BAB_3_Laporan_PKL.docx"
    ]
    create_bab3_document(paths)
