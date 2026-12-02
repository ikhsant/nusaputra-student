<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class GuidelinesController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.guidelines.index');
    }
}
