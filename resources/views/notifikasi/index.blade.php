@extends('layouts.admin')
@section('title', 'Notifikasi Saya')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Notifikasi</li>
@endsection
@section('header-action')
    @if($notifikasi->total() > 0)
    <form action="{{ route('notifikasi.read_all') }}" method="POST">
        @csrf
        <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;"><i class="bi bi-check-all me-1"></i> Tandai Semua Dibaca</button>
    </form>
    @endif
@endsection
@section('content')
<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-header bg-white border-bottom p-4">
        <h5 class="mb-0 fw-bold"><i class="bi bi-bell-fill me-2 text-warning"></i>Pusat Notifikasi</h5>
    </div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @forelse($notifikasi as $notif)
            <div class="list-group-item list-group-item-action p-4 d-flex gap-3 {{ !$notif->is_read ? 'bg-light' : '' }}">
                <div style="width:40px;height:40px;border-radius:10px;background:{{ !$notif->is_read ? '#dbeafe' : '#f1f5f9' }};display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;">
                    <i class="bi bi-bell{{ !$notif->is_read ? '-fill text-primary' : ' text-muted' }}"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="mb-0 fw-bold {{ !$notif->is_read ? 'text-primary' : 'text-secondary' }}" style="font-size:.9rem;">{{ $notif->judul }}</h6>
                        <small class="text-muted" style="font-size:.75rem;">{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}</small>
                    </div>
                    <p class="mb-0 text-secondary" style="font-size:.85rem;">{{ $notif->isi }}</p>
                </div>
                @if(!$notif->is_read)
                <div class="flex-shrink-0">
                    <form action="{{ route('notifikasi.read', $notif->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary" style="border-radius:6px;"><i class="bi bi-check"></i></button>
                    </form>
                </div>
                @endif
            </div>
            @empty
            <div class="p-5 text-center text-muted">
                <i class="bi bi-bell-slash fs-1 d-block mb-3"></i>
                Tidak ada notifikasi. Semuanya aman! 🎉
            </div>
            @endforelse
        </div>
    </div>
    @if($notifikasi->hasPages())
    <div class="card-footer bg-white p-3">{{ $notifikasi->links() }}</div>
    @endif
</div>
@endsection
