<?php $__env->startSection('title', 'Log Aktivitas'); ?>
<?php $__env->startSection('page_title', 'Log Aktivitas'); ?>
<?php $__env->startSection('page_subtitle', 'Pencatatan kegiatan pemeliharaan dan inspeksi teknis lapangan.'); ?>

<?php $__env->startSection('styles'); ?>
<style>
.kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}
.kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}
.kpi-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.kpi-icon.blue {
    background: #eff6ff;
    color: #2563eb;
}
.kpi-icon.teal {
    background: #f0fdfa;
    color: #0d9488;
}
.kpi-icon.indigo {
    background: #e0e7ff;
    color: #4f46e5;
}
.kpi-info h3 {
    font-size: 24px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
    line-height: 1.2;
}
.kpi-info p {
    font-size: 13px;
    color: #64748b;
    margin: 3px 0 0 0;
}
.activity-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    overflow: hidden;
}
.filter-bar {
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    border-bottom: 1px solid #f1f5f9;
    flex-wrap: wrap;
}
.search-box {
    position: relative;
    display: flex;
    align-items: center;
}
.search-box i {
    position: absolute;
    left: 12px;
    color: #94a3b8;
    font-size: 14px;
}
.search-box input {
    padding: 8px 14px 8px 34px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    color: #1e293b;
    outline: none;
    min-width: 240px;
    transition: border-color 0.15s, box-shadow 0.15s;
}
.search-box input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}
.period-select {
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    color: #1e293b;
    background: #ffffff;
    outline: none;
    cursor: pointer;
}
.period-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}
.btn-primary-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #2563eb;
    color: #ffffff !important;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: background 0.15s, transform 0.1s;
}
.btn-primary-action:hover {
    background: #1d4ed8;
    transform: translateY(-1px);
    color: #ffffff !important;
}
.btn-preview {
    background: #334155 !important;
    color: #ffffff !important;
}
.btn-preview:hover {
    background: #1e293b !important;
    color: #ffffff !important;
}

/* Modal Styling */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(5px);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    box-sizing: border-box;
}
.modal-box {
    width: 100%;
    max-width: 560px;
    background: #ffffff !important;
    border-radius: 16px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    animation: modalPopIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes modalPopIn {
    from { opacity: 0; transform: scale(0.96) translateY(-8px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.modal-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: #ffffff;
    padding: 18px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
.modal-header h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #ffffff !important;
    display: flex;
    align-items: center;
}
.modal-close {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #ffffff !important;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    line-height: 1;
    transition: background 0.15s;
    padding: 0;
}
.modal-close:hover {
    background: rgba(255, 255, 255, 0.25);
}
.modal-body {
    padding: 24px;
    max-height: 75vh;
    overflow-y: auto;
    background: #ffffff;
}
.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 16px;
}
.form-group label {
    font-size: 12px;
    font-weight: 600;
    color: #334155;
}
.form-group input, .form-group textarea, .form-group select {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13px;
    color: #0f172a;
    background: #f8fafc;
    box-sizing: border-box;
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s;
    font-family: inherit;
}
.form-group input:focus, .form-group textarea:focus, .form-group select:focus {
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}
.form-group textarea {
    resize: vertical;
}
.modal-footer {
    padding: 16px 24px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php if($errors->any()): ?>
<div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
    <i class="bi bi-exclamation-triangle-fill" style="font-size: 18px; color: #ef4444;"></i>
    <span><?php echo e($errors->first()); ?></span>
</div>
<?php endif; ?>

<!-- KPI Cards -->
<div class="kpi-row">
    <div class="kpi-card">
        <div class="kpi-icon teal">
            <i class="bi bi-calendar2-check"></i>
        </div>
        <div class="kpi-info">
            <h3><?php echo e($periodActivities); ?></h3>
            <p>Aktivitas Periode Ini</p>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon indigo">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="kpi-info">
            <h3><?php echo e($uniqueTechnicians); ?></h3>
            <p>Petugas Lapangan</p>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="activity-card">
    <!-- Filter & Action Bar -->
    <div class="filter-bar">
        <form method="GET" action="<?php echo e(route('activities.index')); ?>" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <select name="period" class="period-select" onchange="this.form.submit()">
                <option value="all" <?php echo e($selectedPeriod === 'all' ? 'selected' : ''); ?>>Semua Periode</option>
                <?php $__currentLoopData = $availablePeriods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($p); ?>" <?php echo e($selectedPeriod === $p ? 'selected' : ''); ?>>Periode: <?php echo e($p); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </form>

        <div style="display: flex; gap: 8px;">
            <button type="button" id="btnTambahAktivitas" onclick="openAddModal()" class="btn-primary-action">
                <i class="bi bi-plus-lg"></i> Tambah Aktivitas
            </button>
        </div>
    </div>

    <!-- Data Table -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; text-align: left;">
                    <th style="padding: 12px 16px; width: 5%;">No</th>
                    <th style="padding: 12px 16px; width: 22%;">Nama Petugas</th>
                    <th style="padding: 12px 16px; width: 14%;">Tanggal</th>
                    <th style="padding: 12px 16px; width: 28%;">Uraian Kegiatan</th>
                    <th style="padding: 12px 16px; width: 21%;">Keterangan</th>
                    <th style="padding: 12px 16px; text-align: center; width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 12px 16px; font-weight: 600; color: #64748b;"><?php echo e($loop->iteration); ?></td>
                    <td style="padding: 12px 16px; font-weight: 600; color: #0f172a; white-space: pre-line;"><?php echo e($act->technician_name); ?></td>
                    <td style="padding: 12px 16px; color: #334155;">
                        <span style="display: inline-flex; align-items: center; gap: 6px; background: #f1f5f9; padding: 4px 8px; border-radius: 6px; font-size: 12px;">
                            <i class="bi bi-calendar3" style="color: #0284c7;"></i>
                            <?php echo e(\Carbon\Carbon::parse($act->activity_date)->translatedFormat('d F Y')); ?>

                        </span>
                    </td>
                    <td style="padding: 12px 16px; color: #1e293b; line-height: 1.4;"><?php echo e($act->activity_description); ?></td>
                    <td style="padding: 12px 16px; color: #475569; line-height: 1.4;">
                        <span style="color: #166534; font-weight: 500;"><?php echo e($act->remarks ?? '-'); ?></span>
                    </td>
                    <td style="padding: 12px 16px; text-align: center;">
                        <div style="display: inline-flex; gap: 6px;">
                            <button onclick='openEditModal(<?php echo json_encode($act, 15, 512) ?>)' style="background: #e0f2fe; color: #0369a1; border: none; padding: 6px 10px; border-radius: 6px; cursor: pointer;" title="Edit Log">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form method="POST" action="<?php echo e(route('activities.destroy', $act->id)); ?>" onsubmit="return confirm('Apakah Anda yakin ingin menghapus log aktivitas ini?');" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" style="background: #fee2e2; color: #b91c1c; border: none; padding: 6px 10px; border-radius: 6px; cursor: pointer;" title="Hapus Log">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" style="padding: 40px; text-align: center; color: #64748b;">
                        <i class="bi bi-inbox" style="font-size: 36px; display: block; margin-bottom: 10px;"></i>
                        Belum ada aktivitas yang dicatat untuk periode ini.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Aktivitas -->
<div id="activityModal" class="modal-overlay" style="display: none;">
    <div class="camera-modal" style="width: min(560px, 95vw); background: #ffffff; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35); overflow: hidden;">
        <form method="POST" action="<?php echo e(route('activities.store')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" id="modal_id">

            <div class="modal-head" style="padding: 18px 24px; background: linear-gradient(135deg, #0d1d35, #173863); color: #ffffff; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 10px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #38bdf8; display: block; margin-bottom: 2px;">LOG AKTIVITAS</span>
                    <h2 id="modal_title" style="margin: 0; font-size: 18px; font-weight: 800; color: #ffffff;">Tambah Log Aktivitas</h2>
                </div>
                <button type="button" onclick="closeModal()" style="width: 32px; height: 32px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.18); background: rgba(255, 255, 255, 0.12); color: #ffffff; display: grid; place-items: center; cursor: pointer;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-fields" style="display: flex; flex-direction: column; gap: 14px; padding: 22px 24px; background: #ffffff;">
                <div class="form-field full">
                    <span style="font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block;">Nama Petugas / Teknisi <b style="color: #ef4444;">*</b></span>
                    <textarea name="technician_name" id="modal_technician_name" rows="2" style="width: 100%; height: 60px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0f172a; background: #f8fafc; font-family: inherit; resize: vertical; box-sizing: border-box;" required></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="form-field">
                        <span style="font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block;">Tanggal Kegiatan <b style="color: #ef4444;">*</b></span>
                        <input type="date" name="activity_date" id="modal_activity_date" max="<?php echo e(date('Y-m-d')); ?>" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0f172a; background: #f8fafc; box-sizing: border-box;" required>
                    </div>
                    <div class="form-field">
                        <span style="font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block;">Periode Laporan</span>
                        <input type="text" name="period" id="modal_period" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0f172a; background: #f8fafc; box-sizing: border-box;">
                    </div>
                </div>

                <div class="form-field full">
                    <span style="font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block;">Uraian Kegiatan <b style="color: #ef4444;">*</b></span>
                    <textarea name="activity_description" id="modal_activity_description" rows="3" style="width: 100%; height: 80px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0f172a; background: #f8fafc; font-family: inherit; resize: vertical; box-sizing: border-box;" required></textarea>
                </div>

                <div class="form-field full">
                    <span style="font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; display: block;">Keterangan / Hasil</span>
                    <textarea name="remarks" id="modal_remarks" rows="2" style="width: 100%; height: 60px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0f172a; background: #f8fafc; font-family: inherit; resize: vertical; box-sizing: border-box;"></textarea>
                </div>
            </div>

            <div class="modal-actions" style="padding: 16px 24px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeModal()" class="secondary-button" style="padding: 8px 16px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; cursor: pointer; font-size: 13px; font-weight: 500;">Batal</button>
                <button type="submit" class="primary-button" style="padding: 8px 18px; border-radius: 8px; background: #2563eb; color: #ffffff; border: none; cursor: pointer; font-size: 13px; font-weight: 600;">Simpan Aktivitas</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
const todayStr = '<?php echo e(date('Y-m-d')); ?>';

function openAddModal() {
    document.getElementById('modal_id').value = '';
    document.getElementById('modal_title').innerHTML = '<i class="bi bi-plus-circle-fill" style="margin-right: 6px;"></i> Tambah Log Aktivitas';
    document.getElementById('modal_technician_name').value = '';
    const dateInput = document.getElementById('modal_activity_date');
    dateInput.max = todayStr;
    dateInput.value = todayStr;
    document.getElementById('modal_period').value = '<?php echo e($selectedPeriod === 'all' ? $currentPeriod : $selectedPeriod); ?>';
    document.getElementById('modal_activity_description').value = '';
    document.getElementById('modal_remarks').value = '';

    document.getElementById('activityModal').style.display = 'flex';
}

function openEditModal(act) {
    document.getElementById('modal_id').value = act.id;
    document.getElementById('modal_title').innerHTML = '<i class="bi bi-pencil-square" style="margin-right: 6px;"></i> Edit Log Aktivitas';
    document.getElementById('modal_technician_name').value = act.technician_name;
    const dateInput = document.getElementById('modal_activity_date');
    dateInput.max = todayStr;
    dateInput.value = act.activity_date ? act.activity_date.substring(0, 10) : '';
    document.getElementById('modal_period').value = act.period || '';
    document.getElementById('modal_activity_description').value = act.activity_description;
    document.getElementById('modal_remarks').value = act.remarks || '';

    document.getElementById('activityModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('activityModal').style.display = 'none';
}

const monthNamesIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const modalDateEl = document.getElementById('modal_activity_date');
if (modalDateEl) {
    modalDateEl.max = todayStr;
    modalDateEl.addEventListener('change', function() {
        if (this.value) {
            if (this.value > todayStr) {
                alert('Tanggal kegiatan tidak boleh melebihi hari ini (' + todayStr + '). Tanggal dikembalikan ke hari ini.');
                this.value = todayStr;
            }
            const parts = this.value.split('-');
            if (parts.length === 3) {
                const monthIdx = parseInt(parts[1], 10) - 1;
                const yearStr = parts[0];
                if (monthNamesIndo[monthIdx]) {
                    document.getElementById('modal_period').value = monthNamesIndo[monthIdx] + ' ' + yearStr;
                }
            }
        }
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\resources\views/activities/index.blade.php ENDPATH**/ ?>