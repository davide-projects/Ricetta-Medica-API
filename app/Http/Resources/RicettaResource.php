<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RicettaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codice' => $this->codice_ricetta,
            'farmaco' => $this->farmaco,
            'quantita' => $this->dosaggio,
            // Usiamo ?-> per evitare errori se il paziente non è caricato o è null
            'paziente' => $this->paziente?->nome_completo,
            // Questo è il modo corretto di Laravel per le relazioni nelle Resource
            'dettaglio_paziente' => new PazienteResource($this->whenLoaded('paziente')),
        ];
    }
}
