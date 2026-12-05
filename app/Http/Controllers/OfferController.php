<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class OfferController extends Controller
{
    use DummyData;

    // Show the offers that are valid now.
    public function index(): View
    {
        return view('pages.offers', ['offers' => $this->currentOffers()]);
    }
}
