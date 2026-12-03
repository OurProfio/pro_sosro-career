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
        Schema::create('thrm_marital_status', function (Blueprint $table) {
            $table->integer('TYPE_CODE')->primary();
            $table->string('NAME_EN', 50);
            $table->string('NAME_ID', 50);
            $table->string('TABLE_NAME', 50)->default('THRMMaritalStatus');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thrm_marital_status');
    }
};
