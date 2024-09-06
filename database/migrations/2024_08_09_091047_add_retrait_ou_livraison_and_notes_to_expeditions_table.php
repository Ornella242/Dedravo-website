<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('expeditions', function (Blueprint $table) {
            $table->string('retraitOuLivraison')->nullable()->after('statut');
            $table->longText('notes')->nullable()->after('retraitOuLivraison');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('expeditions', function (Blueprint $table) {
            $table->dropColumn('retraitOuLivraison');
            $table->dropColumn('notes');
        });
    }
};
