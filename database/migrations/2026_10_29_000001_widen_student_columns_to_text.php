<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Users list several students in one field (names and Apogée numbers), which overflowed
 * VARCHAR(255) with "Data too long". Widening to TEXT keeps every existing value.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resultat_etudiants', function (Blueprint $table) {
            $table->text('NomPrenom')->change();
            $table->text('NumApogee')->nullable()->change();
        });

        Schema::table('suppression_note_etudiants', function (Blueprint $table) {
            $table->text('NomPrenom')->change();
            $table->text('NumApogee')->change();
        });
    }

    /**
     * In MySQL strict mode this fails (instead of truncating) if a value is longer than
     * 255 characters, so rolling back never silently loses data.
     */
    public function down(): void
    {
        Schema::table('resultat_etudiants', function (Blueprint $table) {
            $table->string('NomPrenom')->change();
            $table->string('NumApogee')->nullable()->change();
        });

        Schema::table('suppression_note_etudiants', function (Blueprint $table) {
            $table->string('NomPrenom')->change();
            $table->string('NumApogee')->change();
        });
    }
};
