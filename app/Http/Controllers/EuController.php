<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class EuController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.units.eu.index');
    }
}
