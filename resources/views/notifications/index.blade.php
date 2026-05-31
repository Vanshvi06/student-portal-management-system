@extends('layout.main')

@section('header-content')
    @include('header')
    @yield('header-main-logged')
    @yield('header-navbar')
@endsection

@section('main-content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">All Notifications</h5>
                    <span class="badge bg-primary rounded-pill">{{ $notifs->total() }} Total</span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($notifs as $notif)
                        <div class="list-group-item p-4 border-0 border-bottom hover-bg-light transition-all">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($notif->user->name ?? $notif->user->uname) }}&background=random&size=48" class="rounded-circle border" alt="avatar shadow-sm">
                                </div>
                                <div class="ms-4 flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-bold">{{ $notif->user->name ?? $notif->user->uname }}</h6>
                                        <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $notif->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0 text-secondary">{{ $notif->msg }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="p-5 text-center text-muted">
                            <i class="far fa-bell-slash fa-4x mb-4 opacity-25"></i>
                            <h5 class="fw-bold">No notifications yet</h5>
                            <p class="mb-0">When you receive notifications, they will appear here.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
                @if($notifs->hasPages())
                <div class="card-footer bg-white py-3 border-top">
                    {{ $notifs->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .hover-bg-light:hover {
        background-color: #f8f9fa;
    }
    .transition-all {
        transition: all 0.2s ease-in-out;
    }
</style>
@endsection
