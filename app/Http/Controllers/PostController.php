<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class PostController extends Controller
{
    public function __construct()
    {
      
        $this->middleware('auth')->except('show', 'index');
    }

    public function index(User $user)
    {   
        $posts = Post::where('user_id', $user->id)->paginate(3);
       
       return view('layouts.dashboard', [
             'user' => $user,
                'posts' => $posts,
       ] );
    }

    public function create()
    {
       return view('post.create');
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'titulo' => 'required|max:255',
            'descripcion' => 'required',
            'imagen' => 'required'
        ]);

      

         // Post::create([
        //     'titulo' => $request->titulo,
        //     'descripcion' => $request->descripcion,
        //     'imagen' => $request->imagen,
        //     'user_id' => auth()->user()->id
        // ]);

         // Otra forma
         //$post = new Post;
         //$post->titulo = $request->titulo;
         //$post->descripcion = $request->descripcion;
         //$post->imagen = $request->imagen;
         //$post->user_id = auth()->user()->id;
         //$post->save(); 

         $request->user()->posts()->create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'imagen' => $request->imagen,
            'user_id' => auth()->user()->id
        ]);

       

        return redirect()->route('post.index', auth()->user()->username);
    }

    public function show(User $user,  Post $post)
    {
        return view('post.show', [
            'post' => $post,
            'user' => $user
        ]);
    }
    public function destroy(Post $post)
    {
       
        $this->authorize('delete', $post);  
        $post->delete();
        // Eliminar la imagen del post
        $imqagen_path = public_path('uploads/' . $post->imagen); 
        if(File::exists($imqagen_path)){
            unlink($imqagen_path);
        }
        return redirect()->route('post.index', auth()->user()->username);

    }
}