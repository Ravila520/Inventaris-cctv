<?php $__env->startSection('title', 'Dashboard Ringkasan'); ?>
<?php $__env->startSection('page_title', 'Dashboard Ringkasan'); ?>

<?php $__env->startSection('content'); ?>
<section class="welcome-row">
    <div>
        <span style="color: #64748b; font-size: 11px; font-weight: 700; letter-spacing: 0.8px;">HARI INI</span>
        <h2><?php echo e(\Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY')); ?></h2>
        <p>Infrastruktur CCTV PT Bukit Asam (Persero)</p>
    </div>
</section>

<section class="metrics-grid">
    <article class="metric-card">
        <div class="metric-icon blue">
            <i class="bi bi-camera-video-fill"></i>
        </div>
        <div class="metric-copy">
            <p>Total Kamera</p>
            <strong><?php echo e($totalCameras); ?></strong>
            <span>perangkat dalam inventaris</span>
        </div>
    </article>

    <article class="metric-card">
        <div class="metric-icon green">
            <i class="bi bi-activity"></i>
        </div>
        <div class="metric-copy">
            <p>Kamera Online</p>
            <strong><?php echo e($onlineCameras); ?></strong>
            <span><?php echo e($onlineRate); ?>% beroperasi online</span>
        </div>
    </article>

    <article class="metric-card">
        <div class="metric-icon amber">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div class="metric-copy">
            <p>Kamera Offline</p>
            <strong><?php echo e($offlineCameras); ?></strong>
            <span><?php echo e($offlineRate); ?>% perangkat offline</span>
        </div>
    </article>
</section>

<section class="dashboard-grid">
    <div class="panel incident-panel">
        <div class="panel-head">
            <div>
                <h3 style="display: flex; align-items: center; gap: 8px;">
                    Kamera Offline
                    <?php if($offlineCameras > 0): ?>
                        <span class="badge badge-red" style="font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 99px;">
                            <?php echo e($offlineCameras); ?> Perangkat
                        </span>
                    <?php endif; ?>
                </h3>
                <p>Daftar seluruh kamera yang sedang tidak aktif / offline</p>
            </div>
        </div>
        <div class="incident-list" style="<?php echo e($offlineCameras > 6 ? 'max-height: 520px; overflow-y: auto;' : ''); ?>">
            <?php $__empty_1 = true; $__currentLoopData = $attentionCameras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $camera): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="incident-item">
                    <div class="incident-symbol <?php echo e($camera->status === 'Offline' ? 'urgent' : ''); ?>">
                        <i class="bi bi-camera-video"></i>
                    </div>
                    <div class="incident-main">
                        <div>
                            <strong>No. <?php echo e($loop->iteration); ?></strong>
                            <span class="badge <?php echo e($camera->status === 'Online' ? 'badge-green' : 'badge-red'); ?>">
                                <span class="status-dot"></span> <?php echo e($camera->status); ?>

                            </span>
                        </div>
                        <p><?php echo e($camera->camera_name); ?></p>
                        <span><?php echo e($camera->area_zone); ?> · <?php echo e($camera->ip_address); ?></span>
                    </div>
                    <div class="incident-time">
                        <i class="bi bi-speedometer2 me-1"></i> Rate: <?php echo e($camera->last_checked ?? '0%'); ?>

                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state" style="padding: 30px; text-align: center;">
                    <i class="bi bi-check-circle-fill" style="font-size: 28px; color: #2ecc71;"></i>
                    <strong style="display: block; margin-top: 8px;">Semua kamera normal & online</strong>
                    <p style="margin: 4px 0 0; color: #64748b; font-size: 11px;">Tidak ada perangkat yang perlu diperiksa.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="panel health-panel">
        <div class="panel-head">
            <div>
                <h3>Status CCTV</h3>
                <p>Status perangkat saat ini</p>
            </div>
        </div>
        <div class="donut-wrap">
            <div class="donut" style="background: conic-gradient(#31ad7b 0 <?php echo e($onlineRate); ?>%, #e75c5d <?php echo e($onlineRate); ?>% 100%);">
                <div>
                    <strong><?php echo e($onlineRate); ?>%</strong>
                    <span>Online</span>
                </div>
            </div>
        </div>
        <div class="legend">
            <div>
                <span class="legend-dot online"></span>
                <p><strong><?php echo e($onlineCameras); ?></strong>Online</p>
                <b><?php echo e($onlineRate); ?>%</b>
            </div>
            <div>
                <span class="legend-dot offline"></span>
                <p><strong><?php echo e($offlineCameras); ?></strong>Offline</p>
                <b><?php echo e($offlineRate); ?>%</b>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\resources\views/dashboard.blade.php ENDPATH**/ ?>