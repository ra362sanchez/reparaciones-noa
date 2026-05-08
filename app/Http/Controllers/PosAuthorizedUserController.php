<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PosAuthorizedUserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $users = User::with('branches')
            ->when($search, fn($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"))
            ->paginate(15);

        $branches = \App\Models\Branch::all();

        return view('pos.authorized_users.index', compact('users', 'branches'));
    }
}
