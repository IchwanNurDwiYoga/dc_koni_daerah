<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class AboutController extends Controller
{
    public function show()
    {
        return Inertia::render('About');
    }
}
