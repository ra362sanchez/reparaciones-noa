<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContableStatController extends Controller
{
    public function index()
    {
        // Placeholder stats — will return zeros until transactions are implemented
        $stats = [
            'balance'         => 0,
            'gross_profit'    => 0,
            'taller_profit'   => 0,
            'pos_profit'      => 0,
        ];
        return view('contable.stats.index', compact('stats'));
    }
}
