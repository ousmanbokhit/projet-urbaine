@extends('layouts.app')
@section('title','Notifications')
@section('page-title','Notifications')
@section('breadcrumb')
    <li class="breadcrumb-item active">Notifications</li>
@endsection

@section('content')
<div class="card shadow-sm" style="max-width:700px;">
    <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
        <span><i class="bi bi-bell-fill text-success me-2"></i>Mes notifications</span>
        <span class="badge bg-secondary">{{ $notifications->total() }}</span>
    </div>
    <div class="card-body p-0">
        @forelse($notifications as $notif)
        <div class="d-flex align-items-start gap-3 p-3 border-bottom {{ $notif->read_at ? '' : 'bg-light' }}">
            <div style="width:38px;height:38px;border-radius:50%;background:#e6f2eb;
                display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;">
                ✅
            </div>
            <div class="flex-grow-1">
                <div class="fw-semibold" style="font-size:.9rem;">{{ $notif->data['message'] ?? '' }}</div>
                @if(isset($notif->data['theme']))
                <div class="text-muted small">{{ $notif->data['theme'] }}</div>
                @endif
                <div class="text-muted" style="font-size:.75rem;">{{ $notif->created_at->diffForHumans() }}</div>
            </div>
            @if(isset($notif->data['stage_id']))
            <a href="{{ route('stages.show', $notif->data['stage_id']) }}"
                class="btn btn-sm btn-outline-success">
                Voir
            </a>
            @endif
        </div>
        @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>Aucune notification.
        </div>
        @endforelse
    </div>
    @if($notifications->hasPages())
    <div class="card-footer bg-white">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection