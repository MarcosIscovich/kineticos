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
            if (!Schema::hasColumn('tenants', 'bg_color')) {
                $table->string('bg_color', 20)->default('#090D16');
            }
            if (!Schema::hasColumn('tenants', 'surface_color')) {
                $table->string('surface_color', 20)->default('#111827');
            }
            if (!Schema::hasColumn('tenants', 'accent_color')) {
                $table->string('accent_color', 20)->default('#10B981');
            }
            if (!Schema::hasColumn('tenants', 'logo_url')) {
                $table->text('logo_url')->nullable();
            }
            if (!Schema::hasColumn('tenants', 'has_public_landing')) {
                $table->boolean('has_public_landing')->default(false);
            }
            if (!Schema::hasColumn('tenants', 'ai_injury_suggestions_enabled')) {
                $table->boolean('ai_injury_suggestions_enabled')->default(true);
            }
        });

        DB::table('tenants')
            ->where('slug', 'en-movimiento')
            ->update([
                'bg_color' => '#000000',
                'surface_color' => '#141414',
                'primary_color' => '#FF6B00',
                'accent_color' => '#10B981',
                'has_public_landing' => true,
            ]);
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'bg_color',
                'surface_color',
                'accent_color',
                'logo_url',
                'has_public_landing',
                'ai_injury_suggestions_enabled',
            ]);
        });
    }
};
