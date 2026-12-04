<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preventive Maintenance Report - <?php echo e($period); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #525659;
            font-family: Calibri, 'Segoe UI', Arial, Helvetica, sans-serif;
            color: #000000;
            font-size: 11pt;
            line-height: 1.35;
        }

        /* Top Action Bar (Screen Only) */
        .screen-toolbar {
            position: sticky;
            top: 0;
            z-index: 9999;
            background: #0f172a;
            color: #ffffff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .screen-toolbar button, .screen-toolbar a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.2s;
        }

        .btn-print-action {
            background: #0284c7;
            color: #ffffff;
        }
        .btn-print-action:hover {
            background: #0369a1;
        }

        .btn-back-action {
            background: #334155;
            color: #f8fafc;
        }
        .btn-back-action:hover {
            background: #475569;
        }

        /* Standard A4 Page Container matching Word Document margins */
        .page-sheet {
            width: 210mm;
            height: 297mm;
            min-height: 297mm;
            max-height: 297mm;
            margin: 20px auto;
            background: #ffffff;
            padding: 20mm 24mm 16mm 24mm;
            position: relative;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
            page-break-after: always;
            page-break-inside: avoid;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
        }

        #section-activity, .page-sheet[id] {
            scroll-margin-top: 65px;
        }

        /* TOC Dotted Leader Styles */
        .toc-row {
            display: flex;
            align-items: baseline;
            font-size: 11pt;
            line-height: 1.7;
            color: #000000;
        }
        .toc-title {
            flex-shrink: 0;
            white-space: nowrap;
        }
        .toc-dots {
            flex-grow: 1;
            border-bottom: 1.5px dotted #000000;
            margin: 0 6px 4px 6px;
            height: 1px;
        }
        .toc-page {
            flex-shrink: 0;
            text-align: right;
            min-width: 18px;
            font-weight: normal;
        }
        .toc-level-1 {
            font-weight: bold;
            margin-top: 3px;
        }
        .toc-level-2 {
            padding-left: 18px;
        }
        .toc-level-3 {
            padding-left: 36px;
        }

        /* Cover Specific */
        .cover-page {
            padding: 0;
            display: block;
            height: 297mm;
            position: relative;
        }

        .cover-top-space {
            height: 38mm;
        }

        .cover-hero-banner {
            background: #00609c;
            color: #ffffff;
            height: 58mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16mm 0 20mm;
            position: relative;
            overflow: hidden;
        }

        .cover-hero-title {
            font-size: 26pt;
            font-weight: 700;
            line-height: 1.25;
            color: #ffffff;
            font-family: Georgia, 'Times New Roman', serif;
        }

        .cover-hero-image {
            width: 56mm;
            height: 48mm;
            object-fit: cover;
            object-position: center center;
            border: 2px solid rgba(255,255,255,0.8);
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
            display: block;
        }

        .cover-period {
            font-size: 22pt;
            font-weight: bold;
            color: #000000;
            margin: 18mm 0 0 24mm;
            font-family: Calibri, sans-serif;
        }

        .cover-bukit-asam {
            position: absolute;
            top: 135mm;
            right: 24mm;
            text-align: right;
            font-size: 11pt;
            line-height: 1.4;
            color: #000000;
        }

        .cover-compnet {
            position: absolute;
            bottom: 25mm;
            left: 24mm;
            font-size: 11pt;
            line-height: 1.4;
            color: #000000;
        }

        /* Header on Inner Pages */
        .page-header {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 4px;
        }

        .page-header-logo {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Footer on Inner Pages */
        .page-footer {
            border-top: 1px solid #000000;
            padding-top: 4px;
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10pt;
            font-family: Calibri, Arial, sans-serif;
        }

        .page-footer-classified {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #000000;
        }

        .page-footer-classified b {
            color: #c00000;
            font-weight: bold;
        }

        .page-footer-number {
            background: #c04818;
            color: #ffffff;
            font-weight: bold;
            padding: 2px 14px;
            border-radius: 2px;
            font-size: 11pt;
            line-height: 1.2;
        }

        /* Content Typo matching Word */
        h1.doc-title {
            font-size: 12pt;
            font-weight: bold;
            color: #000000;
            margin: 0 0 10px 0;
            text-decoration: underline;
        }

        h2.section-heading {
            font-size: 11pt;
            font-weight: bold;
            color: #000000;
            margin: 10px 0 6px 0;
        }

        h3.subsection-heading {
            font-size: 11pt;
            font-weight: bold;
            color: #000000;
            margin: 8px 0 4px 0;
        }

        p.text-p {
            margin: 0 0 8px 0;
            text-align: justify;
            font-size: 11pt;
            line-height: 1.35;
            color: #000000;
        }

        /* Standard Table Styling matching Word Document tables */
        table.tbl-official {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 12px 0;
            font-size: 10pt;
            font-family: Calibri, Arial, sans-serif;
        }

        table.tbl-official th, table.tbl-official td {
            border: 1px solid #000000;
            padding: 4px 6px;
            vertical-align: top;
            color: #000000;
        }

        table.tbl-official th {
            background-color: #f2f2f2;
            color: #000000;
            font-weight: bold;
            text-align: left;
        }

        table.tbl-official.center-th th {
            text-align: center;
        }

        /* Status Pills */
        .status-ok {
            color: #000000;
            font-weight: bold;
        }
        .status-offline {
            color: #c00000;
            font-weight: bold;
        }

        /* Camera Snapshot Box (Pages 12-19) */
        .cam-inspect-card {
            border: 1px solid #000000;
            margin-bottom: 8px;
            background: #ffffff;
        }

        .cam-inspect-meta {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }

        .cam-inspect-meta td {
            border: 1px solid #000000;
            padding: 2.5px 6px;
        }

        .cam-inspect-meta td.label {
            font-weight: bold;
            background: #f2f2f2;
            width: 20%;
        }

        .cam-inspect-photo-box {
            border-top: 1px solid #000000;
            padding: 4px;
            text-align: center;
            background: #ffffff;
            height: 40mm;
            min-height: 40mm;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .cam-inspect-photo-box img {
            max-width: 98%;
            max-height: 38mm;
            object-fit: contain;
            border: 1px solid #c00000;
        }

        /* Sign-off signatures */
        .sign-table {
            width: 100%;
            margin-top: 25mm;
            border-collapse: collapse;
        }

        .sign-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 0 10mm;
        }

        .sign-role {
            font-size: 11pt;
            color: #000000;
            margin-bottom: 2mm;
        }

        .signature-draw {
            height: 25mm;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .signature-name {
            font-weight: bold;
            font-size: 11pt;
            color: #000000;
            border-bottom: 1px solid #000000;
            display: inline-block;
            padding-bottom: 2px;
            margin-top: 2mm;
        }

        .signature-title {
            font-size: 10pt;
            color: #000000;
            margin-top: 2px;
        }

        /* Print Media Behavior */
        @media print {
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .screen-toolbar {
                display: none !important;
            }
            .page-sheet {
                margin: 0 !important;
                padding: 20mm 24mm 16mm 24mm !important;
                box-shadow: none !important;
                border: none !important;
                width: 210mm !important;
                height: 297mm !important;
                min-height: 297mm !important;
                max-height: 297mm !important;
                page-break-after: always !important;
                page-break-inside: avoid !important;
                overflow: hidden !important;
            }
            .cover-page {
                padding: 0 !important;
            }
            img {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                display: inline-block;
            }
        }
</style>
</head>
<body>

    <!-- SCREEN ONLY TOOLBAR -->
    <div class="screen-toolbar">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="bi bi-file-earmark-pdf-fill" style="color: #ef4444; font-size: 20px;"></i>
            <strong>Laporan Preventive Maintenance</strong>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="<?php echo e(route('reports.index')); ?>" class="btn-back-action">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
            <button onclick="window.print()" class="btn-print-action">
                <i class="bi bi-printer-fill"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>

        <!-- ==========================================
         PAGE 1: COVER
         ========================================== -->
    <div class="page-sheet cover-page">
        <div class="cover-top-space"></div>

        <div class="cover-hero-banner">
            <div class="cover-hero-title">
                Preventive Maintenance<br>Report
            </div>
            <img src="<?php echo e(asset('images/cover_rack.png')); ?>?v=2" class="cover-hero-image" alt="Data Center Rack">
        </div>

        <div class="cover-period"><?php echo e($period); ?></div>

        <div class="cover-bukit-asam">
            <div style="display: flex; justify-content: flex-end; margin-bottom: 8px;">
                <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 48px; object-fit: contain;" alt="Bukit Asam Logo">
            </div>
            <strong style="font-size: 12pt; display: block; margin-bottom: 4px;">PT Bukit Asam (Persero)</strong>
            <span>Gedung GRHA, Divisi TI<br>
            Jl. Parigi No. 1, Tanjung Enim,<br>
            Lawang Kidul, Muara Enim 31716, Sumatera Selatan</span>
        </div>

        <div class="cover-compnet">
            <img src="<?php echo e(asset('images/logo_compnet.png')); ?>" style="height: 52px; object-fit: contain; margin-bottom: 8px; display: block;" alt="Compnet Logo">
            <strong style="font-size: 12pt; display: block; margin-bottom: 4px;">PT. Nusantara Compnet Integrator</strong>
            <span>Corporate Headquarters<br>
            Gallery West Office Tower,<br>
            Lantai 8, Jl. Panjang No. 5 , Kebun Jeruk<br>
            Jakarta Barat 11530 Indonesia<br>
            http://www.compnet.co.id<br>
            Tel: 62 021 25676600 &nbsp;|&nbsp; Fax: 62 021 5365</span>
        </div>

        <div style="position: absolute; bottom: 12mm; right: 24mm; font-size: 11pt; color: #000000;">i</div>
    </div>


    <!-- ==========================================
         PAGE 2: DAFTAR ISI
         ========================================== -->
    <div class="page-sheet">
        <div>
            <!-- Header Logo -->
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title" style="margin-bottom: 18px;">Daftar Isi</h1>

            <div class="toc-row">
                <span class="toc-title">COVER</span>
                <span class="toc-dots"></span>
                <span class="toc-page">i</span>
            </div>
            <div class="toc-row toc-level-1">
                <span class="toc-title">Daftar Isi</span>
                <span class="toc-dots"></span>
                <span class="toc-page">2</span>
            </div>
            <div class="toc-row toc-level-1">
                <span class="toc-title">1. Ringkasan Eksekutif</span>
                <span class="toc-dots"></span>
                <span class="toc-page">5</span>
            </div>
            <div class="toc-row toc-level-1">
                <span class="toc-title">2. Preverentif Maintenance</span>
                <span class="toc-dots"></span>
                <span class="toc-page">6</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">1.1 Pengertian</span>
                <span class="toc-dots"></span>
                <span class="toc-page">6</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">1.2 Tujuan Maintenance</span>
                <span class="toc-dots"></span>
                <span class="toc-page">6</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">1.3 Target Maintenance</span>
                <span class="toc-dots"></span>
                <span class="toc-page">6</span>
            </div>
            <div class="toc-row toc-level-1">
                <span class="toc-title">3. Ruang Lingkup Preverentif Maintenance</span>
                <span class="toc-dots"></span>
                <span class="toc-page">7</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">3.1 Daftar Perangkat</span>
                <span class="toc-dots"></span>
                <span class="toc-page">7</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">3.2 Topologi Jaringan</span>
                <span class="toc-dots"></span>
                <span class="toc-page">7</span>
            </div>
            <div class="toc-row toc-level-1">
                <span class="toc-title">4. Server dan Perangkat CCTV</span>
                <span class="toc-dots"></span>
                <span class="toc-page">8</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">4.1 Server Video Management</span>
                <span class="toc-dots"></span>
                <span class="toc-page">8</span>
            </div>
            <div class="toc-row toc-level-3">
                <span class="toc-title">a. Host Server</span>
                <span class="toc-dots"></span>
                <span class="toc-page">8</span>
            </div>
            <div class="toc-row toc-level-3">
                <span class="toc-title">b. Standby Server</span>
                <span class="toc-dots"></span>
                <span class="toc-page">8</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">4.2 Software Aplikasi</span>
                <span class="toc-dots"></span>
                <span class="toc-page">9</span>
            </div>
            <div class="toc-row toc-level-3">
                <span class="toc-title">a. HikCentral Professional</span>
                <span class="toc-dots"></span>
                <span class="toc-page">9</span>
            </div>
            <div class="toc-row toc-level-3">
                <span class="toc-title">b. Rose Replicator Plus</span>
                <span class="toc-dots"></span>
                <span class="toc-page">9</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">4.3 Server Storage (Penyimpanan)</span>
                <span class="toc-dots"></span>
                <span class="toc-page">10</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">4.4 NVR</span>
                <span class="toc-dots"></span>
                <span class="toc-page">10</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">4.5 CCTV</span>
                <span class="toc-dots"></span>
                <span class="toc-page">11</span>
            </div>
            <div class="toc-row toc-level-1">
                <span class="toc-title">5. Laporan Preverentif Maintenance</span>
                <span class="toc-dots"></span>
                <span class="toc-page">12</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">5.1 Laporan Monitoring CCTV Kamera Thermal dan PTZ</span>
                <span class="toc-dots"></span>
                <span class="toc-page">12</span>
            </div>
            <div class="toc-row toc-level-2">
                <span class="toc-title">5.2 Laporan Monitoring Kamera CCTV PTBA</span>
                <span class="toc-dots"></span>
                <span class="toc-page">20</span>
            </div>
            <div class="toc-row toc-level-1" style="margin-top: 10px;">
                <span class="toc-title">6. Activity</span>
                <span class="toc-dots"></span>
                <span class="toc-page"><?php echo e(20 + ceil($cameras->count() / 38)); ?></span>
            </div>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number">2</div>
        </div>
    </div>


    <!-- ==========================================
         PAGE 4: RECORD OF DOKUMENT (SIGN-OFF)
         ========================================== -->
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title">Record of Dokument</h1>

            <table class="tbl-official" style="margin-bottom: 20px;">
                <thead>
                    <tr>
                        <th style="width: 35%;">Copy No.</th>
                        <th>Distribution</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>1. Approval Copy</strong></td>
                        <td>PT Nusantara Compnet Integrator</td>
                    </tr>
                    <tr>
                        <td><strong>2. Approval Copy</strong></td>
                        <td>PT Bukit Asam (Persero)</td>
                    </tr>
                </tbody>
            </table>

            <h2 class="section-heading" style="margin-top: 15px;">Review List</h2>
            <table class="tbl-official" style="margin-bottom: 25px;">
                <thead>
                    <tr>
                        <th style="width: 50%;">Reviewed by</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Firman Febryan</td>
                        <td><?php echo e($period); ?></td>
                    </tr>
                </tbody>
            </table>

            <!-- Signatures Grid -->
            <table class="sign-table">
                <tr>
                    <td>
                        <div class="sign-role">Reviewed by,<br>Customer Engineer</div>
                        <div class="signature-draw"></div>
                        <div class="signature-name">Firman Febryan</div>
                    </td>
                    <td>
                        <div class="sign-role">Accepted by,<br>&nbsp;</div>
                        <div class="signature-draw"></div>
                        <div class="signature-name">Phaedra Aldimo</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number">4</div>
        </div>
    </div>


    <!-- ==========================================
         PAGE 5: RINGKASAN EKSEKUTIF
         ========================================== -->
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title">1. Ringkasan Eksekutif</h1>

            <h2 class="section-heading">a. Status Pelayanan Program</h2>
            <p class="text-p">Kegiatan Pemeliharaan Preventif (PM) sistem CCTV telah selesai dilaksanakan pada bulan <?php echo e($period); ?>. Seluruh rangkaian inspeksi mengacu pada optimalisasi infrastruktur server dan total <strong><?php echo e($totalCount); ?> unit kamera</strong> yang terpasang di area operasional. Sebanyak <?php echo e($activities->count()); ?> aktivitas Operasional dilakukan di bulan <?php echo e($period); ?>.</p>

            <h2 class="section-heading">b. Temuan Utama dan Kondisi Sistem Aktual</h2>
            <p class="text-p">Berdasarkan hasil pemeriksaan fisik dan sistem pasca-PM, berikut adalah status terbaru:</p>
            <p class="text-p" style="margin-left: 12px;">
                • <strong>Konektivitas Kamera:</strong> Sebanyak <strong><?php echo e($onlineCount); ?> kamera (<?php echo e($onlineRate); ?>%)</strong> berfungsi normal. Ditemukan <strong><?php echo e($offlineCount); ?> kamera offline</strong> yang memerlukan perbaikan korektif lebih lanjut.<br>
                • <strong>Legalitas Perangkat Lunak:</strong> Semua lisensi HikCentral Professional (HCP) terverifikasi aman dengan masa kedaluwarsa (expiry date) hingga <strong>2099-12-31</strong>.
            </p>

            <h2 class="section-heading">c. Ruang Lingkup Perangkat yang Diperiksa</h2>
            <p class="text-p">Pekerjaan PM bulan <?php echo e($period); ?> mencakup penataan dan pengecekan menyeluruh pada:</p>
            <p class="text-p" style="margin-left: 12px;">
                • 2 unit Server Host & Standby (Windows Server 2019 & Rose Replicator Plus).<br>
                • Perangkat penyimpanan data (Storage Server DS-A81048S-ICVS & NVR DS-9632NI).<br>
                • Platform manajemen HikCentral Professional versi 2.4.<br>
                • <?php echo e($totalCount); ?> unit kamera CCTV (termasuk tipe kamera thermal tambang Hikvision DS-2TD2637-15/QY & DS-2DF8442IXS-AELW/LF).
            </p>

            <h2 class="section-heading">d. Kesimpulan dan Tindakan Lanjutan</h2>
            <p class="text-p">Secara keseluruhan, infrastruktur server dan lisensi software berada dalam kondisi sangat prima. Fokus utama pada periode berikutnya adalah melakukan tindakan korektif (perbaikan jaringan/perangkat) khusus untuk <?php echo e($offlineCount); ?> unit kamera yang offline agar cakupan pemantauan kembali mencapai 100%.</p>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number">5</div>
        </div>
    </div>


    <!-- ==========================================
         PAGE 6: PREVERENTIF MAINTENANCE
         ========================================== -->
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title">2. Preverentif Maintenance</h1>

            <h2 class="section-heading">1.1 Pengertian</h2>
            <p class="text-p">Preventive Maintenance adalah jenis pemeliharaan yang dilakukan untuk mencegah terjadinya masalah potensial. Jenis pemeliharaan ini biasanya dilakukan secara teratur, dan dapat melibatkan tugas-tugas seperti memeriksa peralatan, melakukan perbaikan, dan melakukan pembersihan rutin.</p>

            <h2 class="section-heading">1.2 Tujuan Maintenance</h2>
            <p class="text-p">Tujuan adanya pekerjaan maintenance ini adalah untuk menjaga dan melakukan perawatan dari server cctv dan kondisi cctv yang sudah terinstalasi. Baik dari perawatan fisik maupun perawatan secara software. Adapun kondisi yang menjadi target maintenance :</p>
            <p class="text-p" style="margin-left: 12px;">
                a. Kondisi server perbulan.<br>
                b. Kondisi software aplikasi yang digunakan.<br>
                c. Kondisi database yang digunakan.<br>
                d. Kondisi cctv yang terinstalasi.
            </p>

            <h2 class="section-heading">1.3 Target Maintenance</h2>
            <p class="text-p">Target adanya maintenance ini adalah untuk mendapatkan kondisi server dan cctv yang stabil. Stabil dalam segi keamanan data, keamanan fisik server dan cctv, serta keamanan dari software aplikasi. Sehingga cctv dapat termonitoring dengan baik.</p>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number">6</div>
        </div>
    </div>


    <!-- ==========================================
         PAGE 7: RUANG LINGKUP & TOPOLOGI
         ========================================== -->
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title">3. Ruang Lingkup Preverentif Maintenance</h1>

            <h2 class="section-heading">3.1 Daftar Perangkat</h2>
            <p class="text-p">Berikut adalah daftar perangkat Server dan CCTV yang sudah terpasang dan terinstallasi.</p>

            <table class="tbl-official center-th">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 32%;">Device</th>
                        <th style="width: 25%;">Software</th>
                        <th>Fungsi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align: center;">1</td>
                        <td><strong>DS-VD22D-B/HW2(B)</strong><br>(Server Host)</td>
                        <td>Windows Server 2019<br>Rose Replicator Plus<br>Hikcentral</td>
                        <td>Sebagai Host Server (Server utama) yang mengendalikan Hikcentral beserta Storage Server</td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">2</td>
                        <td><strong>DS-VD22D-B/HW2(B)</strong><br>(Server Standby)</td>
                        <td>Windows Server 2019<br>Rose Replicator Plus<br>Hikcentral</td>
                        <td>Sebagai Backup Server Ketika server Host (Server Utama) Mengalami kendala, gangguan dan kerusakan</td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">3</td>
                        <td><strong>DS-A81048S-ICVS</strong><br>(Storage Server)</td>
                        <td>Web GUI</td>
                        <td>Sebagai penyimpanan data recorder CCTV</td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">4</td>
                        <td><strong>DS-9632NI (NVR)</strong></td>
                        <td>Web GUI</td>
                        <td>Sebagai Network Video Recorder CCTV</td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">5</td>
                        <td><strong>CCTV Hikvision</strong><br>DS-2TD2637 & DS-2DF8442</td>
                        <td>Web GUI</td>
                        <td>Sebagai Camera CCTV</td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">6</td>
                        <td><strong>Hikcentral 2.4 (Software)</strong></td>
                        <td>Web GUI<br>Desktop App</td>
                        <td>Sebagai Software untuk Monitoring seluruh CCTV</td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">7</td>
                        <td><strong>Rose Replicator PLUS (Software)</strong></td>
                        <td>Desktop App</td>
                        <td>Sebagai Software untuk melakukan redudansi Server</td>
                    </tr>
                </tbody>
            </table>

            <h2 class="section-heading" style="margin-top: 15px;">3.2 Topologi Jaringan</h2>
            <p class="text-p">Berikut dibawah adalah topologi jaringan hikcentral yang terpasang pada ruang server:</p>
            
            <!-- Official Network Topology Image -->
            <div style="text-align: center; margin: 14px 0;">
                <img src="<?php echo e(asset('images/topologi_jaringan.jpg')); ?>" style="max-width: 96%; max-height: 100mm; object-fit: contain; border: 1px solid #cbd5e1; border-radius: 4px; padding: 6px; background: #ffffff;" alt="Topologi Jaringan HikCentral CCTV PTBA">
            </div>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number">7</div>
        </div>
    </div>


    <!-- ==========================================
         PAGE 8: SERVER & PERANGKAT CCTV
         ========================================== -->
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title">4. Server dan Perangkat CCTV</h1>

            <h2 class="section-heading">4.1 Server Video Management</h2>

            <h3 class="subsection-heading">a. Host Server</h3>
            <p style="font-weight: bold; margin: 4px 0 2px 0;"><u>Spesifikasi Device</u></p>
            <table style="border: none; margin: 2px 0 6px 0; font-size: 10.5pt; line-height: 1.4;">
                <tr><td style="border: none; padding: 1px 12px 1px 0; width: 140px;">Nama Device</td><td style="border: none; padding: 1px 0;">: WIN-HOSTSERVER</td></tr>
                <tr><td style="border: none; padding: 1px 12px 1px 0;">Prosesor</td><td style="border: none; padding: 1px 0;">: Intel Xeon® Silver 4210</td></tr>
                <tr><td style="border: none; padding: 1px 12px 1px 0;">RAM</td><td style="border: none; padding: 1px 0;">: 32 GB</td></tr>
                <tr><td style="border: none; padding: 1px 12px 1px 0;">Sistem Operasi</td><td style="border: none; padding: 1px 0;">: Windows Server 2019</td></tr>
            </table>
            <div style="text-align: center; margin: 6px 0 16px 0;">
                <img src="<?php echo e(asset('images/host_server.png')); ?>" style="max-height: 48mm; max-width: 80%; object-fit: contain; border: 1px solid #cbd5e1; padding: 2px; background: #fff;" alt="Device specifications WIN-HOSTSERVER">
            </div>

            <h3 class="subsection-heading">b. Standby Server</h3>
            <p style="font-weight: bold; margin: 4px 0 2px 0;"><u>Spesifikasi Device</u></p>
            <table style="border: none; margin: 2px 0 6px 0; font-size: 10.5pt; line-height: 1.4;">
                <tr><td style="border: none; padding: 1px 12px 1px 0; width: 140px;">Nama Device</td><td style="border: none; padding: 1px 0;">: WIN-E2062T0FBKN</td></tr>
                <tr><td style="border: none; padding: 1px 12px 1px 0;">Prosesor</td><td style="border: none; padding: 1px 0;">: Intel Xeon® Silver 4210</td></tr>
                <tr><td style="border: none; padding: 1px 12px 1px 0;">RAM</td><td style="border: none; padding: 1px 0;">: 32 GB</td></tr>
                <tr><td style="border: none; padding: 1px 12px 1px 0;">Sistem Operasi</td><td style="border: none; padding: 1px 0;">: Windows Server 2019</td></tr>
            </table>
            <div style="text-align: center; margin: 6px 0;">
                <img src="<?php echo e(asset('images/standby_server.png')); ?>" style="max-height: 48mm; max-width: 80%; object-fit: contain; border: 1px solid #cbd5e1; padding: 2px; background: #fff;" alt="Device specifications WIN-E2062T0FBKN">
            </div>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number">8</div>
        </div>
    </div>


    <!-- ==========================================
         PAGE 9: SOFTWARE APLIKASI
         ========================================== -->
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title">4.2 Software Aplikasi</h1>

            <h2 class="section-heading">a. HikCentral Professional</h2>
            <p class="text-p">HikCentral Professional adalah perangkat lunak pengelolaan keamanan dari Hikvision yang membantu profesional untuk mengintegrasikan dan mengelola sistem keamanan. Dirancang untuk mengatasi berbagai tantangan keamanan pada platform tunggal.</p>
            
            <div style="margin: 10px 0 16px 0; text-align: center;">
                <img src="<?php echo e(asset('images/hikcentral.jpg')); ?>" style="max-height: 52mm; max-width: 90%; object-fit: contain; border-radius: 4px; border: 1px solid #334155; box-shadow: 0 2px 8px rgba(0,0,0,0.12);" alt="HikCentral Professional Web Client">
            </div>

            <h2 class="section-heading">b. Rose Replicator Plus</h2>
            <p class="text-p">Rose Replicator merupakan perangkat lunak yang menerapkan redudansi server yang saling membackup guna melindungi data secara real-time untuk data baik local dan jarak jauh serta memastikan keamanan data. Rose Replicator memonitor sumber daya aplikasi yang berjalan, jika ada sumber daya yang dipantau gagal, maka ini dapat memicu failover sistem / manual untuk memastikan nol titik kegagalan pada SW/HW.</p>

            <div style="margin-top: 10px; text-align: center;">
                <img src="<?php echo e(asset('images/rose_replicator.jpg')); ?>" style="max-height: 52mm; max-width: 90%; object-fit: contain; border-radius: 4px; border: 1px solid #cbd5e1; box-shadow: 0 2px 8px rgba(0,0,0,0.08);" alt="Rose Replicator Plus">
            </div>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number">9</div>
        </div>
    </div>


        <!-- ==========================================
         PAGE 10: STORAGE & NVR
         ========================================== -->
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title">4.3 Server Storage (Penyimpanan)</h1>
            <p class="text-p">Server penyimpanan adalah perangkat komputasi khusus atau aplikasi perangkat lunak yang bertugas menyimpan, mengelola, dan memfasilitasi akses ke data di seluruh jaringan. Server ini berfungsi sebagai tulang punggung manajemen data, yang memastikan bahwa aset digital terorganisasi, terlindungi, dan tersedia sesuai permintaan. Dengan memusatkan penyimpanan data, server ini meningkatkan aksesibilitas dan keamanan, sekaligus menyediakan solusi yang dapat diskalakan untuk memenuhi kebutuhan data organisasi.</p>

            <div style="text-align: center; margin: 8px 0 16px 0;">
                <img src="<?php echo e(asset('images/storage_server.png')); ?>" style="max-height: 48mm; max-width: 85%; object-fit: contain; border: 1px solid #000000;" alt="About Video Cloud Storage Software">
            </div>

            <h1 class="doc-title" style="margin-top: 10px;">4.4 NVR</h1>
            <p class="text-p">NVR adalah perangkat perekam yang berbasis protokol internet, digunakan sebagai media penyimpan rekaman segala aktifitas yang ditangkap oleh kamera ip. Distribusi video/gambar ditransfer melalui jaringan (network). Karena perangkat tersebut berbasis IP, NVR dapat dikelola secara remote melalui LAN atau melalui Internet sehingga memberikan fleksibilitas yang lebih besar.</p>

            <div style="text-align: center; margin: 8px 0 0 0;">
                <img src="<?php echo e(asset('images/nvr_diagram.png')); ?>" style="max-height: 60mm; max-width: 85%; object-fit: contain; border: 1px solid #000000;" alt="Device Name Network Video Recorder Specification">
            </div>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number">10</div>
        </div>
    </div>


    <!-- ==========================================
         PAGE 11: 4.5 CCTV (TABEL 24 KAMERA THERMAL & PTZ)
         ========================================== -->
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title">4.5 CCTV</h1>
            <p class="text-p">CCTV adalah singkatan dari Closed Circuit Television yang berarti kamera tersebut dilengkapi dengan layar monitor yang disambungkan oleh sinyal. Selain untuk mengawasi keadaan, instrumen berikut juga dapat dimanfaatkan guna merekam kondisi jalan atau bangunan.</p>

            <table class="tbl-official center-th" style="font-size: 9px; line-height: 1.2;">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 32%;">Nama Kamera</th>
                        <th style="width: 18%;">Ip Address</th>
                        <th style="width: 20%;">Area</th>
                        <th>Model Perangkat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $thermalCameras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($loop->iteration); ?></td>
                        <td><strong><?php echo e($cam->camera_name); ?></strong></td>
                        <td style="text-align: center;"><?php echo e($cam->ip_address); ?></td>
                        <td><?php echo e($cam->area_zone); ?></td>
                        <td><?php echo e($cam->device_model ?: (\App\Http\Controllers\CctvController::$officialThermalDefaults[$cam->camera_name]['model'] ?? 'DS-2TD2637-15/QY')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number">11</div>
        </div>
    </div>


    <!-- ==========================================
         PAGES 12 - 19: 5.1 LAPORAN MONITORING CCTV THERMAL & PTZ
         (8 Pages x 3 Cameras per Page = 24 Cameras)
         ========================================== -->
    <?php
        $thermalList = $thermalCameras->values();
        $pagesCount = ceil($thermalList->count() / 3);
    ?>

    <?php for($pageIdx = 0; $pageIdx < $pagesCount; $pageIdx++): ?>
    <?php
        $currPageCams = $thermalList->slice($pageIdx * 3, 3);
        $pageNum = 12 + $pageIdx;
    ?>
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <?php if($pageIdx === 0): ?>
            <h1 class="doc-title" style="margin-bottom: 2px;">5. Laporan Preverentif Maintenance</h1>
            <h2 class="section-heading" style="margin-bottom: 8px;">5.1 Laporan Monitoring CCTV Kamera Thermal dan PTZ</h2>
            <?php endif; ?>

            <?php $__currentLoopData = $currPageCams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="cam-inspect-card">
                <table class="cam-inspect-meta">
                    <tr>
                        <td class="label">Nama CCTV</td>
                        <td><strong><?php echo e($cam->camera_name); ?></strong></td>
                        <td class="label">Live View</td>
                        <td style="width: 15%;"><span class="<?php echo e($cam->status === 'Online' ? 'status-ok' : 'status-offline'); ?>"><?php echo e($cam->status === 'Online' ? 'OK' : 'OFFLINE'); ?></span></td>
                    </tr>
                    <tr>
                        <td class="label">IP Adress</td>
                        <td><?php echo e($cam->ip_address); ?></td>
                        <td class="label">Play Recording</td>
                        <td><span class="<?php echo e($cam->status === 'Online' ? 'status-ok' : 'status-offline'); ?>"><?php echo e($cam->status === 'Online' ? 'OK' : 'OFFLINE'); ?></span></td>
                    </tr>
                    <tr>
                        <td class="label">Device Model</td>
                        <td><?php echo e($cam->device_model ?: (\App\Http\Controllers\CctvController::$officialThermalDefaults[$cam->camera_name]['model'] ?? 'DS-2TD2637-15/QY')); ?></td>
                        <td class="label">Recording Rate</td>
                        <td><strong><?php echo e($cam->last_checked ?? ($cam->status === 'Online' ? '95%' : '0%')); ?></strong></td>
                    </tr>
                    <tr>
                        <td class="label" colspan="4">Tampilan Kamera</td>
                    </tr>
                </table>
                <div class="cam-inspect-photo-box">
                    <?php if(!empty($cam->image_path) && file_exists(public_path($cam->image_path))): ?>
                        <img src="<?php echo e(asset($cam->image_path)); ?>" alt="Tampilan Kamera <?php echo e($cam->camera_name); ?>">
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number"><?php echo e($pageNum); ?></div>
        </div>
    </div>
    <?php endfor; ?>


    <!-- ==========================================
         PAGES 20 - 23: 5.2 LAPORAN MONITORING KAMERA CCTV PTBA
         (The complete 150 camera table across 4 clean pages)
         ========================================== -->
    <?php
        $allCamerasList = $cameras->values();
        $perPage = 38;
        $chunks = $allCamerasList->chunk($perPage);
    ?>

    <?php $__currentLoopData = $chunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunkIdx => $chunkCams): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $pageNum = 20 + $chunkIdx;
        $startNo = $chunkIdx * $perPage;
    ?>
    <div class="page-sheet">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <?php if($chunkIdx === 0): ?>
            <h1 class="doc-title" style="margin-bottom: 8px;">5.2 Laporan Monitoring Kamera CCTV PTBA</h1>
            <?php endif; ?>

            <table class="tbl-official center-th" style="font-size: 8.5px; line-height: 1.15;">
                <thead>
                    <tr>
                        <th style="width: 5%;">No.</th>
                        <th style="width: 33%;">Name</th>
                        <th style="width: 17%;">Address</th>
                        <th style="width: 25%;">Area</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 10%;">Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $chunkCams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($startNo + $loop->iteration); ?></td>
                        <td><?php echo e($cam->camera_name); ?></td>
                        <td style="text-align: center;"><?php echo e($cam->ip_address); ?></td>
                        <td><?php echo e($cam->area_zone); ?></td>
                        <td style="text-align: center;"><span class="<?php echo e($cam->status === 'Online' ? 'status-ok' : 'status-offline'); ?>"><?php echo e($cam->status); ?></span></td>
                        <td style="text-align: center;"><?php echo e($cam->last_checked ?? ($cam->status === 'Online' ? '99%' : '0%')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number"><?php echo e($pageNum); ?></div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


    <?php
        $activityPageNum = 20 + count($chunks);
    ?>
    <!-- ==========================================
         PAGE <?php echo e($activityPageNum); ?>: 6. ACTIVITY
         ========================================== -->
    <div class="page-sheet" id="section-activity">
        <div>
            <div class="page-header">
                <div class="page-header-logo">
                    <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" style="height: 24px; object-fit: contain;" alt="Bukit Asam">
                </div>
            </div>

            <h1 class="doc-title">6. Activity</h1>

            <table class="tbl-official center-th" style="font-size: 9.5px; line-height: 1.25;">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 20%;">Nama</th>
                        <th style="width: 14%;">Tanggal</th>
                        <th style="width: 33%;">Kegiatan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($loop->iteration); ?></td>
                        <td style="white-space: pre-line;"><?php echo e($act->technician_name); ?></td>
                        <td style="text-align: center;"><?php echo e(\Carbon\Carbon::parse($act->activity_date)->format('j')); ?> <?php echo e($period); ?></td>
                        <td><?php echo e($act->activity_description); ?></td>
                        <td><?php echo e($act->remarks); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px 15px; color: #64748b; font-style: italic; font-size: 11px;">
                            Tidak ada catatan aktivitas operasional/pemeliharaan teknisi pada periode <?php echo e($period); ?>.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="page-footer">
            <div class="page-footer-classified"><b>Classified Document</b> | <?php echo e($period); ?></div>
            <div class="page-footer-number"><?php echo e($activityPageNum); ?></div>
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.get('auto') === '1') {
            window.addEventListener('load', async () => {
                try {
                    const promises = Array.from(document.images).map(img => {
                        if (img.complete) return Promise.resolve();
                        return new Promise(resolve => {
                            img.onload = img.onerror = resolve;
                        });
                    });
                    await Promise.all(promises);
                    setTimeout(() => { window.print(); }, 800);
                } catch(e) {
                    setTimeout(() => { window.print(); }, 1500);
                }
            });
        }

        // Auto-scroll to specific section (e.g. Activity on Page 27)
        function scrollToTargetSection() {
            const target = urlParams.get('section') || (window.location.hash ? window.location.hash.replace('#', '') : null);
            if (target) {
                const el = document.getElementById(target) || document.getElementById('section-' + target);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }

        if (window.location.hash || urlParams.get('section')) {
            window.addEventListener('DOMContentLoaded', () => {
                setTimeout(scrollToTargetSection, 100);
            });
            window.addEventListener('load', () => {
                setTimeout(scrollToTargetSection, 350);
            });
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\resources\views/reports/print.blade.php ENDPATH**/ ?>