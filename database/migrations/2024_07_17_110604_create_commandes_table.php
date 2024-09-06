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
        Schema::create('commandes', function (Blueprint $table) {
                $table->id();
                $table->string('numero_commande')->unique();
                $table->unsignedBigInteger('created_by');
                $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
                $table->unsignedBigInteger('user_id');
                $table->decimal('montantCommande', 10, 2);
                $table->decimal('commission', 10, 2);
                $table->date('dateCommande');
                $table->date('dateEnvoi')->nullable();
                $table->date('dateArriver')->nullable();
                $table->date('dateReception')->nullable();
                $table->string('qrCode')->nullable();
                $table->string('signature')->nullable();
                $table->unsignedBigInteger('piece_id')->nullable();
                $table->string('numeroPiece')->nullable();
                $table->string('numeroColis');
                $table->decimal('poids', 8, 2);
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('piece_id')->references('id')->on('pieces_identite')->onDelete('cascade');
            });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
