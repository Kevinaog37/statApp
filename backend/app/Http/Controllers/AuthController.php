<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required'
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario || !Hash::check($request->contraseña, $usuario->contraseña)) {
            return response()->json($this->formatResponse($usuario, true, "Credenciales incorrectos.", ""), 401);
        }

        $token = $usuario->createToken('token_api')->plainTextToken;

        return
            $this->formatResponse(
                [
                    'usuario' => $usuario,
                    'token' => $token
                ],
                false,
                "Login exitoso con cambios.",
                "")       ;
    }

    public function register(Request $request)
    {
        $request->headers->set('Accept', 'application/json');
        
        $validate = $request->validate(
        [
            'nombre'            => 'required|string|max:100',
            'apellido'          => 'required|string|max:100',
            'contraseña'        => 'required|string|min:8',
            'tipo_documento'    => 'required|string|max:20',
            'numero_documento'  => 'required|numeric|digits_between:6,15|unique:usuario,numero_documento',
            'tipo'              => 'required|string|in:1,2,3',
            'fecha_nacimiento'  => 'required|date|before:today',
            'estado'            => 'required|string|in:1,2',
            'fecha_creacion'    => 'nullable|date',
            'correo'            => 'required|email|unique:usuario,correo',
        ], ['correo' => 'El correo ya existe.', 'contraseña' => 'La contraseña no cumple con los parámetros.']);

        $validate['contraseña'] = bcrypt($request->contraseña);

        try{
            $response = Usuario::create($validate);
            return $this->formatResponse('',false, 'Usuario creado correctamente', '', 201);
        }catch(\Exception $e){
            return $this->formatResponse('',true, $e->getMessage(), '', 401);
        }
    }

    public function logout(Request $request)
    {
        // Revoca el token que se está usando en esta petición
        $request->user()->currentAccessToken()->delete();

        return $this->formatResponse('',false,'Sesión cerrada correctamente.', '', 201);
    }
}
