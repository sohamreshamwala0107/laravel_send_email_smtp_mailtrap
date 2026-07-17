<?php

use Illuminate\Support\Facades\Route;
use App\Mail\DemoEmail;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/send-mail',function(){
    $toEmail = 'scr0786@gmail.com';
    $title = 'Welcome Mail from Soham Reshamwala';
    $body = 'This email is send for testing purpose only.';

    try{
        Mail::to($toEmail)->send(new DemoEmail($title,$body));
        return response()->json(['status'=>'Success','message'=>'Email sent successfully!']);

    }catch(\Exception $e){
        return response()->json(['status'=>'Failed','error'=>$e->getMessage()]);

    }
}

);