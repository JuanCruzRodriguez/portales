<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function show(int $id)
    {
        $user = User::with('garages')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }
}
