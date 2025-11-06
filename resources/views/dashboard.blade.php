<!DOCTYPE html>
<html>
<head>
    <title>Portfolio Gallery - Dashboard</title>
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
            padding: 20px;
        }

        .header {
            max-width: 1400px;
            margin: 0 auto 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header-title {
            color: white;
        }

        .header-title h1 {
            font-size: 32px;
            margin-bottom: 5px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .header-title p {
            opacity: 0.9;
            font-size: 16px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            border: none;
            font-size: 15px;
        }

        .btn-primary {
            background: white;
            color: #667eea;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .success-message {
            max-width: 1400px;
            margin: 0 auto 30px;
            background: #c6f6d5;
            color: #2f855a;
            padding: 15px 20px;
            border-radius: 12px;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            color: white;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header h2 {
            font-size: 24px;
        }

        .badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .portfolio-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
        }

        .portfolio-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .card-banner {
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
        }

        .card-banner.owner {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .owner-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: white;
            color: #f5576c;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .card-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 5px solid white;
            position: absolute;
            bottom: -50px;
            left: 50%;
            transform: translateX(-50%);
            object-fit: cover;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .card-content {
            padding: 60px 25px 25px;
            text-align: center;
        }

        .card-content h3 {
            font-size: 22px;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .card-content .role {
            color: #718096;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .card-content .objective {
            color: #4a5568;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-stats {
            display: flex;
            justify-content: space-around;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .stat {
            text-align: center;
        }

        .stat-value {
            font-size: 20px;
            font-weight: 700;
            color: #667eea;
        }

        .stat-label {
            font-size: 12px;
            color: #718096;
            margin-top: 2px;
        }

        .empty-state {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            color: white;
        }

        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .empty-state p {
            opacity: 0.8;
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: stretch;
            }

            .header-actions {
                flex-direction: column;
            }

            .btn {
                justify-content: center;
            }

            .portfolio-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-title">
            <h1>Portfolio Gallery</h1>
            <p>Discover amazing portfolios from our community</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('resume.edit') }}" class="btn btn-primary">
                <span>✎</span> Edit My Portfolio
            </a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-secondary">
                    <span>→</span> Logout
                </button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <div class="container">
        <!-- My Portfolio Section -->
        <div class="section-header">
            <h2>My Portfolio</h2>
        </div>
        <div class="portfolio-grid">
            <a href="{{ route('resume.public', $currentUser->id) }}" class="portfolio-card">
                <div class="card-banner owner">
                    <span class="owner-badge">YOU</span>
                    <img src="{{ $currentUser->resume && $currentUser->resume->profile_image ? asset('storage/' . $currentUser->resume->profile_image) : asset('images/profile.jpg') }}" 
                         alt="{{ $currentUser->name }}" 
                         class="card-avatar">
                </div>
                <div class="card-content">
                    <h3>{{ $currentUser->name }}</h3>
                    <div class="role">Undergraduate Student</div>
                    <div class="objective">
                        {{ $currentUser->resume->objective ?? 'Click to add your career objective and showcase your goals to the world!' }}
                    </div>
                    <div class="card-stats">
                        <div class="stat">
                            <div class="stat-value">{{ $currentUser->resume && $currentUser->resume->technical_skills ? count($currentUser->resume->technical_skills) : 0 }}</div>
                            <div class="stat-label">Skills</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">{{ $currentUser->resume && $currentUser->resume->education ? count($currentUser->resume->education) : 0 }}</div>
                            <div class="stat-label">Education</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">{{ $currentUser->resume && $currentUser->resume->achievements ? count($currentUser->resume->achievements) : 0 }}</div>
                            <div class="stat-label">Awards</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Other Portfolios Section -->
        <div class="section-header">
            <h2>Community Portfolios</h2>
            <span class="badge">{{ $users->where('id', '!=', $currentUser->id)->count() }} members</span>
        </div>
        
        @if($users->where('id', '!=', $currentUser->id)->count() > 0)
            <div class="portfolio-grid">
                @foreach($users->where('id', '!=', $currentUser->id) as $user)
                    <a href="{{ route('resume.public', $user->id) }}" class="portfolio-card">
                        <div class="card-banner">
                            <img src="{{ $user->resume && $user->resume->profile_image ? asset('storage/' . $user->resume->profile_image) : asset('images/profile.jpg') }}" 
                                 alt="{{ $user->name }}" 
                                 class="card-avatar">
                        </div>
                        <div class="card-content">
                            <h3>{{ $user->name }}</h3>
                            <div class="role">Undergraduate Student</div>
                            <div class="objective">
                                {{ $user->resume->objective ?? 'This member hasn\'t added their career objective yet.' }}
                            </div>
                            <div class="card-stats">
                                <div class="stat">
                                    <div class="stat-value">{{ $user->resume && $user->resume->technical_skills ? count($user->resume->technical_skills) : 0 }}</div>
                                    <div class="stat-label">Skills</div>
                                </div>
                                <div class="stat">
                                    <div class="stat-value">{{ $user->resume && $user->resume->education ? count($user->resume->education) : 0 }}</div>
                                    <div class="stat-label">Education</div>
                                </div>
                                <div class="stat">
                                    <div class="stat-value">{{ $user->resume && $user->resume->achievements ? count($user->resume->achievements) : 0 }}</div>
                                    <div class="stat-label">Awards</div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">👥</div>
                <h3>No Other Members Yet</h3>
                <p>You're one of the first! Invite your friends to join the community.</p>
            </div>
        @endif
    </div>
</body>
</html>