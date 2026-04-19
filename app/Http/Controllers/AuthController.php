<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Jobs\AccessLog;
use App\Jobs\DatabaseLog;

class AuthController extends Controller
{
    //
    public function login(){
        if (Auth::check()){
            return redirect('/board');  
        }
        return view("auth.login");
    }

    public function postLogin(Request $request){
        $param = $request->all();
        $credentials = [
            "email" => $param["email"],
            "password" => $param["password"]
        ];
        if (Auth::attempt($credentials)){
            //login thanh cong
            
            return redirect('/board');
        }
        // login that bai
        return redirect('/login');
    }

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
}
