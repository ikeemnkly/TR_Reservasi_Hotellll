<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PetCategory;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalCategories' => PetCategory::count(),
            'totalServices' => Service::count(),
            'activeServices' => Service::where('is_active', true)->count(),
            'inactiveServices' => Service::where('is_active', false)->count(),
            'latestServices' => Service::with('category')->latest()->take(5)->get(),
        ]);
    }
}