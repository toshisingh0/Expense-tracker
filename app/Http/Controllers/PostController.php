<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Post;

class PostController extends Controller
{

    public function index(){

        return Inertia::render('Posts/Index',['posts'=> auth()->user()->posts()->latest()->get(),]);
    }

    public function store(Request $request){
      $data = $request->validate([
       'title' => 'required|string|max:255',
      ]);

      $request->user()->posts()->create($data);

      return redirect('/posts');
    }

    public function update(Request $request, Post $post){
        abort_unless($post->user_id === $request->user()->id,403);


        $data = $request->validate([
       'title' => 'required|string|max:255',
      ]);

        $post->update($data);

        return redirect('/posts');
    }

     public function destroy(Request $request, Post $post){
        abort_unless($post->user_id === $request->user()->id,403);


        $post->delete();

        return redirect('/posts');
    }
}
