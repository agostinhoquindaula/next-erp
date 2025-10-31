<?php

namespace Modules\HR\Http\Controllers;

use App\Http\Controllers\Controller;

class HRController extends Controller
{
    public function index()
    {
        return view('hr::index');
    }
}
