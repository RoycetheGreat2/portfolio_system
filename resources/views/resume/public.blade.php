<!DOCTYPE html>
<html>
<head>
    <title>{{ $user->name }} - Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }

        .nav-bar {
            max-width: 1200px;
            margin: 0 auto 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .nav-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .nav-back:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateX(-5px);
        }

        .nav-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            font-size: 15px;
        }

        .btn-edit {
            background: white;
            color: #667eea;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .profile-header {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            margin-bottom: 30px;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-banner {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 8px solid white;
            position: absolute;
            bottom: -75px;
            left: 50px;
            object-fit: cover;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .profile-content {
            padding: 90px 50px 40px;
        }

        .profile-name {
            font-size: 36px;
            color: #2d3748;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 18px;
            color: #718096;
            margin-bottom: 20px;
        }

        .profile-objective {
            font-size: 16px;
            color: #4a5568;
            line-height: 1.8;
            margin-bottom: 30px;
            max-width: 800px;
        }

        .profile-contact {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            padding: 20px 0;
            border-top: 2px solid #e2e8f0;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #4a5568;
            font-size: 15px;
        }

        .contact-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .section {
            background: white;
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.6s ease-out;
        }

        .section-title {
            font-size: 24px;
            color: #2d3748;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }

        .section-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .skill-item {
            margin-bottom: 20px;
        }

        .skill-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .skill-name {
            font-weight: 600;
            color: #2d3748;
            font-size: 15px;
        }

        .skill-level {
            font-weight: 700;
            color: #667eea;
            font-size: 15px;
        }

        .skill-bar {
            height: 12px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .skill-progress {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            transition: width 1s ease-out;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.4);
        }

        .timeline-item {
            position: relative;
            padding-left: 35px;
            padding-bottom: 30px;
            border-left: 3px solid #e2e8f0;
        }

        .timeline-item:last-child {
            border-left-color: transparent;
            padding-bottom: 0;
        }

        .timeline-dot {
            width: 16px;
            height: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: 3px solid white;
            border-radius: 50%;
            position: absolute;
            left: -10px;
            top: 0;
            box-shadow: 0 0 0 4px #e2e8f0;
        }

        .timeline-content h3 {
            font-size: 18px;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .timeline-content p {
            color: #718096;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .year-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
        }

        .tech-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }

        .tech-tag {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .tech-tag:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #a0aec0;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .profile-content {
                padding: 90px 25px 25px;
            }

            .profile-avatar {
                left: 50%;
                transform: translateX(-50%);
            }

            .section {
                padding: 25px;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }

            .nav-bar {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="nav-bar">
        <a href="{{ route('dashboard') }}" class="nav-back">
            <span>←</span> Back to Gallery
        </a>
        @if($isOwner)
            <div class="nav-actions">
                <a href="{{ route('resume.edit') }}" class="btn btn-edit">
                    <span>✎</span> Edit Portfolio
                </a>
            </div>
        @endif
    </div>

    <div class="container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-banner">
                <img src="{{ $resume && $resume->profile_image ? asset('storage/' . $resume->profile_image) : asset('images/profile.jpg') }}" 
                     alt="{{ $user->name }}" 
                     class="profile-avatar">
            </div>
            <div class="profile-content">
                <h1 class="profile-name">{{ $user->name }}</h1>
                <div class="profile-role">Undergraduate Student</div>
                <p class="profile-objective">
                    {{ $resume->objective ?? 'No career objective added yet.' }}
                </p>
                <div class="profile-contact">
                    <div class="contact-item">
                        <div class="contact-icon">✉</div>
                        <span>{{ $user->email }}</span>
                    </div>
                    @if($resume && $resume->phone)
                        <div class="contact-item">
                            <div class="contact-icon">☎</div>
                            <span>{{ $resume->phone }}</span>
                        </div>
                    @endif
                    @if($resume && $resume->location)
                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <span>{{ $resume->location }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Skills Section -->
        <div class="section">
            <h2 class="section-title">
                <span class="section-icon">💡</span>
                Skills & Expertise
            </h2>
            <div class="grid-2">
                <div>
                    <h3 style="color: #2d3748; margin-bottom: 20px; font-size: 18px;">Technical Skills</h3>
                    @if($resume && $resume->technical_skills && count($resume->technical_skills) > 0)
                        @foreach($resume->technical_skills as $skill)
                            <div class="skill-item">
                                <div class="skill-header">
                                    <span class="skill-name">{{ $skill['name'] }}</span>
                                    <span class="skill-level">{{ $skill['level'] }}%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: {{ $skill['level'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">No technical skills added yet</div>
                    @endif
                </div>
                <div>
                    <h3 style="color: #2d3748; margin-bottom: 20px; font-size: 18px;">Personal Skills</h3>
                    @if($resume && $resume->personal_skills && count($resume->personal_skills) > 0)
                        @foreach($resume->personal_skills as $skill)
                            <div class="skill-item">
                                <div class="skill-header">
                                    <span class="skill-name">{{ $skill['name'] }}</span>
                                    <span class="skill-level">{{ $skill['level'] }}%</span>
                                </div>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: {{ $skill['level'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">No personal skills added yet</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Education & Achievements -->
        <div class="grid-2">
            <div class="section">
                <h2 class="section-title">
                    <span class="section-icon">🎓</span>
                    Education
                </h2>
                @if($resume && $resume->education && count($resume->education) > 0)
                    @foreach($resume->education as $edu)
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <h3>{{ $edu['school'] }}</h3>
                                <p>{{ $edu['level'] }}</p>
                                <span class="year-badge">{{ $edu['year'] }}</span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">No education history added yet</div>
                @endif
            </div>

            <div class="section">
                <h2 class="section-title">
                    <span class="section-icon">🏆</span>
                    Achievements
                </h2>
                @if($resume && $resume->achievements && count($resume->achievements) > 0)
                    @foreach($resume->achievements as $achievement)
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <h3>{{ $achievement['title'] }}</h3>
                                <p>{{ $achievement['description'] }}</p>
                                <span class="year-badge">{{ $achievement['year'] }}</span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">No achievements added yet</div>
                @endif
            </div>
        </div>

        <!-- Technology Stack -->
        <div class="section">
            <h2 class="section-title">
                <span class="section-icon">⚡</span>
                Technology Stack
            </h2>
            <h3 style="color: #2d3748; margin-bottom: 15px; font-size: 18px;">Frontend Technologies</h3>
            <div class="tech-grid">
                <span class="tech-tag">HTML</span>
                <span class="tech-tag">CSS</span>
                <span class="tech-tag">Flutter</span>
                <span class="tech-tag">Kotlin</span>
            </div>
            <h3 style="color: #2d3748; margin: 25px 0 15px; font-size: 18px;">Backend & Databases</h3>
            <div class="tech-grid">
                <span class="tech-tag">Python</span>
                <span class="tech-tag">SQL</span>
                <span class="tech-tag">Kotlin</span>
            </div>
            <h3 style="color: #2d3748; margin: 25px 0 15px; font-size: 18px;">Development Tools</h3>
            <div class="tech-grid">
                <span class="tech-tag">Git</span>
            </div>
        </div>
    </div>

    <script>
        // Animate skill bars on page load
        window.addEventListener('load', function() {
            const skillBars = document.querySelectorAll('.skill-progress');
            skillBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        });
    </script>
</body>
</html>