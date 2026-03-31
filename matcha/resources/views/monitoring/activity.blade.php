@extends('layouts.app')

@section('title', 'Aktivitas User')

@push('styles')
<style>
    :root {
        --bg-primary: #fefefe;
        --bg-secondary: #f5fbf6;
        --bg-card: #ffffff;
        --bg-accent: #e8f5e9;
        --fg-primary: #1a3a2a;
        --fg-secondary: #4a6b5a;
        --fg-muted: #8baa98;
        --accent: #4CAF50;
        --accent-light: #81C784;
        --accent-pale: #C8E6C9;
        --accent-soft: #E8F5E9;
        --accent-dark: #388E3C;
        --border: #d8ebe0;
        --border-light: #eef5f0;
        --shadow-sm: 0 2px 12px rgba(76, 175, 80, 0.08);
        --shadow-md: 0 6px 24px rgba(76, 175, 80, 0.12);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header { 
        margin-bottom: 28px; 
        opacity: 0; 
        transform: translateY(20px); 
        animation: fadeInUp 0.6s ease forwards; 
    } 

    .page-title { 
        font-size: 1.9rem; 
        font-weight: 700; 
        color: var(--fg-primary); 
        letter-spacing: -0.02em; 
        margin-bottom: 4px; 
    } 

    .page-title span { 
        color: var(--accent); 
    } 

    .page-subtitle { 
        font-size: 0.95rem; 
        color: var(--fg-muted); 
    } 

    .log-card {
        background: var(--bg-card);
        border: 2px solid var(--border-light);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        animation: fadeInUp 0.6s ease forwards;
    }

    .log-header {
        padding: 24px;
        background: linear-gradient(135deg, var(--accent-soft) 0%, rgba(255,255,255,0) 100%);
        border-bottom: 2px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .header-icon {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.25);
    }

    .activity-item {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-light);
        transition: all 0.3s ease;
    }

    .activity-item:hover {
        background: var(--bg-secondary);
    }

    .activity-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .activity-icon.login { background: #E8F5E9; color: #4CAF50; }
    .activity-icon.logout { background: #FFEBEE; color: #F44336; }
    .activity-icon.info { background: #E3F2FD; color: #2196F3; }

    .activity-content { flex: 1; min-width: 0; }
    
    .activity-title {
        font-weight: 700;
        color: var(--fg-primary);
        font-size: 0.95rem;
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .role-badge {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        padding: 2px 8px;
        border-radius: 6px;
    }

    .role-superadmin { background: #E8F5E9; color: #2E7D32; }
    .role-pemilik { background: #E3F2FD; color: #1565C0; }
    .role-admin { background: #F3E8FF; color: #7E22CE; }
    .role-manager { background: #E0F2FE; color: #0369A1; }

    .activity-desc {
        font-size: 0.85rem;
        color: var(--fg-secondary);
    }

    .activity-time {
        text-align: right;
        flex-shrink: 0;
    }

    .time-relative {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--accent);
    }

    .time-full {
        font-size: 0.7rem;
        color: var(--fg-muted);
    }
</style>
@endpush

@section('content')
    <div class="page-header">
        <h2 class="page-title">Monitoring <span>Aktivitas</span></h2>
        <p class="page-subtitle">Log aktivitas sistem MatchaKu</p>
    </div>

    <div class="log-card">
        <div class="log-header">
            <div class="header-icon">
                <i class="fas fa-user-shield text-white"></i>
            </div>
            <div>
                <h3 class="font-bold text-green-900">Log Aktivitas Terbaru</h3>
                <p class="text-xs text-green-600">Memantau {{ count($activities) }} log aktivitas terakhir</p>
            </div>
        </div>

        <div class="divide-y divide-gray-50">
            @forelse($activities as $activity)
                <div class="activity-item">
                    <div class="activity-icon {{ $activity->activity === 'Login' ? 'login' : ($activity->activity === 'Logout' ? 'logout' : 'info') }}">
                        <i class="fas {{ $activity->activity === 'Login' ? 'fa-sign-in-alt' : ($activity->activity === 'Logout' ? 'fa-sign-out-alt' : 'fa-info-circle') }}"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">
                            {{ $activity->activity }}
                            <span class="role-badge role-{{ $activity->user->role ?? 'system' }}">
                                {{ $activity->user->role ?? 'System' }}
                            </span>
                        </div>
                        <p class="activity-desc">{{ $activity->description }}</p>
                    </div>
                    <div class="activity-time">
                        <p class="time-relative">{{ $activity->created_at->diffForHumans() }}</p>
                        <p class="time-full">{{ $activity->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center">
                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center text-green-200 text-4xl mx-auto mb-4">
                        <i class="fas fa-history"></i>
                    </div>
                    <p class="text-green-600 font-medium italic">Belum ada log aktivitas</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
