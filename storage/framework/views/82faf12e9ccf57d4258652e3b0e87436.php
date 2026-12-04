<?php $__env->startSection('title', 'Laporan Preventive Maintenance'); ?>
<?php $__env->startSection('page_title', 'Laporan Preventive Maintenance'); ?>

<?php $__env->startSection('content'); ?>
<div class="report-content">
    <!-- Panel Utama Penerbitan Laporan PM -->
    <div class="panel" style="margin-bottom: 24px; padding: 0; overflow: hidden;">
        <div style="display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(280px, 0.8fr); gap: 24px; padding: 28px; align-items: center;">
            <div>
                <h2 style="margin: 0 0 18px 0; font-size: 20px; font-weight: 800; color: #0f172a;">
                    Laporan Preventive Maintenance CCTV
                </h2>

                <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 22px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: #334155; font-weight: 600; background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 14px; border-radius: 8px;">
                        <i class="bi bi-calendar3" style="color: #2563eb;"></i>
                        Periode: <span id="periodSubtext" style="color: #0f172a; font-weight: 700;"><?php echo e($selectedPeriod ?? $currentPeriod ?? 'November 2026'); ?></span>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; align-items: center;">
                    <a href="<?php echo e(route('reports.print', ['auto' => 1, 'period' => ($selectedPeriod ?? $currentPeriod ?? 'November 2026')])); ?>" target="_blank" class="primary-button js-download-btn" style="text-decoration: none; padding: 12px 22px; font-size: 13.5px; font-weight: 700; border-radius: 8px; background: #0284c7; color: #ffffff; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);">
                        <i class="bi bi-file-earmark-pdf-fill" style="font-size: 16px;"></i> Cetak PDF
                    </a>
                </div>
            </div>

            <!-- Mini Cover Visual -->
            <div class="paper-wrap" style="padding: 0; background: transparent; display: flex; justify-content: center;">
                <div class="report-paper" style="box-shadow: 0 10px 25px rgba(0,0,0,0.1); transform: scale(0.95); margin: 0;">
                    <div class="mini-cover-top"></div>
                    <div class="mini-cover-banner">
                        <div class="mini-cover-title">Preventive Maintenance<br>Report</div>
                        <img src="<?php echo e(asset('images/cover_rack.png')); ?>?v=2" class="mini-cover-rack" alt="Rack">
                    </div>
                    <div class="mini-cover-period" id="previewPeriodLabel"><?php echo e($selectedPeriod ?? $currentPeriod ?? 'November 2026'); ?></div>
                    <div class="mini-cover-bukitasam">
                        <img src="<?php echo e(asset('images/logo_bukit_asam.png')); ?>" class="mini-logo-ptba" alt="Bukit Asam">
                        <strong>PT Bukit Asam (Persero)</strong>
                        <span>Gedung GRHA, Divisi TI<br>Jl. Parigi No. 1, Tanjung Enim,<br>Sumatera Selatan</span>
                    </div>
                    <div class="mini-cover-compnet">
                        <img src="<?php echo e(asset('images/logo_compnet.png')); ?>" class="mini-logo-compnet" alt="Compnet">
                        <strong>PT. Nusantara Compnet Integrator</strong>
                        <span>Corporate Headquarters<br>Gallery West Office Tower, Jakarta</span>
                    </div>
                    <div class="mini-cover-page-num">i</div>
                </div>
            </div>
        </div>
    </div>

    <section class="history-panel table-panel" style="margin-top: 24px;">
        <div class="panel-head">
            <div>
                <h3>Riwayat laporan</h3>
            </div>
        </div>
        <div class="report-history-list">
            <?php $__empty_1 = true; $__currentLoopData = $availablePeriods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $pCount = \App\Models\ActivityLog::where('period', $p)->count();
            ?>
            <div class="history-row" style="padding: 0 20px;">
                <div class="file-icon"><i class="bi bi-file-earmark-pdf-fill"></i></div>
                <div>
                    <strong>Laporan Preventive Maintenance · <?php echo e($p); ?></strong>
                </div>
                <span><?php echo e($p === $currentPeriod ? 'Periode Ini' : 'Tersimpan'); ?></span>
                <a href="<?php echo e(route('reports.print', ['auto' => 1, 'period' => $p])); ?>" target="_blank" class="row-action" style="display: grid; place-items: center; text-decoration: none;" aria-label="Unduh laporan <?php echo e($p); ?>">
                    <i class="bi bi-file-earmark-pdf-fill" style="color: #187fc3;"></i>
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding: 24px; text-align: center; color: #94a3b8;">
                Belum ada riwayat laporan yang diterbitkan.
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function updateDownloadLinks() {
    const periodEl = document.getElementById('periodSelect');
    const period = periodEl ? periodEl.value : '<?php echo e($selectedPeriod ?? $currentPeriod ?? "November 2026"); ?>';
    
    const subtext = document.getElementById('periodSubtext');
    if (subtext) subtext.innerText = period;
    
    const previewLabel = document.getElementById('previewPeriodLabel');
    if (previewLabel) previewLabel.innerText = period;
    
    const printUrl = "<?php echo e(route('reports.print')); ?>?period=" + encodeURIComponent(period);
    const downloadUrl = "<?php echo e(route('reports.print')); ?>?auto=1&period=" + encodeURIComponent(period);
    
    document.querySelectorAll('.js-preview-btn').forEach(el => el.setAttribute('href', printUrl));
    document.querySelectorAll('.js-download-btn').forEach(el => el.setAttribute('href', downloadUrl));
}

document.addEventListener('DOMContentLoaded', function() {
    updateDownloadLinks();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\resources\views/reports/index.blade.php ENDPATH**/ ?>