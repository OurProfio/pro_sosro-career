<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            if (! Schema::hasColumn('applicants', 'bank_code')) {
                $table->string('bank_code', 20)->default('BCA')->after('previous_applied_year');
            }
            if (! Schema::hasColumn('applicants', 'bank_account')) {
                $table->string('bank_account', 50)->nullable()->after('bank_code');
            }
            if (! Schema::hasColumn('applicants', 'account_name')) {
                $table->string('account_name', 100)->nullable()->after('bank_account');
            }
        });
    }

    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropColumn(['bank_code', 'bank_account', 'account_name']);
        });
    }
};
