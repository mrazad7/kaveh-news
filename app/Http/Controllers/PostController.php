<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Image;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index(){
        $posts = Post::orderBy('veiw_count','desc')->take(5)->get();
        return view('index' , compact('posts'));
    }
    
    public function news(){
        $posts = Post::orderBy('created_at','desc')->paginate(9);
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

     public function single($id){
        $otherPosts = Post::orderBy('veiw_count', 'desc')->take(7)->get();
        $post = Post::findOrFail($id);
        $comments = Comment::where('post_id',$id)->get();
        $commentCount = Comment::where('post_id',$id)->count();
        $post->increment('veiw_count');
        return view('news.single', compact('post','otherPosts','comments','commentCount'));
    }
}
