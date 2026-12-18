<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Validation;
use Hash;

class ValidationController extends Controller
{
    public function validation(Request $req){
        if($req->isMethod('post')){
            $req->validate([
                'email'=>'required|email|unique:validations',
                'password'=>'required|regex:/^[A-Z]{1,}[a-z]{1,}[\d]{1,}[@#$%]{1,}$/',
                'phone'=>['required'],
                'menu'=>['required'],
            ]);
            $validate = new Validation;
            $validate->email = $req->email;
            $validate->password = Hash::make($req->password);
            $validate->phone = $req->phone;
            $validate->menu = $req->menu;
            $validate->save();
            return redirect()->back()->with(['message'=>'Data inserted successfully']);
        }else{
            return view('validation');
        }
    }
    public function getData(){
        $data = Validation::orderBy('id','DESC')->paginate(2);
        return view('table',['record'=>$data]);
    }

    public function dataDelete($id){
        Validation::where('id',$id)->delete();
        return redirect()->back()->with(['success'=>'Data Deleted Successfully!']);
    }

    public function dataEdit(Request $req,$id){
        $validate = Validation::find($id);
        if($req->isMethod('post')){
            $req->validate([
                'email'=>'required|email',
                'phone'=>'required',
                'menu'=>'required',
            ]);
            $validate->email = $req->email;
            $validate->phone = $req->phone;
            $validate->menu = $req->menu;
            $validate->save();
            return redirect()->route('get-data')->withSuccess('Data Updated Successfully!');
        }else{
            return view('update-form',compact('validate'));
        }
    }
}
