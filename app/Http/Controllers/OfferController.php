<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\View\View;

class OfferController extends Controller
{
    // Show the offers that are valid now (active, inside their dates, usage limit not reached).
    public function index(): View
    {
        return view('pages.offers', ['offers' => Offer::currentlyValid()->orderBy('ends_at')->get()]);
    }
}
