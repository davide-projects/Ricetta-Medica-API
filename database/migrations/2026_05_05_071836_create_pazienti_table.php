<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {


    protected $tableName = 'pazienti';

    // Questa migrazione crea la tabella 'pazienti' con i campi necessari per memorizzare le informazioni dei pazienti
    public function up(): void
    {
        Schema::create('pazienti', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo');
            $table->string('codice_fiscale', 16)->unique();
            $table->date('data_nascita');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pazienti');
    }
};
