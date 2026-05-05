<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

//Questa classe RicettaRequest estende FormRequest e viene utilizzata per gestire la validazione delle richieste HTTP relative alle ricette mediche. Contiene regole di validazione per i campi necessari alla creazione o aggiornamento di una ricetta

class RicettaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Permetti a chiunque di fare questa richiesta, puoi implementare logica di autorizzazione più complessa se necessario
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'paziente_id' => 'required|exists:pazienti,id',
            'codice_ricetta' => 'required|string|unique:ricette,codice_ricetta',
            'farmaco' => 'required|string|max:255',
            'dosaggio' => 'required|integer|min:1',
            'medico_prescrittore' => 'required|string'
        ];
    }
}
