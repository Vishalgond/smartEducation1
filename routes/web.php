<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\ValidationController;
use App\Http\Middleware\AgeCheckMiddleware;

// Route::get('/', function () {
//     return "Hello World";
// })->middleware(AgeCheckMiddleware::class);

// Route::get('/welcome',function(){
//     return view('welcome');
// })->middleware(AgeCheckMiddleware::class);

// //View Route
// Route::middleware(AgeCheckMiddleware::class)->group(function(){
//     Route::view('/test','welcome');
//     Route::view('/hello-test','test.test',['name'=>'techsima']);
// });


// //Redirect route

// Route::redirect('/hello','/hello-test');//by default optional
// Route::get('/hello',function(){
//     return redirect('/hello-test');
// });

// Route::redirect('/hello','/hello-test',301);//permanent
// //Or
// Route::permanentRedirect('/hello1','/hello-test');

// //Required parameter route

// Route::get('/welcome1/{name}', function($n){
//     return "hello $n";
// });

// // Option parameter route
// Route::get('/welcome1/{name?}', function(){
//     return 'hello';
// });

// // Named Route

// Route::get('/hiiiiiiii',function(){
//     return "Hii Kya hal h";
// })->name('h');

// Route::view('/greeting','greeting');
// Route::view('/index','index');
// Route::view('/main','main');

// //Controller route


// Route::controller(UserController::class)->group(function(){
//     Route::get('/demo','demo');
//     Route::get('/how','hello');
//     Route::get('/ui','ui');
//     Route::get('/check-table','checkTable');
//     Route::match(['GET','POST'],'/upload','upload')->name('upload');
// });

// Route::controller(FormController::class)->group(function(){
//     Route::get('/form','design');
//     Route::post('/form-post','postData');
// });

Route::controller(ValidationController::class)->group(function(){
//     Route::match(['GET','POST'],'/validation','validation')->name('validate');
    Route::get('/get-data','getData')->name('get-data');
    Route::get('/delete-data/{id}','dataDelete')->name('delete-data');
    Route::match(['GET','POST'],'/edit-data/{id}','dataEdit')->name('edit-data');
});