<?php

namespace Database\Factories;

use App\Models\Ricetta;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Paziente;

// Questa Factory viene utilizzata per generare dati di test per il modello Ricetta, creando ricette fittizie associate a pazienti fittizi.

/**
 * @extends Factory<Ricetta>
 */
class RicettaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
    return [
        'paziente_id' => Paziente::factory(),
        'codice_ricetta' => $this->faker->unique()->bothify('??-#####'),
        'farmaco' => $this->faker->word(),
        'dosaggio' => $this->faker->numberBetween(1, 3),
        'medico_prescrittore' => 'Dr. ' . $this->faker->lastName(),
    ];
}
}
