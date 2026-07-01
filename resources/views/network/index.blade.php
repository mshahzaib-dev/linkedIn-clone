@extends('layouts.app')
@section('title', 'My Network - LinkedIn Clone')

@section('content')
<div class="container-xl py-3">
<div class="row g-3 justify-content-center">

    <!-- LEFT SIDEBAR -->
    <div class="col-auto d-none d-lg-block" style="width:225px;">
        <div class="li-card p-3">
            <h6 class="fw-bold mb-3">Manage my network</h6>
            @php
            $items = [
                ['icon' => 'people-fill', 'label' => 'Connections', 'count' => 512],
                ['icon' => 'people', 'label' => 'Following & followers', 'count' => 38],
                ['icon' => 'building', 'label' => 'Companies', 'count' => 12],
                ['icon' => 'hash', 'label' => 'Hashtags', 'count' => 7],
                ['icon' => 'calendar-event', 'label' => 'Events', 'count' => 3],
            ];
            @endphp
            @foreach($items as $item)
            <a href="#" class="text-decoration-none text-dark d-flex justify-content-between align-items-center py-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-{{ $item['icon'] }} text-li-muted" style="font-size:18px;width:22px;"></i>
                    <span class="fs-13 fw-semibold">{{ $item['label'] }}</span>
                </div>
                <span class="text-li-muted fs-12">{{ $item['count'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <!-- MAIN -->
    <div class="col">

        <!-- Invitations -->
        <div class="li-card mb-3">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Invitations <span class="badge bg-danger rounded-pill ms-1">5</span></h5>
                <a href="#" class="text-li-muted fs-13 text-decoration-none fw-semibold">See all</a>
            </div>

            @foreach([['Ali Hassan','Senior Developer at Google','AH'],['Fatima Malik','UX Designer','FM'],['Usman Baig','Data Engineer','UB']] as $inv)
            <div class="d-flex gap-3 align-items-center p-3 border-bottom">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($inv[2]) }}&background=random&size=56"
                     class="avatar" style="width:56px;height:56px;" alt="">
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $inv[0] }}</div>
                    <div class="text-li-muted fs-12">{{ $inv[1] }}</div>
                    <div class="text-li-muted fs-12">3 mutual connections</div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3">Ignore</button>
                    <button class="btn btn-li-outline btn-sm rounded-pill px-3" style="font-size:14px;">Accept</button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- People You May Know -->
        <div class="li-card">
            <div class="p-3 border-bottom">
                <h5 class="fw-bold mb-0">People you may know</h5>
                <p class="text-li-muted fs-13 mb-0">Based on your profile and network</p>
            </div>

            <div class="p-3">
                <div class="row g-3">
                    @php
                    $people = [
                        ['Raza Ahmed', 'Backend Developer at Amazon', 'RA', 'Amazon', 14],
                        ['Bilal Khan', 'DevOps Engineer at Microsoft', 'BK', 'Microsoft', 22],
                        ['Sana Mir', 'Product Designer at Figma', 'SM', 'Figma', 8],
                        ['Hassan Ali', 'Project Manager at Careem', 'HA', 'Careem', 31],
                        ['Nadia Qureshi', 'Full Stack Developer', 'NQ', 'Freelance', 5],
                        ['Zain Ul Abideen', 'ML Engineer at LUMS', 'ZA', 'LUMS', 19],
                        ['Ayesha Tariq', 'Frontend Engineer at Arbisoft', 'AT', 'Arbisoft', 11],
                        ['Omar Farooq', 'Cloud Architect at TechStar', 'OF', 'TechStar', 7],
                    ];
                    @endphp

                    @foreach($people as $person)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="connection-card">
                            <div class="connection-card-banner"></div>
                            <div class="p-3 text-center" style="margin-top:-24px;">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($person[2]) }}&background=random&size=48"
                                     class="avatar border border-2 border-white shadow-sm mb-2"
                                     style="width:48px;height:48px;" alt="">
                                <div class="fw-semibold" style="font-size:14px;">{{ $person[0] }}</div>
                                <div class="text-li-muted fs-12 mb-1">{{ $person[1] }}</div>
                                <div class="text-li-muted fs-12 mb-2">
                                    <i class="bi bi-people"></i> {{ $person[4] }} mutual connections
                                </div>
                                <button class="btn-connect btn w-100" onclick="handleConnect(this)">
                                    <i class="bi bi-plus-lg me-1"></i>Connect
                                </button>
                                <button class="btn btn-sm btn-link text-li-muted w-100 mt-1" style="font-size:12px;">Dismiss</button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-li-outline">Load more suggestions</button>
                </div>
            </div>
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
    btn.style.background = '#f3f2ef';
    btn.style.color = '#666';
}
</script>
@endsection
