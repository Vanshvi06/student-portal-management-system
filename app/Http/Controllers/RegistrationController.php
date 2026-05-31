<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    // Show main registration selection page
    public function index()
    {
        return view('registration.index');
    }

    // Show student registration form
    public function studentindex()
    {
        return view('registration.student');
    }

    // Show instructor registration form
    public function instructorindex()
    {
        return view('registration.instructor');
    }

    // Show moderator registration form
    public function moderatorindex()
    {
        return view('registration.moderator');
    }

    // Handle registration
    public function register(Request $request)
    {
        // Existing generic register logic
        $request->validate([
            'fullName' => 'required|string|max:255',
            'uname' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'cpassword' => 'required|same:password',
        ]);

        User::create([
            'name' => $request->fullName,
            'uname' => $request->uname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'type' => $request->type ?? 'student',
        ]);

        return redirect('/login')->with('msg', 'Registration successful');
    }

    public function studentverify(Request $request) { $request->merge(['type' => 'student']); return $this->register($request); }
    public function instructorverify(Request $request) { $request->merge(['type' => 'instructor']); return $this->register($request); }
    public function moderatorverify(Request $request) { $request->merge(['type' => 'moderator']); return $this->register($request); }
}