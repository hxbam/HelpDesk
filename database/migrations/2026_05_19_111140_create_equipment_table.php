<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('model');               // Modèle de l'équipement
            $table->string('serial_number')->unique(); // Numéro de série unique
            $table->string('room');                 // Salle / Emplacement
            $table->date('last_maintenance')->nullable(); // Dernière maintenance
            $table->string('qr_code')->unique();    // Code du QR collé sur l'équipement
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};