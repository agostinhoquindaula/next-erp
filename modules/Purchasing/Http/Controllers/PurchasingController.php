<?php

namespace Modules\Purchasing\Http\Controllers;

use App\Http\Controllers\Controller;

class PurchasingController extends Controller
{
    public function index()
    {
        return view('purchasing::index');
    }
}
