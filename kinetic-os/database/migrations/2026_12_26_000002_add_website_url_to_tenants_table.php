<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (!Schema::hasColumn('tenants', 'website_url')) {
                $table->string('website_url', 255)->nullable();
            }
        });

        DB::table('tenants')
            ->where('slug', 'en-movimiento')
            ->update([
                'website_url' => 'https://enmovimiento-gym.netlify.app',
            ]);
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn('website_url');
        });
    }
};
