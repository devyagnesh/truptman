<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){
        return view('pages.auth.index');
    }

    public function postLogin(LoginRequest $request){
        try {
            $payload = $request->validated();
            if(Auth::attempt($payload)){
                return redirect()->route('dashboard')->with('success', 'Logined..!');
            }
            return redirect()->back()->withInput(['email'])->with('error','Invalid email or password..!');
        } catch (Exception $e) {
            return redirect()->back()->withInput(['email'])->with('error', 'Something went wrong..!');
        }
    }

    public function viewRegister(){
        return view('pages.auth.create');
    }

    public function postRegister(RegisterRequest $request)
    {
        try {
            $payload = $request->validated();

            $user = User::create($payload);

            if ($user) {
                Auth::login($user);
                return redirect()->route('dashboard')->with('success', 'Welcome! Account created successfully.');
            }

            return redirect()->back()->withInput(['email'])->with('error', 'Failed to create account. Please try again.');
        } catch (Exception $e) {
            return redirect()->back()->withInput(['email'])->with('error', 'Something went wrong..!');
        }
    }

    public function logout(){
        try {
           Auth::logout();
           return redirect()->route('login')->with('success','Logged out..!');
        } catch (Exception $e) {
            return redirect()->back()->withInput(['email'])->with('error', 'Something went wrong..!');
        }
    }
}
