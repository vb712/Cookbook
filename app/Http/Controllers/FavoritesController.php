<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class FavoritesController extends Controller
{
    public function __invoke(): View
    {
        $favorites = Auth::user()->favorites()->latest('favorites.created_at')->paginate(15);

        return view('favorites', compact('favorites'));
    }
}
