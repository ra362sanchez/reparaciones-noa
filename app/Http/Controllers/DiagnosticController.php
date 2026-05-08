<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DiagnosticController extends Controller
{
    public function index()
    {
        return view('workshop_config.diagnostics.index');
    }
}
