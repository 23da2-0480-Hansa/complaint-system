<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin-login');
    }

    public function login(Request $request)
    {
        $admin = Admin::where('username', $request->username)
                     ->where('password', $request->password)
                     ->first();

        if ($admin) {
            session(['admin' => $request->username]);
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Invalid Username or Password!');
    }

    public function logout()
    {
        session()->forget('admin');
        return redirect('/admin/login');
    }
}