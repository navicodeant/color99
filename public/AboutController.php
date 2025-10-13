<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\About;
use Illuminate\Support\Facades\Crypt;

class AboutController extends Controller
{
    public function index(){
        if (\Auth::user()->user_role_id == 4) {
            if (\Request::get('page') != null ) {
                $about = About::find(\Request::get('page'));
            } else {
                $about = About::first();
            }
            $aboutAll = About::get();
            return view('admin.pages.about', compact('about', 'aboutAll'));
        }
    }

    public function store(Request $request){        
        $about = About::find(Crypt::decrypt($request['id']));
        if($about)
        {
            $about->about = $request->about;
            $about->save();
            return \Redirect::route('admin.aboutus.index')->withInput(['success' => 'Successfully Update']);
        }else{
            return \Redirect::back()->withInput(['success' => 'Sorry not Update about']);
        }
    }
}
