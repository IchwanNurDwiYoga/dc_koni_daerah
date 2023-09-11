<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class HomeController extends Controller
{
    public function login()
    {
        return Inertia::render('Login');
    }

    public function show()
    {
        return Inertia::render('Home');
    }
}
