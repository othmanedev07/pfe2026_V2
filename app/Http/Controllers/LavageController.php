<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Hash;




class LavageController extends Controller
{

    public function login()
    {
        return view("cnx");
    }
    public function do_login(Request $request)
    {
        /*           dd($request->all());
         */
        $credentials = $request->only("email", "password");
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/page2'); // redirection après login
        }
        
        return back()->withErrors(
            ['email' => 'Email ou mot de passe invalide']
        )->onlyInput('email');
    }

    public function form_inscription()
    {
        return view('inscription');
    }

    public function do_inscription(RegisterRequest $request)
    {

        User::create([
            "nom" => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            "telephone" => $request->telephone,
            'role' => 'client'
        ]);

        return redirect()->intended('/page2');

    }


}