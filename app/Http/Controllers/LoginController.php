<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Sanctum\HasApiTokens;

class LoginController extends Controller
{
    //
    public function index()
    {
        return view('auth.login');
    }
    public function store()
    {
        // Validacion
        $this->validate(request(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
        // Autenticacion
        if (auth()->attempt(request(['email', 'password']))) {
           
            // Redireccionar
            return redirect()->route('post.index', auth()->user()->username);
        }else {
            // Redireccionar
            return back()->with('mensaje', 'Error al autenticar');
        }
    
    }    
}