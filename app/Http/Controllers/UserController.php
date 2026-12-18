<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function demo(){
        return "Hello Demo";
    }

    public function hello(){
        return "Hello, How are you?";
    }

    public function ui(){
        return view('greeting');
    }

    public function checkTable(){
        if(Schema::hasTable('users')){
            return "Ha hai ye table";
        }
    }

    public function upload(Request $req){
        if($req->isMethod('post')){
            // $file = time().'.'.$req->image->extension();
            // $req->image->storeAs('upload',$file);
            // $path = $req->file('image')->store('test');
            $path = Storage::put('hello',$req->image);
            return $path;
        }else{
            return view('file-upload');
        }
    }
}
