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
        Schema::create('expeditions', function (Blueprint $table) {
            $table->id();
            $table->string('numero_expedition');
            $table->string('numeroColis');
            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->string('depart');
            $table->string('destination');
            $table->string('descriptionProduit');
            $table->decimal('montantExpedition', 10, 2);
            $table->date('dateDepot');
            $table->date('dateEnvoi')->nullable();
            $table->date('dateArriver')->nullable();
            $table->date('dateReception')->nullable();
            $table->string('qrCode')->nullable();
            $table->string('numeroPiece')->nullable();
            $table->string('signature')->nullable();
            $table->decimal('poids', 8, 2);
            $table->string('statut')->default('En attente');
            $table->unsignedBigInteger('user_id')->nullable(); // Add the user_id column
            $table->unsignedBigInteger('piece_id')->nullable(); // Add the piece_id column
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('piece_id')->references('id')->on('pieces_identite')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expeditions');
    }
};
