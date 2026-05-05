<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ricetta extends Model
{

    // Il nome della tabella associata a questo modello è 'ricette'
    protected $table = 'ricette';

    use HasFactory, SoftDeletes;
    protected $fillable = [
        'paziente_id',
        'codice_ricetta',
        'farmaco',
        'dosaggio',
        'medico_prescrittore'
    ];

    public function paziente(): BelongsTo
    {
        return $this->belongsTo(Paziente::class);
    }

    // Override del metodo resolveRouteBinding per includere i record soft-deleted
    public function resolveRouteBinding($value, $field = null)
{
    return $this->withTrashed()->findOrFail($value);
}
}
