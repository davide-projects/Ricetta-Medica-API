<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


// Questa Factory viene utilizzata per generare dati di test per il modello Paziente, creando pazienti
class PazienteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome_completo' => $this->faker->name(),
            'codice_fiscale' => $this->faker->unique()->regexify('[A-Z]{6}[0-9]{2}[A-Z][0-9]{2}[A-Z][0-9]{3}[A-Z]'),
            'data_nascita' => $this->faker->date('Y-m-d', '-20 years'), // Almeno ventenni
        ];
    }
}
