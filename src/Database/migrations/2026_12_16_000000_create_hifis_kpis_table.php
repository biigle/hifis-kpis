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
        Schema::create('hifis_kpis', function (Blueprint $table) {
            $table->timestamp('date');
            $table->string('type');
            $table->double('value');

            // Date first so the index can be used to query all values since a date.
            $table->unique(['date', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hifis_kpis');
    }
};
