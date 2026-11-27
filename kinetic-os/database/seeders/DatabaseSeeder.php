<?php

namespace Database\Seeders;

use App\Models\AthleteRecognition;
use App\Models\Exercise;
use App\Models\GymNotice;
use App\Models\MedicalRecord;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Routine;
use App\Models\Tenant;
use App\Models\TurnReservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with production-grade test data.
     */
    public function run(): void
    {
        // 0. SuperAdmin / Developer Root (Marcos Iscovich - Creador de la plataforma)
        $superadmin = User::updateOrCreate(
            ['dni' => '32876399'],
            [
                'name' => 'Marcos Iscovich',
                'nickname' => 'Marcos',
                'email' => 'marcos@kineticos.dev',
                'phone' => '+5493546998877',
                'role' => 'superadmin',
                'status' => 'active',
                'password' => Hash::make('admin123'),
            ]
        );

        // 1. Tenant 1 (Pionero): EN.MOVIMIENTO (Santa Rosa de Calamuchita)
        $tenantEnMovimiento = Tenant::firstOrCreate(
            ['slug' => 'en-movimiento'],
            [
                'id' => (string) Str::uuid(),
                'brand_name' => 'EN.MOVIMIENTO',
                'legal_name' => 'Matías Nahuel Quiroga',
                'cuit_cuil' => '20-32100456-9',
                'location' => 'Mariano Moreno 26, Santa Rosa de Calamuchita, Córdoba',
                'city' => 'Santa Rosa de Calamuchita, Córdoba',
                'address' => 'Mariano Moreno 26',
                'phone' => '+5493546513159',
                'alias_transfer' => 'en.movimiento.mati',
                'hourly_capacity_max' => 12,
                'capacity_type' => 'fixed', // Cupos limitados por turno (12 atletas máx)
                'plan_name' => 'Pro Multi-Tenant',
                'status' => 'Activo',
                'primary_color' => '#FF6B00',
            ]
        );

        // 2. Tenant 2 (Demo Multi-Tenant): Calamuchita Fitness Center
        $tenantFitness = Tenant::firstOrCreate(
            ['slug' => 'calamuchita-fitness'],
            [
                'id' => (string) Str::uuid(),
                'brand_name' => 'Calamuchita Fitness Center',
                'legal_name' => 'Gimnasio Calamuchita SRL',
                'cuit_cuil' => '30-71234567-4',
                'location' => 'Av. Fuerza Aérea 120, Santa Rosa de Calamuchita',
                'city' => 'Santa Rosa de Calamuchita, Córdoba',
                'address' => 'Av. Fuerza Aérea 120',
                'phone' => '+5493546420000',
                'alias_transfer' => 'calamuchita.fit.mp',
                'hourly_capacity_max' => 999,
                'capacity_type' => 'unlimited', // Aforo libre / sin límite de cupos
                'plan_name' => 'Starter',
                'status' => 'Activo',
                'primary_color' => '#10B981',
            ]
        );

        // 3. Admin / Dueño de Sede: Lic. Matías Quiroga
        $matias = User::updateOrCreate(
            ['dni' => '32100456'],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'name' => 'Lic. Matías Quiroga',
                'nickname' => 'Mati',
                'email' => 'matias@enmovimiento.com',
                'phone' => '+5493546513159',
                'role' => 'admin',
                'status' => 'active',
                'password' => Hash::make('admin123'),
            ]
        );

        // 4. Staff de Profesores: Prof. Ariadna Gómez
        $ariadna = User::updateOrCreate(
            ['dni' => '35112233'],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'name' => 'Prof. Ariadna Gómez',
                'nickname' => 'Ari',
                'email' => 'ariadna@enmovimiento.com',
                'phone' => '+5493546778899',
                'role' => 'staff',
                'status' => 'active',
                'password' => Hash::make('admin123'),
            ]
        );

        // 5. Socios / Atletas Reales de EN.MOVIMIENTO
        $lucas = User::updateOrCreate(
            ['dni' => '38450123'],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'name' => 'Lucas Martínez',
                'nickname' => 'Tito',
                'email' => 'lucas.martinez@email.com',
                'phone' => '+5493546401122',
                'emergency_contact_name' => 'Laura Gómez (Madre)',
                'emergency_contact_phone' => '+5493546409988',
                'role' => 'socio',
                'status' => 'active',
                'birthdate' => Carbon::now()->format('Y-m-d'), // Cumpleaños hoy
                'password' => Hash::make('admin123'),
            ]
        );

        $ana = User::updateOrCreate(
            ['dni' => '40123987'],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'name' => 'Ana Suárez',
                'nickname' => 'Ani',
                'email' => 'ana.suarez@email.com',
                'phone' => '+5493546554433',
                'emergency_contact_name' => 'Carlos Suárez (Padre)',
                'emergency_contact_phone' => '+5493546999888',
                'role' => 'socio',
                'status' => 'active',
                'birthdate' => '1996-08-14',
                'password' => Hash::make('admin123'),
            ]
        );

        $cintia = User::updateOrCreate(
            ['dni' => '37654321'],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'name' => 'Cintia Suárez',
                'nickname' => 'Cin',
                'email' => 'cintia@email.com',
                'phone' => '+5493546665544',
                'role' => 'socio',
                'status' => 'active',
                'birthdate' => '1992-03-22',
                'password' => Hash::make('admin123'),
            ]
        );

        $felipe = User::updateOrCreate(
            ['dni' => '39887766'],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'name' => 'Felipe Rossi',
                'nickname' => 'Feli',
                'email' => 'felipe@email.com',
                'phone' => '+5493546112233',
                'role' => 'socio',
                'status' => 'active',
                'birthdate' => '1994-11-05',
                'password' => Hash::make('admin123'),
            ]
        );

        // 6. Membresías con Excepciones de Precios Personalizados (Módulo 4)
        Membership::updateOrCreate(
            ['user_id' => $lucas->id],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'plan_name' => 'Pase Libre',
                'price' => 50000.00,
                'custom_price' => 50000.00, // Tarifa estándar
                'exception_reason' => null,
                'due_day' => 10,
                'payment_status' => 'al_dia',
                'starts_at' => Carbon::now()->startOfMonth(),
                'expires_at' => Carbon::now()->endOfMonth(),
                'last_payment_date' => Carbon::now()->startOfMonth()->addDays(2),
                'payment_method' => 'transferencia',
                'admin_notes' => 'Abonó por transferencia al alias del gym.',
            ]
        );

        Membership::updateOrCreate(
            ['user_id' => $ana->id],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'plan_name' => 'Pase Libre',
                'price' => 50000.00,
                'custom_price' => 30000.00, // Excepción: tarifa diferenciada
                'exception_reason' => 'Excepción administrativa: Beca kinesiológica y rehabilitación activa',
                'due_day' => 10,
                'payment_status' => 'al_dia',
                'starts_at' => Carbon::now()->startOfMonth(),
                'expires_at' => Carbon::now()->endOfMonth(),
                'last_payment_date' => Carbon::now()->startOfMonth()->addDays(4),
                'payment_method' => 'efectivo',
                'admin_notes' => 'Plan adaptado post-rehabilitación L5-S1. Precio especial convenido con Matías.',
            ]
        );

        Membership::updateOrCreate(
            ['user_id' => $cintia->id],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'plan_name' => 'Plan 2 Días / Semana',
                'price' => 30000.00,
                'custom_price' => 25000.00, // Excepción: descuento familiar
                'exception_reason' => 'Descuento grupo familiar',
                'due_day' => 15,
                'payment_status' => 'al_dia',
                'starts_at' => Carbon::now()->startOfMonth(),
                'expires_at' => Carbon::now()->endOfMonth(),
                'last_payment_date' => Carbon::now()->startOfMonth()->addDays(5),
                'payment_method' => 'transferencia',
            ]
        );

        Membership::updateOrCreate(
            ['user_id' => $felipe->id],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'plan_name' => 'Atleta Rendimiento',
                'price' => 45000.00,
                'custom_price' => 40000.00,
                'exception_reason' => 'Atleta federado / Competencias de Trail',
                'due_day' => 5,
                'payment_status' => 'al_dia',
                'starts_at' => Carbon::now()->startOfMonth(),
                'expires_at' => Carbon::now()->endOfMonth(),
                'last_payment_date' => Carbon::now()->startOfMonth()->addDays(1),
                'payment_method' => 'transferencia',
            ]
        );

        // 7. Historial de Pagos Realizados (Módulo 4)
        Payment::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $tenantEnMovimiento->id,
            'user_id' => $lucas->id,
            'amount' => 50000.00,
            'payment_method' => 'transferencia',
            'period_covered' => 'Noviembre 2026',
            'payment_date' => Carbon::now()->startOfMonth()->addDays(2),
            'receipt_number' => 'REC-4412',
            'notes' => 'Transferencia bancaria recibida.',
            'received_by_id' => $matias->id,
        ]);

        Payment::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $tenantEnMovimiento->id,
            'user_id' => $ana->id,
            'amount' => 30000.00,
            'payment_method' => 'efectivo',
            'period_covered' => 'Noviembre 2026',
            'payment_date' => Carbon::now()->startOfMonth()->addDays(4),
            'receipt_number' => 'REC-4418',
            'notes' => 'Efectivo en mostrador (Tarifa especial acordada $30.000).',
            'received_by_id' => $matias->id,
        ]);

        Payment::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $tenantEnMovimiento->id,
            'user_id' => $cintia->id,
            'amount' => 25000.00,
            'payment_method' => 'transferencia',
            'period_covered' => 'Noviembre 2026',
            'payment_date' => Carbon::now()->startOfMonth()->addDays(5),
            'receipt_number' => 'REC-4425',
            'notes' => 'Descuento familiar aplicado.',
            'received_by_id' => $ariadna->id,
        ]);

        // 8. Ficha Médica Kinesiológica de Ana
        MedicalRecord::updateOrCreate(
            ['user_id' => $ana->id],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'emergency_contact_name' => 'Carlos Suárez (Padre)',
                'emergency_contact_phone' => '+5493546999888',
                'pathologies' => [
                    [
                        'zona' => 'Columna Lumbar',
                        'patologia' => 'Hernia discal L5-S1',
                        'fase' => 'Mantenimiento / Dolor Grado 3 en flexión de cadera con carga axial',
                    ]
                ],
                'motor_screening_score' => 2,
                'medical_clearance_status' => 'approved',
                'kinesiologist_notes' => 'Evitar cargas axiales compresivas en columna lumbar. Sustituir sentadillas con barra trasnuca por sentadilla goblet y trineo en césped.',
            ]
        );

        // 9. Avisos & Novedades Oficiales
        GymNotice::updateOrCreate(
            ['title' => '🌅 Horarios Especiales de Verano'],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'author_id' => $matias->id,
                'body' => 'Recordamos que el turno mañana opera de 07:00 a 12:00 hs y tarde de 15:00 a 22:00 hs. Recordá hidratarte bien y traer toalla individual.',
                'category' => 'horarios',
                'duration_type' => 'permanente',
                'expires_at' => null,
                'is_active' => true,
            ]
        );

        GymNotice::updateOrCreate(
            ['title' => '🏆 ¡Orgullo en Trail Running!'],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'author_id' => $matias->id,
                'body' => 'Felicitamos a Felipe Rossi por consagrarse en el podio de los 21K Calamuchita Ultra. El trabajo de potencia y prevención biomecánica dio sus frutos.',
                'category' => 'evento',
                'duration_type' => '7dias',
                'expires_at' => Carbon::now()->addDays(7),
                'is_active' => true,
            ]
        );

        // 10. Catálogo Completo de Ejercicios por Grupo Muscular (Módulo 5)
        $exercises = [
            // Pecho & Empuje Horizontal
            ['name' => 'Press Plano con Mancuernas de Uretano', 'muscle_group' => 'Pectoral & Tríceps', 'movement_pattern' => 'Empuje Horizontal', 'axial_impact' => 'Bajo'],
            ['name' => 'Press de Banca Plano con Barra Olímpica', 'muscle_group' => 'Pectoral & Tríceps', 'movement_pattern' => 'Empuje Horizontal', 'axial_impact' => 'Bajo'],
            ['name' => 'Flexiones de Brazos con Control Escapular', 'muscle_group' => 'Pectoral & Core', 'movement_pattern' => 'Empuje Horizontal', 'axial_impact' => 'Bajo'],
            
            // Espalda & Tracción
            ['name' => 'Jalón al Pecho en Polea Regulable', 'muscle_group' => 'Dorsal & Bíceps', 'movement_pattern' => 'Tracción Vertical', 'axial_impact' => 'Bajo'],
            ['name' => 'Remo Unilateral con Mancuerna en Banco', 'muscle_group' => 'Espalda Media & Bíceps', 'movement_pattern' => 'Tracción Horizontal', 'axial_impact' => 'Bajo'],
            ['name' => 'Dominadas Asistidas con Banda Elástica', 'muscle_group' => 'Dorsal & Core', 'movement_pattern' => 'Tracción Vertical', 'axial_impact' => 'Bajo'],

            // Cadena Posterior & Bisagra de Cadera
            ['name' => 'Peso Muerto con Barra Hexagonal', 'muscle_group' => 'Glúteos & Isquiotibiales', 'movement_pattern' => 'Bisagra de Cadera', 'axial_impact' => 'Medio'],
            ['name' => 'Puente de Glúteos Unipodal en Banco', 'muscle_group' => 'Glúteos & Isquiotibiales', 'movement_pattern' => 'Bisagra de Cadera', 'axial_impact' => 'Bajo'],
            ['name' => 'Hip Thrust con Barra Acolchada', 'muscle_group' => 'Glúteo Mayor', 'movement_pattern' => 'Bisagra de Cadera', 'axial_impact' => 'Bajo'],

            // Cuádriceps & Dominante de Rodilla
            ['name' => 'Sentadilla Búlgara con Mancuernas', 'muscle_group' => 'Cuádriceps & Glúteos', 'movement_pattern' => 'Dominante de Rodilla', 'axial_impact' => 'Bajo'],
            ['name' => 'Sentadilla Goblet con Kettlebell', 'muscle_group' => 'Cuádriceps & Core', 'movement_pattern' => 'Dominante de Rodilla', 'axial_impact' => 'Bajo'],
            ['name' => 'Estocadas Dinámicas en Pista', 'muscle_group' => 'Cuádriceps & Estabilidad', 'movement_pattern' => 'Locomoción', 'axial_impact' => 'Bajo'],

            // Hombros & Empuje Vertical
            ['name' => 'Press Militar con Mancuernas Sentado', 'muscle_group' => 'Deltoides & Tríceps', 'movement_pattern' => 'Empuje Vertical', 'axial_impact' => 'Bajo'],
            ['name' => 'Elevaciones Laterales en Polea Baja', 'muscle_group' => 'Deltoides Medio', 'movement_pattern' => 'Aislamiento', 'axial_impact' => 'Bajo'],

            // Core, Columna & Estabilidad
            ['name' => 'Movilidad Torácica & Cat-Camel', 'muscle_group' => 'Core & Columna', 'movement_pattern' => 'Activación / Movilidad', 'axial_impact' => 'Bajo'],
            ['name' => 'Bird-Dog Cruzado con Pausa Isométrica', 'muscle_group' => 'Core & Glúteo', 'movement_pattern' => 'Anti-Rotación', 'axial_impact' => 'Bajo'],
            ['name' => 'Pallof Press con Banda en Polea', 'muscle_group' => 'Core (Anti-Rotación)', 'movement_pattern' => 'Estabilidad Raquídea', 'axial_impact' => 'Bajo'],

            // Potencia, Césped & Locomoción
            ['name' => 'Empuje de Trineo de Potencia en Césped Sintético', 'muscle_group' => 'Cadena Anterior & Aceleración', 'movement_pattern' => 'Locomoción', 'axial_impact' => 'Bajo'],
            ['name' => 'Arrastre de Trineo con Arnés (Marcha Atrás)', 'muscle_group' => 'Tendón Rotuliano & Vasto Interno', 'movement_pattern' => 'Readaptación / Rodilla', 'axial_impact' => 'Bajo'],
            ['name' => 'Kettlebell Swings Rusos', 'muscle_group' => 'Cadena Posterior & Potencia', 'movement_pattern' => 'Potencia Balística', 'axial_impact' => 'Bajo'],
        ];

        foreach ($exercises as $ex) {
            Exercise::firstOrCreate(
                ['name' => $ex['name']],
                [
                    'tenant_id' => $tenantEnMovimiento->id,
                    'muscle_group' => $ex['muscle_group'],
                    'movement_pattern' => $ex['movement_pattern'],
                    'axial_impact' => $ex['axial_impact'],
                    'description' => 'Patrón motor estandarizado según la metodología de EN.MOVIMIENTO.',
                ]
            );
        }

        // 11. Rutina de 3 Bloques para Lucas Martínez (Planilla Matías)
        Routine::firstOrCreate(
            ['name' => 'Plan de Fuerza & Rendimiento - Microciclo 2'],
            [
                'tenant_id' => $tenantEnMovimiento->id,
                'athlete_id' => $lucas->id,
                'coach_id' => $matias->id,
                'week_cycle' => 'Semana 3 de 6',
                'status' => 'activa',
                'blocks' => [
                    'sesion_a' => [
                        'nombre' => 'Sesión Día A: Empuje & Cadena Posterior',
                        'bloque_1' => [
                            'titulo' => 'Bloque 1: Activación & Movilidad',
                            'ejercicios' => [
                                ['nombre' => 'Movilidad Torácica & Cat-Camel', 'series' => 2, 'dosis' => '40 seg', 'rir' => null],
                                ['nombre' => 'Bird-Dog Cruzado con Pausa', 'series' => 2, 'dosis' => '10 reps / lado', 'rir' => null],
                            ]
                        ],
                        'bloque_2' => [
                            'titulo' => 'Bloque 2: Fuerza Principal & Hipertrofia',
                            'ejercicios' => [
                                ['nombre' => 'Press Plano con Mancuernas de Uretano', 'series' => 4, 'dosis' => '10 reps', 'rir' => 2, 'kilos' => 24, 'descanso' => '90s'],
                                ['nombre' => 'Sentadilla Búlgara con Mancuernas', 'series' => 4, 'dosis' => '8 reps / pierna', 'rir' => 2, 'kilos' => 18, 'descanso' => '90s'],
                                ['nombre' => 'Empuje de Trineo de Potencia en Césped', 'series' => 3, 'dosis' => '20 metros', 'rir' => 1, 'kilos' => 60, 'descanso' => '90s'],
                            ]
                        ],
                        'bloque_3' => [
                            'titulo' => 'Bloque 3: Vuelta a la Calma & Descompresión',
                            'ejercicios' => [
                                ['nombre' => 'Descompresión Lumbar en Barra', 'series' => 2, 'dosis' => '30 seg', 'rir' => null],
                                ['nombre' => 'Estiramiento Psoas e Isquiotibiales', 'series' => 2, 'dosis' => '45 seg', 'rir' => null],
                            ]
                        ]
                    ]
                ]
            ]
        );

        // 12. Reconocimientos a Atletas (Módulo 7)
        $recognitions = [
            [
                'athlete_name' => 'Felipe Rossi',
                'achievement_title' => 'Campeón 21K Calamuchita Ultra Trail',
                'category' => 'podio',
                'achievement_date' => '2026-10-18',
                'badge_label' => '🏆 1° Puesto General',
                'technical_description' => 'Culminó un macrociclo de 16 semanas enfocado en potencia reactiva de tobillo, fuerza unilateral y transferencias de trineo. Llegó con frescura neuromuscular óptima y cero molestias tendinosas.',
                'image_url' => 'images/review-felipe.jpg',
            ],
            [
                'athlete_name' => 'Ana Suárez',
                'achievement_title' => '100% Recuperada y Readaptada (Hernia L5-S1)',
                'category' => 'superacion',
                'achievement_date' => '2026-10-25',
                'badge_label' => '💪 Alta Clínica Funcional',
                'technical_description' => 'Ingresó con dolor grado 4 en flexión lumbar. Mediante progresión estricta de estabilidad del raquis (McGill Big 3), sustitución de cargas axiales y bisagras asistidas, hoy entrena fuerza sin dolor.',
                'image_url' => 'images/review-cintia.jpg',
            ],
            [
                'athlete_name' => 'Lucas Martínez',
                'achievement_title' => 'Récord Personal: 150 kg en Sentadilla',
                'category' => 'fuerza',
                'achievement_date' => '2026-11-02',
                'badge_label' => '⚡ Récord de Sala',
                'technical_description' => 'Consolidó una sobrecarga progresiva en 6 microciclos respetando autorregulación RIR 2. Técnica limpia, profundidad reglamentaria y excelente soporte de core.',
                'image_url' => 'images/gym-racks.jpg',
            ],
            [
                'athlete_name' => 'Cintia Suárez',
                'achievement_title' => '+1 Año de Constancia Ininterrumpida',
                'category' => 'constancia',
                'achievement_date' => '2026-11-08',
                'badge_label' => '🔥 Adherencia & Hábitos',
                'technical_description' => 'Superó barreras de sedentarismo previo. Hoy entrena 3 días a la semana sin faltar, con una mejora del 40% en capacidad aeróbica y fuerza funcional.',
                'image_url' => 'images/review-cintia.jpg',
            ]
        ];

        foreach ($recognitions as $rec) {
            AthleteRecognition::firstOrCreate(
                ['achievement_title' => $rec['achievement_title']],
                [
                    'tenant_id' => $tenantEnMovimiento->id,
                    'athlete_name' => $rec['athlete_name'],
                    'category' => $rec['category'],
                    'achievement_date' => $rec['achievement_date'],
                    'badge_label' => $rec['badge_label'],
                    'technical_description' => $rec['technical_description'],
                    'image_url' => $rec['image_url'],
                    'is_featured' => true,
                ]
            );
        }

        // 13. Turnos de Sala Reservados para Hoy
        $today = Carbon::now()->format('Y-m-d');
        foreach ([$lucas, $ana, $cintia, $felipe] as $athlete) {
            TurnReservation::firstOrCreate(
                [
                    'athlete_id' => $athlete->id,
                    'date' => $today,
                    'time_slot' => '18:00',
                ],
                [
                    'tenant_id' => $tenantEnMovimiento->id,
                    'status' => 'reserved',
                    'is_recurring' => true,
                    'recurring_pattern' => 'Todos los Martes y Jueves a las 18:00 hs',
                    'check_in_status' => 'pendiente',
                ]
            );
        }
    }
}
