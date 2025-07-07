<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    function index() {
        return view('login');
    }

    function login(Request $request) {
        $request->validate([
            'user_email' => ['required', 'regex:/[a-zA-Z0-9]+@(gmail\.com|teachers\.trimulia\.sch\.id|students\.trimulia\.sch\.id)/'],
            'user_password' => ['required', 'min:6']
        ], [
            'user_email.required' => __('message.email_required_error'),
            'user_email.regex' => __('message.email_format_wrong'),
            'user_password.required' => __('message.password_required_error'),
            'user_password.min' =>  __('message.password_min'),
        ]);

        $infologin = [
            'user_email' => $request->user_email,
            'password' => $request->user_password,
        ];
        
        if (Auth::attempt($infologin)) {
            $request->session()->regenerate();
            session()->flash('success', 'Login successful');
            return redirect()->route('home');
        }

        else {
            return back()->withErrors(['error' => __('message.wrong_credential')])->withInput();
        }
    }

    function logout() {
        Auth::logout();
        Session::flush();
        return redirect('');
    }
}
