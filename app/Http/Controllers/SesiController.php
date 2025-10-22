<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiController extends Controller
{
    function index(){
        return view('login');
    }
    function login(Request $request){
        $request->validate([
            'username'=>'required',
            'password'=>'required'
        ],[
            'username.required'=>'Username Wajib Diisi',
            'password.required'=>'Password Wajib Diisi',
        ]);
        $infologin =[
            'username'=>$request->username,
            'password'=>$request->password,
        ];

        if(Auth::attempt($infologin)){
            if(Auth::user()->role == 'operator'){
                return redirect('admin/operator');
            }
            elseif(Auth::user()->role == 'supervisor'){
                return redirect('admin/supervisor');
            }
            elseif(Auth::user()->role == 'manager'){
            return redirect('admin/manager');
            }
            elseif(Auth::user()->role == 'hrd'){
                return redirect('admin/hrd');
            }
        }else{
            return redirect('')->witherrors('Username dan password yang dimasukan tidak sesuai')->withInput();
        }
    }
    function logout(){
        Auth::logout();
        return redirect('');
    }
}