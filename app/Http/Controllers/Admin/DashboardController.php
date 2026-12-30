<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');
        $byStatus = Report::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $categories = ReportCategory::withCount('reports')->orderByDesc('reports_count')->get();

        return view('admin.dashboard', compact('users', 'byStatus', 'categories'));
    }
}