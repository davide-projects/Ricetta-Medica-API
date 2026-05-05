<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Paziente extends Model
{

    // Il nome della tabella associata a questo modello è 'pazienti'
    protected $table = 'pazienti';


    use HasFactory, SoftDeletes;
    protected $fillable = ['nome_completo', 'codice_fiscale', 'data_nascita'];

    public function ricette(): HasMany
    {
        return $this->hasMany(Ricetta::class);
    }

    // Override del metodo getRouteKeyName per utilizzare 'id' come chiave di routing
    public function getRouteKeyName()
    {
        return 'id';

    }
}
