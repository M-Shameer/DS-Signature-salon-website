<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\View\View;

class PackageController extends Controller
{
    // Show all active packages with their services (the model works out the savings).
    public function index(): View
    {
        $packages = Package::active()->with('services')->orderBy('sort_order')->get();

        return view('pages.packages', ['packages' => $packages]);
    }
}
