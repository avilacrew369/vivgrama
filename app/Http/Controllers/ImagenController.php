<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;



class ImagenController extends Controller
{
    public function store(Request $request)
    {
       $imagen = $request->file('file');

       $nombreImagen = Str::uuid() . '.' . $imagen->extension();

        $ImagenServidor = Image::read($imagen);
        $ImagenServidor->resize(1000, 1000);

        $imagenPath = public_path('uploads') . '/' . $nombreImagen;
        $ImagenServidor->save($imagenPath);

       return response()->json([ 'imagen' => $nombreImagen ]);
    }
}
