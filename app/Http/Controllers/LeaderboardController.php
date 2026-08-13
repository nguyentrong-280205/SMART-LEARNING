<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index()
    {
        $topUsers = \App\Models\User::where('role', 'student')
            ->orderByDesc('points')
            ->take(50)
            ->get();
            
        return view('learning.leaderboard', compact('topUsers'));
    }
}
