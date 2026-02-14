<?php

namespace App\Http\Controllers;

use App\Models\Aprendiz;
use Illuminate\Http\Request;

class AprendizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validate = $request->validate([
                'usuario_id' => 'exists:usuario,id',
                'fecha_ingreso' => 'date',
                'categoria' => 'integer|max:11',
                'estado' => 'integer'
            ]);
            $aprendiz = Aprendiz::create($validate);
            return $this->formatResponse($aprendiz, false, 'Aprendiz creado correctamente.', '' . 201);
        } catch (\Exception $e) {
            return $this->formatResponse(null, true, $e->getMessage(), '' . 201);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Aprendiz $aprendiz)
    {
        return $this->formatResponse($aprendiz, false, 'Aprendiz encontrado', '', 201);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aprendiz $aprendiz)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Aprendiz $aprendiz)
    {
        try {
            $validate = $request->validate([
                'usuario_id' => 'exists:usuario,id',
                'fecha_ingreso' => 'date',
                'categoria' => 'string|max:11',
                'estado' => 'integer'
            ]);
            $aprendiz->update($validate);
            return $this->formatResponse($aprendiz, false, 'Aprendiz actualizado correctamente.', '' . 201);
        } catch (\Exception $e) {
            return $this->formatResponse(null, true, $e->getMessage(), '' . 201);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Aprendiz $aprendiz)
    {
        //
    }
}
