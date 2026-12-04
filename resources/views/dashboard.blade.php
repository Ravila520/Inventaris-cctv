@extends('layouts.app')

@section('title', 'Dashboard Ringkasan')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<section class="welcome-row">
    <div>
        <span style="color: #64748b; font-size: 11px; font-weight: 700; letter-spacing: 0.8px;">HARI INI</span>
        <h2>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</h2>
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
            <strong>{{ $totalCameras }}</strong>
            <span>perangkat dalam inventaris</span>
        </div>
    </article>

    <article class="metric-card">
        <div class="metric-icon green">
            <i class="bi bi-activity"></i>
        </div>
        <div class="metric-copy">
            <p>Kamera Online</p>
            <strong>{{ $onlineCameras }}</strong>
            <span>{{ $onlineRate }}% beroperasi online</span>
        </div>
    </article>

    <article class="metric-card">
        <div class="metric-icon amber">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div class="metric-copy">
            <p>Kamera Offline</p>
            <strong>{{ $offlineCameras }}</strong>
            <span>{{ $offlineRate }}% perangkat offline</span>
        </div>
    </article>
</section>

<section class="dashboard-grid">
    <div class="panel incident-panel">
        <div class="panel-head">
            <div>
                <h3 style="display: flex; align-items: center; gap: 8px;">
                    Kamera Offline
                    @if($offlineCameras > 0)
                        <span class="badge badge-red" style="font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 99px;">
                            {{ $offlineCameras }} Perangkat
                        </span>
                    @endif
                </h3>
                <p>Daftar seluruh kamera yang sedang tidak aktif / offline</p>
            </div>
        </div>
        <div class="incident-list" style="{{ $offlineCameras > 6 ? 'max-height: 520px; overflow-y: auto;' : '' }}">
            @forelse($attentionCameras as $camera)
                <div class="incident-item">
                    <div class="incident-symbol {{ $camera->status === 'Offline' ? 'urgent' : '' }}">
                        <i class="bi bi-camera-video"></i>
                    </div>
                    <div class="incident-main">
                        <div>
                            <strong>No. {{ $loop->iteration }}</strong>
                            <span class="badge {{ $camera->status === 'Online' ? 'badge-green' : 'badge-red' }}">
                                <span class="status-dot"></span> {{ $camera->status }}
                            </span>
                        </div>
                        <p>{{ $camera->camera_name }}</p>
                        <span>{{ $camera->area_zone }} · {{ $camera->ip_address }}</span>
                    </div>
                    <div class="incident-time">
                        <i class="bi bi-speedometer2 me-1"></i> Rate: {{ $camera->last_checked ?? '0%' }}
                    </div>
                </div>
            @empty
                <div class="empty-state" style="padding: 30px; text-align: center;">
                    <i class="bi bi-check-circle-fill" style="font-size: 28px; color: #2ecc71;"></i>
                    <strong style="display: block; margin-top: 8px;">Semua kamera normal & online</strong>
                    <p style="margin: 4px 0 0; color: #64748b; font-size: 11px;">Tidak ada perangkat yang perlu diperiksa.</p>
                </div>
            @endforelse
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
            <div class="donut" style="background: conic-gradient(#31ad7b 0 {{ $onlineRate }}%, #e75c5d {{ $onlineRate }}% 100%);">
                <div>
                    <strong>{{ $onlineRate }}%</strong>
                    <span>Online</span>
                </div>
            </div>
        </div>
        <div class="legend">
            <div>
                <span class="legend-dot online"></span>
                <p><strong>{{ $onlineCameras }}</strong>Online</p>
                <b>{{ $onlineRate }}%</b>
            </div>
            <div>
                <span class="legend-dot offline"></span>
                <p><strong>{{ $offlineCameras }}</strong>Offline</p>
                <b>{{ $offlineRate }}%</b>
            </div>
        </div>
    </div>
</section>

@endsection
