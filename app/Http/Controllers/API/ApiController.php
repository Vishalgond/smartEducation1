<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use Auth;
use DB;


class ApiController extends Controller
{
    public function register(Request $req){
        $validate = Validator::make($req->all(),[
            "name"=>'required',
            'email'=>'required',
            'password'=>'required'
        ]);
        if($validate->fails()){
            return response()->json($validate->errors());
        }
        $user = new User;
        $user->name = $req->name;
        $user->email = $req->email;
        $user->password = $req->password;
        $user->save();
        return response()->json(['status'=>200,'message'=>'User Created Successfully']);
    }

    public function login(Request $req){
        $validate = Validator::make($req->all(),[
            'email'=>'required',
            'password'=>'required'
        ]);
        if($validate->fails()){
            return response()->json($validate->errors());
        }
        $data = $req->only('email','password');
        if(Auth::attempt($data)){
            $user = auth()->user();
            $user['token'] = $user->createToken('Test')->plainTextToken;
            return response()->json($user);
        }else{
            return response()->json(['status'=>401,'message'=>'Invalid User']);
        }
    }

    public function users(){
        $user = User::all();
        return $user;
    }

    public function logout(){
        auth()->user()->tokens()->delete();
        return response()->json(["message"=>"User logged out !"]);
    }

    public function data(){
        $user = User::all();
        // $user = User::where('id',2)->value('name');
        // $user = User::pluck('name','email');
        // $user = User::where(['id'=>1,'name'=>'vishal'])->get();
        // $user = User::orderBy('id','DESC')->get();
        // $user = User::distinct('name')->get();
        // $user = User::where('id','>',1)->get();
        // $user = User::select(DB::raw('count(*) as number,name'))->groupBy('name')->get();
        // $user = User::max('name');
        // $user = User::sum('id');
        // $user = User::avg('id');
        // $user = User::limit(4)->get();
        // $user = User::whereLike('name','%v%')->get();
        return $user;
    }

    public function deleteUser($id){
        User::where('id',$id)->delete();
        return response()->json(['status'=>200,'message'=>'User deleted successfully']);
    }

    public function updateUser(Request $req,$id){
        $validate = Validator::make($req->all(),[
            "name"=>'required',
            'email'=>'required',
        ]);
        if($validate->fails()){
            return response()->json($validate->errors());
        }
        $user = User::find($id);
        $user->name = $req->name;
        $user->email = $req->email;
        $user->save();
        return response()->json(['status'=>200,'message'=>'User updated Successfully']);
    }
}
