<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PackageController extends Controller
{
    use DummyData;

    // Show all packages with their savings.
    public function index(): View
    {
        return view('pages.packages', ['packages' => $this->packages()]);
    }
}
