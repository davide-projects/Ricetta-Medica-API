<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paziente;
use App\Http\Requests\PazienteRequest;
use App\Http\Resources\PazienteResource;
use Illuminate\Http\Request;


// Controller per gestire le operazioni CRUD sui pazienti

class PazienteController extends Controller
{
    // GET /api/pazienti
    public function index()
    {
        // Recupera tutti i pazienti con le loro ricette (eager loading)
        return PazienteResource::collection(Paziente::with('ricette')->get());
    }

    // POST /api/pazienti
    public function store(PazienteRequest $request)
    {
        $paziente = Paziente::create($request->validated());
        return new PazienteResource($paziente);
    }


    // GET /api/pazienti/{id}
    public function show($id)
    {
        $paziente = Paziente::findOrFail($id);
        return new PazienteResource($paziente->load('ricette'));
    }


    // PUT/PATCH /api/pazienti/{id}
    public function update(Request $request, $id)
    {
        $paziente = Paziente::findOrFail($id);

        $data = $request->validate([
            'nome_completo' => 'sometimes|string|max:255',
            'codice_fiscale' => 'sometimes|string|size:16|unique:pazienti,codice_fiscale,' . $id,
            'data_nascita' => 'sometimes|date|before:today',
        ]);

        $paziente->update($data);
        return new PazienteResource($paziente);
    }
    
    // DELETE /api/pazienti/{id}
    public function destroy($id)
    {
        $paziente = Paziente::findOrFail($id);
        $paziente->delete();
        return response()->json(['message' => 'Paziente rimosso logicamente'], 200);
    }
}
