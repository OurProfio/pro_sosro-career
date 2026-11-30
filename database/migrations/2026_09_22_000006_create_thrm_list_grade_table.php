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
        Schema::create('thrm_list_grade', function (Blueprint $table) {
            $table->integer('GRADE_ID')->primary();
            $table->string('GRADE_CODE', 20);
            $table->string('GRADE_LABEL', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thrm_list_grade');
    }
};
