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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('brand');        // marque
            $table->string('model');        // modèle
            $table->string('type');         // économique, SUV, utilitaire, luxe
            $table->decimal('price_per_day', 8, 2);
            $table->string('transmission'); // manuelle, automatique
            $table->integer('seats');       // nombre de places
            $table->boolean('available')->default(true);
            $table->text('description')->nullable();
            $table->string('image')->nullable(); // chemin de la photo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
