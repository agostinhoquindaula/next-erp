<?php

namespace Modules\Logistics\Http\Controllers;

use App\Http\Controllers\Controller;

class LogisticsController extends Controller
{
    public function index()
    {
        return view('logistics::index');
    }
}
