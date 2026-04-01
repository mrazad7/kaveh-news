<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\User;
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function getSignUp(){
        return view('auth.sign-up');
    }

     public function getSignIn(){
        return view('auth.sign-in');
    }

    public function signUp(Request $request){
        // dd($request->all());

        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'confirmed|min:2',
            'image' => 'required|image'
        ]);
        
        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $path = null;
        if($request->hasFile('image')){
            $path = $request->file('image')->store('images','public');
        }

        $images = new Image();
        $images->path = $path;
        $images->imageable_id = $newUser->id;
        $images->imageable_type = User::class;
        $images->save();

        return redirect()->route('getSignIn')->with('success' ,'تبریک! حساب شما با موفقیت ایجاد شد');
    }

    public function signIn(Request $request){
        // dd($request->all());
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        $user = User::where('email' , $request->email)->first();

        if(!$user){
            return redirect()->back()->with('error' , 'کاربر با این ایمیل موجود نیست');
        }

        if(!Hash::check($request->password , $user->password)){
            return redirect()->back()->with('error' , 'رمز عبور درست نمیباشد!');
        }
        Auth::login($user);

        return redirect()->route('index')->with('success' , "   خوش آمدید!" );
    }

    public function signOut(){
        Auth::logout();
        return redirect()->back()->with('success2', 'از حساب خارج شدید');
    }
}
