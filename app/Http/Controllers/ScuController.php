<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ScuController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.units.scu.index');
    }
}
