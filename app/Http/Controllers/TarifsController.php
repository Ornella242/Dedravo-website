<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TarifsController extends Controller
{
    public function parisBenin(){
        return view('frontend.tarifsParisBenin');
    }
    public function beninParis(){
        return view('frontend.tarifsBeninParis');
    }
}
