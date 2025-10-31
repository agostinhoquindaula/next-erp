<?php

namespace Modules\CRM\Http\Controllers;

use App\Http\Controllers\Controller;

class CRMController extends Controller
{
    public function index()
    {
        return view('crm::index');
    }
}
