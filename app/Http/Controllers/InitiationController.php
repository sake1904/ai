<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class InitiationController extends Controller
{
    public function index(): View
    {
        return view('initiation.index');
    }
}
