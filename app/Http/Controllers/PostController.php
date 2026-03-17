<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;


class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::first()->get();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3',
            'contenu' => 'required|min:5',
            'lang' => 'required'
        ]);
    
        Post::create([
            'title' => $request->title,
            'contenu' => $request->contenu,
            'lang' => $request->lang,
            'user_id' => auth()->id()
        ]);
        
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $posts = Post::all();
        return view('posts.index', ['post' => $post, 'posts' => $posts, 'edit' => 'ok']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|min:3',
            'contenu' => 'required|min:5',
            'lang' => 'required',
        ]);
        $post->update([
            'title' => $request->title,
            'contenu' => $request->contenu,
            'lang' => $request->lang,
        ]);
        return redirect()->route('posts.index', $post->id)->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', "L'article était supprimé avec le success!");
    }
}
