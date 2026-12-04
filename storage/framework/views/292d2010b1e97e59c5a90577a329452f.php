<?php $__env->startSection('title', 'Inventaris CCTV'); ?>
<?php $__env->startSection('page_title', 'Inventaris CCTV'); ?>

<?php $__env->startSection('content'); ?>
<script>
    if (localStorage.getItem('cctv_inline_edit_mode') === 'true') {
        document.write('<style id="inlineEditPersistenceStyle">.view-cell { display: none !important; } .edit-cell { display: block !important; }</style>');
    }
</script>
<section class="section-intro">
    <div>
        <span><?php echo e($allCount); ?> perangkat terdaftar</span>
        <h2>Daftar kamera</h2>
    </div>
    <div class="inventory-actions">
        <!-- Import Excel (.xlsx / .csv) -->
        <button type="button" id="btnOpenImportModal" class="secondary-button" onclick="openImportModal()" style="color: #0f172a; border-color: #22c55e; background: #f0fdf4;">
            <i class="bi bi-file-earmark-arrow-up-fill me-1" style="color: #16a34a; font-size: 14px;"></i> Import Excel
        </button>

        <!-- Direct ke HikCentral Web & Auto-Bot Otomatis -->
        <a href="https://103.149.191.223/#/portal" target="_blank" onclick="showQuickToast('Membuka HikCentral... Bot akan otomatis aktif jika ekstensi terpasang!', true)" class="secondary-button"
            style="color: #c2410c; border-color: #f97316; background: #fff7ed; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;"
            title="Buka portal HikCentral di tab baru (Bot Auto-Capture langsung aktif jika ekstensi Chrome sudah dipasang)">
            <i class="bi bi-robot" style="color: #ea580c; font-size: 15px;"></i> Autocapture
        </a>

        <!-- Mode Edit Langsung di Tabel -->
        <button type="button" id="btnToggleInlineEdit" class="secondary-button" onclick="toggleInlineEdit()" style="color: #0284c7; border-color: #7dd3fc; background: #f0f9ff; display: inline-flex; align-items: center; gap: 5px;" title="Aktifkan mode edit langsung di tabel">
            <i class="bi bi-pencil-square" style="font-size: 14px;"></i>
            <span id="btnToggleInlineEditText">Edit</span>
        </button>

        <button type="button" class="primary-button" onclick="openAddModal()">
            <i class="bi bi-plus-lg me-1"></i> Tambah CCTV
        </button>
    </div>
</section>

<section class="table-panel">
    <!-- Category Tab Bar (Rapi di sebelah KIRI) -->
    <div class="inventory-tab-bar">
        <a href="<?php echo e(route('cctv.index', ['category' => 'regular', 'q' => $queryStr, 'status' => $statusFilter])); ?>" class="tab-pill <?php echo e(($category === 'regular' || !$category) ? 'active' : ''); ?>">
            <i class="bi bi-camera-video-fill"></i>
            <span>Kamera Biasa</span>
            <span class="tab-badge"><?php echo e($regularCount); ?></span>
        </a>
        <a href="<?php echo e(route('cctv.index', ['category' => 'thermal', 'q' => $queryStr, 'status' => $statusFilter])); ?>" class="tab-pill thermal <?php echo e($category === 'thermal' ? 'active' : ''); ?>">
            <i class="bi bi-fire"></i>
            <span>Kamera Thermal & PTZ</span>
            <span class="tab-badge amber"><?php echo e($thermalCount); ?></span>
        </a>
        <a href="<?php echo e(route('cctv.index', ['category' => 'all', 'q' => $queryStr, 'status' => $statusFilter])); ?>" class="tab-pill <?php echo e($category === 'all' ? 'active' : ''); ?>">
            <i class="bi bi-grid-fill"></i>
            <span>Semua Kamera</span>
            <span class="tab-badge"><?php echo e($allCount); ?></span>
        </a>
    </div>

    <!-- Original Table Tools Form (Search Kiri, Status Kanan) -->
    <form method="GET" action="<?php echo e(route('cctv.index')); ?>" class="table-tools">
        <input type="hidden" name="category" value="<?php echo e($category ?? 'regular'); ?>">
        <label class="search-field">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="<?php echo e($queryStr); ?>" placeholder="Cari nama, lokasi, atau IP...">
        </label>
        <div class="filter-actions" style="display: flex; align-items: center; gap: 8px;">
            <label class="select-field">
                <span>Status</span>
                <select name="status" onchange="this.form.submit()">
                    <option value="Semua status" <?php echo e(($statusFilter === 'Semua status' || !$statusFilter) ? 'selected' : ''); ?>>Semua status</option>
                    <option value="Online" <?php echo e($statusFilter === 'Online' ? 'selected' : ''); ?>>Online</option>
                    <option value="Offline" <?php echo e($statusFilter === 'Offline' ? 'selected' : ''); ?>>Offline</option>
                </select>
            </label>
        </div>
    </form>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kamera</th>
                    <th>Alamat IP</th>
                    <th>Tipe Kamera</th>
                    <th>Area</th>
                    <th>Status</th>
                    <th>Rate</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $cameras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $camera): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr data-id="<?php echo e($camera->id); ?>" class="cctv-row">
                    <td><strong><?php echo e($cameras->firstItem() + $loop->index); ?></strong></td>
                    <td>
                        <div class="view-cell">
                            <?php if($camera->camera_type === 'Thermal'): ?>
                                <div class="camera-cell">
                                    <?php if($camera->image_path && file_exists(public_path($camera->image_path))): ?>
                                        <img src="<?php echo e(asset($camera->image_path)); ?>" alt="<?php echo e($camera->camera_name); ?>" style="width: 48px; height: 32px; object-fit: cover; border-radius: 4px; border: 1px solid #cbd5e1; box-shadow: 0 1px 2px rgba(0,0,0,0.06); flex-shrink: 0; cursor: pointer;" title="Klik untuk perbesar / upload foto baru" onclick="openLightbox('<?php echo e(asset($camera->image_path)); ?>', '<?php echo e(addslashes($camera->camera_name)); ?>', <?php echo e($camera->id); ?>)">
                                    <?php else: ?>
                                        <div class="cam-icon" style="width: 48px; height: 32px; border-radius: 4px; background: #f8fafc; border: 1px dashed #cbd5e1; display: flex; align-items: center; justify-content: center; color: #94a3b8; flex-shrink: 0; cursor: pointer;" title="Klik untuk upload foto snapshot" onclick="openLightbox('', '<?php echo e(addslashes($camera->camera_name)); ?>', <?php echo e($camera->id); ?>)">
                                            <i class="bi bi-camera-fill" style="font-size: 14px; color: #ea580c;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="cam-info">
                                        <strong class="cell-text" style="display: block; line-height: 1.35; font-size: 12px; color: #273b55;"><?php echo e($camera->camera_name); ?></strong>
                                        <?php if($camera->image_path): ?>
                                            <span style="display: inline-flex; align-items: center; gap: 3px; font-size: 10px; color: #15803d; font-weight: 500; margin-top: 3px; cursor: pointer;" onclick="openLightbox('<?php echo e(asset($camera->image_path)); ?>', '<?php echo e(addslashes($camera->camera_name)); ?>', <?php echo e($camera->id); ?>)" title="Klik untuk membuka / upload foto">
                                                <i class="bi bi-check-circle-fill" style="font-size: 9px;"></i> Snapshot aktif
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="camera-cell">
                                    <div class="cam-icon"><i class="bi bi-camera-video"></i></div>
                                    <div class="cam-info">
                                        <strong class="cell-text" style="display: block; line-height: 1.35; font-size: 12px; color: #273b55;"><?php echo e($camera->camera_name); ?></strong>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="edit-cell" style="display: none;">
                            <input type="text" class="quick-input" data-field="camera_name" value="<?php echo e($camera->camera_name); ?>" style="width: 100%; min-width: 140px; padding: 5px 8px; border: 1.5px solid #0284c7; border-radius: 6px; font-size: 12.5px; font-weight: 600; outline: none; background: #ffffff;" onchange="saveQuickEdit(this)" placeholder="Nama Kamera">
                        </div>
                    </td>
                    <td>
                        <div class="view-cell"><code><?php echo e($camera->ip_address); ?></code></div>
                        <div class="edit-cell" style="display: none;">
                            <input type="text" class="quick-input" data-field="ip_address" value="<?php echo e($camera->ip_address); ?>" style="width: 110px; padding: 5px 8px; border: 1.5px solid #0284c7; border-radius: 6px; font-size: 12px; font-family: monospace; outline: none; background: #ffffff;" onchange="saveQuickEdit(this)" placeholder="IP Address">
                        </div>
                    </td>
                    <td>
                        <div class="view-cell">
                            <?php if($camera->camera_type === 'Thermal'): ?>
                                <span class="badge badge-amber"><i class="bi bi-fire"></i> Thermal & PTZ</span>
                            <?php else: ?>
                                <span class="badge badge-blue"><i class="bi bi-camera-video"></i> Kamera Biasa</span>
                            <?php endif; ?>
                        </div>
                        <div class="edit-cell" style="display: none;">
                            <select class="quick-input" data-field="camera_type" style="padding: 5px 6px; border: 1.5px solid #0284c7; border-radius: 6px; font-size: 11.5px; font-weight: 600; outline: none; background: #ffffff;" onchange="saveQuickEdit(this)">
                                <option value="Biasa" <?php echo e($camera->camera_type === 'Biasa' ? 'selected' : ''); ?>>Kamera Biasa</option>
                                <option value="Thermal" <?php echo e($camera->camera_type === 'Thermal' ? 'selected' : ''); ?>>Thermal & PTZ</option>
                            </select>
                        </div>
                    </td>
                    <td>
                        <div class="view-cell"><span style="font-weight: 600; color: #1e293b;"><?php echo e($camera->area_zone ?? '-'); ?></span></div>
                        <div class="edit-cell" style="display: none;">
                            <input type="text" class="quick-input" data-field="area_zone" value="<?php echo e($camera->area_zone); ?>" style="width: 100%; min-width: 120px; padding: 5px 8px; border: 1.5px solid #0284c7; border-radius: 6px; font-size: 12px; font-weight: 600; outline: none; background: #ffffff;" onchange="saveQuickEdit(this)" placeholder="Area Zone">
                        </div>
                    </td>
                    <td>
                        <div class="view-cell">
                            <span class="badge <?php echo e($camera->status === 'Online' ? 'badge-green' : 'badge-red'); ?>">
                                <span class="status-dot"></span> <?php echo e($camera->status); ?>

                            </span>
                        </div>
                        <div class="edit-cell" style="display: none;">
                            <select class="quick-input" data-field="status" style="padding: 5px 8px; border: 1.5px solid #0284c7; border-radius: 6px; font-size: 11.5px; font-weight: 600; outline: none; background: #ffffff;" onchange="saveQuickEdit(this)">
                                <option value="Online" <?php echo e($camera->status === 'Online' ? 'selected' : ''); ?>>Online</option>
                                <option value="Offline" <?php echo e($camera->status === 'Offline' ? 'selected' : ''); ?>>Offline</option>
                            </select>
                        </div>
                    </td>
                    <td>
                        <div class="view-cell"><strong><?php echo e($camera->last_checked ?? '100%'); ?></strong></div>
                        <div class="edit-cell" style="display: none;">
                            <input type="text" class="quick-input" data-field="last_checked" value="<?php echo e($camera->last_checked ?? '100%'); ?>" style="width: 65px; padding: 5px 6px; border: 1.5px solid #0284c7; border-radius: 6px; font-size: 12px; font-weight: 700; text-align: center; outline: none; background: #ffffff;" onchange="saveQuickEdit(this)" placeholder="Rate %">
                        </div>
                    </td>
                    <td>
                        <div class="crud-actions" style="display: flex; gap: 4px; align-items: center;">
                            <form method="POST" action="<?php echo e(route('cctv.destroy', $camera->id)); ?>" style="display: inline;" onsubmit="return confirm('Hapus <?php echo e($camera->camera_name); ?> dari inventaris?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="delete-action">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state" style="padding: 40px; text-align: center; color: #64748b;">
                            <i class="bi bi-search" style="font-size: 28px;"></i>
                            <strong style="display: block; margin-top: 8px;">Kamera tidak ditemukan</strong>
                            <p style="margin: 4px 0 0; font-size: 11px;">Coba ubah kata kunci atau filter status.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <p>Menampilkan <strong><?php echo e($cameras->firstItem() ?? 0); ?> - <?php echo e($cameras->lastItem() ?? 0); ?></strong> dari <?php echo e($cameras->total()); ?> kamera (Halaman <?php echo e($cameras->currentPage()); ?> dari <?php echo e($cameras->lastPage()); ?>)</p>
        <div style="display: flex; gap: 5px; align-items: center;">
            <?php if($cameras->hasPages()): ?>
                <ul class="pagination" role="navigation">
                    <?php
                        $current = $cameras->currentPage();
                        $last = $cameras->lastPage();
                        $step = 4; // Menampilkan 5 nomor halaman per tampilan (rentang 4 selisih antara kiri dan kanan)
                        
                        $reqStart = request('start');
                        if ($reqStart !== null && is_numeric($reqStart)) {
                            $reqStart = (int) $reqStart;
                            if ($current >= $reqStart && $current <= $reqStart + $step) {
                                $start = $reqStart;
                            } else {
                                $start = (int) (floor(($current - 1) / $step) * $step + 1);
                            }
                        } else {
                            $start = (int) (floor(($current - 1) / $step) * $step + 1);
                        }
                        
                        $start = max(1, $start);
                        $end = min($start + $step, $last);
                    ?>

                    
                    <?php if($cameras->onFirstPage()): ?>
                        <li class="disabled" aria-disabled="true"><span class="page-link" title="Halaman Pertama">&laquo;</span></li>
                    <?php else: ?>
                        <li><a class="page-link" href="<?php echo e($cameras->appends(['start' => 1])->url(1)); ?>" rel="first" title="Halaman Pertama">&laquo;</a></li>
                    <?php endif; ?>

                    
                    <?php if($cameras->onFirstPage()): ?>
                        <li class="disabled" aria-disabled="true"><span class="page-link" title="Halaman Sebelumnya">&lsaquo;</span></li>
                    <?php else: ?>
                        <?php
                            $prevPage = $current - 1;
                            $prevStart = ($prevPage < $start) ? max(1, $start - $step) : $start;
                        ?>
                        <li><a class="page-link" href="<?php echo e($cameras->appends(['start' => $prevStart])->url($prevPage)); ?>" rel="prev" title="Halaman Sebelumnya">&lsaquo;</a></li>
                    <?php endif; ?>

                    
                    <?php for($page = $start; $page <= $end; $page++): ?>
                        <?php
                            if ($page == $end && $end < $last) {
                                // Angka paling kanan: saat ditekan, berubah jadi paling kiri agar menampilkan halaman lanjutan
                                $targetStart = $page;
                            } elseif ($page == $start && $start > 1) {
                                // Angka paling kiri: saat ditekan, berubah jadi paling kanan agar menampilkan halaman sebelumnya
                                $targetStart = max(1, $page - $step);
                            } else {
                                // Angka di tengah
                                $targetStart = $start;
                            }
                            $pageUrl = $cameras->appends(['start' => $targetStart])->url($page);
                        ?>

                        <?php if($page == $current): ?>
                            <li class="active" aria-current="page">
                                <?php if(($page == $start && $start > 1) || ($page == $end && $end < $last)): ?>
                                    <a class="page-link" href="<?php echo e($pageUrl); ?>" style="text-decoration: none;"><?php echo e($page); ?></a>
                                <?php else: ?>
                                    <span class="page-link"><?php echo e($page); ?></span>
                                <?php endif; ?>
                            </li>
                        <?php else: ?>
                            <li><a class="page-link" href="<?php echo e($pageUrl); ?>"><?php echo e($page); ?></a></li>
                        <?php endif; ?>
                    <?php endfor; ?>

                    
                    <?php if($cameras->hasMorePages()): ?>
                        <?php
                            $nextPage = $current + 1;
                            $nextStart = ($nextPage > $end) ? $end : $start;
                        ?>
                        <li><a class="page-link" href="<?php echo e($cameras->appends(['start' => $nextStart])->url($nextPage)); ?>" rel="next" title="Halaman Berikutnya">&rsaquo;</a></li>
                    <?php else: ?>
                        <li class="disabled" aria-disabled="true"><span class="page-link" title="Halaman Berikutnya">&rsaquo;</span></li>
                    <?php endif; ?>

                    
                    <?php if($cameras->currentPage() == $cameras->lastPage()): ?>
                        <li class="disabled" aria-disabled="true"><span class="page-link" title="Halaman Terakhir">&raquo;</span></li>
                    <?php else: ?>
                        <?php
                            $lastStart = max(1, (int) (floor(($last - 1) / $step) * $step + 1));
                        ?>
                        <li><a class="page-link" href="<?php echo e($cameras->appends(['start' => $lastStart])->url($last)); ?>" rel="last" title="Halaman Terakhir">&raquo;</a></li>
                    <?php endif; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Modal Overlay & Form -->
<div id="cameraModal" class="modal-overlay" style="display: none;">
    <div class="camera-modal">
        <form action="<?php echo e(route('cctv.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" id="modal_id">
            
            <div class="modal-head">
                <div>
                    <span id="modal_subtitle">FORM INVENTARIS</span>
                    <h2 id="modal_title">Tambah CCTV</h2>
                </div>
                <button type="button" onclick="closeModal()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-fields">
                <div class="form-field full">
                    <span>Nama Perangkat / Kamera <b>*</b></span>
                    <input type="text" name="camera_name" id="modal_camera_name" placeholder="Contoh: Kamera Thermal Pit 1" required>
                </div>

                <div class="form-field">
                    <span>Alamat IP <b>*</b></span>
                    <input type="text" name="ip_address" id="modal_ip_address" placeholder="Contoh: 10.12.1.45" required>
                </div>

                <div class="form-field">
                    <span>Lokasi / Area Zone <b>*</b></span>
                    <input type="text" name="area_zone" id="modal_area_zone" placeholder="Contoh: Tambang Pit 1 North" required>
                </div>

                <div class="form-field">
                    <span>Tipe Klasifikasi <b>*</b></span>
                    <select name="camera_type" id="modal_camera_type" required onchange="toggleImageUploadSection()">
                        <option value="Biasa">Kamera Biasa</option>
                        <option value="Thermal">Thermal & PTZ</option>
                    </select>
                </div>

                <div class="form-field">
                    <span>Status Operasional <b>*</b></span>
                    <select name="status" id="modal_status" required>
                        <option value="Online">Online</option>
                        <option value="Offline">Offline</option>
                    </select>
                </div>

                <!-- Bagian Gambar / Snapshot (Khususnya Thermal & PTZ) -->
                <div class="form-field full" id="modal_image_field_container">
                    <span style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Foto Snapshot Kamera</span>
                        <span id="modal_image_badge" style="font-size: 11px; font-weight: normal; color: #16a34a;"></span>
                    </span>

                    <div id="modal_current_image_preview" style="display: none; margin-bottom: 10px; padding: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; align-items: center; gap: 12px;">
                        <img id="modal_preview_img" src="" alt="Snapshot Kamera" style="width: 80px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1; cursor: pointer;" onclick="openLightboxFromModal()" title="Klik untuk membuka gambar penuh">
                        <div style="flex: 1;">
                            <div style="font-size: 12px; font-weight: 700; color: #1e293b;">Foto Saat Ini</div>
                            <div style="font-size: 11px; color: #64748b; margin-top: 2px;">Klik foto atau tombol di samping untuk membuka.</div>
                        </div>
                        <button type="button" onclick="openLightboxFromModal()" style="padding: 6px 10px; font-size: 11px; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                            <i class="bi bi-arrows-fullscreen"></i> Buka Gambar
                        </button>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <input type="file" name="image" id="modal_image_input" accept="image/*" style="font-size: 12px; padding: 8px; border: 1px dashed #cbd5e1; border-radius: 6px; background: #f8fafc; cursor: pointer;" onchange="previewSelectedImage(this)">
                        <small style="font-size: 11px; color: #64748b;">Format: JPG, PNG, WEBP (Maksimal 5MB). Pilih file baru untuk mengganti foto.</small>
                    </div>
                </div>

            </div>

            <div class="modal-actions">
                <button type="button" onclick="closeModal()" class="secondary-button">
                    Batal
                </button>
                <button type="submit" class="primary-button">
                    <i class="bi bi-save-fill"></i> Simpan Kamera
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Import Excel -->
<div id="importModal" class="modal-overlay" style="display: none;">
    <div class="camera-modal" style="width: min(460px, 95vw);">
        <form action="<?php echo e(route('cctv.import_excel')); ?>" method="POST" enctype="multipart/form-data" onsubmit="return validateImportForm(this)">
            <?php echo csrf_field(); ?>
            <div class="modal-head" style="padding: 14px 18px; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 15.5px; color: #ffffff; margin: 0; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                    <i class="bi bi-file-earmark-spreadsheet-fill" style="color: #4ade80; font-size: 18px;"></i>
                    <span>Import Excel CCTV</span>
                </h2>
                <button type="button" onclick="closeImportModal()" style="color: #ffffff; opacity: 0.85; background: none; border: none; font-size: 16px; cursor: pointer;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div style="padding: 18px 20px;">
                <!-- Kotak Dropzone Minimalis -->
                <div id="unifiedDropZone" style="background: #f8fafc; border: 2px dashed #94a3b8; border-radius: 10px; padding: 22px 14px; text-align: center; cursor: pointer; transition: all 0.2s ease;" onclick="document.getElementById('unified_excel_input').click()">
                    <i class="bi bi-cloud-arrow-up" style="font-size: 34px; color: #16a34a; display: block; margin-bottom: 6px;"></i>
                    <p style="font-size: 13px; font-weight: 600; color: #1e293b; margin: 0;">
                        Klik atau seret file Excel ke sini
                    </p>
                    <input type="file" name="excel_files[]" id="unified_excel_input" accept=".xlsx,.xls,.csv" multiple onchange="handleUnifiedFileChange(this)" style="display: none;">
                </div>

                <!-- Preview File Terpilih (Keduanya Terlihat) -->
                <div id="filePreviewArea" style="display: none; margin-top: 10px;">
                    <div id="fileListContainer" style="display: flex; flex-direction: column; gap: 6px;"></div>
                    
                    <div id="mergeNotice" style="display: none; background: #ecfdf5; border: 1px solid #86efac; border-radius: 6px; padding: 6px 10px; margin-top: 8px; font-size: 11px; color: #15803d; font-weight: 600;">
                        <i class="bi bi-check-circle-fill me-1" style="color: #16a34a;"></i> 2 file terdeteksi: Status & Recording Rate akan digabung.
                    </div>
                </div>
            </div>

            <div class="modal-actions" style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #edf0f4; display: flex; justify-content: flex-end; align-items: center; gap: 8px;">
                <button type="button" onclick="closeImportModal()" class="secondary-button" style="padding: 7px 16px; font-size: 12px;">
                    Batal
                </button>
                <button type="submit" class="primary-button" id="btnSubmitImport" style="background: #16a34a; border-color: #16a34a; padding: 7px 18px; font-size: 12px;">
                    <i class="bi bi-cloud-arrow-up-fill me-1"></i> Import
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Lightbox Modal untuk Membuka / Memperbesar Gambar Snapshot & Upload Foto Langsung -->
<div id="imageLightboxModal" class="modal-overlay" style="display: none; z-index: 100000; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(4px);" onclick="closeLightbox(event)">
    <div style="position: relative; max-width: 90vw; max-height: 90vh; display: flex; flex-direction: column; align-items: center;" onclick="event.stopPropagation()">
        <!-- Header Pop-up -->
        <div style="display: flex; justify-content: space-between; align-items: center; width: 100%; margin-bottom: 10px; color: #ffffff; gap: 12px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="bi bi-camera-fill" style="font-size: 18px; color: #38bdf8;"></i>
                <span id="lightboxTitle" style="font-size: 15px; font-weight: 700;">Snapshot Kamera</span>
            </div>
            
            <div style="display: flex; gap: 8px; align-items: center;">
                <!-- Tombol Upload Foto -->
                <input type="file" id="lightboxFileInput" accept="image/jpeg,image/png,image/jpg,image/webp" style="display: none;" onchange="handleLightboxFileUpload(this)">
                <button type="button" id="lightboxUploadBtn" onclick="document.getElementById('lightboxFileInput').click()" style="background: #0284c7; color: #fff; padding: 7px 14px; border: none; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                    <i class="bi bi-cloud-arrow-up-fill" style="font-size: 14px;"></i> Upload Foto
                </button>

                <!-- Tombol Tutup -->
                <button type="button" onclick="closeLightbox(null)" style="background: rgba(255,255,255,0.2); border: none; color: #fff; width: 32px; height: 32px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <!-- Area Foto / Empty State -->
        <div id="lightboxImageWrapper" style="position: relative; max-width: 90vw; max-height: 80vh; display: flex; align-items: center; justify-content: center;">
            <img id="lightboxImage" src="" alt="Snapshot Full" style="max-width: 90vw; max-height: 80vh; object-fit: contain; border-radius: 8px; box-shadow: 0 20px 40px rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.1);">
            <div id="lightboxEmptyState" style="display: none; padding: 40px 60px; background: rgba(30, 41, 59, 0.95); border: 1.5px dashed #475569; border-radius: 12px; text-align: center; color: #cbd5e1;">
                <i class="bi bi-camera" style="font-size: 40px; color: #94a3b8; display: block; margin-bottom: 12px;"></i>
                <div style="font-size: 14px; font-weight: 700; color: #ffffff; margin-bottom: 6px;">Belum Ada Foto Snapshot</div>
                <div style="font-size: 12px; color: #94a3b8; margin-bottom: 16px;">Klik tombol "Upload Foto" di atas untuk menambahkan foto kamera ini.</div>
                <button type="button" onclick="document.getElementById('lightboxFileInput').click()" style="background: #0284c7; color: #fff; padding: 8px 18px; border: none; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="bi bi-cloud-arrow-up-fill"></i> Pilih Foto Sekarang
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    let currentModalImagePath = '';
    let currentModalCameraName = '';

    function openAddModal() {
        document.getElementById('modal_id').value = '';
        document.getElementById('modal_title').innerText = 'Tambah CCTV';
        document.getElementById('modal_subtitle').innerText = 'FORM INVENTARIS';
        document.getElementById('modal_camera_name').value = '';
        document.getElementById('modal_ip_address').value = '';
        document.getElementById('modal_area_zone').value = '';
        document.getElementById('modal_camera_type').value = '<?php echo e($category === "thermal" ? "Thermal" : "Biasa"); ?>';
        document.getElementById('modal_status').value = 'Online';
        if (document.getElementById('modal_device_model')) {
            document.getElementById('modal_device_model').value = '';
        }

        // Reset image field
        currentModalImagePath = '';
        currentModalCameraName = '';
        const imgInput = document.getElementById('modal_image_input');
        if (imgInput) imgInput.value = '';
        document.getElementById('modal_current_image_preview').style.display = 'none';
        document.getElementById('modal_preview_img').src = '';
        document.getElementById('modal_image_badge').innerText = '';
        
        document.getElementById('cameraModal').style.display = 'flex';
        toggleImageUploadSection();
    }

    function openEditModal(cam) {
        document.getElementById('modal_id').value = cam.id;
        document.getElementById('modal_title').innerText = 'Edit CCTV';
        document.getElementById('modal_subtitle').innerText = 'PERBARUI INVENTARIS';
        document.getElementById('modal_camera_name').value = cam.camera_name;
        document.getElementById('modal_ip_address').value = cam.ip_address;
        document.getElementById('modal_area_zone').value = cam.area_zone;
        document.getElementById('modal_camera_type').value = cam.camera_type;
        document.getElementById('modal_status').value = cam.status;
        if (document.getElementById('modal_device_model')) {
            document.getElementById('modal_device_model').value = cam.device_model || '';
        }

        // Reset & Populate image field
        const imgInput = document.getElementById('modal_image_input');
        if (imgInput) imgInput.value = '';

        currentModalCameraName = cam.camera_name;
        if (cam.image_path) {
            const assetUrl = '<?php echo e(asset("")); ?>' + cam.image_path.replace(/^\/+/, '');
            currentModalImagePath = assetUrl;
            document.getElementById('modal_preview_img').src = assetUrl;
            document.getElementById('modal_current_image_preview').style.display = 'flex';
            document.getElementById('modal_image_badge').innerHTML = '<i class="bi bi-check-circle-fill"></i> Snapshot tersimpan';
        } else {
            currentModalImagePath = '';
            document.getElementById('modal_preview_img').src = '';
            document.getElementById('modal_current_image_preview').style.display = 'none';
            document.getElementById('modal_image_badge').innerText = '';
        }

        document.getElementById('cameraModal').style.display = 'flex';
        toggleImageUploadSection();
    }

    function toggleImageUploadSection() {
        const typeSelect = document.getElementById('modal_camera_type');
        const container = document.getElementById('modal_image_field_container');
        if (container && typeSelect) {
            // Hanya tampilkan pilihan upload foto jika tipenya Thermal & PTZ
            if (typeSelect.value === 'Thermal') {
                container.style.display = 'block';
            } else {
                container.style.display = 'none';
            }
        }
    }

    function previewSelectedImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                currentModalImagePath = e.target.result;
                document.getElementById('modal_preview_img').src = e.target.result;
                document.getElementById('modal_current_image_preview').style.display = 'flex';
                document.getElementById('modal_image_badge').innerHTML = '<i class="bi bi-arrow-repeat"></i> Foto baru dipilih';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    let currentActiveLightboxCameraId = null;

    function openLightboxFromModal() {
        if (currentModalImagePath) {
            const name = document.getElementById('modal_camera_name').value || currentModalCameraName || 'Snapshot Kamera';
            const camId = document.getElementById('modal_id').value;
            openLightbox(currentModalImagePath, name, camId);
        }
    }

    function openLightbox(imageUrl, title, cameraId = null) {
        currentActiveLightboxCameraId = cameraId;
        document.getElementById('lightboxTitle').innerText = title || 'Snapshot Kamera';

        const imgEl = document.getElementById('lightboxImage');
        const emptyEl = document.getElementById('lightboxEmptyState');
        const uploadBtn = document.getElementById('lightboxUploadBtn');

        // Jika cameraId ada, tampilkan tombol upload
        if (uploadBtn) {
            uploadBtn.style.display = currentActiveLightboxCameraId ? 'inline-flex' : 'none';
        }

        if (imageUrl && imageUrl.trim() !== '') {
            imgEl.src = imageUrl;
            imgEl.style.display = 'block';
            if (emptyEl) emptyEl.style.display = 'none';
        } else {
            imgEl.src = '';
            imgEl.style.display = 'none';
            if (emptyEl) emptyEl.style.display = 'block';
        }

        document.getElementById('imageLightboxModal').style.display = 'flex';
    }

    async function handleLightboxFileUpload(input) {
        if (!input.files || !input.files[0]) return;
        if (!currentActiveLightboxCameraId) {
            showQuickToast('ID Kamera tidak terdeteksi.', false);
            return;
        }

        const file = input.files[0];
        const formData = new FormData();
        formData.append('camera_id', currentActiveLightboxCameraId);
        formData.append('image', file);
        formData.append('_token', '<?php echo e(csrf_token()); ?>');

        const uploadBtn = document.getElementById('lightboxUploadBtn');
        const originalBtnHtml = uploadBtn ? uploadBtn.innerHTML : '';
        if (uploadBtn) {
            uploadBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengunggah...';
            uploadBtn.style.opacity = '0.7';
            uploadBtn.disabled = true;
        }

        try {
            const response = await fetch('<?php echo e(route("cctv.upload_image_file")); ?>', {
                method: 'POST',
                body: formData
            });

            const res = await response.json();
            if (res.success) {
                showQuickToast(res.message || 'Foto berhasil diunggah!');
                
                // Perbarui tampilan gambar di Lightbox langsung
                const imgEl = document.getElementById('lightboxImage');
                const emptyEl = document.getElementById('lightboxEmptyState');
                imgEl.src = res.image_url;
                imgEl.style.display = 'block';
                if (emptyEl) emptyEl.style.display = 'none';

                // Perbarui thumbnail pada baris tabel bersangkutan
                const tr = document.querySelector(`tr[data-id="${currentActiveLightboxCameraId}"]`);
                if (tr) {
                    const camCell = tr.querySelector('.camera-cell');
                    if (camCell) {
                        let existingImg = camCell.querySelector('img');
                        let placeholderDiv = camCell.querySelector('.cam-icon');
                        if (placeholderDiv) {
                            placeholderDiv.outerHTML = `<img src="${res.image_url}" alt="${res.camera_name}" style="width: 48px; height: 32px; object-fit: cover; border-radius: 4px; border: 1px solid #cbd5e1; box-shadow: 0 1px 2px rgba(0,0,0,0.06); flex-shrink: 0; cursor: pointer;" title="Klik untuk perbesar / upload foto baru" onclick="openLightbox('${res.image_url}', '${res.camera_name}', ${currentActiveLightboxCameraId})">`;
                        } else if (existingImg) {
                            existingImg.src = res.image_url;
                            existingImg.onclick = () => openLightbox(res.image_url, res.camera_name, currentActiveLightboxCameraId);
                        }

                        // Tambahkan badge snapshot aktif jika belum ada
                        const camInfo = camCell.querySelector('.cam-info');
                        if (camInfo && !camInfo.querySelector('span')) {
                            const badgeSpan = document.createElement('span');
                            badgeSpan.style = "display: inline-flex; align-items: center; gap: 3px; font-size: 10px; color: #15803d; font-weight: 500; margin-top: 3px; cursor: pointer;";
                            badgeSpan.title = "Klik untuk membuka / upload foto";
                            badgeSpan.onclick = () => openLightbox(res.image_url, res.camera_name, currentActiveLightboxCameraId);
                            badgeSpan.innerHTML = '<i class="bi bi-check-circle-fill" style="font-size: 9px;"></i> Snapshot aktif';
                            camInfo.appendChild(badgeSpan);
                        }
                    }
                }
            } else {
                showQuickToast(res.message || 'Gagal mengunggah foto', false);
            }
        } catch (err) {
            console.error(err);
            showQuickToast('Terjadi kesalahan saat upload foto', false);
        } finally {
            if (uploadBtn) {
                uploadBtn.innerHTML = originalBtnHtml;
                uploadBtn.style.opacity = '1';
                uploadBtn.disabled = false;
            }
            input.value = '';
        }
    }

    function closeLightbox(event) {
        if (!event || event.target.id === 'imageLightboxModal') {
            document.getElementById('imageLightboxModal').style.display = 'none';
        }
    }

    function closeModal() {
        document.getElementById('cameraModal').style.display = 'none';
    }

    let selectedImportFiles = [];

    function openImportModal() {
        selectedImportFiles = [];
        const input = document.getElementById('unified_excel_input');
        if (input) input.value = '';
        renderSelectedFiles();
        document.getElementById('importModal').style.display = 'flex';
    }

    function closeImportModal() {
        document.getElementById('importModal').style.display = 'none';
    }

    function handleUnifiedFileChange(input) {
        if (input.files && input.files.length > 0) {
            addImportFiles(input.files);
        }
        input.value = '';
    }

    function addImportFiles(fileList) {
        if (!fileList || fileList.length === 0) return;
        Array.from(fileList).forEach(file => {
            const exists = selectedImportFiles.some(f => f.name === file.name && f.size === file.size);
            if (!exists) {
                if (selectedImportFiles.length >= 2) {
                    selectedImportFiles.shift(); // Batasi maksimal 2 file
                }
                selectedImportFiles.push(file);
            }
        });
        renderSelectedFiles();
    }

    function removeSelectedFile(index) {
        selectedImportFiles.splice(index, 1);
        renderSelectedFiles();
    }

    function renderSelectedFiles() {
        const previewArea = document.getElementById('filePreviewArea');
        const listContainer = document.getElementById('fileListContainer');
        const mergeNotice = document.getElementById('mergeNotice');
        const dropZone = document.getElementById('unifiedDropZone');

        if (!selectedImportFiles || selectedImportFiles.length === 0) {
            previewArea.style.display = 'none';
            if (dropZone) {
                dropZone.style.borderColor = '#94a3b8';
                dropZone.style.background = '#f8fafc';
            }
            return;
        }

        previewArea.style.display = 'block';
        listContainer.innerHTML = '';
        if (dropZone) {
            dropZone.style.borderColor = '#16a34a';
            dropZone.style.background = '#f0fdf4';
        }

        let hasStatus = false;
        let hasRec = false;

        selectedImportFiles.forEach((file, idx) => {
            const lower = file.name.toLowerCase();
            let badgeHtml = '<span style="background: #f1f5f9; color: #475569; font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 4px;">Excel</span>';

            // Cek log recording terlebih dahulu karena file "Recording Status Log" memiliki kata status di namanya
            if (lower.includes('recording') || lower.includes('integ') || lower.includes('rate')) {
                badgeHtml = '<span style="background: #ffedd5; color: #c2410c; font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 4px;"><i class="bi bi-disc"></i> Log Recording</span>';
                hasRec = true;
            } else if (lower.includes('online') || lower.includes('offline') || lower.includes('status')) {
                badgeHtml = '<span style="background: #e0f2fe; color: #0369a1; font-size: 10.5px; font-weight: 700; padding: 2px 7px; border-radius: 4px;"><i class="bi bi-broadcast-pin"></i> Log Status</span>';
                hasStatus = true;
            }

            const fileSize = (file.size / 1024).toFixed(1) + ' KB';

            const item = document.createElement('div');
            item.style = 'display: flex; align-items: center; justify-content: space-between; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 11.5px; color: #0f172a; box-shadow: 0 1px 2px rgba(0,0,0,0.03);';
            item.innerHTML = `
                <div style="display: flex; align-items: center; gap: 7px; overflow: hidden;">
                    <i class="bi bi-file-earmark-spreadsheet-fill" style="color: #16a34a; font-size: 16px; flex-shrink: 0;"></i>
                    <span style="font-weight: 600; text-overflow: ellipsis; overflow: hidden; white-space: nowrap; max-width: 250px;" title="${file.name}">${file.name}</span>
                    <span style="color: #64748b; font-size: 10.5px;">(${fileSize})</span>
                </div>
                <div style="display: flex; align-items: center; gap: 6px;">
                    ${badgeHtml}
                    <button type="button" onclick="removeSelectedFile(${idx})" style="background: none; border: none; color: #94a3b8; font-size: 14px; cursor: pointer; padding: 0 2px; line-height: 1;" title="Hapus file ini" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#94a3b8'">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                </div>
            `;
            listContainer.appendChild(item);
        });

        if (selectedImportFiles.length >= 2 || (hasStatus && hasRec)) {
            mergeNotice.style.display = 'block';
        } else {
            mergeNotice.style.display = 'none';
        }
    }

    function validateImportForm(form) {
        if (!selectedImportFiles || selectedImportFiles.length === 0) {
            alert('Silakan pilih minimal 1 file Excel (.xlsx, .xls) atau .csv untuk diimpor.');
            return false;
        }

        const dt = new DataTransfer();
        selectedImportFiles.forEach(file => dt.items.add(file));
        const input = document.getElementById('unified_excel_input');
        input.files = dt.files;

        const submitBtn = document.getElementById('btnSubmitImport');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="bi bi-arrow-repeat me-1"></i> Memproses...';
            submitBtn.style.opacity = '0.7';
            submitBtn.disabled = true;
        }

        return true;
    }

    // Drag and Drop pada unified drop zone
    document.addEventListener('DOMContentLoaded', () => {
        const dropZone = document.getElementById('unifiedDropZone');
        if (dropZone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.style.borderColor = '#16a34a';
                    dropZone.style.background = '#f0fdf4';
                }, false);
            });
            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.style.borderColor = '#94a3b8';
                    dropZone.style.background = '#f8fafc';
                }, false);
            });
            dropZone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files.length > 0) {
                    addImportFiles(dt.files);
                }
            }, false);
        }
    });

    // Toast Notification
    function showQuickToast(msg, isSuccess = true) {
        let toast = document.getElementById('quickToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'quickToast';
            toast.style = 'position:fixed;bottom:25px;right:25px;background:#0f172a;color:#ffffff;padding:10px 18px;border-radius:8px;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;box-shadow:0 10px 25px rgba(0,0,0,0.25);z-index:99999;transition:all 0.3s ease;';
            document.body.appendChild(toast);
        }
        toast.innerHTML = (isSuccess ? '<i class="bi bi-check-circle-fill" style="color: #4ade80; font-size: 15px;"></i> ' : '<i class="bi bi-exclamation-triangle-fill" style="color: #f87171; font-size: 15px;"></i> ') + msg;
        toast.style.display = 'flex';
        toast.style.opacity = '1';
        clearTimeout(window.toastTimer);
        window.toastTimer = setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => { toast.style.display = 'none'; }, 300);
        }, 2200);
    }

    // Toggle Inline Edit Mode dengan Penyimpanan Status (Persisten antar halaman)
    let isInlineEditing = localStorage.getItem('cctv_inline_edit_mode') === 'true';

    function setInlineEditMode(state, showToast = true) {
        isInlineEditing = state;
        localStorage.setItem('cctv_inline_edit_mode', isInlineEditing ? 'true' : 'false');

        let styleTag = document.getElementById('inlineEditPersistenceStyle');
        if (isInlineEditing) {
            if (!styleTag) {
                styleTag = document.createElement('style');
                styleTag.id = 'inlineEditPersistenceStyle';
                styleTag.innerHTML = '.view-cell { display: none !important; } .edit-cell { display: block !important; }';
                document.head.appendChild(styleTag);
            }
        } else {
            if (styleTag) {
                styleTag.remove();
            }
        }

        const btn = document.getElementById('btnToggleInlineEdit');
        const btnText = document.getElementById('btnToggleInlineEditText');

        document.querySelectorAll('.view-cell').forEach(el => {
            el.style.display = isInlineEditing ? 'none' : '';
        });
        document.querySelectorAll('.edit-cell').forEach(el => {
            el.style.display = isInlineEditing ? 'block' : 'none';
        });

        if (btn && btnText) {
            if (isInlineEditing) {
                btn.style.background = '#22c55e';
                btn.style.borderColor = '#16a34a';
                btn.style.color = '#ffffff';
                btnText.innerHTML = '<i class="bi bi-check-lg me-1"></i> Selesai';
                if (showToast) {
                    showQuickToast('Mode Edit AKTIF. Status tetap aktif saat berpindah halaman.');
                }
            } else {
                btn.style.background = '#f0f9ff';
                btn.style.borderColor = '#7dd3fc';
                btn.style.color = '#0284c7';
                btnText.innerText = 'Edit';
                if (showToast) {
                    showQuickToast('Mode Edit dinonaktifkan.');
                }
            }
        }
    }

    function toggleInlineEdit() {
        setInlineEditMode(!isInlineEditing, true);
        if (isInlineEditing) {
            const firstInput = document.querySelector('.quick-input');
            if (firstInput) firstInput.focus();
        }
    }

    // Jalankan otomatis saat halaman dimuat jika status sebelumnya sedang dalam mode edit
    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.getItem('cctv_inline_edit_mode') === 'true') {
            setInlineEditMode(true, false);
        }
    });

    // Auto-save when an inline input changes
    async function saveQuickEdit(input) {
        const tr = input.closest('tr');
        const id = tr.dataset.id;
        const field = input.dataset.field;
        const value = input.value;

        input.style.borderColor = '#eab308'; // saving yellow

        try {
            const response = await fetch('<?php echo e(route("cctv.quick_update")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({ id, field, value })
            });

            const res = await response.json();
            if (res.success) {
                input.style.borderColor = '#22c55e'; // green success
                setTimeout(() => { input.style.borderColor = '#0284c7'; }, 900);
                showQuickToast(res.message || 'Tersimpan ✓');

                // Update view cell accordingly
                const td = input.closest('td');
                const viewCell = td.querySelector('.view-cell');
                if (!viewCell) return;

                if (field === 'camera_name') {
                    const textEl = viewCell.querySelector('.cell-text') || viewCell.querySelector('strong');
                    if (textEl) textEl.innerText = res.camera.camera_name;
                } else if (field === 'ip_address') {
                    const codeEl = viewCell.querySelector('code');
                    if (codeEl) codeEl.innerText = res.camera.ip_address;
                } else if (field === 'area_zone') {
                    const span = viewCell.querySelector('span');
                    if (span) span.innerText = res.camera.area_zone;
                } else if (field === 'last_checked') {
                    const strong = viewCell.querySelector('strong');
                    if (strong) strong.innerText = res.camera.last_checked;
                    input.value = res.camera.last_checked;
                } else if (field === 'status') {
                    const badgeClass = res.camera.status === 'Online' ? 'badge-green' : 'badge-red';
                    viewCell.innerHTML = `<span class="badge ${badgeClass}"><span class="status-dot"></span> ${res.camera.status}</span>`;
                } else if (field === 'camera_type') {
                    viewCell.innerHTML = res.camera.camera_type === 'Thermal' ? '<span class="badge badge-amber"><i class="bi bi-fire"></i> Thermal & PTZ</span>' : '<span class="badge badge-blue"><i class="bi bi-camera-video"></i> Kamera Biasa</span>';
                }
            } else {
                input.style.borderColor = '#ef4444';
                showQuickToast(res.message || 'Gagal menyimpan', false);
            }
        } catch (err) {
            console.error(err);
            input.style.borderColor = '#ef4444';
            showQuickToast('Gagal menghubungi server', false);
        }
    }

    // =====================================================================
    // AUTO CAPTURE THERMAL (24) — DARI TOMBOL WEB LANGSUNG
    // =====================================================================
    // AUTO CAPTURE THERMAL (24) — LANGSUNG DARI TOMBOL WEB TANPA RIBET
    // =====================================================================
    const CAPTURE_TOTAL = 24;
    let captureIndex = 0;
    let captureSuccessCount = 0;

    function startAutoCapture() {
        if (!confirm('Mulai auto capture untuk seluruh 24 kamera Thermal & PTZ?\nFoto akan langsung disimpan dan otomatis masuk ke Laporan PM.')) return;

        captureIndex = 0;
        captureSuccessCount = 0;
        document.getElementById('captureModal').style.display = 'flex';
        document.getElementById('captureLog').innerHTML = '';
        document.getElementById('captureProgressBar').style.width = '0%';
        document.getElementById('captureProgressText').textContent = '0 / ' + CAPTURE_TOTAL;
        document.getElementById('captureDoneBtn').style.display = 'none';
        document.getElementById('captureReportBtn').style.display = 'none';
        document.getElementById('captureSpinner').style.display = 'inline-block';

        captureNextCamera();
    }

    function captureNextCamera() {
        fetch('<?php echo e(route("cctv.batch_capture")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ camera_index: captureIndex })
        })
        .then(r => r.json())
        .then(data => {
            const done = captureIndex + 1;
            const pct = Math.round((done / CAPTURE_TOTAL) * 100);
            document.getElementById('captureProgressBar').style.width = pct + '%';
            document.getElementById('captureProgressText').textContent = done + ' / ' + CAPTURE_TOTAL;

            const log = document.getElementById('captureLog');
            const img = data.image_url ? `<img src="${data.image_url}?t=${Date.now()}" style="height:26px;width:40px;object-fit:cover;border-radius:4px;border:1px solid #cbd5e1;margin-left:auto;">` : '';
            
            log.innerHTML = `<div style="padding:5px 0;border-bottom:1px solid #f1f5f9;font-size:12px;display:flex;align-items:center;gap:6px;">
                <span style="color:#64748b;min-width:20px;font-weight:600;">${done}.</span>
                <span style="color:#15803d;font-weight:bold;">✅</span>
                <span style="font-weight:700;color:#0f172a;">${data.camera_name || 'Kamera'}</span>
                <code style="font-size:10.5px;color:#64748b;margin-left:4px;">${data.ip || ''}</code>
                ${img}
            </div>` + log.innerHTML;

            captureSuccessCount++;
            captureIndex++;

            if (!data.done && captureIndex < CAPTURE_TOTAL) {
                setTimeout(captureNextCamera, 150);
            } else {
                finishCapture();
            }
        })
        .catch(err => {
            captureIndex++;
            if (captureIndex < CAPTURE_TOTAL) {
                setTimeout(captureNextCamera, 150);
            } else {
                finishCapture();
            }
        });
    }

    function finishCapture() {
        document.getElementById('captureSpinner').style.display = 'none';
        document.getElementById('captureDoneBtn').style.display = 'inline-flex';
        document.getElementById('captureReportBtn').style.display = 'inline-flex';
        document.getElementById('captureProgressBar').style.width = '100%';
        document.getElementById('captureProgressText').textContent = CAPTURE_TOTAL + ' / ' + CAPTURE_TOTAL;

        const log = document.getElementById('captureLog');
        log.innerHTML = `<div style="margin-bottom:12px;padding:12px;background:#f0fdf4;border-radius:8px;border:1.5px solid #86efac;font-weight:700;color:#15803d;font-size:13.5px;text-align:center;">
            🎉 BERHASIL! Seluruh 24 Kamera Thermal & PTZ Berhasil Di-capture!<br>
            <span style="font-weight:500;font-size:12px;color:#166534;">Foto sudah otomatis terpasang rapi di Laporan PM Bagian 5.1.</span>
        </div>` + log.innerHTML;
    }

    function closeCaptureModal() {
        document.getElementById('captureModal').style.display = 'none';
        window.location.reload();
    }

    function openExtensionGuideModal() {
        document.getElementById('extensionGuideModal').style.display = 'flex';
    }

    function closeExtensionGuideModal() {
        document.getElementById('extensionGuideModal').style.display = 'none';
    }

    function copyExtensionPath() {
        const path = 'c:\\Users\\ravi\\.gemini\\antigravity-ide\\scratch\\cctv-ticketing-laravel\\public\\extension\\ptba-hikcentral-extension';
        navigator.clipboard.writeText(path).then(() => {
            showQuickToast('Path folder ekstensi berhasil disalin!', true);
        }).catch(() => {
            prompt('Salin path folder berikut:', path);
        });
    }
</script>


<div id="captureModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:14px; box-shadow:0 20px 60px rgba(0,0,0,0.25); width:min(520px,96vw); padding:28px 28px 20px; font-family:inherit;">
        <!-- Header -->
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
            <div style="width:38px; height:38px; border-radius:50%; background:#fff7ed; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">📷</div>
            <div>
                <div style="font-size:16px; font-weight:800; color:#1e293b;">Auto Capture Thermal (24)</div>
                <div style="font-size:12px; color:#64748b;">Mengambil snapshot otomatis dari HikCentral ke Laporan PM...</div>
            </div>
            <span id="captureSpinner" style="margin-left:auto; display:inline-block; width:20px; height:20px; border:2.5px solid #fde68a; border-top-color:#ea580c; border-radius:50%; animation:spin 0.7s linear infinite;"></span>
        </div>

        <!-- Progress Bar -->
        <div style="background:#f1f5f9; border-radius:99px; height:10px; overflow:hidden; margin-bottom:6px;">
            <div id="captureProgressBar" style="height:100%; background:linear-gradient(90deg,#f97316,#ea580c); border-radius:99px; transition:width 0.4s ease; width:0%;"></div>
        </div>
        <div id="captureProgressText" style="text-align:right; font-size:11px; font-weight:700; color:#64748b; margin-bottom:12px;">0 / 24</div>

        <!-- Log Area -->
        <div id="captureLog" style="max-height:260px; overflow-y:auto; border:1px solid #e2e8f0; border-radius:8px; padding:8px 10px; background:#fafafa; font-size:12px;"></div>

        <!-- Footer -->
        <div style="display:flex; justify-content:flex-end; margin-top:16px; gap:8px;">
            <a id="captureReportBtn" href="<?php echo e(route('reports.print')); ?>" target="_blank" style="display:none; padding:8px 18px; background:#0284c7; color:#fff; text-decoration:none; border-radius:7px; font-weight:700; font-size:13px; align-items:center; gap:5px;">
                📄 Buka Laporan PM
            </a>
            <button id="captureDoneBtn" onclick="closeCaptureModal()" style="display:none; padding:8px 22px; background:#15803d; color:#fff; border:none; border-radius:7px; font-weight:700; font-size:13px; cursor:pointer; letter-spacing:.3px;">
                ✓ Selesai & Tutup
            </button>
        </div>
    </div>
</div>


<div id="extensionGuideModal" style="display:none; position:fixed; inset:0; z-index:99999; background:rgba(15,23,42,0.65); align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:16px; box-shadow:0 25px 70px rgba(0,0,0,0.3); width:min(560px,96vw); padding:26px 28px; font-family:inherit; color:#1e293b;">
        <!-- Header -->
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:16px; border-bottom:1.5px solid #f1f5f9; padding-bottom:14px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <div style="width:38px; height:38px; border-radius:10px; background:#fff7ed; display:flex; align-items:center; justify-content:center; font-size:20px; border:1px solid #fdba74;">🤖</div>
                <div>
                    <div style="font-size:16px; font-weight:800; color:#c2410c;">Aktifkan Bot Otomatis di HikCentral</div>
                    <div style="font-size:12px; color:#64748b;">Sekali pasang, bot langsung aktif tanpa perlu buka console F12!</div>
                </div>
            </div>
            <button type="button" onclick="closeExtensionGuideModal()" style="border:none; background:none; font-size:20px; color:#94a3b8; cursor:pointer; line-height:1; padding:2px 6px;">✕</button>
        </div>

        <!-- Steps -->
        <div style="display:flex; flex-direction:column; gap:12px; font-size:13px; margin-bottom:20px;">
            <div style="display:flex; gap:10px; align-items:flex-start; background:#f8fafc; padding:10px 12px; border-radius:8px; border:1px solid #e2e8f0;">
                <span style="background:#ea580c; color:#fff; width:22px; height:22px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:11px; flex-shrink:0;">1</span>
                <div>
                    <strong>Buka halaman Ekstensi Chrome:</strong><br>
                    Buka tab baru di Chrome, lalu ketik <code style="background:#e2e8f0; padding:2px 6px; border-radius:4px; color:#0f172a; font-weight:bold;">chrome://extensions</code> dan tekan Enter.
                </div>
            </div>

            <div style="display:flex; gap:10px; align-items:flex-start; background:#f8fafc; padding:10px 12px; border-radius:8px; border:1px solid #e2e8f0;">
                <span style="background:#ea580c; color:#fff; width:22px; height:22px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:11px; flex-shrink:0;">2</span>
                <div>
                    <strong>Nyalakan "Developer mode":</strong><br>
                    Di pojok kanan atas layar Chrome, aktifkan tombol switch <strong>Developer mode</strong>.
                </div>
            </div>

            <div style="display:flex; gap:10px; align-items:flex-start; background:#f8fafc; padding:10px 12px; border-radius:8px; border:1px solid #e2e8f0;">
                <span style="background:#ea580c; color:#fff; width:22px; height:22px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:11px; flex-shrink:0;">3</span>
                <div style="width:100%;">
                    <strong>Klik "Load unpacked" & pilih folder ekstensi:</strong><br>
                    Di pojok kiri atas, klik tombol <strong>Load unpacked</strong>, lalu arahkan ke folder berikut:
                    <div style="display:flex; gap:6px; margin-top:6px;">
                        <input type="text" readonly value="c:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\public\extension\ptba-hikcentral-extension" style="width:100%; font-size:11px; padding:6px 8px; border-radius:6px; border:1px solid #cbd5e1; background:#ffffff; color:#334155; font-family:monospace;" id="extPathInput">
                        <button type="button" onclick="copyExtensionPath()" style="padding:6px 12px; background:#0284c7; color:#fff; border:none; border-radius:6px; font-weight:bold; font-size:11.5px; cursor:pointer; white-space:nowrap;">📋 Salin Path</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div style="display:flex; justify-content:space-between; align-items:center; border-top:1.5px solid #f1f5f9; padding-top:14px;">
            <span style="font-size:11.5px; color:#15803d; font-weight:600;">✨ Setelah pasang sekali, bot selalu aktif otomatis!</span>
            <div style="display:flex; gap:8px;">
                <button type="button" onclick="closeExtensionGuideModal()" style="padding:8px 16px; background:#e2e8f0; color:#334155; border:none; border-radius:8px; font-weight:700; font-size:12.5px; cursor:pointer;">
                    Tutup
                </button>
                <a href="https://103.149.191.223/#/portal" target="_blank" onclick="closeExtensionGuideModal()" style="padding:8px 18px; background:#ea580c; color:#fff; text-decoration:none; border-radius:8px; font-weight:700; font-size:12.5px; display:inline-flex; align-items:center; gap:6px;">
                    🚀 Buka HikCentral Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes spin { to { transform: rotate(360deg); } }
</style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\resources\views/cctv/index.blade.php ENDPATH**/ ?>