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
        Schema::table('team_members', function (Blueprint $table) {
            $table->date('ordination_date')->nullable()->after('email');
            $table->date('retirement_date')->nullable()->after('ordination_date');
            $table->string('status')->default('aktif')->after('retirement_date'); // aktif, pensiun, tidak_aktif
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn(['ordination_date', 'retirement_date', 'status']);
        });
    }
};
