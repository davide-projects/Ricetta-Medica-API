<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


// Questa classe PazienteRequest estende FormRequest e viene utilizzata per gestire la validazione delle richieste HTTP relative ai pazienti. Contiene regole di validazione per i campi necessari alla creazione o aggiornamento di un paziente
class PazienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ricordati di impostare a true!
    }

    // Se stiamo aggiornando, escludiamo l'ID corrente dal controllo unique del codice fiscale
    public function rules(): array
    {
        // Se stiamo aggiornando, escludiamo l'ID corrente dal controllo unique del codice fiscale
        $pazienteId = $this->route('paziente') ? $this->route('paziente')->id : null;

        return [
            'nome_completo' => 'required|string|max:255',
            'codice_fiscale' => 'required|string|size:16|unique:pazienti,codice_fiscale,' . $pazienteId,
            'data_nascita' => 'required|date|before:today',
        ];
    }
}
