<!DOCTYPE html>
<html>
<head>
    <title>Edit Portfolio - {{ $user->name }}</title>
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

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.5s ease-out;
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

        .page-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 3px solid #e2e8f0;
        }

        .page-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .page-header h1 {
            color: #2d3748;
            font-size: 32px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 35px 0 20px;
            padding: 15px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 12px;
            border-left: 4px solid #667eea;
        }

        .section-header-icon {
            font-size: 24px;
        }

        .section-header h3 {
            color: #2d3748;
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 15px;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f7fafc;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .dynamic-item {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            position: relative;
            transition: all 0.3s ease;
        }

        .dynamic-item:hover {
            border-color: #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
        }

        .dynamic-item input,
        .dynamic-item textarea {
            margin-bottom: 12px;
        }

        .dynamic-item input:last-child,
        .dynamic-item textarea:last-child {
            margin-bottom: 0;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-remove {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 8px 16px;
            font-size: 13px;
        }

        .btn-remove:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
        }

        .btn-add {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            margin-top: 10px;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            padding: 14px 32px;
            font-size: 16px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
            box-shadow: 0 4px 15px rgba(107, 114, 128, 0.3);
            padding: 14px 32px;
            font-size: 16px;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);
        }

        .error {
            color: #ef4444;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }

        .button-group {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 3px solid #e2e8f0;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .file-info {
            font-size: 13px;
            color: #718096;
            margin-top: 8px;
            padding: 8px 12px;
            background: #f7fafc;
            border-radius: 8px;
            display: inline-block;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 25px;
            }

            .dynamic-item {
                padding: 20px 15px 60px;
            }

            .btn-remove {
                position: static;
                width: 100%;
                margin-top: 10px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn-secondary,
            .btn-primary {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <div class="page-icon">✎</div>
            <h1>Edit Your Portfolio</h1>
        </div>
        
        <form method="POST" action="{{ route('resume.update') }}" enctype="multipart/form-data">
            @csrf
            
            <!-- Basic Information -->
            <div class="section-header">
                <span class="section-header-icon">👤</span>
                <h3>Basic Information</h3>
            </div>
            
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $resume->phone) }}" placeholder="+63 912 345 6789">
                </div>

                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="{{ old('location', $resume->location) }}" placeholder="City, Province">
                </div>
            </div>

            <div class="form-group">
                <label>Profile Image</label>
                <input type="file" name="profile_image" accept="image/jpeg,image/png,image/jpg">
                @if($resume->profile_image)
                    <p class="file-info">📷 Current: {{ basename($resume->profile_image) }}</p>
                @endif
                @error('profile_image')<span class="error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label>Career Objective</label>
                <textarea name="objective" placeholder="Write a brief description of your career goals and aspirations...">{{ old('objective', $resume->objective) }}</textarea>
            </div>

            <!-- Education Section -->
            <div class="section-header">
                <span class="section-header-icon">🎓</span>
                <h3>Education</h3>
            </div>
            <div id="education-container">
                @if($resume->education && count($resume->education) > 0)
                    @foreach($resume->education as $index => $edu)
                        <div class="dynamic-item">
                            <input type="text" name="education[{{ $index }}][level]" placeholder="Level (e.g., College)" value="{{ $edu['level'] ?? '' }}">
                            <input type="text" name="education[{{ $index }}][school]" placeholder="School Name" value="{{ $edu['school'] ?? '' }}">
                            <input type="text" name="education[{{ $index }}][year]" placeholder="Year (e.g., 2023 - 2027)" value="{{ $edu['year'] ?? '' }}">
                            <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">✕ Remove</button>
                        </div>
                    @endforeach
                @endif
            </div>
            <button type="button" class="btn btn-add" onclick="addEducation()">+ Add Education</button>

            <!-- Achievements Section -->
            <div class="section-header">
                <span class="section-header-icon">🏆</span>
                <h3>Achievements</h3>
            </div>
            <div id="achievements-container">
                @if($resume->achievements && count($resume->achievements) > 0)
                    @foreach($resume->achievements as $index => $ach)
                        <div class="dynamic-item">
                            <input type="text" name="achievements[{{ $index }}][title]" placeholder="Achievement Title" value="{{ $ach['title'] ?? '' }}">
                            <input type="text" name="achievements[{{ $index }}][year]" placeholder="Year" value="{{ $ach['year'] ?? '' }}">
                            <textarea name="achievements[{{ $index }}][description]" placeholder="Brief description of your achievement">{{ $ach['description'] ?? '' }}</textarea>
                            <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">✕ Remove</button>
                        </div>
                    @endforeach
                @endif
            </div>
            <button type="button" class="btn btn-add" onclick="addAchievement()">+ Add Achievement</button>

            <!-- Technical Skills -->
            <div class="section-header">
                <span class="section-header-icon">💻</span>
                <h3>Technical Skills</h3>
            </div>
            <div id="tech-skills-container">
                @if($resume->technical_skills && count($resume->technical_skills) > 0)
                    @foreach($resume->technical_skills as $index => $skill)
                        <div class="dynamic-item">
                            <input type="text" name="technical_skills[{{ $index }}][name]" placeholder="Skill Name (e.g., Python)" value="{{ $skill['name'] ?? '' }}">
                            <input type="number" name="technical_skills[{{ $index }}][level]" placeholder="Proficiency Level (0-100)" min="0" max="100" value="{{ $skill['level'] ?? '' }}">
                            <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">✕ Remove</button>
                        </div>
                    @endforeach
                @endif
            </div>
            <button type="button" class="btn btn-add" onclick="addTechSkill()">+ Add Technical Skill</button>

            <!-- Personal Skills -->
            <div class="section-header">
                <span class="section-header-icon">🌟</span>
                <h3>Personal Skills</h3>
            </div>
            <div id="personal-skills-container">
                @if($resume->personal_skills && count($resume->personal_skills) > 0)
                    @foreach($resume->personal_skills as $index => $skill)
                        <div class="dynamic-item">
                            <input type="text" name="personal_skills[{{ $index }}][name]" placeholder="Skill Name (e.g., Leadership)" value="{{ $skill['name'] ?? '' }}">
                            <input type="number" name="personal_skills[{{ $index }}][level]" placeholder="Proficiency Level (0-100)" min="0" max="100" value="{{ $skill['level'] ?? '' }}">
                            <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">✕ Remove</button>
                        </div>
                    @endforeach
                @endif
            </div>
            <button type="button" class="btn btn-add" onclick="addPersonalSkill()">+ Add Personal Skill</button>

            <div class="button-group">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Back to Dashboard</a>
                <button type="submit" class="btn btn-primary">💾 Save Changes</button>
            </div>
        </form>
    </div>

    <script>
        let eduCount = {{ $resume->education ? count($resume->education) : 0 }};
        let achCount = {{ $resume->achievements ? count($resume->achievements) : 0 }};
        let techCount = {{ $resume->technical_skills ? count($resume->technical_skills) : 0 }};
        let persCount = {{ $resume->personal_skills ? count($resume->personal_skills) : 0 }};

        function addEducation() {
            const container = document.getElementById('education-container');
            const div = document.createElement('div');
            div.className = 'dynamic-item';
            div.innerHTML = `
                <input type="text" name="education[${eduCount}][level]" placeholder="Level (e.g., College)">
                <input type="text" name="education[${eduCount}][school]" placeholder="School Name">
                <input type="text" name="education[${eduCount}][year]" placeholder="Year (e.g., 2023 - 2027)">
                <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">✕ Remove</button>
            `;
            container.appendChild(div);
            eduCount++;
        }

        function addAchievement() {
            const container = document.getElementById('achievements-container');
            const div = document.createElement('div');
            div.className = 'dynamic-item';
            div.innerHTML = `
                <input type="text" name="achievements[${achCount}][title]" placeholder="Achievement Title">
                <input type="text" name="achievements[${achCount}][year]" placeholder="Year">
                <textarea name="achievements[${achCount}][description]" placeholder="Brief description of your achievement"></textarea>
                <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">✕ Remove</button>
            `;
            container.appendChild(div);
            achCount++;
        }

        function addTechSkill() {
            const container = document.getElementById('tech-skills-container');
            const div = document.createElement('div');
            div.className = 'dynamic-item';
            div.innerHTML = `
                <input type="text" name="technical_skills[${techCount}][name]" placeholder="Skill Name (e.g., Python)">
                <input type="number" name="technical_skills[${techCount}][level]" placeholder="Proficiency Level (0-100)" min="0" max="100">
                <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">✕ Remove</button>
            `;
            container.appendChild(div);
            techCount++;
        }

        function addPersonalSkill() {
            const container = document.getElementById('personal-skills-container');
            const div = document.createElement('div');
            div.className = 'dynamic-item';
            div.innerHTML = `
                <input type="text" name="personal_skills[${persCount}][name]" placeholder="Skill Name (e.g., Leadership)">
                <input type="number" name="personal_skills[${persCount}][level]" placeholder="Proficiency Level (0-100)" min="0" max="100">
                <button type="button" class="btn btn-remove" onclick="this.parentElement.remove()">✕ Remove</button>
            `;
            container.appendChild(div);
            persCount++;
        }
    </script>
</body>
</html>