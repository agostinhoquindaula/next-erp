<?php

namespace Modules\Sales\Http\Controllers;

use App\Http\Controllers\Controller;

class SalesController extends Controller
{
    public function index()
    {
        return view('sales::index');
    }
}
