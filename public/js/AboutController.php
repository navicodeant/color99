<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\PageSlider;
use App\Commons;
use App\About;
use App\Helpers\NeecHeader;
use App\Winner;
use App\Team;

class AboutController extends Controller
{
    public function index ( Request $request, $slug )
    {
        $data['slider'] = PageSlider::find(1);
        $data['content'] = $this->getData();
        $data['about'] = About::where('slug', $slug)->first();
        if($data['about']->id == 4) {
            $data['winner'] = Winner::with('year')->orderBy('id', 'DESC')->get();
        } 
        $data['team'] = Team::where('type', 'team')->get();
        $data['advisory'] = Team::where('type', 'advisory')->get();
        $data['heading'] = NeecHeader::heading();
        
        return view('web.pages.about', compact('data'));
    }

    
    protected function getData(){
        $data = [];
        $get = Commons::where('page_id', 2)->get();
        foreach($get as $g)
        {           
            if($g->id == 12)
            {
                $data['team'] = $g;
            } 
            
            if($g->id == 14)
            {
                $data['advisory'] = $g;
            }
        }
        return $data;
    }
}
