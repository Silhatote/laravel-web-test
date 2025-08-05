<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feriados;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FeriadosApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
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
                'nome' => 'required|string',
                'data' => 'required|date_format:d-m-Y'
            ]);

            $validate["data"] = Carbon::createFromFormat('d-m-Y', $validate["data"])->format("Y-m-d");

            $store = Feriados::create($validate);

            return response()->json([
                'mensagem' => 'Feriado criado com sucesso.',
                'data' => $store
            ], 201);
        } catch (\Throwable $th) {
            Log::error('Error: ' . $th->getMessage());
            return response()->json([
                'error' => "Falha durante a criação do feriado",
                'detalhes' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $data)
    {
        $feriado = Feriados::where("data", "=", Carbon::createFromFormat('d-m-Y', $data)->format("Y-m-d"))->first();

        if (!$feriado) {
            return response()->json([
                "error" => "Não foi encontrado feriado nesse dia"
            ], 404);
        }

        return response()->json($feriado);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
