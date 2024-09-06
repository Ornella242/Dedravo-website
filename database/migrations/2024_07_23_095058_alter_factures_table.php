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
        Schema::table('factures', function (Blueprint $table) {
            $table->unsignedBigInteger('commande_id')->nullable()->change();
            $table->unsignedBigInteger('expedition_id')->nullable()->after('commande_id');
            $table->foreign('expedition_id')->references('id')->on('expeditions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            // Rendre commande_id non nullable
            $table->unsignedBigInteger('commande_id')->nullable(false)->change();

            // Supprimer la clé étrangère et la colonne expedition_id
            $table->dropForeign(['expedition_id']);
            $table->dropColumn('expedition_id');
        });
    }
};