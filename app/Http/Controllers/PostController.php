<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index(){
        $posts = Post::all();
        return view('index' , compact('posts'));
    }
    
    public function news(){
        $posts = Post::all();
        return view('news' , compact('posts'));
    }

    public function addNewPostGet(){
        return view('news.add-news');
    }

    public function addNewNews(Request $request){
        $request->validate([
            'title' => 'required|min:5',
            'description' => 'required|min:15'
        ]);

        $newPost = Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Auth::user()->id
        ]);

        $path = null;
        if($request->hasFile('image')){
            $path = $request->file('image')->store('images','public');
        }

        $images = new Image();
        $images->path = $path;
        $images->imageable_id = $newPost->id;
        $images->imageable_type = Post::class;
        $images->save();

        return redirect()->route('news')->with('success' , 'خبر جدید موفقانه ثبت شد');
    }

    public function about(){
        return view('about');
    }
}
