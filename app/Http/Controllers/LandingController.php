<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $miniSoccerFields = Field::where('status', 'active')
            ->where('category', 'mini_soccer')
            ->get();

        $futsalFields = Field::where('status', 'active')
            ->where('category', 'futsal')
            ->get();

        return view('landing', compact('miniSoccerFields', 'futsalFields'));
    }
}