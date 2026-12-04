<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'CCTV Network Asset System | IT Operations'); ?></title>
    <!-- Google Font: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- Prototype Custom CSS with Cache Buster -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>?v=<?php echo e(file_exists(public_path('css/style.css')) ? filemtime(public_path('css/style.css')) : time()); ?>">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body class="theme-cctvops">

    <div class="app-shell">
        
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="brand" style="padding: 0 4px 22px;">
                <div style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; justify-content: center;">
                    <img src="<?php echo e(asset('images/logo_bukit_asam_dark.png')); ?>" alt="PT Bukit Asam" style="height: 32px; max-width: 100%; object-fit: contain;">
                </div>
            </div>

            <nav>
                <p class="nav-label">Workspace</p>
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo e(route('cctv.index')); ?>" class="nav-item <?php echo e(request()->routeIs('cctv.*') ? 'active' : ''); ?>">
                    <i class="bi bi-camera-video"></i>
                    <span>Inventaris CCTV</span>
                </a>
                <a href="<?php echo e(route('activities.index')); ?>" class="nav-item <?php echo e(request()->routeIs('activities.*') ? 'active' : ''); ?>">
                    <i class="bi bi-clock-history"></i>
                    <span>Log Aktivitas</span>
                </a>
                <a href="<?php echo e(route('reports.index')); ?>" class="nav-item <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">
                    <i class="bi bi-journal-check"></i>
                    <span>Laporan PM</span>
                </a>
            </nav>
        </aside>

        <!-- Main Area -->
        <div class="main-area">
            
            <!-- Topbar Header -->
            <header class="topbar">
                <div class="page-heading">
                    <h1><?php echo $__env->yieldContent('page_title', 'Dashboard Ringkasan'); ?></h1>
                    <?php if(trim($__env->yieldContent('page_subtitle'))): ?>
                        <p><?php echo $__env->yieldContent('page_subtitle'); ?></p>
                    <?php endif; ?>
                </div>

                <div class="header-actions" style="display: flex; align-items: center; gap: 12px;">
                    <?php if(auth()->guard()->check()): ?>
                        <div style="display: flex; align-items: center; gap: 9px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 4px 12px 4px 6px; border-radius: 99px;">
                            <div class="avatar" style="width: 28px; height: 28px; background: #0284c7; color: #ffffff; font-weight: 700; font-size: 11px; border-radius: 50%; display: grid; place-items: center;">
                                <?php echo e(strtoupper(substr(Auth::user()->username ?? 'US', 0, 2))); ?>

                            </div>
                            <span style="font-size: 12.5px; font-weight: 700; color: #1e293b;"><?php echo e(Auth::user()->username); ?></span>
                        </div>
                        <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin: 0;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" title="Keluar / Logout" style="background: #ffffff; border: 1px solid #e2e8f0; color: #ef4444; height: 36px; padding: 0 12px; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 12px; font-weight: 700; font-family: inherit; transition: all 0.15s ease;" onmouseover="this.style.background='#fef2f2'; this.style.borderColor='#fca5a5'" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0'">
                                <i class="bi bi-box-arrow-right" style="font-size: 14px;"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="primary-button" style="text-decoration: none; padding: 8px 16px; font-size: 12.5px;">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk
                        </a>
                    <?php endif; ?>
                </div>
            </header>

            <!-- Main Content Container -->
            <main class="content">
                
                <?php if(session('success')): ?>
                    <div style="padding: 12px 18px; margin-bottom: 20px; border-radius: 8px; background: #e4f6ee; color: #258359; border: 1px solid #c2ebd7; font-size: 12px; font-weight: 600; display: flex; align-items: center; justify-content: space-between;">
                        <div><i class="bi bi-check-circle-fill me-2"></i> <?php echo e(session('success')); ?></div>
                        <span onclick="this.parentElement.remove()" style="cursor: pointer; font-size: 14px;">✕</span>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div style="padding: 12px 18px; margin-bottom: 20px; border-radius: 8px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-size: 12px; font-weight: 600; display: flex; align-items: center; justify-content: space-between;">
                        <div><i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo e(session('error')); ?></div>
                        <span onclick="this.parentElement.remove()" style="cursor: pointer; font-size: 14px;">✕</span>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>

            </main>

        </div>

    </div>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\ravi\.gemini\antigravity-ide\scratch\cctv-ticketing-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>