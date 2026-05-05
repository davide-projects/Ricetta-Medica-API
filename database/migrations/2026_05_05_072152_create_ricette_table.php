<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $tableName = 'ricette';

    
    public function up(): void {
    Schema::create('ricette', function (Blueprint $table) {
        $table->id();
        $table->foreignId('paziente_id')->constrained('pazienti')->cascadeOnDelete();
        $table->string('codice_ricetta')->unique(); // Es: NR-12345
        $table->string('farmaco');
        $table->integer('dosaggio'); // es. numero di scatole
        $table->string('medico_prescrittore');
        $table->softDeletes();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ricette');
    }
};
