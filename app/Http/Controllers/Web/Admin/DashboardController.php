<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionLog;
use App\Services\LoadAnalyticsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly LoadAnalyticsService $analytics) {}

    public function index(): View
    {
        return view('admin.dashboard', [
            'summary' => $this->analytics->summary(),
            'load' => $this->analytics->specialistLoad(7),
            'recentLogs' => ActionLog::with('user')->latest()->limit(12)->get(),
        ]);
    }
}
