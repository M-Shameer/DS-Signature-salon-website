<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Extra columns the customer website shows. Additive only, so it is safe on an existing database.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Bootstrap Icons name, e.g. "scissors" (home page category strip).
            $table->string('icon', 50)->nullable()->after('description');
        });

        Schema::table('services', function (Blueprint $table) {
            // One-line text for service cards (the long description is for the detail page).
            $table->string('summary', 160)->nullable()->after('description');
        });

        Schema::table('staff', function (Blueprint $table) {
            // e.g. "Senior Stylist" and "Cuts, colour, facials" on the team page.
            $table->string('role', 80)->nullable()->after('photo');
            $table->string('specialties', 255)->nullable()->after('bio');
        });
    }

    public function down(): void
    {
        Schema::table('categories', fn (Blueprint $table) => $table->dropColumn('icon'));
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn('summary'));
        Schema::table('staff', fn (Blueprint $table) => $table->dropColumn(['role', 'specialties']));
    }
};
