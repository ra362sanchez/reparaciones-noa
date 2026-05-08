<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipment;
use App\Models\Client;
use App\Models\Branch;
use App\Models\User;

class ServiceStatsController extends Controller
{
    public function index()
    {
        $equiposCount = Equipment::count();
        $clientesCount = Client::count();
        $branches = Branch::all();
        $users = User::all();

        return view('service_center.stats.index', compact('equiposCount', 'clientesCount', 'branches', 'users'));
    }
}
