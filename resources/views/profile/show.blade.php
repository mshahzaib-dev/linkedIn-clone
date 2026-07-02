@extends('layouts.app')
@section('title', 'John Doe — LinkedIn Clone')

@section('styles')
<style>
  .profile-cover {
    height: 220px;
    position: relative;
    background: linear-gradient(135deg, #0a66c2 0%, #00a0dc 50%, #0073b1 100%);
    overflow: hidden;
  }

  .profile-cover::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(circle at 20% 30%, rgba(255, 255, 255, .15) 0%, transparent 50%),
      radial-gradient(circle at 80% 70%, rgba(255, 255, 255, .10) 0%, transparent 40%);
  }

  .cover-actions {
    position: absolute;
    top: 14px;
    right: 16px;
    display: flex;
    gap: 8px;
    z-index: 2;
  }

  .cover-btn {
    background: rgba(255, 255, 255, .90);
    border: none;
    border-radius: 20px;
    padding: 7px 14px;
    font-size: 13px;
    font-weight: 600;
    color: #191919;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
    backdrop-filter: blur(8px);
    transition: all .2s;
  }

  .cover-btn:hover {
    background: #fff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .18);
    transform: translateY(-1px);
  }

  /* Avatar */
  .profile-avatar-section {
    position: relative;
    margin-top: -62px;
    padding: 0 24px 20px;
  }

  .avatar-wrapper {
    position: relative;
    display: inline-block;
  }

  .avatar-main {
    width: 140px;
    height: 140px;
    border: 4px solid #fff;
    border-radius: 50%;
    box-shadow: 0 4px 20px rgba(0, 0, 0, .15);
    object-fit: cover;
    cursor: pointer;
    transition: filter .2s;
  }

  .avatar-edit-overlay {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: rgba(0, 0, 0, .45);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    opacity: 0;
    transition: opacity .2s;
    cursor: pointer;
  }

  .avatar-wrapper:hover .avatar-edit-overlay {
    opacity: 1;
  }

  .avatar-edit-overlay i {
    font-size: 24px;
    margin-bottom: 4px;
  }

  /* Profile info */
  .profile-name {
    font-size: 26px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 3px;
  }

  .profile-headline {
    font-size: 16px;
    color: #333;
    margin-bottom: 8px;
  }

  .profile-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 14px;
    color: #666;
  }

  .profile-meta-item {
    display: flex;
    align-items: center;
    gap: 4px;
  }

  .profile-meta-item i {
    color: #0a66c2;
  }

  /* Action buttons */
  .profile-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 14px;
  }

  .btn-profile-primary {
    background: #0a66c2;
    color: #fff;
    border: 2px solid #0a66c2;
    border-radius: 24px;
    padding: 7px 18px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all .2s;
  }

  .btn-profile-primary:hover {
    background: #004182;
    border-color: #004182;
  }

  .btn-profile-secondary {
    background: #fff;
    color: #0a66c2;
    border: 2px solid #0a66c2;
    border-radius: 24px;
    padding: 7px 18px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all .2s;
  }

  .btn-profile-secondary:hover {
    background: #ebf0f8;
  }

  .btn-profile-outline {
    background: #fff;
    color: #666;
    border: 2px solid #666;
    border-radius: 24px;
    padding: 7px 16px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all .2s;
  }

  .btn-profile-outline:hover {
    background: #f3f2ef;
    border-color: #191919;
    color: #191919;
  }

  /* Open to work banner */
  .open-to-work-banner {
    background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
    border: 1.5px solid #057642;
    border-radius: 8px;
    padding: 11px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 14px;
  }

  .open-to-work-banner i {
    font-size: 22px;
    color: #057642;
  }

  .open-to-work-banner strong {
    display: block;
    font-size: 14px;
    color: #057642;
  }

  .open-to-work-banner span {
    font-size: 13px;
    color: #057642;
  }

  /* Profile completion bar */
  .profile-completion {
    background: #f3f2ef;
    border-radius: 8px;
    padding: 14px 16px;
    margin-top: 14px;
  }

  .profile-completion-bar {
    height: 8px;
    background: #e0dfdc;
    border-radius: 4px;
    overflow: hidden;
    margin: 6px 0 4px;
  }

  .profile-completion-fill {
    height: 100%;
    background: linear-gradient(90deg, #0a66c2, #00a0dc);
    border-radius: 4px;
    transition: width .5s ease;
  }

  /* Section card */
  .section-card {
    background: #fff;
    border: 1px solid #e0dfdc;
    border-radius: 10px;
    margin-bottom: 16px;
    overflow: hidden;
    transition: box-shadow .2s;
  }

  .section-card:hover {
    box-shadow: 0 4px 16px rgba(0, 0, 0, .07);
  }

  .section-header {
    padding: 20px 24px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .section-title {
    font-size: 21px;
    font-weight: 700;
    margin: 0;
  }

  .section-btn {
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    padding: 7px;
    border-radius: 50%;
    transition: all .2s;
    font-size: 18px;
  }

  .section-btn:hover {
    background: #f3f2ef;
    color: #191919;
  }

  /* Featured */
  .featured-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 14px;
    padding: 18px 24px;
  }

  .featured-card {
    border: 1px solid #e0dfdc;
    border-radius: 10px;
    overflow: hidden;
    transition: all .2s;
    cursor: pointer;
  }

  .featured-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, .10);
  }

  .featured-image {
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 46px;
  }

  .featured-content {
    padding: 14px 16px;
  }

  .featured-title {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 4px;
  }

  .featured-desc {
    font-size: 13px;
    color: #666;
    line-height: 1.5;
  }

  /* Experience / Education items */
  .experience-item {
    display: flex;
    gap: 16px;
    padding: 20px 24px;
    border-bottom: 1px solid #f3f2ef;
    transition: background .2s;
    position: relative;
  }

  .experience-item:last-child {
    border-bottom: none;
  }

  .experience-item:hover {
    background: #fafafa;
  }

  .experience-item .item-edit-btn {
    position: absolute;
    top: 18px;
    right: 16px;
    opacity: 0;
    transition: opacity .2s;
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    font-size: 18px;
    padding: 6px;
    border-radius: 50%;
  }

  .experience-item:hover .item-edit-btn {
    opacity: 1;
  }

  .experience-item .item-edit-btn:hover {
    background: #f3f2ef;
    color: #191919;
  }

  .company-logo {
    width: 52px;
    height: 52px;
    background: #eef3f8;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-weight: 700;
    color: #0a66c2;
    font-size: 17px;
    border: 1px solid #e0dfdc;
  }

  /* Skills */
  .skill-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #f3f2ef;
  }

  .skill-row:last-child {
    border-bottom: none;
  }

  .endorsement-bar {
    height: 4px;
    background: #e0dfdc;
    border-radius: 2px;
    overflow: hidden;
    width: 120px;
    margin-top: 4px;
  }

  .endorsement-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #0a66c2, #00a0dc);
    border-radius: 2px;
  }

  .btn-endorse {
    background: none;
    border: 1.5px solid #0a66c2;
    border-radius: 24px;
    color: #0a66c2;
    font-size: 13px;
    font-weight: 600;
    padding: 4px 14px;
    cursor: pointer;
    transition: background .15s;
  }

  .btn-endorse:hover {
    background: #ebf0f8;
  }

  /* Recommendation */
  .recommendation-item {
    padding: 20px 24px;
    border-bottom: 1px solid #f3f2ef;
  }

  .recommendation-item:last-child {
    border-bottom: none;
  }

  .recommendation-text {
    font-size: 14px;
    color: #333;
    line-height: 1.7;
    font-style: italic;
    border-left: 3px solid #0a66c2;
    padding-left: 12px;
    margin-top: 10px;
  }

  /* Sidebar */
  .people-item {
    display: flex;
    gap: 10px;
    align-items: center;
    padding: 10px 16px;
    border-bottom: 1px solid #f3f2ef;
    transition: background .15s;
  }

  .people-item:last-child {
    border-bottom: none;
  }

  .people-item:hover {
    background: #fafafa;
  }

  .sidebar-card {
    background: #fff;
    border: 1px solid #e0dfdc;
    border-radius: 10px;
    margin-bottom: 14px;
    overflow: hidden;
  }

  /* Modal custom styles */
  .modal-content {
    border-radius: 10px;
    border: 0;
  }

  .modal-header {
    border-bottom: 1px solid #e0dfdc;
    padding: 20px 24px 16px;
  }

  .modal-footer {
    border-top: 1px solid #e0dfdc;
    padding: 14px 24px;
  }

  .modal-title {
    font-size: 20px;
    font-weight: 700;
  }

  .btn-save {
    background: #0a66c2;
    color: #fff;
    border: none;
    border-radius: 24px;
    padding: 8px 22px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: background .15s;
  }

  .btn-save:hover {
    background: #004182;
  }

  .btn-cancel {
    background: none;
    color: #666;
    border: 1.5px solid #666;
    border-radius: 24px;
    padding: 7px 20px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all .15s;
  }

  .btn-cancel:hover {
    border-color: #191919;
    color: #191919;
  }

  /* li-input (floating label, same as auth) */
  .li-input-wrap {
    position: relative;
    margin-bottom: 14px;
  }

  .li-input {
    width: 100%;
    border: 1.5px solid #c0bfbd;
    border-radius: 4px;
    padding: 20px 14px 8px;
    font-size: 15px;
    color: #191919;
    background: #fff;
    outline: none;
    transition: border-color .15s;
    line-height: 1.4;
  }

  .li-input:focus {
    border-color: #0a66c2;
    box-shadow: 0 0 0 1px #0a66c2;
  }

  .li-input:focus+.li-input-label,
  .li-input:not(:placeholder-shown)+.li-input-label {
    top: 7px;
    font-size: 11px;
    color: #0a66c2;
  }

  .li-input-label {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 15px;
    color: #888;
    pointer-events: none;
    transition: all .15s;
    background: transparent;
  }

  .li-input.is-invalid {
    border-color: #cc1016;
  }

  textarea.li-input {
    padding-top: 22px;
    resize: vertical;
  }

  textarea.li-input+.li-input-label {
    top: 16px;
    transform: none;
  }

  textarea.li-input:focus+.li-input-label,
  textarea.li-input:not(:placeholder-shown)+.li-input-label {
    top: 6px;
    font-size: 11px;
    color: #0a66c2;
  }

  /* Drag-drop zone */
  .drop-zone {
    border: 2px dashed #c0bfbd;
    border-radius: 10px;
    padding: 36px 24px;
    text-align: center;
    color: #888;
    transition: all .2s;
    cursor: pointer;
    background: #fafafa;
  }

  .drop-zone.dragover {
    border-color: #0a66c2;
    background: #eef3f8;
    color: #0a66c2;
  }

  .drop-zone i {
    font-size: 42px;
    display: block;
    margin-bottom: 10px;
  }

  /* Frame circles */
  .frame-option {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    cursor: pointer;
    border: 3px solid transparent;
    transition: all .2s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 600;
  }

  .frame-option.selected,
  .frame-option:hover {
    border-color: #0a66c2;
    transform: scale(1.1);
  }

  /* Skill suggestion pills */
  .skill-suggestion {
    display: inline-block;
    background: #f3f2ef;
    border: 1.5px solid #e0dfdc;
    border-radius: 24px;
    padding: 4px 14px;
    font-size: 13px;
    cursor: pointer;
    margin: 3px;
    transition: all .15s;
    font-weight: 500;
  }

  .skill-suggestion:hover {
    background: #e8f0fb;
    border-color: #0a66c2;
    color: #0a66c2;
  }

  /* Toast */
  .li-toast {
    position: fixed;
    bottom: 28px;
    left: 50%;
    transform: translateX(-50%);
    background: #191919;
    color: #fff;
    padding: 12px 24px;
    border-radius: 24px;
    font-size: 14px;
    font-weight: 600;
    box-shadow: 0 8px 24px rgba(0, 0, 0, .25);
    z-index: 9999;
    opacity: 0;
    transition: opacity .3s;
    pointer-events: none;
  }

  .li-toast.show {
    opacity: 1;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .profile-cover {
      height: 150px;
    }

    .avatar-main {
      width: 96px;
      height: 96px;
    }

    .profile-avatar-section {
      margin-top: -48px;
    }

    .profile-name {
      font-size: 20px;
    }

    .featured-grid {
      grid-template-columns: 1fr;
    }

    .endorsement-bar {
      width: 70px;
    }
  }
</style>
@endsection

@section('content')
<div class="container-xl py-3">
  <div class="row g-3 justify-content-center">


    <div class="col-12 col-lg-8">

      <!-- ── TOP CARD: Cover + Avatar ── -->
      <div class="section-card mb-0">
        <!-- Cover Photo -->
        <div class="profile-cover" id="coverPreviewArea" @if($profile && $profile->cover_image)
          style="background-image: url('{{ asset('storage/' . $profile->cover_image) }}'); background-size: cover;
          background-position: center;"
          @endif>
          <div class="cover-actions">
            <button class="cover-btn" data-bs-toggle="modal" data-bs-target="#coverModal">
              <i class="bi bi-camera"></i> Edit cover photo
            </button>
          </div>
        </div>

        <!-- Avatar + Actions Row -->
        <div class="profile-avatar-section">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

            <!-- Avatar -->
            <div class="avatar-wrapper" data-bs-toggle="modal" data-bs-target="#avatarModal">
              <img id="mainAvatarImg"
                src="{{ $profile && $profile->profile_image ? asset('storage/' . $profile->profile_image) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=0a66c2&color=fff&size=200' }}"
                class="avatar-main" alt="Profile Photo">
              <div class="avatar-edit-overlay">
                <i class="bi bi-camera"></i>
                Add photo
              </div>
            </div>

            <!-- Action buttons -->
            <div class="profile-actions">
              <button class="btn-profile-primary" data-bs-toggle="modal" data-bs-target="#openToWorkModal">
                <i class="bi bi-plus"></i> Open to
              </button>
              <button class="btn-profile-secondary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                <i class="bi bi-pencil"></i> Edit profile
              </button>
              <div class="dropdown">
                <button class="btn-profile-outline dropdown-toggle" data-bs-toggle="dropdown">
                  More <i class="bi bi-chevron-down"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="min-width:200px;font-size:14px;">
                  <li><a class="dropdown-item" href="#"><i class="bi bi-link-45deg me-2"></i>Copy profile URL</a></li>
                  <li><a class="dropdown-item" href="#"><i class="bi bi-share me-2"></i>Share profile</a></li>
                  <li><a class="dropdown-item" href="#"><i class="bi bi-file-earmark-arrow-down me-2"></i>Save to
                      PDF</a></li>
                  <li>
                    <hr class="dropdown-divider">
                  </li>
                  <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Profile settings</a></li>
                </ul>
              </div>
            </div>
          </div>

          <!-- Name, Badge, Headline -->
          <div class="mt-3">
            <div class="profile-name">
              {{ $profile?->user?->name }}
              <span class="premium-badge">IN</span>
            </div>
            <div class="profile-headline">
              {{ $profile?->headline }}

            </div>
            <div class="profile-meta">
              <div class="profile-meta-item">
                <i class="bi bi-geo-alt-fill"></i>
                <span>{{ $profile?->city }},{{ $profile?->country }}</span>
              </div>
              <div class="profile-meta-item">
                <i class="bi bi-globe2"></i>
                <a href="#" class="text-li-blue text-decoration-none">johndoe.dev</a>
              </div>
              <div class="profile-meta-item">
                <i class="bi bi-envelope-fill"></i>
                <a href="#" class="text-li-blue text-decoration-none">Contact info:{{ $profile?->user?->email }}
                </a>
              </div>
              <div class="profile-meta-item">
                <a href="#" class="text-li-blue fw-semibold text-decoration-none">
                  <i class="bi bi-people-fill"></i> 500+ connections
                </a>
              </div>
            </div>

            <!-- Open to Work Banner -->
            <div class="open-to-work-banner">
              <i class="bi bi-briefcase-fill"></i>
              <div>
                <strong>Open to work</strong>
                <span>Full Stack Developer · Remote · Worldwide</span>
              </div>
              <button class="ms-auto btn-profile-outline" style="font-size:13px;padding:4px 12px;"
                data-bs-toggle="modal" data-bs-target="#openToWorkModal">
                <i class="bi bi-pencil"></i> Edit
              </button>
            </div>

            <!-- Profile Completion -->
            <div class="profile-completion">
              <div style="font-size:14px;font-weight:600;">
                <i class="bi bi-star-fill" style="color:#e7a933;"></i>
                Profile Strength: <span class="text-li-blue">78%</span>
              </div>
              <div class="profile-completion-bar">
                <div class="profile-completion-fill" style="width:78%;"></div>
              </div>
              <div style="font-size:12px;color:#666;">Add your location and 2 more skills to reach All-Star status</div>
            </div>

            <!-- Mutual Connections -->
            <div class="mt-3 p-3 rounded" style="background:#f3f2ef;font-size:13px;">
              <div class="d-flex align-items-center gap-2">
                <div class="d-flex">
                  @foreach(['AH','FK','RA'] as $mu)
                  <img src="https://ui-avatars.com/api/?name={{ $mu }}&background=random&size=24"
                    class="rounded-circle border border-2 border-white"
                    style="width:24px;height:24px;margin-left:-6px;">
                  @endforeach
                </div>
                <span>Ali Hassan, Fatima Khan and <a href="#" class="text-li-blue text-decoration-none fw-semibold">14
                    other mutual connections</a></span>
              </div>
            </div>
          </div>
        </div>
      </div><!-- /top card -->

      <!-- ── ABOUT ── -->
      <div class="section-card mt-3">
        <div class="section-header">
          <h2 class="section-title">About</h2>
          <button class="section-btn" data-bs-toggle="modal" data-bs-target="#aboutModal" title="Edit about">
            <i class="bi bi-pencil-square"></i>
          </button>
        </div>
        <div class="p-4 pt-3">
          <p style="font-size:15px;line-height:1.8;color:#333;">
            {{$profile?->about}}
          </p>

          <div class="mt-3 d-flex flex-wrap gap-1">
            <!-- @foreach(['Laravel','PHP','Vue.js','MySQL','Docker','AWS','Redis','TypeScript'] as $tag) -->
            <span
              style="background:#eef3f8;border:1.5px solid #c5d8f0;border-radius:24px;padding:5px 14px;font-size:13px;font-weight:500;color:#0a66c2;cursor:pointer;"
              onmouseover="this.style.background='#dce8f8'" onmouseout="this.style.background='#eef3f8'">
              <!-- {{ $tag }} -->
            </span>
            <!-- @endforeach -->
          </div>
        </div>
      </div>

      <!-- ── FEATURED ── -->
      <div class="section-card">
        <div class="section-header">
          <h2 class="section-title">Featured</h2>
          <button class="section-btn" title="Add featured"><i class="bi bi-plus-lg"></i></button>
        </div>
        <div class="featured-grid">
          <div class="featured-card">
            <div class="featured-image" style="background:linear-gradient(135deg,#667eea,#764ba2);">
              <i class="bi bi-code-square"></i>
            </div>
            <div class="featured-content">
              <div class="featured-title">Laravel E-commerce Platform</div>
              <div class="featured-desc">Full-featured e-commerce platform with Laravel, Vue.js &amp; Stripe. Handles
                10k+ daily transactions with 99.9% uptime.</div>
            </div>
          </div>
          <div class="featured-card">
            <div class="featured-image" style="background:linear-gradient(135deg,#f093fb,#f5576c);">
              <i class="bi bi-robot"></i>
            </div>
            <div class="featured-content">
              <div class="featured-title">AI-Powered Analytics Dashboard</div>
              <div class="featured-desc">Real-time analytics dashboard using ML for predictive insights. Featured on
                Product Hunt with 800+ upvotes.</div>
            </div>
          </div>
        </div>
      </div>

      <!-- ── EXPERIENCE ── -->
      <div class="section-card">
        <div class="section-header">
          <h2 class="section-title">Experience</h2>
          <div class="d-flex gap-1">
            <button class="section-btn" data-bs-toggle="modal" data-bs-target="#addExperienceModal"
              title="Add experience">
              <i class="bi bi-plus-lg"></i>
            </button>
            <button class="section-btn" title="Edit all"><i class="bi bi-pencil-square"></i></button>
          </div>
        </div>
        @php
        $experiences = [
        ['logo'=>'TC','color'=>'#0a66c2','title'=>'Senior Software
        Engineer','company'=>'TechCorp','type'=>'Full-time','start'=>'Jan 2022','end'=>'Present','duration'=>'3 yrs 5
        mos','location'=>'Lahore, Pakistan · Hybrid','desc'=>'Leading development of the core platform API using Laravel
        and Vue.js. Improved system performance by 40% through query optimisation and Redis caching strategies.
        Mentoring junior developers.','skills'=>['Laravel','PHP','Vue.js','Redis','MySQL']],
        ['logo'=>'SX','color'=>'#e16745','title'=>'Software
        Engineer','company'=>'StartupXYZ','type'=>'Full-time','start'=>'Jun 2020','end'=>'Dec 2021','duration'=>'1 yr 7
        mos','location'=>'Dubai, UAE · Remote','desc'=>'Built RESTful APIs and microservices for an e-commerce platform
        serving 200k+ users daily. Implemented CI/CD pipelines on AWS.','skills'=>['Node.js','MongoDB','AWS','Docker']],
        ['logo'=>'WA','color'=>'#057642','title'=>'Junior PHP Developer','company'=>'WebAgency
        PK','type'=>'Full-time','start'=>'Feb 2019','end'=>'May 2020','duration'=>'1 yr 4 mos','location'=>'Lahore,
        Pakistan · On-site','desc'=>'Developed custom WordPress plugins and Laravel web applications for local
        businesses. Gained foundational experience in full-stack web
        development.','skills'=>['PHP','WordPress','MySQL','jQuery']],
        ];
        @endphp
        @foreach($experiences as $exp)
        <div class="experience-item">
          <div class="company-logo" style="background:{{ $exp['color'] }}1a;color:{{ $exp['color'] }};">{{ $exp['logo']
            }}</div>
          <div class="flex-grow-1 pe-5">
            <div class="fw-bold" style="font-size:16px;">{{ $exp['title'] }}</div>
            <div class="fw-semibold text-dark" style="font-size:14px;">{{ $exp['company'] }} &nbsp;·&nbsp; {{
              $exp['type'] }}</div>
            <div class="text-li-muted fs-13">{{ $exp['start'] }} – {{ $exp['end'] }} &nbsp;·&nbsp; {{ $exp['duration']
              }}</div>
            <div class="text-li-muted fs-13 mb-2">{{ $exp['location'] }}</div>
            <p class="mb-2" style="font-size:14px;color:#333;line-height:1.65;">{{ $exp['desc'] }}</p>
            <div>
              @foreach($exp['skills'] as $sk)
              <span class="badge rounded-pill me-1 mb-1"
                style="background:#eef3f8;color:#0a66c2;font-size:12px;padding:5px 11px;font-weight:500;">{{ $sk
                }}</span>
              @endforeach
            </div>
          </div>
          <button class="item-edit-btn" data-bs-toggle="modal" data-bs-target="#addExperienceModal" title="Edit">
            <i class="bi bi-pencil-square"></i>
          </button>
        </div>
        @endforeach
      </div>

      <!-- ── EDUCATION ── -->
      <div class="section-card">
        <div class="section-header">
          <h2 class="section-title">Education</h2>
          <div class="d-flex gap-1">
            <button class="section-btn" data-bs-toggle="modal" data-bs-target="#addEducationModal"
              title="Add education">
              <i class="bi bi-plus-lg"></i>
            </button>
            <button class="section-btn" title="Edit"><i class="bi bi-pencil-square"></i></button>
          </div>
        </div>
        @php
        $education = [
        ['logo'=>'UE','school'=>'University of Engineering & Technology','degree'=>'Bachelor of Science — Computer
        Science','years'=>'2015 – 2019','grade'=>'CGPA: 3.7 / 4.0','activities'=>'Programming Club President · Google
        DSC Lead · ACM ICPC Participant'],
        ['logo'=>'PC','school'=>'Punjab College Lahore','degree'=>'FSc Pre-Engineering','years'=>'2013 –
        2015','grade'=>'Grade: A+','activities'=>''],
        ];
        @endphp
        @foreach($education as $edu)
        <div class="experience-item">
          <div class="company-logo" style="background:#eef3f8;color:#0a66c2;">{{ $edu['logo'] }}</div>
          <div class="flex-grow-1 pe-5">
            <div class="fw-bold" style="font-size:16px;">{{ $edu['school'] }}</div>
            <div style="font-size:14px;color:#333;">{{ $edu['degree'] }}</div>
            <div class="text-li-muted fs-13">{{ $edu['years'] }}</div>
            <div class="text-li-muted fs-13">{{ $edu['grade'] }}</div>
            @if($edu['activities'])
            <div style="font-size:13px;color:#444;margin-top:4px;">
              <i class="bi bi-activity me-1 text-li-blue"></i>{{ $edu['activities'] }}
            </div>
            @endif
          </div>
          <button class="item-edit-btn" data-bs-toggle="modal" data-bs-target="#addEducationModal" title="Edit">
            <i class="bi bi-pencil-square"></i>
          </button>
        </div>
        @endforeach
      </div>

      <!-- ── SKILLS ── -->
      <div class="section-card">
        <div class="section-header">
          <h2 class="section-title">Skills</h2>
          <div class="d-flex gap-1">
            <button class="section-btn" data-bs-toggle="modal" data-bs-target="#addSkillModal" title="Add skill">
              <i class="bi bi-plus-lg"></i>
            </button>
            <button class="section-btn" title="Edit"><i class="bi bi-pencil-square"></i></button>
          </div>
        </div>
        <div class="px-4 pb-2 pt-2">
          @php
          $skills = [
          ['name'=>'Laravel','endorsements'=>87,'verified'=>true,'pct'=>87],
          ['name'=>'PHP','endorsements'=>94,'verified'=>true,'pct'=>94],
          ['name'=>'Vue.js','endorsements'=>62,'verified'=>false,'pct'=>62],
          ['name'=>'MySQL','endorsements'=>71,'verified'=>true,'pct'=>71],
          ['name'=>'Docker','endorsements'=>38,'verified'=>false,'pct'=>38],
          ['name'=>'REST APIs','endorsements'=>55,'verified'=>true,'pct'=>55],
          ];
          @endphp
          @foreach($skills as $skill)
          <div class="skill-row">
            <div>
              <div class="fw-semibold" style="font-size:15px;">
                {{ $skill['name'] }}
                @if($skill['verified'])
                <i class="bi bi-patch-check-fill text-li-blue ms-1" style="font-size:14px;" title="Verified"></i>
                @endif
              </div>
              <div class="text-li-muted fs-12">{{ $skill['endorsements'] }} endorsements</div>
              <div class="endorsement-bar mt-1">
                <div class="endorsement-bar-fill" style="width:{{ $skill['pct'] }}%;"></div>
              </div>
            </div>
            <button class="btn-endorse"
              onclick="this.innerHTML='<i class=\'bi bi-check2\'></i> Endorsed';this.disabled=true;this.style.background='#eef3f8';">
              <i class="bi bi-plus-lg"></i> Endorse
            </button>
          </div>
          @endforeach
          <div class="pt-2 pb-1">
            <a href="#" class="text-li-blue fw-semibold text-decoration-none fs-13">
              Show all 18 skills <i class="bi bi-chevron-down"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- ── RECOMMENDATIONS ── -->
      <div class="section-card">
        <div class="section-header">
          <h2 class="section-title">Recommendations</h2>
          <button class="section-btn" title="Add recommendation"><i class="bi bi-plus-lg"></i></button>
        </div>
        <div class="px-0 pt-2">
          <div class="recommendation-item">
            <div class="d-flex gap-3 align-items-center">
              <img src="https://ui-avatars.com/api/?name=Sarah+Johnson&background=8b5cf6&color=fff&size=48"
                class="rounded-circle" style="width:48px;height:48px;" alt="">
              <div>
                <div class="fw-bold" style="font-size:15px;">Sarah Johnson</div>
                <div class="text-li-muted fs-12">Product Manager at Google &nbsp;·&nbsp; March 2024</div>
              </div>
            </div>
            <div class="recommendation-text">
              John is one of the most skilled and dedicated engineers I've worked with. His deep expertise in Laravel
              and ability to architect scalable systems made our product launch a huge success. A true team player
              who always goes above and beyond.
            </div>
          </div>
          <div class="recommendation-item">
            <div class="d-flex gap-3 align-items-center">
              <img src="https://ui-avatars.com/api/?name=Omar+Siddiqui&background=057642&color=fff&size=48"
                class="rounded-circle" style="width:48px;height:48px;" alt="">
              <div>
                <div class="fw-bold" style="font-size:15px;">Omar Siddiqui</div>
                <div class="text-li-muted fs-12">DevOps Engineer at Amazon &nbsp;·&nbsp; November 2023</div>
              </div>
            </div>
            <div class="recommendation-text">
              Working alongside John at StartupXYZ was a fantastic experience. He has an exceptional eye for
              clean code and performance optimisation. His microservices implementation reduced our API response
              times by 60%. Highly recommended!
            </div>
          </div>
        </div>
      </div>

    </div><!-- /col-lg-8 -->

    <!-- ══════════════════════════════
     RIGHT SIDEBAR (col-lg-3)
══════════════════════════════ -->
    <div class="col-12 col-lg-3">

      <!-- People also viewed -->
      <div class="sidebar-card">
        <div class="px-4 pt-3 pb-1">
          <h6 class="fw-bold mb-0" style="font-size:15px;">People also viewed</h6>
        </div>
        @php
        $people = [
        ['name'=>'Ali Hassan','title'=>'Full Stack Dev · Amazon','init'=>'AH','bg'=>'007bff'],
        ['name'=>'Fatima Khan','title'=>'Data Scientist · LUMS','init'=>'FK','bg'=>'e16745'],
        ['name'=>'Omar Siddiqui','title'=>'DevOps Eng · Google','init'=>'OS','bg'=>'057642'],
        ['name'=>'Raza Ahmed','title'=>'ML Engineer · Meta','init'=>'RA','bg'=>'8b5cf6'],
        ];
        @endphp
        @foreach($people as $p)
        <div class="people-item">
          <img
            src="https://ui-avatars.com/api/?name={{ urlencode($p['init']) }}&background={{ $p['bg'] }}&color=fff&size=40"
            class="rounded-circle flex-shrink-0" style="width:40px;height:40px;" alt="">
          <div class="flex-grow-1 min-width-0">
            <a href="#" class="text-decoration-none fw-semibold text-dark d-block"
              style="font-size:13px;line-height:1.3;">{{ $p['name'] }}</a>
            <div class="text-li-muted" style="font-size:12px;line-height:1.3;">{{ $p['title'] }}</div>
            <button class="btn-connect btn mt-1" style="font-size:12px;padding:3px 12px;"
              onclick="this.innerHTML='<i class=\'bi bi-check2\'></i> Pending';this.disabled=true;">
              <i class="bi bi-plus-lg"></i> Connect
            </button>
          </div>
        </div>
        @endforeach
        <div class="px-4 py-2">
          <a href="{{ url('/network') }}" class="text-li-muted fw-semibold fs-12 text-decoration-none">
            View all <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>

      <!-- Profile language -->
      <div class="sidebar-card p-3">
        <div class="fw-bold mb-2" style="font-size:14px;">Profile language</div>
        <div class="text-li-muted fs-13"><i class="bi bi-translate me-2 text-li-blue"></i>English</div>
      </div>

      <!-- Public profile & URL -->
      <div class="sidebar-card p-3">
        <div class="fw-bold mb-1" style="font-size:14px;">Public profile &amp; URL</div>
        <a href="#" class="text-li-blue text-decoration-none fs-13">linkedin.com/in/johndoe</a>
        <div class="mt-2">
          <button class="btn-profile-secondary" style="font-size:13px;padding:5px 14px;">
            <i class="bi bi-pencil"></i> Edit URL
          </button>
        </div>
      </div>

      <!-- Footer -->
      <div class="px-1" style="font-size:11px;color:#888;line-height:2.2;">
        <div class="d-flex flex-wrap gap-1">
          @foreach(['About','Accessibility','Help','Privacy','Terms','Advertising','Business'] as $fl)
          <a href="#" class="text-decoration-none" style="color:#888;">{{ $fl }}</a>
          @endforeach
        </div>
        <div class="mt-1">
          <i class="bi bi-linkedin text-li-blue" style="font-size:12px;"></i>
          LinkedIn Clone &copy; {{ date('Y') }}
        </div>
      </div>

    </div><!-- /col-lg-3 -->
  </div><!-- /row -->
</div><!-- /container -->

<!-- ════════════════════════════════════════════════
     TOAST NOTIFICATION
════════════════════════════════════════════════ -->
<div id="liToast" class="li-toast"><i class="bi bi-check-circle-fill me-2" style="color:#5cb85c;"></i><span
    id="liToastMsg"></span></div>

<!-- ════════════════════════════════════════
  MODAL 1 — Edit Profile / Intro
════════════════════════════════════════ -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <form action="{{route('profile.store')}}" method="post">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="editProfileModalLabel">Edit intro</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body px-4 py-3">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="epFirstName" name="name" placeholder=" "
                  value="{{ $profile?->user->name }}">
                <label class="li-input-label" for="epFirstName">First name *</label>
              </div>
            </div>

            <div class="col-12">
              <div class="li-input-wrap">
                <textarea class="li-input" id="epHeadline" rows="3" placeholder=" "
                  name="headline">{{ old('headline', $profile?->headline) }}</textarea>
                <label class="li-input-label" for="epHeadline">Headline</label>
                @error('headline')
                <div class="alert alert-danger">{{$message}}</div>
                @enderror
              </div>
              <div class="text-end text-li-muted fs-12 mt-1"><span id="epHeadlineCount">0</span>/220</div>
            </div>
            <div class="col-md-6">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="epLocation" placeholder=" "
                  value="{{ old('city', $profile?->city) }}" name="city">
                <label class="li-input-label" for="epLocation">City</label>
                @error('city')
                <div class="alert alert-danger">{{$message}}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="epLocation" placeholder=" "
                  value="{{ old('country', $profile?->country) }}" name="country">
                <label class="li-input-label" for="epLocation">Country</label>
                @error('country')
                <div class="alert alert-danger">{{$message}}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="li-input-wrap">
                <input type="url" class="li-input" id="epWebsite" placeholder=" "
                  value="{{ old('website', $profile?->website) }}" name="website">
                <label class="li-input-label" for="epWebsite">Website</label>
                @error('website')
                <div class="alert alert-danger">{{$message}}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="li-input-wrap">
                <input type="date" class="li-input" id="epWebsite" placeholder=" "
                  value="{{ old('date_of_birth', $profile?->date_of_birth) }}" name="date_of_birth">
                <label class="li-input-label" for="epWebsite">Date of Birth</label>
                @error('date_of_birth')
                <div class="alert alert-danger">{{$message}}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="li-input-wrap">
                <input type="number" class="li-input" id="epWebsite" placeholder=" "
                  value="{{ old('phone', $profile?->phone) }}" name="phone">
                <label class="li-input-label" for="epWebsite">Phone Number</label>
                @error('phone')
                <div class="alert alert-danger">{{$message}}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="li-input-wrap">

                <select name="gender" class="li-input">

                  <option value="">Select Gender</option>

                  <option value="male" {{ old('gender', $profile?->gender) == 'male' ? 'selected' : '' }}>
                    Male
                  </option>

                  <option value="female" {{ old('gender', $profile?->gender) == 'female' ? 'selected' : '' }}>
                    Female
                  </option>

                </select>

                @error('gender')
                <div class="alert alert-danger">
                  {{ $message }}
                </div>
                @enderror

              </div>
            </div>
          </div><!-- /row -->
        </div><!-- /modal-body -->
        <div class="modal-footer">
          <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn-save" onclick="showToast('Profile updated successfully');">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

  <!-- ════════════════════════════════════════
  MODAL 2 — Cover Photo
════════════════════════════════════════ -->
  <div class="modal fade" id="coverModal" tabindex="-1" aria-labelledby="coverModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form id="coverForm" enctype="multipart/form-data">

          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="coverModalLabel">Background photo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body px-4 py-3">
            <!-- Drop zone -->
            <div class="drop-zone" id="coverDropZone" onclick="document.getElementById('coverFileInput').click()">
              <i class="bi bi-cloud-arrow-up"></i>
              <div class="fw-bold mb-1" style="font-size:15px;">Drag and drop or upload a photo</div>
              <div class="text-li-muted fs-13">Recommended size: 1584 × 396px</div>
              <button type="button" class="btn-profile-secondary mt-3" style="font-size:13px;padding:6px 16px;"
                onclick="event.stopPropagation();document.getElementById('coverFileInput').click()">
                <i class="bi bi-folder2-open"></i> Browse files
              </button>
              <input type="file" id="coverFileInput" name="cover_image" accept="image/*" style="display:none;">
            </div>
            <!-- Preview (hidden initially) -->
            <div id="coverPreview" style="display:none;margin-top:14px;">
              <img id="coverPreviewImg" src="" alt="Cover preview"
                style="width:100%;height:180px;object-fit:cover;border-radius:8px;border:1px solid #e0dfdc;">
              <button type="button" class="btn btn-link text-danger fs-13 mt-1 p-0" onclick="resetCoverPreview()">
                <i class="bi bi-trash3"></i> Remove photo
              </button>
            </div>
            <!-- Remove current option -->
            <div class="mt-3 pt-2" style="border-top:1px solid #e0dfdc;">
              <button type="button" class="btn btn-link text-danger fw-semibold fs-13 p-0"
                onclick="showToast('Cover photo removed');bootstrap.Modal.getInstance(document.getElementById('coverModal')).hide();">
                <i class="bi bi-trash3 me-1"></i> Remove current photo
              </button>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn-save">Save photo</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════
  MODAL 3 — Avatar / Profile Photo
════════════════════════════════════════ -->
  <div class="modal fade" id="avatarModal" tabindex="-1" aria-labelledby="avatarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="profileForm" enctype="multipart/form-data">

          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="avatarModalLabel">Profile photo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body px-4 py-3">
            <!-- Drop zone -->
            <div class="drop-zone" id="avatarDropZone" onclick="document.getElementById('avatarFileInput').click()">
              <i class="bi bi-cloud-arrow-up"></i>
              <div class="fw-bold mb-1" style="font-size:15px;">Upload your photo</div>
              <div class="text-li-muted fs-12">PNG, JPG or GIF · Max 8 MB</div>
              <input type="file" id="avatarFileInput" accept="image/*" name="profile_image" style="display:none;">
            </div>
            <!-- Circle preview -->
            <div class="text-center mt-3">
              <img id="avatarPreviewCircle"
                src="https://ui-avatars.com/api/?name=John+Doe&background=0a66c2&color=fff&size=160"
                style="width:140px;height:140px;border-radius:50%;object-fit:cover;border:4px solid #e0dfdc;transition:border-color .2s;"
                id="avatarCircleImg" alt="Preview">
            </div>
            <!-- Zoom slider -->
            <div class="mt-3 px-2">
              <label class="fw-semibold fs-13 mb-1">Zoom</label>
              <input type="range" class="form-range" id="avatarZoom" min="1" max="3" step="0.05" value="1">
            </div>
            <!-- Frame options -->
            <div class="mt-3">
              <div class="fw-semibold fs-13 mb-2">Add a frame</div>
              <div class="d-flex gap-2 align-items-center">
                <div class="frame-option selected" id="frame-none" style="background:#e0dfdc;"
                  onclick="selectFrame('none','#e0dfdc')" title="None">
                  <span style="font-size:10px;color:#666;">None</span>
                </div>
                <div class="frame-option" id="frame-opentowork" style="background:#057642;"
                  onclick="selectFrame('opentowork','#057642')" title="#OpenToWork">
                  <span style="font-size:8px;color:#fff;text-align:center;line-height:1.2;">#Open<br>Work</span>
                </div>
                <div class="frame-option" id="frame-blue" style="background:#0a66c2;"
                  onclick="selectFrame('blue','#0a66c2')" title="Blue">
                  <span style="font-size:10px;color:#fff;">Li</span>
                </div>
                <div class="frame-option" id="frame-gold" style="background:linear-gradient(135deg,#d4aa2e,#f0c93a);"
                  onclick="selectFrame('gold','#d4a82e')" title="#Hiring">
                  <span style="font-size:8px;color:#3d2e00;text-align:center;line-height:1.2;">#Hiring</span>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn-save">Apply</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════
  MODAL 4 — Edit About
════════════════════════════════════════ -->
  <div class="modal fade" id="aboutModal" tabindex="-1" aria-labelledby="aboutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form id="aboutForm">

          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="aboutModalLabel">Edit about</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body px-4 py-3">
            <div class="li-input-wrap">
              <textarea class="li-input" id="aboutTextarea" rows="8" maxlength="2600" placeholder=" "
                name="about">{{$profile?->about}}</textarea>
              <label class="li-input-label" for="aboutTextarea">Summary</label>
            </div>
            <div class="d-flex justify-content-end text-li-muted fs-12 mt-1">
              <span id="aboutCharCount">0</span>/2600
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn-save">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════
  MODAL 5 — Add Experience
════════════════════════════════════════ -->
  <div class="modal fade" id="addExperienceModal" tabindex="-1" aria-labelledby="addExpLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addExpLabel">Add experience</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body px-4 py-3">
          <div class="row g-2">
            <div class="col-12">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="expTitle" placeholder=" ">
                <label class="li-input-label" for="expTitle">Title *</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <select class="li-input" id="expType" style="padding-top:20px;padding-bottom:8px;">
                  <option value="" disabled selected></option>
                  <option>Full-time</option>
                  <option>Part-time</option>
                  <option>Self-employed</option>
                  <option>Freelance</option>
                  <option>Contract</option>
                  <option>Internship</option>
                  <option>Apprenticeship</option>
                </select>
                <label class="li-input-label" for="expType" style="top:7px;font-size:11px;color:#0a66c2;">Employment
                  type</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="expCompany" placeholder=" ">
                <label class="li-input-label" for="expCompany">Company name *</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="expLocation" placeholder=" ">
                <label class="li-input-label" for="expLocation">Location</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <select class="li-input" id="expLocationType" style="padding-top:20px;padding-bottom:8px;">
                  <option value="" disabled selected></option>
                  <option>On-site</option>
                  <option>Hybrid</option>
                  <option>Remote</option>
                </select>
                <label class="li-input-label" for="expLocationType"
                  style="top:7px;font-size:11px;color:#0a66c2;">Location
                  type</label>
              </div>
            </div>
            <!-- Start date -->
            <div class="col-6">
              <div class="li-input-wrap">
                <select class="li-input" id="expStartMonth" style="padding-top:20px;padding-bottom:8px;">
                  <option value="" disabled selected></option>
                  @foreach(['January','February','March','April','May','June','July','August','September','October','November','December']
                  as $m)
                  <option>{{ $m }}</option>
                  @endforeach
                </select>
                <label class="li-input-label" for="expStartMonth" style="top:7px;font-size:11px;color:#0a66c2;">Start
                  month</label>
              </div>
            </div>
            <div class="col-6">
              <div class="li-input-wrap">
                <select class="li-input" id="expStartYear" style="padding-top:20px;padding-bottom:8px;">
                  <option value="" disabled selected></option>
                  @for($y=date('Y');$y>=1970;$y--)
                  <option>{{ $y }}</option>
                  @endfor
                </select>
                <label class="li-input-label" for="expStartYear" style="top:7px;font-size:11px;color:#0a66c2;">Start
                  year</label>
              </div>
            </div>
            <!-- Current job checkbox -->
            <div class="col-12 mb-1">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="expCurrentJob" onchange="toggleEndDate(this)">
                <label class="form-check-label fw-semibold fs-13" for="expCurrentJob">I currently work here</label>
              </div>
            </div>
            <!-- End date -->
            <div id="expEndDateWrap" class="col-12">
              <div class="row g-2">
                <div class="col-6">
                  <div class="li-input-wrap">
                    <select class="li-input" id="expEndMonth" style="padding-top:20px;padding-bottom:8px;">
                      <option value="" disabled selected></option>
                      @foreach(['January','February','March','April','May','June','July','August','September','October','November','December']
                      as $m)
                      <option>{{ $m }}</option>
                      @endforeach
                    </select>
                    <label class="li-input-label" for="expEndMonth" style="top:7px;font-size:11px;color:#0a66c2;">End
                      month</label>
                  </div>
                </div>
                <div class="col-6">
                  <div class="li-input-wrap">
                    <select class="li-input" id="expEndYear" style="padding-top:20px;padding-bottom:8px;">
                      <option value="" disabled selected></option>
                      @for($y=date('Y');$y>=1970;$y--)
                      <option>{{ $y }}</option>
                      @endfor
                    </select>
                    <label class="li-input-label" for="expEndYear" style="top:7px;font-size:11px;color:#0a66c2;">End
                      year</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <textarea class="li-input" id="expDesc" rows="4" placeholder=" "></textarea>
                <label class="li-input-label" for="expDesc">Description</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="expSkills" placeholder=" ">
                <label class="li-input-label" for="expSkills">Skills (comma separated)</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn-save"
            onclick="showToast('Experience saved');bootstrap.Modal.getInstance(document.getElementById('addExperienceModal')).hide();">Save</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════
  MODAL 6 — Add Education
════════════════════════════════════════ -->
  <div class="modal fade" id="addEducationModal" tabindex="-1" aria-labelledby="addEduLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addEduLabel">Add education</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body px-4 py-3">
          <div class="row g-2">
            <div class="col-12">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="eduSchool" placeholder=" ">
                <label class="li-input-label" for="eduSchool">School *</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="eduDegree" placeholder=" ">
                <label class="li-input-label" for="eduDegree">Degree</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="eduField" placeholder=" ">
                <label class="li-input-label" for="eduField">Field of study</label>
              </div>
            </div>
            <div class="col-6">
              <div class="li-input-wrap">
                <select class="li-input" id="eduStartYear" style="padding-top:20px;padding-bottom:8px;">
                  <option value="" disabled selected></option>
                  @for($y=date('Y');$y>=1960;$y--)
                  <option>{{ $y }}</option>
                  @endfor
                </select>
                <label class="li-input-label" for="eduStartYear" style="top:7px;font-size:11px;color:#0a66c2;">Start
                  year</label>
              </div>
            </div>
            <div class="col-6">
              <div class="li-input-wrap">
                <select class="li-input" id="eduEndYear" style="padding-top:20px;padding-bottom:8px;">
                  <option value="" disabled selected></option>
                  @for($y=date('Y')+6;$y>=1960;$y--)
                  <option>{{ $y }}</option>
                  @endfor
                </select>
                <label class="li-input-label" for="eduEndYear" style="top:7px;font-size:11px;color:#0a66c2;">End year
                  (or
                  expected)</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <input type="text" class="li-input" id="eduGrade" placeholder=" ">
                <label class="li-input-label" for="eduGrade">Grade</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <textarea class="li-input" id="eduActivities" rows="3" placeholder=" "></textarea>
                <label class="li-input-label" for="eduActivities">Activities and societies</label>
              </div>
            </div>
            <div class="col-12">
              <div class="li-input-wrap">
                <textarea class="li-input" id="eduDesc" rows="3" placeholder=" "></textarea>
                <label class="li-input-label" for="eduDesc">Description</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn-save"
            onclick="showToast('Education saved');bootstrap.Modal.getInstance(document.getElementById('addEducationModal')).hide();">Save</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════
  MODAL 7 — Add Skill
════════════════════════════════════════ -->
  <div class="modal fade" id="addSkillModal" tabindex="-1" aria-labelledby="addSkillLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addSkillLabel">Add skill</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body px-4 py-3">
          <div class="li-input-wrap mb-2">
            <input type="text" class="li-input" id="skillInput" placeholder=" " autocomplete="off"
              oninput="filterSkillSuggestions(this.value)">
            <label class="li-input-label" for="skillInput">Skill *</label>
          </div>
          <div class="text-li-muted fs-12 mb-3">Select from suggestions or type a new skill</div>
          <div id="skillSuggestionsWrap">
            <div class="fw-semibold fs-13 mb-2">Suggested skills</div>
            <div id="skillSuggestions">
              @foreach(['Laravel','PHP','Vue.js','React','MySQL','Docker','AWS','Git','Redis','TypeScript','Python','Node.js']
              as $s)
              <span class="skill-suggestion" onclick="addSkillTag('{{ $s }}')">{{ $s }}</span>
              @endforeach
            </div>
          </div>
          <div id="addedSkillsWrap" class="mt-3" style="display:none;">
            <div class="fw-semibold fs-13 mb-2">Added</div>
            <div id="addedSkillsList"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn-save"
            onclick="showToast('Skills saved');bootstrap.Modal.getInstance(document.getElementById('addSkillModal')).hide();">Save</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════
  MODAL 8 — Open to Work
════════════════════════════════════════ -->
  <div class="modal fade" id="openToWorkModal" tabindex="-1" aria-labelledby="openToWorkLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="openToWorkLabel">Open to work</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body px-4 py-3">

          <!-- Job titles tags input -->
          <div class="mb-3">
            <label class="fw-semibold fs-13 mb-2 d-block">Job titles *</label>
            <div id="jobTitlesWrap" class="d-flex flex-wrap gap-2 mb-2 p-2 rounded"
              style="border:1.5px solid #c0bfbd;min-height:44px;cursor:text;"
              onclick="document.getElementById('jobTitleInput').focus()">
              <span class="skill-suggestion" style="background:#eef3f8;color:#0a66c2;border-color:#c5d8f0;">
                Full Stack Developer <span onclick="this.parentElement.remove()"
                  style="cursor:pointer;margin-left:4px;font-weight:700;">×</span>
              </span>
              <input type="text" id="jobTitleInput" placeholder="Add a job title"
                style="border:none;outline:none;font-size:13px;min-width:120px;flex:1;"
                onkeydown="if(event.key==='Enter'||event.key===','){event.preventDefault();addJobTitle(this.value);this.value='';}">
            </div>
            <div class="text-li-muted fs-12">Press Enter or comma to add · Max 5 titles</div>
          </div>

          <!-- Job type checkboxes -->
          <div class="mb-3">
            <label class="fw-semibold fs-13 mb-2 d-block">Job type</label>
            <div class="d-flex flex-wrap gap-2">
              @foreach(['Full-time','Part-time','Contract','Internship','Temporary','Volunteer'] as $jt)
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="jt{{ $loop->index }}" value="{{ $jt }}" {{
                  in_array($jt,['Full-time','Contract']) ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="jt{{ $loop->index }}">{{ $jt }}</label>
              </div>
              @endforeach
            </div>
          </div>

          <!-- Location preferences -->
          <div class="mb-3">
            <label class="fw-semibold fs-13 mb-2 d-block">Location preferences</label>
            <div class="d-flex gap-3">
              @foreach(['On-site','Remote','Hybrid'] as $lt)
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="lt{{ $loop->index }}" value="{{ $lt }}" {{
                  in_array($lt,['Remote','Hybrid']) ? 'checked' : '' }}>
                <label class="form-check-label fs-13" for="lt{{ $loop->index }}">{{ $lt }}</label>
              </div>
              @endforeach
            </div>
          </div>

          <!-- Start date -->
          <div class="mb-3">
            <label class="fw-semibold fs-13 mb-2 d-block">Start date</label>
            <div class="d-flex flex-column gap-2">
              @foreach(['Immediately','Within a month','I\'m actively applying'] as $sd)
              <div class="form-check">
                <input class="form-check-input" type="radio" name="startDate" id="sd{{ $loop->index }}" {{ $loop->first
                ?
                'checked' : '' }}>
                <label class="form-check-label fs-13" for="sd{{ $loop->index }}">{{ $sd }}</label>
              </div>
              @endforeach
            </div>
          </div>

          <!-- Visibility -->
          <div class="mb-2">
            <label class="fw-semibold fs-13 mb-2 d-block">Who can see you're open?</label>
            <div class="d-flex flex-column gap-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="otwVisibility" id="otwAll" checked>
                <label class="form-check-label fs-13" for="otwAll">
                  <strong>All LinkedIn members</strong><br>
                  <span class="text-li-muted fs-12">Includes recruiters at your current employer</span>
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="otwVisibility" id="otwRecruiters">
                <label class="form-check-label fs-13" for="otwRecruiters">
                  <strong>Recruiters only</strong><br>
                  <span class="text-li-muted fs-12">LinkedIn will not show this to recruiters at your current
                    employer</span>
                </label>
              </div>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn-save"
            onclick="showToast('Open to Work settings saved');bootstrap.Modal.getInstance(document.getElementById('openToWorkModal')).hide();">Save</button>
        </div>
      </div>
    </div>
  </div>

  @endsection

  @section('scripts')
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <script>


    //about

    document.addEventListener("DOMContentLoaded", function () {

      document.getElementById('aboutForm').addEventListener('submit', function (e) {

        e.preventDefault();

        const formData = new FormData(this);

        fetch("{{ route('profile.about') }}", {

          method: "POST",

          headers: {
            "X-CSRF-TOKEN": document.querySelector(
              'meta[name="csrf-token"]'
            ).content,

            "Accept": "application/json"
          },

          body: formData

        })
          .then(response => response.json())
          .then(data => {

            if (data.success) {
              // bootstrap.Modal.getInstance(document.getElementById('coverModal')).hide();
              window.location.reload();
            } else {
              showToast(data.message ?? 'Something went wrong.');
            }

          })
          .catch(error => {

            console.log(error);

          });

      });

    });
    // cover Image
    document.addEventListener("DOMContentLoaded", function () {

      document.getElementById('coverForm').addEventListener('submit', function (e) {

        e.preventDefault();

        const formData = new FormData(this);

        fetch("{{ route('profile.CoverImage') }}", {

          method: "POST",

          headers: {
            "X-CSRF-TOKEN": document.querySelector(
              'meta[name="csrf-token"]'
            ).content,

            "Accept": "application/json"
          },

          body: formData

        })
          .then(response => response.json())
          .then(data => {

            if (data.success) {
              bootstrap.Modal.getInstance(document.getElementById('coverModal')).hide();
              window.location.reload();
            } else {
              showToast(data.message ?? 'Something went wrong.');
            }

          })
          .catch(error => {

            console.log(error);

          });

      });

    });
    document.addEventListener("DOMContentLoaded", function () {

      document.getElementById('profileForm').addEventListener('submit', function (e) {

        e.preventDefault();

        const formData = new FormData(this);

        fetch("{{ route('profile.ProfileImage') }}", {

          method: "POST",

          headers: {
            "X-CSRF-TOKEN": document.querySelector(
              'meta[name="csrf-token"]'
            ).content,

            "Accept": "application/json"
          },

          body: formData

        })
          .then(response => response.json())
          .then(data => {

            console.log(data);


          })
          .catch(error => {

            console.log(error);

          });

      });

    });
    /* ══════════════════════════════════════
       TOAST NOTIFICATION
    ══════════════════════════════════════ */
    function showToast(message) {
      const toast = document.getElementById('liToast');
      document.getElementById('liToastMsg').textContent = message;
      toast.classList.add('show');
      setTimeout(() => toast.classList.remove('show'), 3000);
    }

    /* ══════════════════════════════════════
       COVER PHOTO — drag & drop + preview
    ══════════════════════════════════════ */
    (function () {
      const zone = document.getElementById('coverDropZone');
      const fileInput = document.getElementById('coverFileInput');
      const preview = document.getElementById('coverPreview');
      const previewImg = document.getElementById('coverPreviewImg');

      if (!zone) return;

      zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
      zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
      zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) readCoverFile(file);
      });

      fileInput.addEventListener('change', () => {
        if (fileInput.files[0]) readCoverFile(fileInput.files[0]);
      });

      function readCoverFile(file) {
        const reader = new FileReader();
        reader.onload = ev => {
          previewImg.src = ev.target.result;
          preview.style.display = 'block';
          zone.style.display = 'none';
        };
        reader.readAsDataURL(file);
      }
    })();

    function resetCoverPreview() {
      document.getElementById('coverPreview').style.display = 'none';
      document.getElementById('coverDropZone').style.display = 'block';
      document.getElementById('coverPreviewImg').src = '';
      document.getElementById('coverFileInput').value = '';
    }

    function saveCoverPhoto() {
      const previewImg = document.getElementById('coverPreviewImg');
      if (previewImg.src && previewImg.src !== window.location.href) {
        const coverArea = document.getElementById('coverPreviewArea');
        coverArea.style.backgroundImage = 'url(' + previewImg.src + ')';
        coverArea.style.backgroundSize = 'cover';
        coverArea.style.backgroundPosition = 'center';
      }
      showToast('Cover photo updated');
      bootstrap.Modal.getInstance(document.getElementById('coverModal')).hide();
    }


    (function () {
      const zone = document.getElementById('avatarDropZone');
      const fileInput = document.getElementById('avatarFileInput');
      const circle = document.getElementById('avatarPreviewCircle');

      if (!zone) return;

      zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
      zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
      zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) readAvatarFile(file);
      });

      fileInput.addEventListener('change', () => {
        if (fileInput.files[0]) readAvatarFile(fileInput.files[0]);
      });

      function readAvatarFile(file) {
        const reader = new FileReader();
        reader.onload = ev => {
          circle.src = ev.target.result;
          zone.style.display = 'none';
        };
        reader.readAsDataURL(file);
      }

      // Zoom slider (CSS scale simulation)
      const zoom = document.getElementById('avatarZoom');
      if (zoom) {
        zoom.addEventListener('input', () => {
          circle.style.transform = 'scale(' + zoom.value + ')';
        });
      }
    })();

    function saveAvatarPhoto() {
      const circle = document.getElementById('avatarPreviewCircle');
      const main = document.getElementById('mainAvatarImg');
      if (circle && main && circle.src) {
        main.src = circle.src;
      }
      showToast('Profile photo updated');
      bootstrap.Modal.getInstance(document.getElementById('avatarModal')).hide();
    }

    let currentFrame = 'none';
    function selectFrame(frameId, color) {
      document.querySelectorAll('.frame-option').forEach(el => el.classList.remove('selected'));
      document.getElementById('frame-' + frameId).classList.add('selected');
      const circle = document.getElementById('avatarPreviewCircle');
      if (circle) circle.style.borderColor = color;
      currentFrame = frameId;
    }


    (function () {
      const ta = document.getElementById('aboutTextarea');
      const count = document.getElementById('aboutCharCount');
      if (!ta || !count) return;

      function updateCount() { count.textContent = ta.value.length; }
      ta.addEventListener('input', updateCount);
      updateCount();
    })();

    /* Edit profile headline counter */
    (function () {
      const hl = document.getElementById('epHeadline');
      const count = document.getElementById('epHeadlineCount');
      if (!hl || !count) return;
      function update() { count.textContent = hl.value.length; }
      hl.addEventListener('input', update);
      update();
    })();

    /* ══════════════════════════════════════
       EXPERIENCE — current job toggle
    ══════════════════════════════════════ */
    function toggleEndDate(checkbox) {
      const wrap = document.getElementById('expEndDateWrap');
      if (wrap) wrap.style.display = checkbox.checked ? 'none' : 'block';
    }

    /* ══════════════════════════════════════
       SKILL SUGGESTIONS — filter as you type
    ══════════════════════════════════════ */
    const allSkillSuggestions = ['Laravel', 'PHP', 'Vue.js', 'React', 'MySQL', 'Docker', 'AWS', 'Git', 'Redis', 'TypeScript', 'Python', 'Node.js', 'GraphQL', 'REST APIs', 'Kubernetes', 'CI/CD', 'PostgreSQL', 'MongoDB'];
    const addedSkills = [];

    function filterSkillSuggestions(query) {
      const container = document.getElementById('skillSuggestions');
      if (!container) return;
      const q = query.trim().toLowerCase();
      const filtered = q ? allSkillSuggestions.filter(s => s.toLowerCase().includes(q)) : allSkillSuggestions;
      container.innerHTML = filtered.map(s =>
        `<span class="skill-suggestion" onclick="addSkillTag('${s}')">${s}</span>`
      ).join('');
    }

    function addSkillTag(name) {
      if (addedSkills.includes(name)) return;
      addedSkills.push(name);
      const input = document.getElementById('skillInput');
      if (input) input.value = '';

      const list = document.getElementById('addedSkillsList');
      const wrap = document.getElementById('addedSkillsWrap');
      if (list && wrap) {
        wrap.style.display = 'block';
        const span = document.createElement('span');
        span.className = 'skill-suggestion';
        span.style.background = '#eef3f8';
        span.style.color = '#0a66c2';
        span.innerHTML = name + ' <span style="cursor:pointer;font-weight:700;" onclick="removeSkillTag(this,\'' + name + '\')">×</span>';
        list.appendChild(span);
      }
    }

    function removeSkillTag(el, name) {
      const idx = addedSkills.indexOf(name);
      if (idx > -1) addedSkills.splice(idx, 1);
      el.parentElement.remove();
      if (addedSkills.length === 0) {
        const wrap = document.getElementById('addedSkillsWrap');
        if (wrap) wrap.style.display = 'none';
      }
    }

    /* ══════════════════════════════════════
       OPEN TO WORK — job title tags
    ══════════════════════════════════════ */
    function addJobTitle(title) {
      title = title.trim();
      if (!title) return;
      const wrap = document.getElementById('jobTitlesWrap');
      const input = document.getElementById('jobTitleInput');
      if (!wrap || !input) return;
      const span = document.createElement('span');
      span.className = 'skill-suggestion';
      span.style.cssText = 'background:#eef3f8;color:#0a66c2;border-color:#c5d8f0;';
      span.innerHTML = title + ' <span onclick="this.parentElement.remove()" style="cursor:pointer;font-weight:700;">×</span>';
      wrap.insertBefore(span, input);
    }

    /* ══════════════════════════════════════
       FLOATING LABELS — init for selects
    ══════════════════════════════════════ */
    document.querySelectorAll('select.li-input').forEach(sel => {
      sel.addEventListener('change', function () {
        const label = this.nextElementSibling;
        if (label && label.classList.contains('li-input-label')) {
          label.style.top = '7px';
          label.style.fontSize = '11px';
          label.style.color = '#0a66c2';
        }
      });
    });
  </script>
  @endsection