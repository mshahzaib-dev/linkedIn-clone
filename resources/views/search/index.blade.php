@extends('layouts.app')
@section('title', 'Search Results - LinkedIn Clone')

@section('content')
<div class="container-xl py-3">

    <!-- Search Bar (mobile visible) -->
    <div class="d-md-none mb-3">
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control border-start-0 bg-light"
                   value="{{ request('q', 'Laravel Developer') }}" placeholder="Search">
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="d-flex gap-2 overflow-auto pb-2 mb-3" style="scrollbar-width:none;">
        @php
        $filters = ['All', 'People', 'Jobs', 'Posts', 'Companies', 'Groups', 'Schools', 'Events'];
        $active = request('filter', 'All');
        @endphp
        @foreach($filters as $f)
        <a href="?q={{ urlencode(request('q', 'Laravel Developer')) }}&filter={{ urlencode($f) }}"
           class="btn rounded-pill px-4 py-1 fw-semibold text-nowrap
                  {{ $active == $f ? 'bg-dark text-white' : 'btn-outline-secondary' }}"
           style="font-size:14px;">{{ $f }}</a>
        @endforeach
    </div>

    <div class="row g-3">

        <!-- Main Results -->
        <div class="col-12 col-lg-8">

            <!-- People Results -->
            <div class="li-card mb-3">
                <div class="p-3 border-bottom d-flex justify-content-between">
                    <h6 class="fw-bold mb-0">People</h6>
                    <a href="?q=Laravel+Developer&filter=People" class="text-li-blue fs-13 text-decoration-none fw-semibold">See all people results</a>
                </div>

                @php
                $people = [
                    ['Ali Hassan', 'Senior Laravel Developer at Google · Lahore', 'AH', '14 mutual connections'],
                    ['Usman Malik', 'Full Stack Developer | PHP · Laravel · Vue.js', 'UM', '8 mutual connections'],
                    ['Raza Ahmed', 'Backend Engineer | Laravel Expert', 'RA', '22 mutual connections'],
                ];
                @endphp
                @foreach($people as $p)
                <div class="d-flex gap-3 p-3 border-bottom">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($p[2]) }}&background=random&size=72"
                         class="avatar" style="width:72px;height:72px;" alt="">
                    <div class="flex-grow-1">
                        <a href="{{ url('/profile/' . strtolower(str_replace(' ','_',$p[0]))) }}"
                           class="text-decoration-none text-dark fw-bold" style="font-size:16px;">{{ $p[0] }}</a>
                        <div class="text-li-muted fs-13">{{ $p[1] }}</div>
                        <div class="text-li-muted fs-12 mb-2">
                            <i class="bi bi-people"></i> {{ $p[3] }}
                        </div>
                        <button class="btn-connect btn btn-sm" onclick="handleConnect(this)">
                            <i class="bi bi-plus-lg me-1"></i>Connect
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Jobs Results -->
            <div class="li-card mb-3">
                <div class="p-3 border-bottom d-flex justify-content-between">
                    <h6 class="fw-bold mb-0">Jobs</h6>
                    <a href="?q=Laravel+Developer&filter=Jobs" class="text-li-blue fs-13 text-decoration-none fw-semibold">See all job results</a>
                </div>
                @php
                $jobs = [
                    ['Senior Laravel Developer', 'TechCorp', 'Lahore, PK · Remote', '$3,000–$5,000/mo', '2 days ago'],
                    ['Full Stack PHP Developer', 'StartupXYZ', 'Karachi, PK · Hybrid', '$2,000–$3,500/mo', '1 week ago'],
                    ['Backend Engineer (Laravel)', 'GlobalApp', 'Remote Worldwide', '$4,000–$7,000/mo', '3 days ago'],
                ];
                @endphp
                @foreach($jobs as $job)
                <div class="d-flex gap-3 p-3 border-bottom">
                    <div style="width:56px;height:56px;background:#e8f0fb;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-building text-li-blue fs-4"></i>
                    </div>
                    <div class="flex-grow-1">
                        <a href="#" class="text-decoration-none text-li-blue fw-bold" style="font-size:15px;">{{ $job[0] }}</a>
                        <div class="fs-13">{{ $job[1] }}</div>
                        <div class="text-li-muted fs-12">{{ $job[2] }}</div>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <span class="badge rounded-pill" style="background:#e8f0fb;color:#0a66c2;font-size:12px;">{{ $job[3] }}</span>
                            <span class="text-li-muted fs-12">{{ $job[4] }}</span>
                        </div>
                    </div>
                    <button class="btn btn-li-outline btn-sm align-self-center" style="font-size:13px;padding:4px 14px;">Apply</button>
                </div>
                @endforeach
            </div>

            <!-- Posts Results -->
            <div class="li-card mb-3">
                <div class="p-3 border-bottom d-flex justify-content-between">
                    <h6 class="fw-bold mb-0">Posts</h6>
                    <a href="?q=Laravel+Developer&filter=Posts" class="text-li-blue fs-13 text-decoration-none fw-semibold">See all posts</a>
                </div>
                @php
                $posts = [
                    ['Ali Hassan', 'Senior Developer', 'AH', 'Just finished building a Laravel API with full authentication...', '234 likes · 28 comments', '3h'],
                    ['Fatima Khan', 'Data Scientist', 'FK', 'Top 5 Laravel packages every developer should know in 2025...', '891 likes · 67 comments', '1d'],
                ];
                @endphp
                @foreach($posts as $post)
                <div class="p-3 border-bottom">
                    <div class="d-flex gap-2 mb-2">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($post[2]) }}&background=random&size=40"
                             class="avatar" style="width:40px;height:40px;" alt="">
                        <div>
                            <div class="fw-semibold fs-13">{{ $post[0] }}</div>
                            <div class="text-li-muted fs-12">{{ $post[1] }} · {{ $post[5] }}</div>
                        </div>
                    </div>
                    <p class="fs-13 mb-1" style="color:#333;">{{ $post[3] }}</p>
                    <div class="text-li-muted fs-12">{{ $post[4] }}</div>
                </div>
                @endforeach
            </div>

        </div>

        <!-- Right: Filters -->
        <div class="col-lg-4 d-none d-lg-block">
            <div class="li-card p-3 mb-3">
                <h6 class="fw-bold mb-3">Filter results</h6>

                <div class="mb-3">
                    <label class="fw-semibold fs-13 mb-2">Connections</label>
                    @foreach(['1st', '2nd', '3rd+'] as $item)
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" id="conn{{ $loop->index }}">
                        <label class="form-check-label fs-13" for="conn{{ $loop->index }}">{{ $item }}</label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <label class="fw-semibold fs-13 mb-2">Location</label>
                    @foreach(['Pakistan', 'United Arab Emirates', 'United Kingdom', 'United States'] as $item)
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" id="loc{{ $loop->index }}">
                        <label class="form-check-label fs-13" for="loc{{ $loop->index }}">{{ $item }}</label>
                    </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <label class="fw-semibold fs-13 mb-2">Industry</label>
                    @foreach(['Software Development', 'IT Services', 'E-Commerce'] as $item)
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" id="ind{{ $loop->index }}">
                        <label class="form-check-label fs-13" for="ind{{ $loop->index }}">{{ $item }}</label>
                    </div>
                    @endforeach
                </div>

                <button class="btn btn-li-primary w-100" style="font-size:14px;">Apply filters</button>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
function handleConnect(btn) {
    btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Pending';
    btn.disabled = true;
}
</script>
@endsection
