<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;


class LoginController extends Controller
{
    //@desc show login form
    //@route Get /
    public function Login():View
    {
        return view('auth.login');
    }

    //@desc login authenticate to user
    //@route POST /login
    public function authenticate(Request $request): RedirectResponse
    {

        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
            'remember_token' => 'nullable'
        ]);

        //check user authentication
        if(Auth::attempt($credentials, $request->filled('remember_token'))){
            //regenarate the session to prevent the fixation attacks.
            $request->session()->regenerate();

            return redirect()->route('dashboard')->with('success', 'You are now logged in!');
       }
       //if auth fails redirect back with error.
       return back()->withErrors(['email' => 'The given credentials does not match our records'])->onlyInput('email');

    }
}
