<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('applicant_families', function (Blueprint $table) {
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])
                ->nullable()
                ->after('status');
        });

        DB::table('applicant_families')
            ->where('status', 'divorced')
            ->update([
                'marital_status' => 'divorced',
                'status' => 'alive',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicant_families', function (Blueprint $table) {
            $table->dropColumn('marital_status');
        });
    }
};
