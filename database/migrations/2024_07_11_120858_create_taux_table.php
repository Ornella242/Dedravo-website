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
        Schema::create('taux', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->integer('montant');
            $table->string('signe');
            $table->integer('montantTaux')->nullable();
            $table->string('taux')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taux');
    }
};
