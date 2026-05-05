<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ricetta;
use App\Http\Requests\RicettaRequest;
use App\Http\Resources\RicettaResource;
use Illuminate\Http\Request;

// Controller per gestire le operazioni CRUD sulle ricette

class RicettaController extends Controller
{
    // GET /api/ricette
    public function index()
    {
        // Recupera tutte le ricette con i dati del paziente associato
        return RicettaResource::collection(Ricetta::with('paziente')->get());
    }

    // POST /api/ricette
    public function store(RicettaRequest $request)
    {
        // Creiamo la ricetta con i dati validati
        $ricetta = Ricetta::create($request->validated());

        // Carichiamo la relazione per vederla nel JSON di risposta
        $ricetta->load('paziente');

        // Trasformiamo in Resource e forziamo lo status 201
        return (new RicettaResource($ricetta))
            ->response()
            ->setStatusCode(201);
    }

    // GET /api/ricette/{id}
    public function show(Ricetta $ricetta)
    {
        return new RicettaResource($ricetta->load('paziente'));
    }

    // PUT/PATCH /api/ricette/{id}
    // PUT/PATCH /api/ricette/{id}
    public function update(Request $request, $id)
    {
        $ricetta = Ricetta::findOrFail($id);

        $data = $request->validate([
            'paziente_id' => 'sometimes|exists:pazientes,id',
            'codice_ricetta' => 'sometimes|string|unique:ricette,codice_ricetta,' . $id,
            'farmaco' => 'sometimes|string',
            'dosaggio' => 'sometimes|integer|min:1',
            'medico_prescrittore' => 'sometimes|string'
        ]);

        $ricetta->update($data);
        return new RicettaResource($ricetta->load('paziente'));
    }

    // DELETE /api/ricette/{id}
    public function destroy($id) // Usiamo l'ID invece del modello
    {
        // Cerchiamo la ricetta
        $ricetta = Ricetta::find($id);

        // Se non esiste, restituiamo un errore chiaro
        if (!$ricetta) {
            return response()->json([
                'message' => "La ricetta con ID {$id} non esiste nel database."
            ], 404);
        }

        // Se esiste, la cancelliamo (Soft Delete)
        $ricetta->delete();

        return response()->json([
            'message' => 'Ricetta rimossa logicamente con successo',
            'id' => $id
        ], 200);
    }
}
