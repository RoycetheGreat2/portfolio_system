<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get all users (they already have resume data in users table)
        $users = User::all();
        $currentUser = auth()->user();
        
        return view('dashboard', compact('users', 'currentUser'));
    }
}