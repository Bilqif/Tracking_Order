<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProfileController extends Controller
{
    public function operator(): View
    {
        return view('home.profile.operator', [
            'user' => auth()->user(),
        ]);
    }
}
