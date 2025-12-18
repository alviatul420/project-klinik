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
        Schema::table('medical_records', function (Blueprint $table) {
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();
            $table->date('record_date')->nullable();
            $table->text('keluhan')->nullable();
            $table->text('notes')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropColumn(['diagnosis', 'treatment', 'record_date', 'keluhan', 'notes']);
        });
    }
};
