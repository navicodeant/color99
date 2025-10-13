<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
class LoginController extends Controller
{
    public function index(){
        return view('admin.login');
    }

    public function store(Request $request){
        $credentials = $request->only('mobile', 'password');

        if (\Auth::attempt($credentials)) {
            if(auth()->user()->fk_role_id == "admin")
            {
                return redirect()->intended('dashboard');
            }else{
                \Auth::logout();
                return \Redirect::back()->withInput(['error' => 'Your are not access this panel']);    
            }
        }else{
            return \Redirect::back()->withInput(['error' => 'Invalid Mobile Number & Password']);
        }
    }

    public function logout(Request $request) {
        \Auth::logout();
        return \Redirect::back();
    }
}
