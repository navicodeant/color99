<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\models\Page;
use App\models\Condition;
class PageController extends Controller
{
    public function index()
    {
    	$get = Condition::first();
    	return api(['data' => $get]);
    }
}
