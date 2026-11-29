<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalCategories' => Category::count(),
            'totalServices' => Service::count(),
            'activeServices' => Service::active()->count(),
            'inactiveServices' => Service::where('is_active', false)->count(),
            'latestServices' => Service::with('category')->latest()->take(5)->get(),
        ]);
    }
}