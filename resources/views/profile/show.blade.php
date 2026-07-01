@extends('layouts.app')
@section('title', 'Profile - LinkedIn Clone')

@section('styles')
<style>
/* ═══════════════════════════════════════════════════
   PROFILE ENHANCED STYLES
═══════════════════════════════════════════════════ */

/* Cover Photo */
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
        radial-gradient(circle at 20% 30%, rgba(255,255,255,0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(255,255,255,0.1) 0%, transparent 40%);
}

.cover-edit-btn {
    position: absolute;
    top: 16px;
    right: 16px;
    background: rgba(255,255,255,0.9);
    border: none;
    border-radius: 20px;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 600;
    color: #191919;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
    backdrop-filter: blur(8px);
}

.cover-edit-btn:hover {
    background: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Avatar Section */
.profile-avatar-section {
    position: relative;
    margin-top: -60px;
    padding: 0 24px 24px;
}

.avatar-wrapper {
    position: relative;
    display: inline-block;
}

.avatar-main {
    width: 140px;
    height: 140px;
    border: 5px solid #fff;
    border-radius: 50%;
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
    object-fit: cover;
}

.avatar-edit-btn {
    position: absolute;
    bottom: 8px;
    right: 8px;
    width: 36px;
    height: 36px;
    background: #fff;
    border: 2px solid #e0dfdc;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.avatar-edit-btn:hover {
    background: #f3f2ef;
    transform: scale(1.1);
}

/* Stats Row */
.profile-stats-row {
    display: flex;
    gap: 24px;
    margin-top: 12px;
    padding: 16px 0;
    border-bottom: 1px solid #e0dfdc;
}

.stat-item {
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    padding: 8px 16px;
    border-radius: 8px;
}

.stat-item:hover {
    background: #f3f2ef;
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #191919;
    display: block;
}

.stat-label {
    font-size: 13px;
    color: #666;
    margin-top: 4px;
}

/* Profile Header Info */
.profile-header-info {
    padding: 16px 24px;
}

.profile-name {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.profile-headline {
    font-size: 17px;
    color: #191919;
    margin-bottom: 8px;
    font-weight: 500;
}

.profile-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 14px;
    color: #666;
    margin-bottom: 12px;
}

.profile-meta-item {
    display: flex;
    align-items: center;
    gap: 4px;
}

.profile-meta-item i {
    font-size: 16px;
    color: #0a66c2;
}

.profile-connections {
    color: #0a66c2;
    font-weight: 600;
    cursor: pointer;
}

.profile-connections:hover {
    text-decoration: underline;
}

/* Action Buttons */
.profile-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 16px;
}

.btn-profile-primary {
    background: #0a66c2;
    color: #fff;
    border: 2px solid #0a66c2;
    border-radius: 24px;
    padding: 8px 20px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}

.btn-profile-primary:hover {
    background: #004182;
    border-color: #004182;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(10,102,194,0.3);
}

.btn-profile-secondary {
    background: #fff;
    color: #0a66c2;
    border: 2px solid #0a66c2;
    border-radius: 24px;
    padding: 8px 20px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}

.btn-profile-secondary:hover {
    background: #ebf0f8;
    transform: translateY(-1px);
}

.btn-profile-outline {
    background: #fff;
    color: #666;
    border: 2px solid #666;
    border-radius: 24px;
    padding: 8px 20px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}

.btn-profile-outline:hover {
    background: #f3f2ef;
    border-color: #191919;
    color: #191919;
    transform: translateY(-1px);
}

/* Profile Completion */
.profile-completion {
    background: #f3f2ef;
    border-radius: 8px;
    padding: 16px;
    margin-top: 16px;
}

.completion-bar {
    height: 8px;
    background: #e0dfdc;
    border-radius: 4px;
    overflow: hidden;
    margin: 8px 0;
}

.completion-progress {
    height: 100%;
    background: linear-gradient(90deg, #0a66c2, #00a0dc);
    border-radius: 4px;
    transition: width 0.5s ease;
}

/* Section Cards */
.section-card {
    background: #fff;
    border: 1px solid #e0dfdc;
    border-radius: 12px;
    margin-bottom: 16px;
    overflow: hidden;
    transition: box-shadow 0.2s;
}

.section-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

.section-header {
    padding: 20px 24px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-title {
    font-size: 22px;
    font-weight: 700;
}

.section-edit-btn {
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    padding: 8px;
    border-radius: 50%;
    transition: all 0.2s;
}

.section-edit-btn:hover {
    background: #f3f2ef;
    color: #191919;
}

/* Featured Projects */
.featured-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 16px;
    padding: 20px 24px;
}

.featured-card {
    border: 1px solid #e0dfdc;
    border-radius: 10px;
    overflow: hidden;
    transition: all 0.2s;
    cursor: pointer;
}

.featured-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

.featured-image {
    height: 160px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 48px;
}

.featured-content {
    padding: 16px;
}

.featured-title {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 6px;
}

.featured-desc {
    font-size: 13px;
    color: #666;
    line-height: 1.5;
}

/* Experience & Education Items */
.experience-item {
    display: flex;
    gap: 16px;
    padding: 20px 24px;
    border-bottom: 1px solid #f3f2ef;
    transition: background 0.2s;
}

.experience-item:last-child {
    border-bottom: none;
}

.experience-item:hover {
    background: #fafafa;
}

.company-logo {
    width: 52px;
    height: 52px;
    background: #f3f2ef;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-weight: 700;
    color: #0a66c2;
    font-size: 18px;
}

/* Skill Chips */
.skill-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f3f2ef;
    border: 1.5px solid #e0dfdc;
    border-radius: 24px;
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    margin: 4px;
    cursor: pointer;
    transition: all 0.2s;
}

.skill-chip:hover {
    background: #e8f0fb;
    border-color: #0a66c2;
    color: #0a66c2;
    transform: translateY(-2px);
}

.skill-chip i {
    font-size: 16px;
}

/* Recommendations */
.recommendation-item {
    padding: 20px 24px;
    border-bottom: 1px solid #f3f2ef;
}

.recommendation-item:last-child {
    border-bottom: none;
}

.recommendation-header {
    display: flex;
    gap: 12px;
    margin-bottom: 12px;
}

.recommendation-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
}

.recommendation-text {
    font-size: 14px;
    color: #333;
    line-height: 1.6;
    font-style: italic;
}

.recommendation-text::before {
    content: '"';
    font-size: 24px;
    color: #0a66c2;
    font-weight: 700;
}

.recommendation-text::after {
    content: '"';
    font-size: 24px;
    color: #0a66c2;
    font-weight: 700;
}

/* Activity Section */
.activity-chart {
    height: 200px;
    background: #f3f2ef;
    border-radius: 8px;
    display: flex;
    align-items: flex-end;
    justify-content: space-around;
    padding: 20px;
    margin: 16px 0;
}

.activity-bar {
    width: 40px;
    background: linear-gradient(180deg, #0a66c2, #00a0dc);
    border-radius: 8px 8px 0 0;
    transition: all 0.3s;
    cursor: pointer;
}

.activity-bar:hover {
    transform: scaleY(1.05);
    background: linear-gradient(180deg, #004182, #0a66c2);
}

.activity-bar-label {
    font-size: 12px;
    color: #666;
    text-align: center;
    margin-top: 8px;
}

/* Open to Work Badge */
.open-to-work-badge {
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    border: 1px solid #057642;
    border-radius: 8px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 16px;
}

.open-to-work-badge i {
    font-size: 24px;
    color: #057642;
}

.open-to-work-text {
    font-size: 14px;
    color: #057642;
}

.open-to-work-text strong {
    display: block;
    font-size: 15px;
}

/* People Also Viewed */
.people-card {
    border: 1px solid #e0dfdc;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
}

.people-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

.person-item {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 12px 16px;
    border-bottom: 1px solid #f3f2ef;
    transition: background 0.2s;
}

.person-item:last-child {
    border-bottom: none;
}

.person-item:hover {
    background: #fafafa;
}

/* Responsive */
@media (max-width: 768px) {
    .profile-cover {
        height: 160px;
    }

    .avatar-main {
        width: 100px;
        height: 100px;
        border-width: 3px;
    }

    .profile-avatar-section {
        margin-top: -50px;
    }

    .profile-stats-row {
        gap: 12px;
    }

    .stat-item {
        padding: 8px 12px;
    }

    .stat-number {
        font-size: 20px;
    }

    .profile-name {
        font-size: 22px;
    }

    .featured-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection

@section('content')
<div class="container-xl py-3">
    <div class="row g-3 justify-content-center">

        <!-- LEFT: Main Profile Content -->
        <div class="col-12 col-lg-8">

            <!-- ════════ COVER + AVATAR ════════ -->
            <div class="section-card mb-3">
                <!-- Cover Photo -->
                <div class="profile-cover">
                    <button class="cover-edit-btn">
                        <i class="bi bi-camera"></i> Edit Cover
                    </button>
                </div>

                <!-- Avatar Section -->
                <div class="profile-avatar-section">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                        <div class="avatar-wrapper">
                            <img src="https://ui-avatars.com/api/?name=John+Doe&background=0a66c2&color=fff&size=140"
                                 class="avatar-main" alt="Profile">
                            <button class="avatar-edit-btn">
                                <i class="bi bi-camera" style="font-size:16px;color:#666;"></i>
                            </button>
                        </div>

                        <!-- Action Buttons -->
                        <div class="profile-actions">
                            <button class="btn-profile-primary">
                                <i class="bi bi-plus"></i> Open to
                            </button>
                            <button class="btn-profile-secondary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                <i class="bi bi-pencil"></i> Edit Profile
                            </button>
                            <button class="btn-profile-outline">
                                More <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Name & Headline -->
                    <div class="profile-header-info">
                        <div class="profile-name">
                            John Doe
                            <span class="premium-badge">IN</span>
                        </div>
                        <div class="profile-headline">
                            Senior Software Engineer at TechCorp | Laravel · PHP · Vue.js | Building scalable SaaS solutions
                        </div>
                        
                        <div class="profile-meta">
                            <div class="profile-meta-item">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>Lahore, Punjab, Pakistan</span>
                            </div>
                            <span class="profile-connections">
                                <i class="bi bi-people-fill" style="font-size:16px;"></i>
                                500+ connections
                            </span>
                        </div>

                        <!-- Open to Work -->
                        <div class="open-to-work-badge">
                            <i class="bi bi-briefcase-fill"></i>
                            <div class="open-to-work-text">
                                <strong>Open to work</strong>
                                <span>Full Stack Developer · Remote · Worldwide</span>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="profile-stats-row">
                            <div class="stat-item">
                                <span class="stat-number">147</span>
                                <div class="stat-label">Posts</div>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">2.4K</span>
                                <div class="stat-label">Followers</div>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">389</span>
                                <div class="stat-label">Following</div>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number">12</span>
                                <div class="stat-label">Articles</div>
                            </div>
                        </div>

                        <!-- Profile Completion -->
                        <div class="profile-completion">
                            <div style="font-size:14px;font-weight:600;color:#191919;">
                                <i class="bi bi-star-fill" style="color:#e7a933;margin-right:4px;"></i>
                                Profile Strength: <strong style="color:#0a66c2;">85%</strong>
                            </div>
                            <div class="completion-bar">
                                <div class="completion-progress" style="width:85%;"></div>
                            </div>
                            <div style="font-size:12px;color:#666;">
                                Complete your profile to increase visibility
                            </div>
                        </div>

                        <!-- Mutual Connections -->
                        <div class="mt-3 p-3 rounded" style="background:#f3f2ef;font-size:13px;">
                            <div class="d-flex align-items-center gap-2">
                                <div class="d-flex">
                                    @foreach(['AH','FK','RA'] as $m)
                                    <img src="https://ui-avatars.com/api/?name={{ $m }}&background=random&size=24"
                                         class="rounded-circle border border-white" style="width:24px;height:24px;margin-left:-6px;">
                                    @endforeach
                                </div>
                                <span>Ali Hassan, Fatima Khan and 14 other mutual connections</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ════════ ABOUT ════════ -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">About</h2>
                    <button class="section-edit-btn">
                        <i class="bi bi-pencil-square" style="font-size:18px;"></i>
                    </button>
                </div>
                <div class="p-4 pt-3">
                    <p style="font-size:15px;line-height:1.8;color:#333;">
                        Passionate software engineer with 5+ years of experience building scalable web applications.
                        Specializing in Laravel, PHP, Vue.js, and modern DevOps practices. I love solving complex problems
                        and contributing to open-source projects.
                    </p>
                    <p style="font-size:15px;line-height:1.8;color:#333;">
                        Currently at TechCorp, leading a team of 8 engineers building enterprise-grade SaaS solutions.
                        Previously worked at startups in Lahore and Dubai, where I developed expertise in microservices architecture
                        and cloud-native applications.
                    </p>
                    
                    <div class="mt-3">
                        <span class="skill-chip"><i class="bi bi-filetype-php"></i> Laravel</span>
                        <span class="skill-chip"><i class="bi bi-code-slash"></i> PHP</span>
                        <span class="skill-chip"><i class="bi bi-lightning-charge"></i> Vue.js</span>
                        <span class="skill-chip"><i class="bi bi-database"></i> MySQL</span>
                        <span class="skill-chip"><i class="bi bi-box"></i> Docker</span>
                        <span class="skill-chip"><i class="bi bi-cloud"></i> AWS</span>
                    </div>
                </div>
            </div>

            <!-- ════════ FEATURED ════════ -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">Featured</h2>
                    <button class="section-edit-btn">
                        <i class="bi bi-plus-lg" style="font-size:18px;"></i>
                    </button>
                </div>
                
                <div class="featured-grid">
                    <div class="featured-card">
                        <div class="featured-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="bi bi-code-square"></i>
                        </div>
                        <div class="featured-content">
                            <div class="featured-title">Laravel E-commerce Platform</div>
                            <div class="featured-desc">Built a full-featured e-commerce platform with Laravel, Vue.js, and Stripe integration. Handles 10k+ daily transactions.</div>
                        </div>
                    </div>

                    <div class="featured-card">
                        <div class="featured-image" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="bi bi-robot"></i>
                        </div>
                        <div class="featured-content">
                            <div class="featured-title">AI-Powered Analytics Dashboard</div>
                            <div class="featured-desc">Created a real-time analytics dashboard using machine learning for predictive insights. Featured on Product Hunt.</div>
                        </div>
                    </div>

                    <div class="featured-card">
                        <div class="featured-image" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <i class="bi bi-journal-code"></i>
                        </div>
                        <div class="featured-content">
                            <div class="featured-title">Technical Blog: "Scaling Laravel to 1M Users"</div>
                            <div class="featured-desc">A comprehensive guide on horizontal scaling, caching strategies, and database optimization. 50k+ reads.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ════════ EXPERIENCE ════════ -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">Experience</h2>
                    <div class="d-flex gap-2">
                        <button class="section-edit-btn">
                            <i class="bi bi-plus-lg" style="font-size:18px;"></i>
                        </button>
                        <button class="section-edit-btn">
                            <i class="bi bi-pencil-square" style="font-size:18px;"></i>
                        </button>
                    </div>
                </div>

                @php
                $experiences = [
                    [
                        'title' => 'Senior Software Engineer',
                        'company' => 'TechCorp',
                        'type' => 'Full-time',
                        'start' => 'Jan 2022',
                        'end' => 'Present',
                        'duration' => '3 yrs 5 mos',
                        'location' => 'Lahore, Pakistan · Hybrid',
                        'logo' => 'TC',
                        'desc' => 'Leading development of the core platform API using Laravel and Vue.js. Improved system performance by 40% through query optimization and caching strategies.',
                        'skills' => ['Laravel', 'PHP', 'Vue.js', 'Redis'],
                    ],
                    [
                        'title' => 'Software Engineer',
                        'company' => 'StartupXYZ',
                        'type' => 'Full-time',
                        'start' => 'Jun 2020',
                        'end' => 'Dec 2021',
                        'duration' => '1 yr 7 mos',
                        'location' => 'Dubai, UAE · Remote',
                        'logo' => 'SX',
                        'desc' => 'Built RESTful APIs and microservices for an e-commerce platform serving 200k+ users daily.',
                        'skills' => ['Node.js', 'MongoDB', 'AWS'],
                    ],
                    [
                        'title' => 'Junior PHP Developer',
                        'company' => 'WebAgency PK',
                        'type' => 'Full-time',
                        'start' => 'Feb 2019',
                        'end' => 'May 2020',
                        'duration' => '1 yr 4 mos',
                        'location' => 'Lahore, Pakistan · On-site',
                        'logo' => 'WA',
                        'desc' => 'Developed custom WordPress plugins and Laravel applications for local businesses.',
                        'skills' => ['PHP', 'WordPress', 'MySQL'],
                    ],
                ];
                @endphp

                @foreach($experiences as $exp)
                <div class="experience-item">
                    <div class="company-logo">{{ $exp['logo'] }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:16px;">{{ $exp['title'] }}</div>
                        <div class="fw-semibold" style="font-size:14px;">{{ $exp['company'] }} · {{ $exp['type'] }}</div>
                        <div class="text-li-muted" style="font-size:13px;">{{ $exp['start'] }} – {{ $exp['end'] }} · {{ $exp['duration'] }}</div>
                        <div class="text-li-muted" style="font-size:13px;margin-bottom:8px;">{{ $exp['location'] }}</div>
                        <p class="mb-3" style="font-size:14px;color:#333;line-height:1.6;">{{ $exp['desc'] }}</p>
                        <div>
                            @foreach($exp['skills'] as $skill)
                            <span class="badge rounded-pill me-1 mb-1" style="background:#e8f0fb;color:#0a66c2;font-weight:500;font-size:13px;padding:5px 12px;">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- ════════ EDUCATION ════════ -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">Education</h2>
                    <div class="d-flex gap-2">
                        <button class="section-edit-btn">
                            <i class="bi bi-plus-lg" style="font-size:18px;"></i>
                        </button>
                        <button class="section-edit-btn">
                            <i class="bi bi-pencil-square" style="font-size:18px;"></i>
                        </button>
                    </div>
                </div>

                @php
                $education = [
                    [
                        'school' => 'University of Engineering & Technology',
                        'degree' => 'Bachelor of Science, Computer Science',
                        'years' => '2015 – 2019',
                        'grade' => 'CGPA: 3.7/4.0',
                        'logo' => 'UE',
                        'activities' => 'Programming Club President, Google DSC Lead',
                    ],
                    [
                        'school' => 'Punjab College Lahore',
                        'degree' => 'FSc Pre-Engineering',
                        'years' => '2013 – 2015',
                        'grade' => 'Grade: A+',
                        'logo' => 'PC',
                        'activities' => '',
                    ],
                ];
                @endphp

                @foreach($education as $edu)
                <div class="experience-item">
                    <div class="company-logo" style="background:#e8f0fb;">{{ $edu['logo'] }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:16px;">{{ $edu['school'] }}</div>
                        <div style="font-size:14px;">{{ $edu['degree'] }}</div>
                        <div class="text-li-muted" style="font-size:13px;">{{ $edu['years'] }}</div>
                        <div class="text-li-muted" style="font-size:13px;">{{ $edu['grade'] }}</div>
                        @if($edu['activities'])
                        <div style="font-size:13px;margin-top:4px;color:#333;">Activities: {{ $edu['activities'] }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- ════════ SKILLS ════════ -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">Skills</h2>
                    <div class="d-flex gap-2">
                        <button class="section-edit-btn">
                            <i class="bi bi-plus-lg" style="font-size:18px;"></i>
                        </button>
                        <button class="section-edit-btn">
                            <i class="bi bi-pencil-square" style="font-size:18px;"></i>
                        </button>
                    </div>
                </div>
                <div class="p-4 pt-2">
                    @php
                    $skills = [
                        ['name' => 'Laravel', 'endorsements' => 87, 'verified' => true],
                        ['name' => 'PHP', 'endorsements' => 94, 'verified' => true],
                        ['name' => 'Vue.js', 'endorsements' => 62, 'verified' => false],
                        ['name' => 'MySQL', 'endorsements' => 71, 'verified' => true],
                        ['name' => 'Docker', 'endorsements' => 38, 'verified' => false],
                        ['name' => 'REST APIs', 'endorsements' => 55, 'verified' => true],
                        ['name' => 'Git', 'endorsements' => 80, 'verified' => false],
                        ['name' => 'Redis', 'endorsements' => 29, 'verified' => false],
                    ];
                    @endphp
                    @foreach(array_slice($skills, 0, 5) as $skill)
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div>
                            <div class="fw-semibold" style="font-size:15px;">{{ $skill['name'] }}</div>
                            <div class="text-li-muted" style="font-size:13px;">
                                @if($skill['verified'])
                                <i class="bi bi-patch-check-fill text-li-blue me-1"></i>
                                @endif
                                {{ $skill['endorsements'] }} endorsements
                            </div>
                        </div>
                        <button class="btn btn-sm" style="border:1.5px solid #666;border-radius:20px;font-size:13px;color:#666;padding:5px 16px;">
                            Endorse
                        </button>
                    </div>
                    @endforeach
                    <a href="#" class="text-li-blue fw-semibold" style="font-size:14px;text-decoration:none;display:inline-block;margin-top:12px;">
                        Show all {{ count($skills) }} skills <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- ════════ RECOMMENDATIONS ════════ -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">Recommendations</h2>
                    <button class="section-edit-btn">
                        <i class="bi bi-plus-lg" style="font-size:18px;"></i>
                    </button>
                </div>
                
                <div class="recommendation-item">
                    <div class="recommendation-header">
                        <img src="https://ui-avatars.com/api/?name=Sarah+Ahmed&background=0a66c2&color=fff&size=48"
                             class="recommendation-avatar" alt="">
                        <div>
                            <div style="font-size:15px;font-weight:700;">Sarah Ahmed</div>
                            <div style="font-size:13px;color:#666;">Product Manager at TechCorp</div>
                        </div>
                    </div>
                    <div class="recommendation-text">
                        John is an exceptional developer who consistently delivers high-quality work. His deep understanding of Laravel and ability to architect complex systems makes him invaluable to any team. He's also a great mentor and team player.
                    </div>
                </div>

                <div class="recommendation-item">
                    <div class="recommendation-header">
                        <img src="https://ui-avatars.com/api/?name=Ali+Hassan&background=00a0dc&color=fff&size=48"
                             class="recommendation-avatar" alt="">
                        <div>
                            <div style="font-size:15px;font-weight:700;">Ali Hassan</div>
                            <div style="font-size:13px;color:#666;">CTO at StartupXYZ</div>
                        </div>
                    </div>
                    <div class="recommendation-text">
                        Working with John was a pleasure. He's highly skilled, proactive, and always goes the extra mile. His contributions to our platform were instrumental in scaling from 10k to 200k daily active users.
                    </div>
                </div>
            </div>

            <!-- ════════ ACTIVITY ════════ -->
            <div class="section-card">
                <div class="section-header">
                    <h2 class="section-title">Activity</h2>
                    <a href="#" class="text-li-blue fw-semibold" style="font-size:14px;text-decoration:none;">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                
                <!-- Activity Chart -->
                <div class="activity-chart">
                    @php
                    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
                    $values = [40, 65, 45, 80, 55, 90];
                    @endphp
                    @foreach($months as $i => $month)
                    <div style="text-align:center;flex:1;">
                        <div class="activity-bar" style="height:{{ $values[$i] }}%;"></div>
                        <div class="activity-bar-label">{{ $month }}</div>
                    </div>
                    @endforeach
                </div>

                <!-- Recent Posts -->
                <div class="p-4 pt-2">
                    <div class="activity-post" style="padding:16px 0;border-bottom:1px solid #f3f2ef;">
                        <div style="font-size:13px;color:#666;margin-bottom:4px;">John posted this</div>
                        <div style="font-size:15px;font-weight:600;margin-bottom:4px;">
                            🚀 Excited to share that our team just launched a new Laravel package for handling multi-tenant SaaS applications!
                        </div>
                        <div style="font-size:13px;color:#666;">247 reactions · 42 comments</div>
                    </div>

                    <div class="activity-post" style="padding:16px 0;">
                        <div style="font-size:13px;color:#666;margin-bottom:4px;">John commented on this</div>
                        <div style="font-size:15px;font-weight:600;margin-bottom:4px;">
                            Great insights on the future of web development! Micro-frontends are definitely the way forward for large teams.
                        </div>
                        <div style="font-size:13px;color:#666;">89 reactions · 18 comments</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT: Sidebar -->
        <div class="col-lg-3 d-none d-lg-block">
            
            <!-- People Also Viewed -->
            <div class="people-card mb-3">
                <h6 class="fw-bold mb-3 p-3 pb-2" style="border-bottom:1px solid #f3f2ef;">People also viewed</h6>
                @foreach([
                    ['Raza Ahmed','Backend Developer at Google','RA'],
                    ['Bilal Khan','DevOps Engineer at AWS','BK'],
                    ['Sana Mir','UI/UX Designer at Meta','SM'],
                    ['Hassan Ali','Product Manager at Microsoft','HA']
                ] as $p)
                <div class="person-item">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($p[2]) }}&background=random&size=48"
                         class="avatar" style="width:48px;height:48px;" alt="">
                    <div class="flex-grow-1">
                        <a href="#" class="text-decoration-none text-dark fw-semibold" style="font-size:14px;">{{ $p[0] }}</a>
                        <div class="text-li-muted" style="font-size:12px;">{{ $p[1] }}</div>
                        <button class="btn-connect btn btn-sm mt-1" style="font-size:13px;">+ Connect</button>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Profile Language -->
            <div class="people-card">
                <div class="p-3">
                    <h6 class="fw-bold mb-2">Profile language</h6>
                    <p class="text-li-muted mb-0" style="font-size:13px;">English</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
// Profile completion animation
document.addEventListener('DOMContentLoaded', function() {
    const completionBar = document.querySelector('.completion-progress');
    if (completionBar) {
        setTimeout(() => {
            completionBar.style.width = '85%';
        }, 500);
    }
});
</script>

<!-- ═══════════════════════════════════════════════════
     EDIT PROFILE MODAL
═══════════════════════════════════════════════════ -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:12px;overflow:hidden;">
            
            <!-- Modal Header -->
            <div class="modal-header" style="background:#fff;border-bottom:1px solid #e0dfdc;padding:16px 24px;">
                <h5 class="modal-title" id="editProfileModalLabel" style="font-size:20px;font-weight:700;">
                    Edit Intro
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body" style="padding:24px;background:#f3f2ef;">
                <form id="editProfileForm">
                    @csrf
                    
                    <!-- First & Last Name -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" style="font-size:14px;">First Name *</label>
                            <input type="text" class="form-control" id="editFirstName" value="John" required
                                   style="border-radius:8px;padding:10px 14px;border:1.5px solid #e0dfdc;">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" style="font-size:14px;">Last Name *</label>
                            <input type="text" class="form-control" id="editLastName" value="Doe" required
                                   style="border-radius:8px;padding:10px 14px;border:1.5px solid #e0dfdc;">
                        </div>
                    </div>

                    <!-- Headline -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:14px;">Headline</label>
                        <input type="text" class="form-control" id="editHeadline" 
                               value="Senior Software Engineer at TechCorp | Laravel · PHP · Vue.js | Building scalable SaaS solutions"
                               style="border-radius:8px;padding:10px 14px;border:1.5px solid #e0dfdc;">
                        <div class="form-text" style="font-size:12px;">Brief description of your professional role</div>
                    </div>

                    <!-- Location -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:14px;"><i class="bi bi-geo-alt me-1"></i>Location</label>
                        <input type="text" class="form-control" id="editLocation" value="Lahore, Punjab, Pakistan"
                               style="border-radius:8px;padding:10px 14px;border:1.5px solid #e0dfdc;">
                    </div>

                    <!-- Current Position -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:14px;"><i class="bi bi-briefcase me-1"></i>Current Position</label>
                        <input type="text" class="form-control" id="editCurrentPosition" value="Senior Software Engineer at TechCorp"
                               style="border-radius:8px;padding:10px 14px;border:1.5px solid #e0dfdc;">
                    </div>

                    <!-- Industry -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:14px;"><i class="bi bi-building me-1"></i>Industry</label>
                        <select class="form-select" id="editIndustry" style="border-radius:8px;padding:10px 14px;border:1.5px solid #e0dfdc;">
                            <option value="technology" selected>Information Technology & Services</option>
                            <option value="software">Software Development</option>
                            <option value="internet">Internet</option>
                            <option value="consulting">Consulting</option>
                            <option value="finance">Financial Services</option>
                        </select>
                    </div>

                    <!-- About / Summary -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:14px;"><i class="bi bi-person-lines-fill me-1"></i>About</label>
                        <textarea class="form-control" id="editAbout" rows="5"
                                  style="border-radius:8px;padding:10px 14px;border:1.5px solid #e0dfdc;resize:vertical;">Passionate software engineer with 5+ years of experience building scalable web applications. Specializing in Laravel, PHP, Vue.js, and modern DevOps practices. I love solving complex problems and contributing to open-source projects.

Currently at TechCorp, leading a team of 8 engineers building enterprise-grade SaaS solutions. Previously worked at startups in Lahore and Dubai, where I developed expertise in microservices architecture and cloud-native applications.</textarea>
                        <div class="form-text" style="font-size:12px;">0 / 2,600 characters</div>
                    </div>

                    <!-- Website -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:14px;"><i class="bi bi-link-45deg me-1"></i>Website</label>
                        <input type="url" class="form-control" id="editWebsite" placeholder="https://yourwebsite.com"
                               style="border-radius:8px;padding:10px 14px;border:1.5px solid #e0dfdc;">
                    </div>

                    <!-- Open to Work -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="editOpenToWork" checked
                                   style="width:48px;height:24px;cursor:pointer;">
                            <label class="form-check-label fw-semibold" for="editOpenToWork" style="font-size:14px;cursor:pointer;">
                                <i class="bi bi-check-circle me-1" style="color:#057642;"></i>
                                Open to Work
                            </label>
                        </div>
                        <div class="form-text" style="font-size:12px;">Let recruiters know you're open to opportunities</div>
                    </div>

                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer" style="background:#fff;border-top:1px solid #e0dfdc;padding:16px 24px;">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"
                        style="border-radius:24px;padding:8px 24px;font-weight:600;border:1.5px solid #666;">
                    Cancel
                </button>
                <button type="button" class="btn btn-profile-primary" onclick="saveProfile()"
                        style="border-radius:24px;padding:8px 24px;">
                    <i class="bi bi-check-lg me-1"></i> Save Changes
                </button>
            </div>

        </div>
    </div>
</div>

<script>
// Save Profile Function
function saveProfile() {
    const formData = {
        first_name: document.getElementById('editFirstName').value,
        last_name: document.getElementById('editLastName').value,
        headline: document.getElementById('editHeadline').value,
        location: document.getElementById('editLocation').value,
        current_position: document.getElementById('editCurrentPosition').value,
        industry: document.getElementById('editIndustry').value,
        about: document.getElementById('editAbout').value,
        website: document.getElementById('editWebsite').value,
        open_to_work: document.getElementById('editOpenToWork').checked
    };

    console.log('Saving profile:', formData);

    // TODO: Add AJAX call to save profile
    // fetch('/api/profile/update', { method: 'POST', body: JSON.stringify(formData) })

    // Show success message
    const modal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
    modal.hide();

    // Show toast
    const toast = document.createElement('div');
    toast.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#057642;color:#fff;padding:12px 24px;border-radius:8px;font-size:14px;font-weight:600;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.2);';
    toast.innerHTML = '<i class="bi bi-check-circle me-2"></i>Profile updated successfully!';
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Character counter for About field
document.getElementById('editAbout')?.addEventListener('input', function() {
    const count = this.value.length;
    const counter = this.nextElementSibling;
    if (counter) {
        counter.textContent = `${count} / 2,600 characters`;
        counter.style.color = count > 2600 ? '#cc1016' : '#666';
    }
});
</script>
@endsection
