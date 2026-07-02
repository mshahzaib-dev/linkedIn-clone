@extends('layouts.app')
@section('title', 'Feed - LinkedIn Clone')

@section('styles')
<style>
.feed-wrap {
    max-width: 1128px;
    margin: 0 auto;
    padding: 24px 16px;
    display: grid;
    grid-template-columns: 225px 1fr 300px;
    gap: 24px;
    align-items: start;
}

@media (max-width: 1100px) {
    .feed-wrap { grid-template-columns: 225px 1fr; }
    .feed-right { display: none; }
}

@media (max-width: 768px) {
    .feed-wrap { grid-template-columns: 1fr; padding: 12px; gap: 12px; }
    .feed-left { display: none; }
}

/* Sidebar profile */
.sidebar-profile-card { overflow:visible; }
.sidebar-avatar-wrap { margin-top: -26px; padding: 0 16px; }

/* Post action buttons */
.post-action-btn:hover i.bi-hand-thumbs-up   { color: #0a66c2; }
.post-action-btn:hover i.bi-chat-square-text  { color: #0a66c2; }
.post-action-btn:hover i.bi-arrow-repeat      { color: #057642; }
.post-action-btn:hover i.bi-send              { color: #0a66c2; }

/* Reaction emoji row */
.reaction-row span {
    font-size: 18px;
    transition: transform .12s;
    cursor: pointer;
    display: inline-block;
}
.reaction-row span:hover { transform: scale(1.4) translateY(-3px); }

/* News sidebar */
.news-dot { color: #666; font-size: 20px; line-height: 1; margin-top: -2px; }

/* Premium card */
.premium-try-card {
    background: linear-gradient(135deg, #fff9e6, #fff3cd);
    border: 1px solid #f0d060;
    border-radius: 8px;
    padding: 14px 16px;
}
</style>
@endsection

@section('content')
<div class="feed-wrap">

    <!-- ═══════════════════ LEFT SIDEBAR ═══════════════════ -->
    <aside class="feed-left">

        <!-- Profile card -->
        <div class="li-card mb-3 sidebar-profile-card" style="padding-bottom:8px;">
            <div class="sidebar-profile-banner"></div>
            <div class="sidebar-avatar-wrap">
                <img src="https://ui-avatars.com/api/?name=John+Doe&background=0a66c2&color=fff&size=72"
                     class="avatar border border-3 border-white shadow-sm"
                     style="width:72px;height:72px;" alt="John Doe">
            </div>
            <div class="px-3 pb-2 text-center" style="margin-top:4px;">
                <a href="{{ route('profile.show') }}"
                   class="text-decoration-none text-dark fw-bold d-block" style="font-size:15px;line-height:1.3;">
                    John Doe
                </a>
                <div class="text-li-muted mt-1" style="font-size:12px;line-height:1.4;">
                    Software Engineer at TechCorp
                </div>
            </div>

            <hr class="li-divider">

            <div class="sidebar-stat-row">
                <span class="label">Profile viewers</span>
                <span class="value">142</span>
            </div>
            <div class="sidebar-stat-row">
                <span class="label">Post impressions</span>
                <span class="value">2,847</span>
            </div>

            <hr class="li-divider">

            <a href="#" class="sidebar-link text-decoration-none">
                <i class="bi bi-star text-warning" style="font-size:16px;"></i>
                <span style="font-size:13px;font-weight:600;color:#191919;">Try Premium free</span>
            </a>
            <a href="#" class="sidebar-link text-decoration-none">
                <i class="bi bi-bookmark" style="font-size:16px;color:#666;"></i>
                <span style="font-size:13px;font-weight:600;color:#191919;">Saved items</span>
            </a>
        </div>

        <!-- Recent groups -->
        <div class="li-card p-3">
            <p class="text-li-muted fs-11 fw-bold mb-2" style="letter-spacing:.5px;">RECENT</p>
            @foreach(['Laravel PK', 'PHP Developers', 'Bootstrap UI', 'Tech News'] as $item)
            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none py-1"
               style="font-size:13px;color:#666;">
                <i class="bi bi-clock" style="font-size:13px;"></i>
                {{ $item }}
            </a>
            @endforeach
            <a href="#" class="text-li-blue fw-semibold fs-12 mt-2 d-block text-decoration-none">
                Show more <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </a>
        </div>

    </aside>

    <!-- ═══════════════════ MAIN FEED ═══════════════════ -->
    <main>

        <!-- Post Composer -->
        <div class="li-card p-3 mb-3">
            <div class="d-flex gap-2 align-items-center mb-3">
                <img src="https://ui-avatars.com/api/?name=John+Doe&background=0a66c2&color=fff&size=48"
                     class="avatar avatar-md" alt="">
                <button class="composer-trigger"
                        data-bs-toggle="modal" data-bs-target="#createPostModal">
                    Start a post
                </button>
            </div>
            <div class="d-flex">
                <button class="post-action-btn" data-bs-toggle="modal" data-bs-target="#createPostModal"
                        style="flex:1;">
                    <i class="bi bi-image" style="color:#378fe9;font-size:20px;"></i>
                    <span style="font-size:13px;font-weight:600;color:#666;">Photo</span>
                </button>
                <button class="post-action-btn" data-bs-toggle="modal" data-bs-target="#createPostModal"
                        style="flex:1;">
                    <i class="bi bi-camera-video" style="color:#5f9b41;font-size:20px;"></i>
                    <span style="font-size:13px;font-weight:600;color:#666;">Video</span>
                </button>
                <button class="post-action-btn" data-bs-toggle="modal" data-bs-target="#createPostModal"
                        style="flex:1;">
                    <i class="bi bi-newspaper" style="color:#e16745;font-size:20px;"></i>
                    <span style="font-size:13px;font-weight:600;color:#666;">Write article</span>
                </button>
            </div>
        </div>

        <!-- Sort bar -->
        <div class="d-flex align-items-center justify-content-end mb-2 px-1">
            <span class="text-li-muted fs-12">Sort by:</span>
            <button class="btn btn-link text-dark fs-13 py-0 px-1 text-decoration-none fw-bold">
                Top <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </button>
        </div>

        @php
        $posts = [
            [
                'author'  => 'Sarah Johnson',
                'title'   => 'Product Manager at Google',
                'avatar'  => 'SJ',
                'bg'      => '0a66c2',
                'time'    => '3h',
                'content' => "🚀 Excited to share that I just launched a new open-source project!\n\nThe community feedback has been amazing so far. We hit 200 GitHub stars in just 24 hours!\n\n#OpenSource #Tech #ProductManagement",
                'likes'   => 234,
                'comments'=> 28,
                'reposts' => 12,
                'premium' => false,
                'image'   => false,
            ],
            [
                'author'  => 'Ali Hassan',
                'title'   => 'Full Stack Developer · TechCorp',
                'avatar'  => 'AH',
                'bg'      => 'e16745',
                'time'    => '5h',
                'content' => "💡 5 things I wish I knew before my first tech interview:\n\n1️⃣ Practice coding daily — LeetCode, HackerRank\n2️⃣ Understand data structures deeply\n3️⃣ Be yourself, confidence matters\n4️⃣ Ask thoughtful questions\n5️⃣ Always follow up with a thank-you note\n\n#CareerAdvice #TechJobs #Hiring",
                'likes'   => 1847,
                'comments'=> 143,
                'reposts' => 89,
                'premium' => true,
                'image'   => false,
            ],
            [
                'author'  => 'Emily Chen',
                'title'   => 'UX Designer at Meta',
                'avatar'  => 'EC',
                'bg'      => '8b5cf6',
                'time'    => '1d',
                'content' => "Just got promoted to Senior UX Designer! 🎉\n\nHard work and continuous learning really do pay off. Grateful for my amazing team at Meta who supported me through this journey.\n\nIf you're working toward a promotion — keep pushing! 💪\n\n#Milestone #UXDesign #Promoted",
                'likes'   => 892,
                'comments'=> 67,
                'reposts' => 34,
                'premium' => false,
                'image'   => false,
            ],
            [
                'author'  => 'Usman Malik',
                'title'   => 'Laravel Developer | PHP Expert',
                'avatar'  => 'UM',
                'bg'      => '057642',
                'time'    => '2d',
                'content' => "Laravel 11 is absolutely amazing! 🔥\n\nThe new simplified folder structure is so clean and minimal. Been building a LinkedIn clone with Laravel + Bootstrap 5 and the developer experience is incredible.\n\nWhat's your favorite Laravel 11 feature?\n\n#Laravel #PHP #WebDevelopment",
                'likes'   => 456,
                'comments'=> 34,
                'reposts' => 21,
                'premium' => false,
                'image'   => false,
            ],
        ];
        @endphp

        @foreach($posts as $i => $post)
        <div class="li-card mb-3 post-card">
            <div class="p-3 pb-2">

                <!-- Post header -->
                <div class="d-flex gap-2 mb-3">
                    <a href="#" class="flex-shrink-0">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($post['avatar']) }}&background={{ $post['bg'] }}&color=fff&size=48"
                             class="avatar avatar-md" alt="{{ $post['author'] }}">
                    </a>
                    <div class="flex-grow-1 min-width-0">
                        <div class="d-flex align-items-center gap-1 flex-wrap">
                            <a href="#" class="text-decoration-none fw-bold text-dark"
                               style="font-size:14px;">{{ $post['author'] }}</a>
                            @if($post['premium'])
                            <span class="premium-badge">in</span>
                            @endif
                        </div>
                        <div class="text-li-muted" style="font-size:12px;">{{ $post['title'] }}</div>
                        <div class="text-li-muted" style="font-size:12px;">
                            {{ $post['time'] }} &nbsp;·&nbsp;
                            <i class="bi bi-globe2"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-1 flex-shrink-0">
                        <button class="btn-follow btn" style="font-size:13px;padding:3px 14px;">
                            + Follow
                        </button>
                        <button class="btn btn-link text-li-muted p-1" style="font-size:18px;line-height:1;">
                            <i class="bi bi-x-lg" style="font-size:14px;"></i>
                        </button>
                    </div>
                </div>

                <!-- Content -->
                <p style="font-size:14px;line-height:1.6;color:#191919;white-space:pre-line;margin-bottom:12px;">{{ $post['content'] }}</p>

                <!-- Reaction + comment count -->
                <div class="d-flex justify-content-between align-items-center pt-2 pb-1"
                     style="border-top:1px solid var(--li-border);">
                    <div class="d-flex align-items-center gap-1">
                        <!-- Reaction icons -->
                        <div class="d-flex" style="margin-right:4px;">
                            <span style="width:18px;height:18px;border-radius:50%;background:#0a66c2;display:inline-flex;align-items:center;justify-content:center;border:1.5px solid #fff;margin-left:0;">
                                <i class="bi bi-hand-thumbs-up-fill text-white" style="font-size:10px;"></i>
                            </span>
                            <span style="width:18px;height:18px;border-radius:50%;background:#cc1016;display:inline-flex;align-items:center;justify-content:center;border:1.5px solid #fff;margin-left:-5px;">
                                <i class="bi bi-heart-fill text-white" style="font-size:10px;"></i>
                            </span>
                            <span style="width:18px;height:18px;border-radius:50%;background:#f5c007;display:inline-flex;align-items:center;justify-content:center;border:1.5px solid #fff;margin-left:-5px;font-size:10px;">
                                🎉
                            </span>
                        </div>
                        <a href="#" class="text-decoration-none text-li-muted"
                           style="font-size:12px;">{{ number_format($post['likes']) }}</a>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="#" class="text-decoration-none text-li-muted" style="font-size:12px;">
                            {{ $post['comments'] }} comments
                        </a>
                        <span class="text-li-muted" style="font-size:12px;">·</span>
                        <a href="#" class="text-decoration-none text-li-muted" style="font-size:12px;">
                            {{ $post['reposts'] }} reposts
                        </a>
                    </div>
                </div>
            </div>

            <!-- Action row -->
            <div class="post-actions d-flex px-1 pb-1">
                <button class="post-action-btn" onclick="toggleLike(this)">
                    <i class="bi bi-hand-thumbs-up"></i>
                    <span>Like</span>
                </button>
                <button class="post-action-btn">
                    <i class="bi bi-chat-square-text"></i>
                    <span>Comment</span>
                </button>
                <button class="post-action-btn">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>Repost</span>
                </button>
                <button class="post-action-btn">
                    <i class="bi bi-send"></i>
                    <span>Send</span>
                </button>
            </div>
        </div>
        @endforeach

    </main>

    <!-- ═══════════════════ RIGHT SIDEBAR ═══════════════════ -->
    <aside class="feed-right">

        <!-- LinkedIn News -->
        <div class="li-card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="font-size:15px;">LinkedIn News</h6>
                <button class="btn btn-link text-li-muted p-0" style="font-size:16px;">
                    <i class="bi bi-info-circle"></i>
                </button>
            </div>

            @php
            $news = [
                ['Tech layoffs slow down in 2025',    '2h ago', '14,234'],
                ['AI reshaping remote work culture',   '4h ago', '9,871'],
                ['Laravel 12 release details leaked',  '6h ago', '5,432'],
                ['Top skills employers want in 2025',  '8h ago', '22,109'],
                ['Remote jobs surge in Asia-Pacific',  '1d ago', '7,654'],
            ];
            @endphp

            @foreach($news as $n)
            <div class="d-flex gap-2 align-items-start mb-2 py-1 px-1 rounded"
                 style="cursor:pointer;transition:background .1s;" onmouseenter="this.style.background='#f3f2ef'" onmouseleave="this.style.background=''">
                <span class="news-dot">·</span>
                <div>
                    <div style="font-size:13px;font-weight:600;color:#191919;line-height:1.3;">{{ $n[0] }}</div>
                    <div style="font-size:11px;color:#888;margin-top:2px;">{{ $n[1] }} · {{ $n[2] }} readers</div>
                </div>
            </div>
            @endforeach

            <a href="#" class="text-li-muted fw-semibold fs-12 text-decoration-none mt-1 d-block">
                Show more <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </a>
        </div>

        <!-- People You May Know -->
        <div class="li-card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0" style="font-size:15px;">People you may know</h6>
                <button class="btn btn-link text-li-muted p-0" style="font-size:16px;">
                    <i class="bi bi-info-circle"></i>
                </button>
            </div>

            @foreach([
                ['Raza Ahmed',   'Backend Developer · Amazon',   'RA', '007bff'],
                ['Fatima Khan',  'Data Scientist · LUMS',        'FK', 'e16745'],
                ['Omar Siddiqui','DevOps Engineer · Google',     'OS', '057642'],
            ] as $p)
            <div class="d-flex gap-2 align-items-start py-2"
                 style="border-bottom:1px solid #f3f2ef;">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($p[2]) }}&background={{ $p[3] }}&color=fff&size=40"
                     class="avatar" style="width:44px;height:44px;flex-shrink:0;" alt="">
                <div class="flex-grow-1">
                    <a href="#" class="text-decoration-none fw-semibold text-dark d-block" style="font-size:13px;line-height:1.3;">
                        {{ $p[0] }}
                    </a>
                    <div class="text-li-muted" style="font-size:12px;">{{ $p[1] }}</div>
                    <button class="btn-connect btn mt-1" style="font-size:13px;padding:3px 14px;"
                            onclick="this.innerHTML='<i class=\'bi bi-check2\'></i> Pending';this.disabled=true;">
                        <i class="bi bi-plus-lg"></i> Connect
                    </button>
                </div>
                <button class="btn btn-link text-li-muted p-0 flex-shrink-0" style="font-size:16px;">
                    <i class="bi bi-x-lg" style="font-size:13px;"></i>
                </button>
            </div>
            @endforeach

            <a href="{{ url('/network') }}"
               class="text-li-muted fw-semibold fs-12 text-decoration-none mt-2 d-block">
                View all recommendations
                <i class="bi bi-arrow-right" style="font-size:11px;"></i>
            </a>
        </div>

        <!-- Footer links -->
        <div class="px-1" style="font-size:11px;color:#888;line-height:2;">
            <div class="d-flex flex-wrap gap-x-2 gap-1">
                @foreach(['About','Accessibility','Help','Privacy','Terms','Mobile','Advertising','Business'] as $fl)
                <a href="#" class="text-decoration-none" style="color:#888;">{{ $fl }}</a>
                @endforeach
            </div>
            <div class="mt-1">
                <i class="bi bi-linkedin text-li-blue" style="font-size:13px;"></i>
                LinkedIn Clone &copy; {{ date('Y') }}
            </div>
        </div>

    </aside>

</div>

<!-- ═══════════════════ CREATE POST MODAL ═══════════════════ -->
<div class="modal fade" id="createPostModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:10px;overflow:hidden;">

            <!-- Header -->
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div class="d-flex align-items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name=John+Doe&background=0a66c2&color=fff&size=48"
                         class="avatar avatar-md" alt="">
                    <div>
                        <div class="fw-bold" style="font-size:15px;">John Doe</div>
                        <button class="btn btn-sm border rounded-pill mt-1 d-flex align-items-center gap-1"
                                style="font-size:12px;font-weight:600;padding:2px 10px;">
                            <i class="bi bi-globe2" style="font-size:12px;"></i>
                            Anyone
                            <i class="bi bi-chevron-down" style="font-size:10px;"></i>
                        </button>
                    </div>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body px-4 pb-0">
                <textarea name="content" class="form-control border-0 shadow-none p-0"
                          rows="7" placeholder="What do you want to talk about?"
                          style="font-size:18px;resize:none;color:#191919;"
                          id="postTextarea"></textarea>
            </div>

            <!-- Attachments toolbar -->
            <div class="modal-footer border-0 justify-content-between px-4 pb-4 pt-2">
                <div class="d-flex gap-1">
                    <button type="button" class="btn btn-link text-li-muted p-2" title="Photo">
                        <i class="bi bi-image fs-5"></i>
                    </button>
                    <button type="button" class="btn btn-link text-li-muted p-2" title="Video">
                        <i class="bi bi-camera-video fs-5"></i>
                    </button>
                    <button type="button" class="btn btn-link text-li-muted p-2" title="Document">
                        <i class="bi bi-file-earmark-text fs-5"></i>
                    </button>
                    <button type="button" class="btn btn-link text-li-muted p-2" title="Event">
                        <i class="bi bi-calendar-event fs-5"></i>
                    </button>
                    <button type="button" class="btn btn-link text-li-muted p-2" title="Emoji">
                        <i class="bi bi-emoji-smile fs-5"></i>
                    </button>
                    <button type="button" class="btn btn-link text-li-muted p-2" title="More options">
                        <i class="bi bi-three-dots fs-5"></i>
                    </button>
                </div>
                <button type="button"
                        class="btn-li-primary"
                        style="font-size:15px;padding:7px 22px;"
                        onclick="document.getElementById('postTextarea').value=''">
                    Post
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function toggleLike(btn) {
    const icon = btn.querySelector('i');
    const text = btn.querySelector('span');
    if (icon.className.includes('bi-hand-thumbs-up ') || icon.className === 'bi bi-hand-thumbs-up') {
        icon.className = 'bi bi-hand-thumbs-up-fill';
        btn.style.color = '#0a66c2';
        text.textContent = 'Liked';
    } else {
        icon.className = 'bi bi-hand-thumbs-up';
        btn.style.color = '';
        text.textContent = 'Like';
    }
}
</script>
@endsection
