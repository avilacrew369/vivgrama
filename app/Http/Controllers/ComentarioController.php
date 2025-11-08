<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    //
    public function store(Request $request, User $user, Post $post)
    {
       
        // Validar los datos del post
        $this->validate($request, [
            'comentario' => 'required|max:255',
            
        ]);
        // Guardar el post en la base de datos
        Comentario::create([
            'user_id' => auth()->user()->id,
            'post_id' => $post->id,
            'comentario' => $request->comentario,
            
        ]);
        // Redirigir al usuario a la página del post
        return back()->with('mensaje', 'Comentario guardado con éxito');
    }
}

        // Guardar el post en la base de datos
      
        