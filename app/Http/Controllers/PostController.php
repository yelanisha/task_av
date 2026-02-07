<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        //dd($user);
        $post = Post::find(1)->load('likes');
        //dd($post);
        $posts = Post::all();
        return view('welcome', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Post::create([
            'image' => $request->file('image')->store('upload', 'public'),
            'text' => $request->text,
            'user_id' => $request->user_id,
        ]);
        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $post->update([
            'image' => $request->file('image')->store('upload', 'public'),
            'text' => $request->text,
            'user_id' => $request->user_id,
        ]);
        return redirect()->route('posts.index');
    }
    public function like(Post $post, Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($post->likedByUser($user->id)) {
                $post->likes()->where('user_id', $user->id)->delete();
            } else {
                $post->likes()->create(['user_id' => $user->id, 'post_id' => $post->id]);
            }
        }
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->back();
    }

    public function addLike(Request $request)
    {
        //dd($request->post_id);
       /* Like::create([
            'post_id' => 1,
            'user_id' => 1
        ]);*/

        $post = Post::find($request->post_id)->load('likes');
        //$post->likes()->toggle([Auth::user()->id]);
        $post->makeLikes(Auth::user()->id, $post->id);
        /*foreach($post->likes as $like)
        {
            //dd($like->user_id);
            if($like->user_id == Auth::user()->id)
            {
                $post->likes()->detach($like->id);

                return redirect()->back();
            }
        }

        $post->likes()->attach($like->id); */
        return redirect()->back();   
    }
}
