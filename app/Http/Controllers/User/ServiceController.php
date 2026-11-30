<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PetCategory;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::active()
            ->with('category')
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('pet_category_id', $request->integer('category')))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('user.services.index', [
            'services' => $services,
            'categories' => PetCategory::orderBy('name')->get(),
        ]);
    }
}