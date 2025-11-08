@extends('layouts.app')

@section('titulo')
    {{ $post->titulo }}
@endsection

@section('contenido')
    <div class="container mx-auto flex justify-center mt-10">
        <div class="md:w-8/12 lg:w-6/12 bg-white shadow p-5">
            <img src="{{ asset('uploads') . '/' . $post->imagen}}" alt="imagen del pòst {{ $post->titulo}}" >
            <div class="p-3">
                <p> 0 Likes</p>
            </div>
            <div>
                <p class="font-bold">{{ $post->user->username}}</p>
                <p class="text-sm text-gray-500">
                    {{ $post->created_at->diffForHumans() }}
                </p>
                <p class="mt-5">
                    {{ $post->descripcion }}
            </div>
        </div>
        <div class="md:w-1/2 p-5" >
            <div class="bg-white shadow p-5">
            @auth
                
           
            <p class="font-bold text-xl text-center mb-4  " >Agrega un nuevo Comentario</p>
            @if(session('mensaje'))
                <div class="bg-green-500 text-white my-2 rounded-lg text-sm p-2 text-center">
                    {{ session('mensaje') }}
                </div>
            @endif
            <form action="{{ route('comentarios.store', ['post' => $post, 'user' => $user]) }}" method="POST">
                @csrf
                 <div class="mb-5">
                    <label for="comentario" class="mb-2 block uppercase text-gray-500 font-bold">
                           Añade un Comentario
                    </label>
                    <textarea 
                        id="comentario"
                        name="comentario"
                        placeholder="Agrega un nuevo comentario"
                        class="border p-3 w-full rounded-lg @error('name') border-red-500 @enderror"
                    ></textarea>

                    @error('comentario')
                        <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center"> </p>
                    @enderror
                <div>
                 <input
                    type="submit"
                    value="Comentar"
                    class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg" >
                </div>
            </form>
        </div>
         @endauth
        </div>
    </div>
            
@endsection