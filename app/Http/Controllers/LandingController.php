<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        return view('landing', [
            'featured'  => Recipe::inRandomOrder()->take(3)->get(),
            'community' => Recipe::inRandomOrder()->take(5)->get(),
        ]);
    }
}
