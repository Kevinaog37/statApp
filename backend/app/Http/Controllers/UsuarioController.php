<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function show(Request $request)
    {
        try {
            $usuario = Usuario::find($request->input('id'));
            return response()->json([$this->formatResponse($usuario, false, '', '')]);
        } catch (\Exception $e) {
            return response()->json([$this->formatResponse('', true, 'Error al buscar usuario.')]);
        }
    }

    public function showByFilter(Request $request)
    {
        try {
            $usuario = Usuario::where('numero_documento', 'like', $request->input('numero_documento'));
            return response()->json([$this->formatResponse($usuario, false, '', '')]);
        } catch (\Exception $e) {
            return response()->json([$this->formatResponse('', true, 'Error al buscar usuario.')]);
        }
    }

    public function destroy(Usuario $usuario)
    {
        try {
            $usuario->delete();
            return response()->json([$this->formatResponse('', false, 'Eliminado correctamente', '')]);
        } catch (\Exception $e) {
            return response()->json([$this->formatResponse('', false, $e->getMessage(), '')]);
        }
    }

    public function destroyByFilter(Request $request)
    {
        try {
            $usuario = Usuario::where('numero_documento', '=', $request->input('numero_documento'))->first();
            if ($usuario != null) {
                $usuario->delete();
                return $this->formatResponse($usuario, false, 'Eliminado correctamente.', '');
            }else{
                return $this->formatResponse($usuario, true, 'Usuario no encontrado.', '');
            }
        } catch (\Exception $e) {
            return response()->json([$this->formatResponse(null, true, $e->getMessage(), '')]);
        }
    }
}