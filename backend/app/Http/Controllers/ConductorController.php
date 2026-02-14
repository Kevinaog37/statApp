<?php

namespace App\Http\Controllers;

use App\Models\Conductor;
use Exception;
use Illuminate\Http\Request;

class ConductorController extends Controller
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
        $validate = $request->validate(
            [
                'usuario_id' => 'exists:usuario,id',
                'fecha_ingreso' => 'date',
                'estado' => 'integer'
            ]
        );

        try {
            $conductor = Conductor::create($validate);
            if ($conductor != null) {
                return $this->formatResponse($conductor, false, 'Conductor creado correctamente.', '', 201);
            } else {
                return $this->formatResponse('', false, 'Error: Conductor NO creado.', '', 401);
            }
        } catch (\Exception $e) {
            return $this->formatResponse('', true, 'Error: ' . $e->getMessage(), '', 401);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Conductor $conductor)
    {
        return $conductor;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conductor $conductor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Conductor $conductor)
    {
        $validate = $request->validate(
            ['fecha_ingreso' => 'date',
                    'estado' => 'integer'
            ]
        );

        try {
            $conductor->update($validate);
            return $this->formatResponse($conductor, false,"Actualizado correctamente.", '', 401);
        } catch (\Exception $e) {
            return $this->formatResponse(null, true, $e->getMessage(), '', 401);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conductor $conductor)
    {
        try {
            $conductor->delete();
            return $this->formatResponse($conductor, false, 'Conductor eliminado correctamente.', '', 201);
        } catch (Exception $e) {
            return $this->formatResponse(null, true, $e->getMessage(), '', 401);
        }
    }
}
