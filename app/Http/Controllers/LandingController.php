<?php

namespace App\Http\Controllers;

use App\Models\Field;

class LandingController extends Controller
{
    public function index()
    {
        $featuredFields = Field::where('status', 'active')->take(3)->get();
        return view('landing', compact('featuredFields'));
    }
}