<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentAuthController extends Controller
{
    public function showLogin()
    {
        return view('student-login');
    }

    public function login(Request $request)
    {
        $student = Student::where('username', $request->username)
                         ->where('password', $request->password)
                         ->first();

        if ($student) {
            session(['student_id' => $student->id, 'student_name' => $student->name]);
            return redirect('/student/dashboard');
        }

        return back()->with('error', 'Invalid Username or Password!');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $exists = Student::where('username', $request->username)->exists();
        
        if ($exists) {
            return back()->with('error', 'Username already taken!');
        }

        Student::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => $request->password
        ]);

        return back()->with('success', 'Registration successful! You can now login.');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/student/login');
    }
}