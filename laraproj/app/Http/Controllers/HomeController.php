<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // If user is logged in, redirect to appropriate dashboard
        if (session()->has('user_id')) {
            $role = session('user_role');
            return $role === 'admin' 
                ? redirect('/admin/dashboard') 
                : redirect('/user/dashboard');
        }

        return view('index');
    }

    public function services()
    {
        return view('services');
    }
}
