<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function design(){
        return view('form');
    }

    public function postData(Request $req){
        return $req->all();
    }
}
