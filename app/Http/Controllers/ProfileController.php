<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __invoke()
    {
        $pageTitle = 'My Profile';

        return view('profile', [
            'pageTitle' => $pageTitle,
            'user' => Auth::user(),
        ]);
    }
}
