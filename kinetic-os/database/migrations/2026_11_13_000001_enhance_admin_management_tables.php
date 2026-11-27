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
        // 1. Ampliar Tenants con modalidad de aforo, plan y dirección
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('city', 100)->default('Santa Rosa de Calamuchita, Córdoba')->after('location');
            $table->string('address', 150)->default('Mariano Moreno 26')->after('city');
            $table->string('capacity_type', 20)->default('fixed')->after('hourly_capacity_max'); // 'fixed' o 'unlimited'
            $table->string('plan_name', 50)->default('Pro Multi-Tenant')->after('capacity_type');
            $table->string('status', 20)->default('Activo')->after('plan_name');
        });

        // 2. Ampliar Users con apodo, contactos de emergencia y normalizar roles
        Schema::table('users', function (Blueprint $table) {
            $table->string('nickname', 50)->nullable()->after('name');
            $table->string('emergency_contact_name', 100)->nullable()->after('phone');
            $table->string('emergency_contact_phone', 30)->nullable()->after('emergency_contact_name');
        });

        // 3. Ampliar Turn Reservations con soporte para turnos fijos semanales
        Schema::table('turn_reservations', function (Blueprint $table) {
            $table->boolean('is_recurring')->default(false)->after('status');
            $table->string('recurring_pattern', 100)->nullable()->after('is_recurring'); // ej: "Todos los Martes 17:00 hs"
            $table->string('check_in_status', 30)->default('pendiente')->after('recurring_pattern'); // 'presente', 'ausente', 'justificado'
        });

        // 4. Nueva Tabla: Avisos & Novedades del Gimnasio (Novedades & Comunicación)
        Schema::create('gym_notices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('author_id');
            $table->string('title', 150);
            $table->text('body');
            $table->string('category', 30)->default('general'); // general, horarios, evento, mantenimiento
            $table->string('duration_type', 30)->default('48hs'); // 12hs, 24hs, 48hs, 7dias, permanente
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('author_id')->references('id')->on('users')->onDelete('cascade');
        });

        // 5. Nueva Tabla: Membresías & Cuotas de Socios (Gestión Económica / Administrativa)
        Schema::create('memberships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('user_id');
            $table->string('plan_name', 100)->default('Entrenamiento Personalizado 3 Días/Semana');
            $table->decimal('price', 10, 2)->default(35000.00);
            $table->string('payment_status', 30)->default('al_dia'); // al_dia, por_vencer, vencido, becado
            $table->date('starts_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->date('last_payment_date')->nullable();
            $table->string('payment_method', 30)->default('transferencia'); // transferencia, efectivo, debito
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('memberships');
        Schema::dropIfExists('gym_notices');
        Schema::table('turn_reservations', function (Blueprint $table) {
            $table->dropColumn(['is_recurring', 'recurring_pattern', 'check_in_status']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nickname', 'emergency_contact_name', 'emergency_contact_phone']);
        });
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['city', 'address', 'capacity_type', 'plan_name', 'status']);
        });
    }
};
