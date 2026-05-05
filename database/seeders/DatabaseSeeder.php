<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


// Questa classe DatabaseSeeder viene utilizzata per popolare il database con dati di test. Nel metodo run(), viene creato un certo numero di pazienti, ognuno dei quali ha associate alcune ricette generate tramite le factory corrispondenti.

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */

    // Nel metodo run(), viene creato un certo numero di pazienti, ognuno dei quali ha associate alcune ricette generate tramite le factory corrispondenti.
    public function run(): void
    {
        \App\Models\Paziente::factory()
            ->count(10)
            ->has(\App\Models\Ricetta::factory()->count(3), 'ricette')
            ->create();
    }
}
