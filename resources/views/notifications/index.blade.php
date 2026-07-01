@extends('layouts.app')
@section('title', 'Notifications - LinkedIn Clone')

@section('styles')
<style>
.notif-dot { width:8px;height:8px;background:#cc1016;border-radius:50%;display:inline-block;margin-left:4px; }
</style>
@endsection

@section('content')
<div class="container-xl py-3">
<div class="row g-3 justify-content-center">

    <!-- LEFT FILTER -->
    <div class="col-auto d-none d-lg-block" style="width:225px;">
        <div class="li-card p-3">
            <h6 class="fw-bold mb-3">Notifications</h6>
            @php
            $filters = [
                ['label' => 'All notifications', 'count' => 14, 'active' => true],
                ['label' => 'My posts', 'count' => 3, 'active' => false],
                ['label' => 'Mentions', 'count' => 2, 'active' => false],
                ['label' => 'Jobs', 'count' => 5, 'active' => false],
            ];
            @endphp
            @foreach($filters as $f)
            <a href="#" class="text-decoration-none d-flex justify-content-between align-items-center py-2 px-2 rounded mb-1
               {{ $f['active'] ? 'bg-light fw-bold text-dark' : 'text-li-muted' }}">
                <span class="fs-13">{{ $f['label'] }}</span>
                @if($f['count'] > 0)
                <span class="badge rounded-pill {{ $f['active'] ? 'bg-danger' : 'bg-secondary' }}">{{ $f['count'] }}</span>
                @endif
            </a>
            @endforeach
        </div>
    </div>

    <!-- MAIN -->
    <div class="col col-lg-7">
        <div class="li-card">
            <!-- Header -->
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Notifications</h5>
                <div class="d-flex gap-2 align-items-center">
                    <button class="btn btn-link text-li-muted fs-13 text-decoration-none p-0">Mark all as read</button>
                    <button class="btn btn-link text-li-muted p-0"><i class="bi bi-gear fs-5"></i></button>
                </div>
            </div>

            @php
            $notifications = [
                [
                    'type' => 'like',
                    'icon' => 'hand-thumbs-up-fill',
                    'icon_bg' => '#0a66c2',
                    'user' => 'Ali Hassan',
                    'avatar' => 'AH',
                    'action' => 'liked your post: "Excited to share my latest Laravel project..."',
                    'time' => '2 minutes ago',
                    'unread' => true,
                ],
                [
                    'type' => 'connection',
                    'icon' => 'person-plus-fill',
                    'icon_bg' => '#057642',
                    'user' => 'Fatima Khan',
                    'avatar' => 'FK',
                    'action' => 'accepted your connection request.',
                    'time' => '1 hour ago',
                    'unread' => true,
                ],
                [
                    'type' => 'comment',
                    'icon' => 'chat-square-text-fill',
                    'icon_bg' => '#e16745',
                    'user' => 'Sarah Johnson',
                    'avatar' => 'SJ',
                    'action' => 'commented on your post: "Great work! This is exactly what I needed..."',
                    'time' => '3 hours ago',
                    'unread' => true,
                ],
                [
                    'type' => 'job',
                    'icon' => 'briefcase-fill',
                    'icon_bg' => '#0a66c2',
                    'user' => 'LinkedIn Jobs',
                    'avatar' => 'LJ',
                    'action' => 'New job alert: Senior Laravel Developer at TechCorp - Lahore, PK',
                    'time' => '5 hours ago',
                    'unread' => true,
                ],
                [
                    'type' => 'mention',
                    'icon' => 'at',
                    'icon_bg' => '#5f9b41',
                    'user' => 'Usman Malik',
                    'avatar' => 'UM',
                    'action' => 'mentioned you in a comment: "@JohnDoe what do you think about this approach?"',
                    'time' => '8 hours ago',
                    'unread' => true,
                ],
                [
                    'type' => 'like',
                    'icon' => 'hand-thumbs-up-fill',
                    'icon_bg' => '#0a66c2',
                    'user' => 'Omar Siddiqui and 24 others',
                    'avatar' => 'OS',
                    'action' => 'reacted to your post about Vue.js.',
                    'time' => '1 day ago',
                    'unread' => false,
                ],
                [
                    'type' => 'profile',
                    'icon' => 'eye-fill',
                    'icon_bg' => '#8b5cf6',
                    'user' => 'Your profile',
                    'avatar' => 'JD',
                    'action' => 'was viewed 42 times this week. You rank in the top 10%!',
                    'time' => '2 days ago',
                    'unread' => false,
                ],
                [
                    'type' => 'birthday',
                    'icon' => 'gift-fill',
                    'icon_bg' => '#e7a933',
                    'user' => 'Bilal Khan',
                    'avatar' => 'BK',
                    'action' => 'has a work anniversary today. Send them a message!',
                    'time' => '3 days ago',
                    'unread' => false,
                ],
            ];
            @endphp

            <!-- Today -->
            <div class="px-3 py-2 border-bottom" style="background:#fafafa;">
                <small class="text-li-muted fw-semibold">TODAY</small>
            </div>

            @foreach($notifications as $i => $notif)
            @if($i == 5)
            <div class="px-3 py-2 border-bottom" style="background:#fafafa;">
                <small class="text-li-muted fw-semibold">EARLIER</small>
            </div>
            @endif

            <div class="notif-item {{ $notif['unread'] ? 'unread' : '' }}">
                <!-- Avatar with icon overlay -->
                <div class="position-relative flex-shrink-0">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($notif['avatar']) }}&background=random&size=48"
                         class="avatar avatar-md" alt="">
                    <span class="position-absolute bottom-0 end-0 rounded-circle d-flex align-items-center justify-content-center"
                          style="width:22px;height:22px;background:{{ $notif['icon_bg'] }};border:2px solid #fff;">
                        <i class="bi bi-{{ $notif['icon'] }} text-white" style="font-size:10px;"></i>
                    </span>
                </div>

                <!-- Content -->
                <div class="flex-grow-1">
                    <p class="mb-1 fs-14" style="line-height:1.4;">
                        <strong>{{ $notif['user'] }}</strong> {{ $notif['action'] }}
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-li-muted fs-12">{{ $notif['time'] }}</span>
                        @if($notif['unread'])<span class="notif-dot"></span>@endif
                    </div>
                </div>

                <!-- Options -->
                <button class="btn btn-link text-li-muted p-0 flex-shrink-0">
                    <i class="bi bi-three-dots"></i>
                </button>
            </div>
            @endforeach

            <div class="text-center p-3">
                <button class="btn btn-link text-li-muted text-decoration-none fw-semibold fs-13">
                    Load more notifications <i class="bi bi-chevron-down"></i>
                </button>
            </div>
        </div>
    </div>

</div>
</div>
@endsection
