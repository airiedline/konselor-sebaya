<?php

namespace App\Http\Controllers;

use App\Models\User;

class PageController extends Controller
{
    public function landing()
    {
        $counselors = User::where('role', 'counselor')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        $dashboardUrl = null;
        if (auth()->check()) {
            $dashboardUrl = match (auth()->user()->role) {
                'admin' => route('admin.dashboard'),
                'counselor' => route('counselor.dashboard'),
                default => route('student.dashboard'),
            };
        }

        return view('landing', compact('counselors', 'dashboardUrl'));
    }
}