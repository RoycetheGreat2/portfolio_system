<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResumeController extends Controller
{
    public function show(User $user)
    {
        // User itself acts as resume since fields are in users table
        $resume = $user;
        $isOwner = auth()->check() && auth()->id() === $user->id;
        
        return view('resume.public', compact('user', 'resume', 'isOwner'));
    }

    public function edit()
    {
        $user = auth()->user();
        // User itself acts as resume
        $resume = $user;
        
        return view('resume.edit', compact('user', 'resume'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'objective' => 'nullable|string',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists and it's not the default
            if ($user->profile_image && $user->profile_image !== 'default-profile.jpg') {
                Storage::disk('public')->delete($user->profile_image);
            }
            $path = $request->file('profile_image')->store('profile_images', 'public');
            $validated['profile_image'] = $path;
        }

        // Update user with all fields
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'location' => $validated['location'],
            'profile_image' => $validated['profile_image'] ?? $user->profile_image,
            'objective' => $validated['objective'],
            'technical_skills' => $this->formatSkills($request->input('technical_skills', [])),
            'personal_skills' => $this->formatSkills($request->input('personal_skills', [])),
            'education' => $this->formatArray($request->input('education', [])),
            'achievements' => $this->formatArray($request->input('achievements', [])),
        ]);

        return redirect()->route('dashboard')->with('success', 'Portfolio updated successfully!');
    }

    private function formatSkills($skills)
    {
        return array_values(array_filter($skills, function($skill) {
            return !empty($skill['name']);
        }));
    }

    private function formatArray($items)
    {
        return array_values(array_filter($items, function($item) {
            return !empty(array_filter($item));
        }));
    }
}