<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Some databases have the legacy resultat_verrouillage column and some do not.
 * Adding it everywhere (nullable) lets the code write it unconditionally.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('verrouillage_compte_apogees', 'resultat_verrouillage')) {
            return;
        }

        Schema::table('verrouillage_compte_apogees', function (Blueprint $table) {
            $table->text('resultat_verrouillage')->nullable()->after('motif_verrouillage');
        });
    }

    public function down(): void
    {
        // Nothing to undo: on databases where the column pre-existed it holds real data,
        // and it cannot be told apart from one this migration added.
    }
};
