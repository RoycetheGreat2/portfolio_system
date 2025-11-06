<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Royce Gabriel G. de Gala',
            'email' => '23-05755@g.batstate-u.edu.ph',
            'password' => Hash::make('password123'),
            'phone' => '+63 960 576 0388',
            'location' => 'Batangas City, Philippines',
            'objective' => 'Aspiring AI Engineer seeking opportunities to work on innovative AI and software projects.',
            'education' => [
                ['level' => 'College', 'school' => 'Bachelor of Science in Computer Science - Batangas State University (Alangilan)', 'year' => '2023 - 2027'],
                ['level' => 'Senior High School', 'school' => 'San Pablo City Science High School', 'year' => '2021 - 2023'],
                ['level' => 'High School', 'school' => 'San Pablo City National High School', 'year' => '2017 - 2021'],
                ['level' => 'Primary', 'school' => 'San Pablo Central School', 'year' => '2012 - 2017'],
            ],
            'achievements' => [
                ['title' => 'Technofusion Competitive Programming - 1st Place', 'year' => '2025', 'description' => 'Championed a university-level competitive programming contest.'],
                ['title' => 'ISITE Programming Competition - 3rd Place', 'year' => '2025', 'description' => 'Ranked among the top 3 participants.'],
                ['title' => 'CodeChum National Programming Competition - 5th Place', 'year' => '2024', 'description' => 'Placed in the top 5 nationwide.'],
            ],
            'technical_skills' => [
                ['name' => 'Python', 'level' => 95],
                ['name' => 'HTML/CSS', 'level' => 90],
                ['name' => 'Kotlin', 'level' => 85],
                ['name' => 'C++', 'level' => 80],
                ['name' => 'Java', 'level' => 75],
            ],
            'personal_skills' => [
                ['name' => 'Problem Solving', 'level' => 95],
                ['name' => 'Adaptability', 'level' => 92],
                ['name' => 'Time Management', 'level' => 90],
                ['name' => 'Critical Thinking', 'level' => 88],
                ['name' => 'Team Collaboration', 'level' => 85],
            ],
            'profile_image' => 'default-profile.jpg',
        ]);
    }
}