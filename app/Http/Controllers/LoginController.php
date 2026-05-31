<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Show login form
    public function index()
    {
        return view('login.index');
    }

    // Handle login
    public function verify(Request $request)
    {
        $request->validate([
            'uname' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt(['uname' => $request->uname, 'password' => $request->password])) {
            $user = Auth::user();
            
            // Populate session variables expected by the project
            $request->session()->put('id', $user->id);
            $request->session()->put('uname', $user->uname);
            $request->session()->put('name', $user->name);
            $request->session()->put('type', $user->type);
            
            // Set empty notifications for now to prevent header errors if any
            $request->session()->put('notifs', []);

            $request->session()->regenerate();
            return redirect('/'); // homepage
        }

        return back()->with('error', 'Invalid username or password');
    }

    public function forgetPassIndex()
    {
        return view('login.forget_pass');
    }

    public function forgetPassVerify(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            return redirect()->route('reset.pass.index', $user->id);
        }

        return back()->with('error', 'No account found with this email');
    }

    public function resetPassIndex($id)
    {
        return view('login.reset_pass', ['id' => $id]);
    }

    public function resetPassVerify(Request $request)
    {
        $request->validate([
            'password' => 'required|min:4|confirmed',
            'id' => 'required'
        ]);

        $user = User::find($request->id);
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
            return redirect()->route('login.index')->with('msg', 'Password reset successful. You can now login.');
        }

        return redirect()->route('login.index')->with('error', 'Something went wrong');
    }
}
