<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function home()
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return view('admin.dashboard');
        }

        return view('welcome');
    }

    public function about()
    {
        return view('about');
    }

}