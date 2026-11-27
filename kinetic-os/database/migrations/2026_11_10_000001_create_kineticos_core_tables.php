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
        // 1. Tenants (SaaS White-Label Multi-Tenant)
        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 50)->unique();
            $table->string('brand_name', 100);
            $table->string('legal_name', 150)->nullable();
            $table->string('cuit_cuil', 20)->nullable();
            $table->string('location', 255)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('alias_transfer', 50)->nullable();
            $table->integer('hourly_capacity_max')->default(12);
            $table->string('primary_color', 7)->default('#FF6B00');
            $table->timestamps();
        });

        // 2. Extend/Update Users table with Tenant & Roles
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('tenant_id')->nullable()->after('id');
            $table->string('dni', 20)->nullable()->after('tenant_id');
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('role', 20)->default('athlete')->after('phone'); // 'admin', 'coach', 'kinesiologist', 'athlete'
            $table->string('status', 20)->default('active')->after('role');
            $table->date('birthdate')->nullable()->after('status');
        });

        // 3. Medical Records (Kinesiology & Motor Screening 0-3)
        Schema::create('medical_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('user_id');
            $table->string('blood_type', 5)->nullable();
            $table->string('emergency_contact_name', 100)->nullable();
            $table->string('emergency_contact_phone', 30)->nullable();
            $table->json('pathologies')->nullable();
            $table->integer('motor_screening_score')->default(0); // 0 to 3
            $table->string('medical_clearance_status', 20)->default('approved');
            $table->text('medical_clearance_file_url')->nullable();
            $table->text('kinesiologist_notes')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // 4. Exercises Catalogue
        Schema::create('exercises', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->nullable(); // NULL = Global Catalogue
            $table->string('name', 150);
            $table->string('muscle_group', 50);
            $table->string('movement_pattern', 50); // Empuje, Tracción, Bisagra, Rodilla, Core
            $table->string('axial_impact', 20)->default('Bajo'); // Bajo, Medio, Alto
            $table->json('contraindications')->nullable();
            $table->uuid('substitution_exercise_id')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });

        // 5. Routines (Microcycles)
        Schema::create('routines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('athlete_id');
            $table->unsignedBigInteger('coach_id')->nullable();
            $table->string('name', 100);
            $table->string('week_cycle', 50)->default('Semana 1/6');
            $table->string('status', 30)->default('activa'); // activa, completada, bloqueada_hitl, borrador
            $table->json('blocks')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('athlete_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('coach_id')->references('id')->on('users')->onDelete('set null');
        });

        // 6. Training Logs (Progressive Overload Tracking)
        Schema::create('training_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('athlete_id');
            $table->uuid('routine_id');
            $table->string('day_letter', 5);
            $table->uuid('exercise_id');
            $table->integer('set_number');
            $table->decimal('weight_kg', 6, 2);
            $table->integer('reps_performed');
            $table->integer('rpe_rating')->nullable();
            $table->integer('rir_estimated')->nullable();
            $table->timestamp('logged_at')->useCurrent();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('athlete_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('routine_id')->references('id')->on('routines')->onDelete('cascade');
            $table->foreign('exercise_id')->references('id')->on('exercises')->onDelete('cascade');
        });

        // 7. Turn Reservations (10-12 Slots per hour)
        Schema::create('turn_reservations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('athlete_id');
            $table->date('date');
            $table->time('time_slot');
            $table->string('status', 30)->default('reserved'); // reserved, checked_in, cancelled, overcapacity
            $table->unsignedBigInteger('overcapacity_approved_by')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('athlete_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('overcapacity_approved_by')->references('id')->on('users')->onDelete('set null');
        });

        // 8. Human-in-the-Loop (HITL) Adaptation Logs
        Schema::create('hitl_adaptation_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id');
            $table->unsignedBigInteger('athlete_id');
            $table->unsignedBigInteger('coach_id')->nullable();
            $table->uuid('proposed_exercise_id');
            $table->text('detected_risk');
            $table->json('ai_analysis')->nullable();
            $table->uuid('substitution_exercise_id')->nullable();
            $table->string('status', 40)->default('PENDIENTE_HITL'); // PENDIENTE_HITL, APROBADA_POR_PROFESIONAL, RECHAZADA
            $table->unsignedBigInteger('reviewed_by_user_id')->nullable();
            $table->string('signature_token', 100)->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('athlete_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('proposed_exercise_id')->references('id')->on('exercises')->onDelete('cascade');
            $table->foreign('substitution_exercise_id')->references('id')->on('exercises')->onDelete('set null');
            $table->foreign('reviewed_by_user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hitl_adaptation_logs');
        Schema::dropIfExists('turn_reservations');
        Schema::dropIfExists('training_logs');
        Schema::dropIfExists('routines');
        Schema::dropIfExists('exercises');
        Schema::dropIfExists('medical_records');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['tenant_id', 'dni', 'phone', 'role', 'status', 'birthdate']);
        });
        Schema::dropIfExists('tenants');
    }
};
