<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Importa la risorsa del paziente per includere i dettagli del paziente nella ricetta
class PazienteResource extends JsonResource
{
    // Questo metodo trasforma il modello del paziente in un array che sarà restituito come JSON
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'dati_anagrafici' => [
                'nome' => $this->nome_completo,
                'codice_fiscale' => $this->codice_fiscale,
                'nascita' => $this->data_nascita,
            ],
            // Carica le ricette solo se richiesto nel Controller con load('ricette')
            'elenco_ricette' => RicettaResource::collection($this->whenLoaded('ricette')),
            'creato_il' => $this->created_at?->format('d/m/Y'),
        ];
    }
}

