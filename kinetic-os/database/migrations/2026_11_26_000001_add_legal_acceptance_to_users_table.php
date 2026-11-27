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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'terms_accepted_at')) {
                $table->timestamp('terms_accepted_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('users', 'terms_version')) {
                $table->string('terms_version', 32)->nullable()->after('terms_accepted_at');
            }
            if (!Schema::hasColumn('users', 'medical_waiver_accepted')) {
                $table->boolean('medical_waiver_accepted')->default(false)->after('terms_version');
            }
            if (!Schema::hasColumn('users', 'legal_accepted_ip')) {
                $table->string('legal_accepted_ip', 45)->nullable()->after('medical_waiver_accepted');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'terms_accepted_at',
                'terms_version',
                'medical_waiver_accepted',
                'legal_accepted_ip',
            ]);
        });
    }
};
