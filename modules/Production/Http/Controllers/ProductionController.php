<?php

namespace Modules\Production\Http\Controllers;

use App\Http\Controllers\Controller;

class ProductionController extends Controller
{
    public function index()
    {
        return view('production::index');
    }
}
