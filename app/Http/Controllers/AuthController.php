<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function login(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', 'exists:users'],
            'password' => ['required'],
        ], [
            'email.required' => 'Por favor ingrese su dirección de correo electrónico.',
            'email.email' => 'Por favor, introduce una dirección de correo electrónico válida.',
            'email.exists' => 'Este correo electrónico no existe en nuestros registros.',
            'password.required' => 'Por favor ingrese su contraseña.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        if (\Auth::attempt(array('email' => $validated['email'], 'password' => $validated['password']))) {

            $user = Auth::user();

            // $JWT = $request->user()->createToken("API Token")->plainTextToken;

            session([
                'user'=>$user,
                // 'token_user'=>$JWT
            ]);

            $routeRedirect = "dashboard";

            return redirect()->route($routeRedirect);

        } else {
            $validator->errors()->add(
                'password', 'La contraseña no coincide con el nombre de usuario'
            );
            return redirect()->back()->withErrors($validator)->withInput();
        }
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        auth()->logout();

        return redirect()->route('index');
    }

}
