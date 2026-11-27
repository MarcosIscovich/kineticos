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
        // 1. Ampliar Memberships con precio personalizado y notas de excepción
        Schema::table('memberships', function (Blueprint $table) {
            $table->decimal('custom_price', 10, 2)->nullable()->after('price'); // Monto especial acordado
            $table->string('exception_reason', 150)->nullable()->after('custom_price'); // Ej: "Tarifa congelada", "Familiar", "Beca parcial"
            $table->integer('due_day')->default(10)->after('payment_status'); // Día de vencimiento mensual (ej: día 10)
        });

        // 2. Nueva Tabla: Historial de Pagos Realizados
        Schema::create('payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('user_id');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method', 30)->default('transferencia'); // transferencia, efectivo, debito, mp
            $table->string('period_covered', 50); // Ej: "Noviembre 2026"
            $table->date('payment_date');
            $table->string('receipt_number', 50)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('received_by_id')->nullable(); // Admin o Staff que cobró
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('received_by_id')->references('id')->on('users')->onDelete('set null');
        });

        // 3. Nueva Tabla: Reconocimientos a Atletas (Muro de Logros)
        Schema::create('athlete_recognitions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('athlete_id')->nullable();
            $table->string('athlete_name', 100);
            $table->string('achievement_title', 150);
            $table->string('category', 50)->default('podio'); // podio, fuerza, superacion, constancia
            $table->date('achievement_date');
            $table->string('badge_label', 50)->default('🏆 Podio');
            $table->text('technical_description');
            $table->string('image_url', 255)->nullable();
            $table->boolean('is_featured')->default(true);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('athlete_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('athlete_recognitions');
        Schema::dropIfExists('payments');
        Schema::table('memberships', function (Blueprint $table) {
            $table->dropColumn(['custom_price', 'exception_reason', 'due_day']);
        });
    }
};
