<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import axios from 'axios';

// Navegación Pública
        const currentModule = ref('inicio');
        const isMobileDrawerOpen = ref(false);
        const selectedPhoto = ref(null);
        const isBrowsingPublic = ref(false);

        // Carrusel de Opiniones
        const activeReviewIndex = ref(0);
        const showAllReviews = ref(false);

        // Estado del Modal de Autenticación
        const isAuthModalOpen = ref(false);
        const authModalTab = ref('login');
        const recoveryInput = ref('');

        // Formularios
        const loginInput = ref({
          identifier: '',
          password: ''
        });

        const registerForm = ref({
          fullName: '',
          nickname: '',
          dni: '',
          email: '',
          phone: '',
          birthDate: '',
          password: '',
          passwordConfirmation: '',
          termsAccepted: false
        });

        const profileForm = ref({
          name: '',
          nickname: '',
          email: '',
          phone: '',
          birthDate: '',
          emergencyContactName: '',
          emergencyContactPhone: ''
        });

        const newAdminForm = ref({
          name: '',
          dni: '',
          email: '',
          password: 'admin123'
        });

        const isNewSocioModalOpen = ref(false);
        const newSocioForm = ref({
          name: '',
          nickname: '',
          dni: '',
          email: '',
          phone: '',
          birthDate: '',
          emergencyContactName: '',
          emergencyContactPhone: '',
          plan: '3 Días / Semana',
          customPrice: 35000,
          exceptionReason: '',
          medicalNotes: '',
          injuries: []
        });

        const openNewSocioModal = () => {
          newSocioForm.value = {
            name: '',
            nickname: '',
            dni: '',
            email: '',
            phone: '',
            birthDate: '',
            emergencyContactName: '',
            emergencyContactPhone: '',
            plan: '3 Días / Semana',
            customPrice: 35000,
            exceptionReason: '',
            medicalNotes: ''
          };
          isNewSocioModalOpen.value = true;
        };

        const newNoticeForm = ref({
          title: '',
          duration: 'Vigente por 48 horas',
          body: ''
        });

        const showUploadDocModal = ref(false);

        // BASE DE DATOS LOCAL DE USUARIOS (PRODUCCIÓN REAL)
        
        // GESTIÓN DE TENANTS & GIMNASIOS (KINETICOS MULTI-TENANT)
        const systemTenants = ref([
          {
            id: 'tenant_enmovimiento',
            name: 'EN.MOVIMIENTO',
            city: 'Santa Rosa de Calamuchita, Córdoba',
            address: 'Mariano Moreno 26',
            owner: 'Lic. Matías Quiroga',
            ownerDni: '32100456',
            capacity: 12,
            plan: 'Pro Multi-Tenant',
            status: 'Activo',
            logo: 'images/logoEnMovimientoV2.png'
          }
        ]);

        const isNewTenantModalOpen = ref(false);
        const newTenantForm = ref({
          name: '',
          city: 'Santa Rosa de Calamuchita, Córdoba',
          address: '',
          capacityType: 'fixed', // 'fixed' (con límite de cupos) o 'unlimited' (aforo libre / común)
          capacity: 12,
          plan: 'Pro Multi-Tenant'
        });

        const openNewTenantModal = () => {
          newTenantForm.value = {
            name: '',
            city: 'Santa Rosa de Calamuchita, Córdoba',
            address: '',
            capacityType: 'fixed',
            capacity: 12,
            plan: 'Pro Multi-Tenant'
          };
          isNewTenantModalOpen.value = true;
        };

        const handleCreateTenant = () => {
          const name = newTenantForm.value.name.trim();
          if (!name) {
            notifyError('Nombre Requerido', 'Por favor ingresá el nombre del gimnasio.');
            return;
          }
          const isUnlimited = newTenantForm.value.capacityType === 'unlimited';
          const newTenant = {
            id: 'tenant_' + Date.now(),
            name: name,
            city: newTenantForm.value.city.trim() || 'Córdoba, Argentina',
            address: newTenantForm.value.address.trim() || 'Sede Central',
            owner: 'Pendiente de Asignar Admin',
            ownerDni: '',
            capacityType: newTenantForm.value.capacityType,
            capacity: isUnlimited ? null : (parseInt(newTenantForm.value.capacity) || 12),
            plan: newTenantForm.value.plan || 'Pro Multi-Tenant',
            status: 'Activo',
            logo: 'images/logoEnMovimientoV2.png'
          };
          systemTenants.value.push(newTenant);
          isNewTenantModalOpen.value = false;
          newAdminForm.value.tenantId = newTenant.id;
          const cuposMsg = isUnlimited ? 'Aforo libre / sin límite de cupos' : (newTenant.capacity + ' cupos por turno');
          notifySuccess('¡Tenant Registrado!', 'El gimnasio "' + newTenant.name + '" fue creado con éxito (' + cuposMsg + ').');
        };

        const systemUsers = ref([
          {
            id: 'usr_superadmin',
            name: 'Marcos Iscovich',
            nickname: 'Marcos',
            role: 'superadmin',
            dni: '32876399',
            email: 'marcos@kineticos.dev',
            password: 'admin123',
            birthDate: '1995-11-10',
            phone: '+54 9 3546 998877',
            emergencyContactName: 'Contacto Personal',
            emergencyContactPhone: '3546 112233'
          },
          {
            id: 'usr_admin',
            name: 'Lic. Matías Quiroga',
            nickname: 'Mati',
            role: 'admin',
            dni: '32100456',
            email: 'matias@enmovimiento.com',
            password: 'admin123',
            birthDate: '1989-04-15',
            phone: '+54 9 3546 513159',
            emergencyContactName: 'Staff EN.MOVIMIENTO',
            emergencyContactPhone: '3546 513159'
          },
          {
            id: 'usr_staff',
            name: 'Prof. Ariadna Gómez',
            nickname: 'Ari',
            role: 'staff',
            dni: '35112233',
            email: 'ariadna@enmovimiento.com',
            password: 'admin123',
            birthDate: '1994-06-20',
            phone: '+54 9 3546 778899'
          },
          {
            id: 'usr_lucas',
            name: 'Lucas Martínez',
            nickname: 'Tito',
            role: 'socio',
            dni: '38450123',
            email: 'lucas.martinez@email.com',
            password: 'admin123',
            birthDate: '1998-11-10',
            phone: '+54 9 3546 445566',
            plan: 'Pase Libre',
            base_price: 50000,
            custom_price: 50000,
            exception_reason: null,
            due_day: 10,
            payment_status: 'al_dia',
            emergencyContactName: 'Claudia Martínez',
            emergencyContactPhone: '3546 889900',
            injuries: []
          },
          {
            id: 'usr_pepe',
            name: 'Pepe Rodríguez',
            nickname: 'Pepe',
            role: 'socio',
            dni: '39112233',
            email: 'pepe.rodriguez@email.com',
            password: 'admin123',
            birthDate: '1993-08-14',
            phone: '+54 9 3546 112244',
            plan: 'Pase Libre',
            base_price: 50000,
            custom_price: 50000,
            exception_reason: null,
            due_day: 10,
            payment_status: 'al_dia',
            injuries: ['lumbar']
          },
          {
            id: 'usr_luisa',
            name: 'Luisa Gómez',
            nickname: 'Luisa',
            role: 'socio',
            dni: '39445566',
            email: 'luisa.gomez@email.com',
            password: 'admin123',
            birthDate: '1996-03-22',
            phone: '+54 9 3546 334455',
            plan: 'Pase Libre',
            base_price: 50000,
            custom_price: 30000,
            exception_reason: 'Convenio atleta federado atletismo',
            due_day: 10,
            payment_status: 'al_dia'
          },
          {
            id: 'usr_ana',
            name: 'Ana Suárez',
            nickname: 'Ani',
            role: 'socio',
            dni: '40112244',
            email: 'ana.suarez@email.com',
            password: 'admin123',
            birthDate: '1997-05-18',
            phone: '+54 9 3546 556677',
            plan: '3 Días / Semana',
            base_price: 35000,
            custom_price: 30000,
            exception_reason: 'Descuento familiar 3x2',
            due_day: 10,
            payment_status: 'al_dia'
          },
          {
            id: 'usr_cintia',
            name: 'Cintia Suárez',
            nickname: 'Cin',
            role: 'socio',
            dni: '41223344',
            email: 'cintia.suarez@email.com',
            password: 'admin123',
            birthDate: '1994-12-05',
            phone: '+54 9 3546 667788',
            plan: '2 Días / Semana',
            base_price: 30000,
            custom_price: 25000,
            exception_reason: 'Convenio readaptación kinesiología',
            due_day: 10,
            payment_status: 'al_dia'
          },
          {
            id: 'usr_felipe',
            name: 'Felipe Rossi',
            nickname: 'Feli',
            role: 'socio',
            dni: '42334455',
            email: 'felipe.rossi@email.com',
            password: 'admin123',
            birthDate: '1999-07-29',
            phone: '+54 9 3546 778899',
            plan: 'Pase Libre',
            base_price: 50000,
            custom_price: 40000,
            exception_reason: 'Convenio deportista regional trail',
            due_day: 10,
            payment_status: 'al_dia'
          }
        ]);

        const currentUser = ref(null);
        const appCurrentModule = ref('socio_turnos');

        // Computed Lists
        const systemAdminsList = computed(() => {
          return systemUsers.value.filter(u => u.role === 'admin');
        });

        const systemSociosList = computed(() => {
          return systemUsers.value.filter(u => u.role === 'socio');
        });

        // Computed Identity
        const greetingName = computed(() => {
          if (!currentUser.value) return 'Atleta';
          if (currentUser.value.nickname && currentUser.value.nickname.trim() !== '') {
            return currentUser.value.nickname.trim();
          }
          return currentUser.value.name.trim().split(' ')[0];
        });

        const greetingMessage = computed(() => {
          const hour = new Date().getHours();
          if (hour >= 6 && hour < 12) return '¡Buen día';
          if (hour >= 12 && hour < 20) return '¡Buenas tardes';
          return '¡Buenas noches';
        });

        const userInitials = computed(() => {
          if (!currentUser.value) return 'EM';
          const parts = currentUser.value.name.trim().split(' ');
          if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
          return parts[0].substring(0, 2).toUpperCase();
        });

        const roleLabel = computed(() => {
          if (!currentUser.value) return 'Visitante';
          const r = currentUser.value.role;
          if (r === 'superadmin') return 'SuperAdmin';
          if (r === 'admin') return 'Admin';
          if (r === 'staff' || r === 'profe' || r === 'coach') return 'Profesor';
          if (r === 'socio') return 'Socio';
          return r.toUpperCase();
        });

        const appModuleTitle = computed(() => {
          const m = appCurrentModule.value;
          const titles = {
            'superadmin_tenants': 'Gestión de Tenants',
            'superadmin_admins': 'Cuentas de Admin',
            'admin_sala': 'Sala en Vivo (12 Cupos)',
            'admin_socios': 'Padrón de Socios & Fichas',
            'admin_pagos': 'Membresías & Pagos',
            'admin_rutinas': 'Prescripción de Rutinas (Planilla)',
            'admin_ejercicios': 'Banco de Ejercicios & Biomecánica (ABM)',
            'admin_staff': 'Staff de Profesores (ABM)',
            'admin_novedades': 'Publicar Avisos',
            'admin_reconocimientos': 'Gestión de Reconocimientos',
            'socio_turnos': 'Turnos & Calendario',
            'socio_entrenamiento': 'Mi Entrenamiento',
            'socio_documentos': 'Salud & Certificados',
            'socio_perfil': 'Mi Perfil'
          };
          return titles[m] || 'Panel';
        });

        // =========================================================================
        // MÓDULO 4: MEMBRESÍAS & HISTORIAL DE PAGOS & EXCEPCIONES
        // =========================================================================
        const paymentFilterSearch = ref('');
        const isRecordPaymentModalOpen = ref(false);
        const newPaymentForm = ref({
          userId: 'usr_luisa',
          amount: 30000,
          paymentMethod: 'Efectivo',
          periodCovered: 'Noviembre 2026',
          paymentDate: new Date().toISOString().split('T')[0],
          notes: ''
        });

        const isPricingModalOpen = ref(false);
        const selectedMemberPricing = ref({
          id: '',
          name: '',
          dni: '',
          plan: '',
          base_price: 50000,
          custom_price: 30000,
          exception_reason: '',
          due_day: 10
        });

        const paymentHistory = ref([
          {
            id: 'pay-1',
            receipt_number: 'REC-8491',
            payment_date: '2026-11-02',
            user_name: 'Felipe Rossi',
            dni: '42334455',
            period_covered: 'Noviembre 2026',
            payment_method: 'Efectivo',
            amount: 40000,
            received_by: 'Lic. Matías Quiroga'
          },
          {
            id: 'pay-2',
            receipt_number: 'REC-8492',
            payment_date: '2026-11-04',
            user_name: 'Ana Suárez',
            dni: '40112244',
            period_covered: 'Noviembre 2026',
            payment_method: 'Transferencia',
            amount: 30000,
            received_by: 'Prof. Ariadna Gómez'
          },
          {
            id: 'pay-3',
            receipt_number: 'REC-8493',
            payment_date: '2026-11-06',
            user_name: 'Lucas Martínez',
            dni: '38450123',
            period_covered: 'Noviembre 2026',
            payment_method: 'Mercado Pago',
            amount: 50000,
            received_by: 'Lic. Matías Quiroga'
          },
          {
            id: 'pay-4',
            receipt_number: 'REC-8494',
            payment_date: '2026-11-07',
            user_name: 'Pepe Rodríguez',
            dni: '39112233',
            period_covered: 'Noviembre 2026',
            payment_method: 'Transferencia',
            amount: 50000,
            received_by: 'Lic. Matías Quiroga'
          },
          {
            id: 'pay-5',
            receipt_number: 'REC-8495',
            payment_date: '2026-11-09',
            user_name: 'Luisa Gómez',
            dni: '39445566',
            period_covered: 'Noviembre 2026',
            payment_method: 'Efectivo',
            amount: 30000,
            received_by: 'Prof. Ariadna Gómez'
          },
          {
            id: 'pay-6',
            receipt_number: 'REC-8496',
            payment_date: '2026-11-10',
            user_name: 'Cintia Suárez',
            dni: '41223344',
            period_covered: 'Noviembre 2026',
            payment_method: 'Débito',
            amount: 25000,
            received_by: 'Lic. Matías Quiroga'
          }
        ]);

        const filteredPaymentHistory = computed(() => {
          if (!paymentFilterSearch.value || paymentFilterSearch.value.trim() === '') {
            return paymentHistory.value;
          }
          const q = paymentFilterSearch.value.toLowerCase().trim();
          return paymentHistory.value.filter(p => 
            p.user_name.toLowerCase().includes(q) || 
            p.receipt_number.toLowerCase().includes(q) ||
            p.payment_method.toLowerCase().includes(q)
          );
        });

        const openRecordPaymentModal = (member = null) => {
          if (member) {
            newPaymentForm.value.userId = member.id;
            newPaymentForm.value.amount = member.custom_price || member.base_price || 50000;
          } else {
            const firstSocio = systemUsers.value.find(u => u.role === 'socio');
            if (firstSocio) {
              newPaymentForm.value.userId = firstSocio.id;
              newPaymentForm.value.amount = firstSocio.custom_price || firstSocio.base_price || 50000;
            }
          }
          newPaymentForm.value.paymentDate = new Date().toISOString().split('T')[0];
          newPaymentForm.value.periodCovered = 'Noviembre 2026';
          newPaymentForm.value.notes = '';
          isRecordPaymentModalOpen.value = true;
        };

        const handleRecordPayment = () => {
          const socio = systemUsers.value.find(u => u.id === newPaymentForm.value.userId);
          const socioName = socio ? socio.name : 'Socio';
          const recNum = 'REC-' + Math.floor(1000 + Math.random() * 9000);

          paymentHistory.value.unshift({
            id: 'pay-' + Date.now(),
            receipt_number: recNum,
            payment_date: newPaymentForm.value.paymentDate,
            user_name: socioName,
            dni: socio ? socio.dni : '',
            period_covered: newPaymentForm.value.periodCovered,
            payment_method: newPaymentForm.value.paymentMethod,
            amount: Number(newPaymentForm.value.amount),
            received_by: currentUser.value ? currentUser.value.name : 'Administración'
          });

          if (socio) {
            socio.payment_status = 'al_dia';
          }

          isRecordPaymentModalOpen.value = false;
          showSweetAlert('¡Pago Asentado!', `Se registró el cobro de $${Number(newPaymentForm.value.amount).toLocaleString('es-AR')} para ${socioName} (${recNum}).`, 'success');
        };

        const openPricingModal = (socio) => {
          selectedMemberPricing.value = {
            id: socio.id,
            name: socio.name,
            dni: socio.dni,
            plan: socio.plan,
            base_price: socio.base_price || 50000,
            custom_price: socio.custom_price || socio.base_price || 50000,
            exception_reason: socio.exception_reason || '',
            due_day: socio.due_day || 10
          };
          isPricingModalOpen.value = true;
        };

        const handleSaveMemberPricing = () => {
          const socio = systemUsers.value.find(u => u.id === selectedMemberPricing.value.id);
          if (socio) {
            socio.custom_price = Number(selectedMemberPricing.value.custom_price);
            socio.exception_reason = selectedMemberPricing.value.exception_reason || null;
            socio.due_day = Number(selectedMemberPricing.value.due_day) || 10;
          }
          isPricingModalOpen.value = false;
          showSweetAlert('¡Tarifa Actualizada!', `Se guardó la tarifa acordada de $${Number(selectedMemberPricing.value.custom_price).toLocaleString('es-AR')} para ${selectedMemberPricing.value.name}.`, 'success');
        };

        // =========================================================================
        // MÓDULO 5: EJERCICIOS BIOMECÁNICOS Y PRESCRIPCIÓN DE RUTINAS (PLANILLA MATÍAS)
        // =========================================================================
        const exerciseFilterMuscle = ref('Todos');
        const exerciseSearchQuery = ref('');
        const isAddExerciseModalOpen = ref(false);
        const currentBlockToAddExercise = ref({ day: 'A', blockNum: 1 });
        const newExerciseInRoutine = ref({
          id: '',
          name: '',
          muscleGroup: '',
          setsCount: 4,
          reps: '8-10',
          rir: '2',
          kilos: '60',
          rest: '90s',
          notes: ''
        });

        const exerciseCatalogue = ref([
          { id: 1, name: 'Sentadilla Trasera Barra Alta', muscleGroup: 'Cuádriceps', description: 'Profundidad a paralelo, torso erguido y control excéntrico de 2s.' , images: ["images/exercises/ex_1_anat.jpg"], primaryMuscles: ["Cuádriceps"], secondaryMuscles: ["Gemelos", "Glúteos", "Isquiotibiales", "Lumbar"], primaryKeys: ["quadriceps"], secondaryKeys: ["calves", "glutes", "hamstrings", "lower back"], contraindications: ["lumbar", "rodilla"], contraindicationReason: "Carga axial alta sobre columna lumbar y flexión profunda de rodilla.", safeAlternative: "Prensa Inclinada 45° (rango controlado)" },
          { id: 2, name: 'Prensa Inclinada 45°', muscleGroup: 'Cuádriceps', description: 'Pies a ancho biacromial, flexión profunda de cadera y rodillas.' , images: ["images/exercises/ex_2_0.jpg", "images/exercises/ex_2_1.jpg"], primaryMuscles: ["Cuádriceps"], secondaryMuscles: ["Gemelos", "Glúteos", "Isquiotibiales"], primaryKeys: ["quadriceps"], secondaryKeys: ["calves", "glutes", "hamstrings"], contraindications: ["rodilla"], contraindicationReason: "Compresión femoropatelar si se excede la flexión de 90°.", safeAlternative: "Hip Thrust con Barra & Pad" },
          { id: 3, name: 'Sentadilla Búlgara con Mancuernas', muscleGroup: 'Cuádriceps', description: 'Unilateral, torso ligeramente inclinado hacia adelante para activar glúteo.' , images: ["images/exercises/ex_3_0.jpg", "images/exercises/ex_3_1.jpg"], primaryMuscles: ["Isquiotibiales"], secondaryMuscles: ["Gemelos", "Glúteos", "Cuádriceps"], primaryKeys: ["hamstrings"], secondaryKeys: ["calves", "glutes", "quadriceps"], contraindications: ["rodilla", "tobillo"], contraindicationReason: "Alta demanda de estabilidad unilateral en rodilla y tobillo.", safeAlternative: "Hip Thrust con Barra & Pad" },
          { id: 4, name: 'Sillón de Cuádriceps (Extensión)', muscleGroup: 'Cuádriceps', description: 'Pausa isométrica de 1s en máxima extensión concéntrica.' , images: ["images/exercises/ex_4_0.jpg", "images/exercises/ex_4_1.jpg"], primaryMuscles: ["Cuádriceps"], secondaryMuscles: [], primaryKeys: ["quadriceps"], secondaryKeys: [], contraindications: ["rodilla"], contraindicationReason: "Alto cizallamiento anterior sobre el tendón rotuliano y LCA.", safeAlternative: "Arrastre Atrás de Trineo (Backward Sled)" },
          { id: 5, name: 'Peso Muerto Rumano con Barra', muscleGroup: 'Isquios / Glúteos', description: 'Bisagra de cadera estricta, barra rozando espinillas, espalda neutra.' , images: ["images/exercises/ex_5_anat.jpg"], primaryMuscles: ["Isquiotibiales"], secondaryMuscles: ["Gemelos", "Glúteos", "Lumbar"], primaryKeys: ["hamstrings"], secondaryKeys: ["calves", "glutes", "lower back"], contraindications: ["lumbar"], contraindicationReason: "Momento flexor y cizallamiento alto en zona lumbar (L5-S1).", safeAlternative: "Hip Thrust con Barra & Pad" },
          { id: 6, name: 'Hip Thrust con Barra & Pad', muscleGroup: 'Isquios / Glúteos', description: 'Bloqueo pélvico terminal de 1s en horizontal, tibias perpendiculares.' , images: ["images/exercises/ex_6_0.jpg", "images/exercises/ex_6_1.jpg"], primaryMuscles: ["Glúteos"], secondaryMuscles: ["Gemelos", "Isquiotibiales"], primaryKeys: ["glutes"], secondaryKeys: ["calves", "hamstrings"], contraindications: [], contraindicationReason: "", safeAlternative: "" },
          { id: 7, name: 'Curl Femoral Tumbado en Camilla', muscleGroup: 'Isquios / Glúteos', description: 'Flexión controlada sin balancear zona lumbar.' , images: ["images/exercises/ex_7_0.jpg", "images/exercises/ex_7_1.jpg"], primaryMuscles: ["Isquiotibiales"], secondaryMuscles: [], primaryKeys: ["hamstrings"], secondaryKeys: [], contraindications: [], contraindicationReason: "", safeAlternative: "" },
          { id: 8, name: 'Press de Banca Plano con Barra', muscleGroup: 'Pecho', description: 'Retracción escapular activa, trayectoria en J y contacto esternal suave.' , images: ["images/exercises/ex_8_anat.jpg"], primaryMuscles: ["Pectorales"], secondaryMuscles: ["Deltoides / Hombros", "Tríceps"], primaryKeys: ["chest"], secondaryKeys: ["shoulders", "triceps"], contraindications: ["hombro"], contraindicationReason: "Estrés en cápsula anterior del hombro si los codos abren >75°.", safeAlternative: "Cruces en Polea Media / Baja" },
          { id: 9, name: 'Press Inclinado con Mancuernas', muscleGroup: 'Pecho', description: 'Banco a 30°, pronación natural y apertura de codos a 45°.' , images: ["images/exercises/ex_9_0.jpg", "images/exercises/ex_9_1.jpg"], primaryMuscles: ["Pectorales"], secondaryMuscles: ["Deltoides / Hombros", "Tríceps"], primaryKeys: ["chest"], secondaryKeys: ["shoulders", "triceps"], contraindications: ["hombro"], contraindicationReason: "Mayor implicación del deltoides anterior y manguito rotador.", safeAlternative: "Cruces en Polea Media / Baja" },
          { id: 10, name: 'Cruces en Polea Media / Baja', muscleGroup: 'Pecho', description: 'Alineación de fibras pectorales inferiores y cierre en pico de contracción.' , images: ["images/exercises/ex_10_0.jpg", "images/exercises/ex_10_1.jpg"], primaryMuscles: ["Pectorales"], secondaryMuscles: ["Deltoides / Hombros"], primaryKeys: ["chest"], secondaryKeys: ["shoulders"], contraindications: [], contraindicationReason: "", safeAlternative: "" },
          { id: 11, name: 'Dominadas Pronas / Neutras', muscleGroup: 'Espalda', description: 'Depresión escapular previa, pecho a la barra y extensión completa abajo.' , images: ["images/exercises/ex_13_anat.jpg"], primaryMuscles: ["Dorsales"], secondaryMuscles: ["Bíceps", "Espalda Media"], primaryKeys: ["lats"], secondaryKeys: ["biceps", "middle back"], contraindications: ["hombro", "muneca_codo"], contraindicationReason: "Tracción vertical máxima sobre manguito rotador y epitróclea.", safeAlternative: "Jalón al Pecho Agarre Neutro" },
          { id: 12, name: 'Remo con Barra T sobre Banco', muscleGroup: 'Espalda', description: 'Codos pegados a los costados, tracción dirigida a la cadera.' , images: ["images/exercises/ex_12_0.jpg", "images/exercises/ex_12_1.jpg"], primaryMuscles: ["Espalda Media"], secondaryMuscles: ["Bíceps", "Dorsales"], primaryKeys: ["middle back"], secondaryKeys: ["biceps", "lats"], contraindications: ["lumbar"], contraindicationReason: "Posible fatiga isométrica lumbar si se pierde apoyo pectoral.", safeAlternative: "Jalón al Pecho Agarre Neutro" },
          { id: 13, name: 'Jalón al Pecho Agarre Neutro', muscleGroup: 'Espalda', description: 'Torso inclinado 15°, tracción clavicular con parada isométrica.' , images: ["images/exercises/ex_13_anat.jpg"], primaryMuscles: ["Dorsales"], secondaryMuscles: ["Bíceps", "Espalda Media", "Deltoides / Hombros"], primaryKeys: ["lats"], secondaryKeys: ["biceps", "middle back", "shoulders"], contraindications: [], contraindicationReason: "", safeAlternative: "" },
          { id: 14, name: 'Press Militar de Pie con Barra', muscleGroup: 'Hombros', description: 'Core bloqueado, glúteos activos y bloqueo vertical sobre la cabeza.' , images: ["images/exercises/ex_14_0.jpg", "images/exercises/ex_14_1.jpg"], primaryMuscles: ["Deltoides / Hombros"], secondaryMuscles: ["Tríceps"], primaryKeys: ["shoulders"], secondaryKeys: ["triceps"], contraindications: ["hombro", "cervical", "lumbar"], contraindicationReason: "Compresión subacromial y carga axial vertical sobre raquis.", safeAlternative: "Elevaciones Laterales en Polea" },
          { id: 15, name: 'Elevaciones Laterales en Polea', muscleGroup: 'Hombros', description: 'Polea a la altura de la rodilla, plano escapular anterior 30°.' , images: ["images/exercises/ex_15_0.jpg", "images/exercises/ex_15_1.jpg"], primaryMuscles: ["Deltoides / Hombros"], secondaryMuscles: [], primaryKeys: ["shoulders"], secondaryKeys: [], contraindications: ["hombro"], contraindicationReason: "Puede generar pinzamiento si se eleva por encima de 90° en rotación interna.", safeAlternative: "Face Pull con Cuerda en Polea Alta" },
          { id: 16, name: 'Face Pull con Cuerda en Polea Alta', muscleGroup: 'Hombros', description: 'Rotación externa final con pulgares apuntando hacia atrás.' , images: ["images/exercises/ex_16_0.jpg", "images/exercises/ex_16_1.jpg"], primaryMuscles: ["Deltoides / Hombros"], secondaryMuscles: ["Espalda Media"], primaryKeys: ["shoulders"], secondaryKeys: ["middle back"], contraindications: [], contraindicationReason: "", safeAlternative: "" },
          { id: 17, name: 'Curl de Bíceps con Barra Z', muscleGroup: 'Brazos', description: 'Codos fijos a las costillas, subida explosiva y bajada en 3s.' , images: ["images/exercises/ex_17_0.jpg", "images/exercises/ex_17_1.jpg"], primaryMuscles: ["Bíceps"], secondaryMuscles: [], primaryKeys: ["biceps"], secondaryKeys: [], contraindications: ["muneca_codo"], contraindicationReason: "Tensión en flexores de muñeca y tendón distal del bíceps.", safeAlternative: "Extensión de Tríceps en Polea Cuerda" },
          { id: 18, name: 'Extensión de Tríceps en Polea Cuerda', muscleGroup: 'Brazos', description: 'Apertura de cuerda al final del recorrido concéntrico.' , images: ["images/exercises/ex_18_0.jpg", "images/exercises/ex_18_1.jpg"], primaryMuscles: ["Tríceps"], secondaryMuscles: [], primaryKeys: ["triceps"], secondaryKeys: [], contraindications: [], contraindicationReason: "", safeAlternative: "" },
          { id: 19, name: 'Pallof Press Antirrotacional', muscleGroup: 'Core', description: 'Lucha isométrica contra el vector horizontal de la polea, 3s de pausa.' , images: ["images/exercises/ex_19_anat.jpg"], primaryMuscles: ["Abdominales / Core"], secondaryMuscles: ["Pectorales", "Deltoides / Hombros", "Tríceps"], primaryKeys: ["abdominals"], secondaryKeys: ["chest", "shoulders", "triceps"], contraindications: [], contraindicationReason: "", safeAlternative: "" },
          { id: 20, name: 'Hollow Body Hold', muscleGroup: 'Core', description: 'Zona lumbar plana contra el suelo, escápulas y talones despegados.' , images: ["images/exercises/ex_20_0.jpg", "images/exercises/ex_20_1.jpg"], primaryMuscles: ["Abdominales / Core"], secondaryMuscles: [], primaryKeys: ["abdominals"], secondaryKeys: [], contraindications: ["cervical"], contraindicationReason: "Tensión cervical si no se mantiene mentón retraído.", safeAlternative: "Pallof Press Antirrotacional" },
          { id: 21, name: 'Empuje de Trineo Pesado (Sled Push)', muscleGroup: 'Trineo / Turf', description: 'Pista de césped sintético: brazos trabados, ángulo corporal a 45° y empuje potente.' , images: ["images/exercises/ex_21_0.jpg", "images/exercises/ex_21_1.jpg"], primaryMuscles: ["Cuádriceps"], secondaryMuscles: ["Gemelos", "Pectorales", "Glúteos", "Isquiotibiales", "Tríceps"], primaryKeys: ["quadriceps"], secondaryKeys: ["calves", "chest", "glutes", "hamstrings", "triceps"], contraindications: ["tobillo", "rodilla"], contraindicationReason: "Empuje de alta fuerza contra el suelo exigiendo tendón de Aquiles y rodilla.", safeAlternative: "Farmer Walk con Mancuernas Pesadas" },
          { id: 22, name: 'Arrastre Atrás de Trineo (Backward Sled)', muscleGroup: 'Trineo / Turf', description: 'Tracción de cuádriceps en cadena abierta/cerrada para protección del tendón rotuliano.' , images: ["images/exercises/ex_22_0.jpg", "images/exercises/ex_22_1.jpg"], primaryMuscles: ["Cuádriceps"], secondaryMuscles: ["Gemelos", "Antebrazos", "Glúteos", "Isquiotibiales", "Lumbar"], primaryKeys: ["quadriceps"], secondaryKeys: ["calves", "forearms", "glutes", "hamstrings", "lower back"], contraindications: [], contraindicationReason: "", safeAlternative: "" },
          { id: 23, name: 'Farmer Walk con Mancuernas Pesadas', muscleGroup: 'Trineo / Turf', description: 'Marcha erguida, hombros atrás y abajo, agarre de fuerza máxima.' , images: ["images/exercises/ex_23_0.jpg", "images/exercises/ex_23_1.jpg"], primaryMuscles: ["Antebrazos"], secondaryMuscles: ["Abdominales / Core", "Glúteos", "Isquiotibiales", "Lumbar", "Cuádriceps", "Trapecios"], primaryKeys: ["forearms"], secondaryKeys: ["abdominals", "glutes", "hamstrings", "lower back", "quadriceps", "traps"], contraindications: ["lumbar", "muneca_codo"], contraindicationReason: "Demanda alta de agarre y estabilidad lumbar bajo carga pesada.", safeAlternative: "Pallof Press Antirrotacional" }
        ]);

        const filteredExerciseCatalog = computed(() => {
          let list = exerciseCatalogue.value;
          if (exerciseFilterMuscle.value !== 'Todos') {
            list = list.filter(e => e.muscleGroup === exerciseFilterMuscle.value);
          }
          if (exerciseSearchQuery.value && exerciseSearchQuery.value.trim() !== '') {
            const q = exerciseSearchQuery.value.toLowerCase().trim();
            list = list.filter(e => e.name.toLowerCase().includes(q) || e.description.toLowerCase().includes(q));
          }
          return list;
        });

        // Estructura de Rutina (Días A, B, C y Bloques 1, 2, 3 de la Planilla Real de Matías)
        // =========================================================================
        // MÓDULO 5: GESTIÓN DE RUTINAS, BIBLIOTECA PREESTABLECIDA E HISTORIAL DE FASES
        const selectedAthleteId = ref(''); // Vacío por defecto: obliga a elegir alumno primero
        const weeksToExtend = ref(2); // Input numérico para ampliar semanas
        const isPresetLibraryModalOpen = ref(false); // Modal de Biblioteca de Rutinas Preestablecidas

        // 1. BIBLIOTECA MAESTRA DE RUTINAS PREESTABLECIDAS (ADMIN MATÍAS QUIROGA)
        const routineTemplates = ref([
          {
            id: 'tpl_principiante',
            name: 'Rutina Principiante: Adaptación Anatómica (2 Semanas)',
            author: 'Lic. Matías Quiroga (Admin)',
            totalWeeks: 2,
            activeDays: ['1', '2', '3'],
            description: 'Para alumnos nuevos luego de su evaluación física. 3 días semanales con énfasis en patrones motores básicos y movilidad.',
            sessions: {
              '1': {
                name: 'Día 1 - Patrones Básicos & Core',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación & Movilidad', exercises: [{ name: 'Movilidad de Cadera 90/90', muscleGroup: 'Core', setsCount: 2, reps: '10 c/lado', rir: '0', kilos: '0', rest: '30s' }, { name: 'Hollow Body Hold', muscleGroup: 'Core', setsCount: 3, reps: '20s', rir: '1', kilos: '0', rest: '45s' }] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Sentadilla Trasera Barra Alta', muscleGroup: 'Cuádriceps', setsCount: 3, reps: '10', rir: '3', kilos: '40', rest: '90s' }, { name: 'Press de Banca Plano con Barra', muscleGroup: 'Pecho', setsCount: 3, reps: '10', rir: '3', kilos: '35', rest: '90s' }, { name: 'Remo con Barra T sobre Banco', muscleGroup: 'Espalda', setsCount: 3, reps: '10', rir: '3', kilos: '30', rest: '90s' }] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Descompresión Lumbar en Espaldar', muscleGroup: 'Core', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                ]
              },
              '2': {
                name: 'Día 2 - Cadena Posterior & Estabilidad',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Pallof Press Antirrotacional', muscleGroup: 'Core', setsCount: 2, reps: '10', rir: '2', kilos: '10', rest: '45s' }] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Peso Muerto Rumano con Barra', muscleGroup: 'Isquios / Glúteos', setsCount: 3, reps: '10', rir: '3', kilos: '40', rest: '90s' }, { name: 'Jalón al Pecho Agarre Neutro', muscleGroup: 'Espalda', setsCount: 3, reps: '12', rir: '2', kilos: '35', rest: '60s' }] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Pectoral en Marco', muscleGroup: 'Pecho', setsCount: 2, reps: '30s', rir: '0', kilos: '0', rest: '30s' }] }
                ]
              },
              '3': {
                name: 'Día 3 - Capacidad Funcional & Pista',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Zancadas Dinámicas en Césped', muscleGroup: 'Cuádriceps', setsCount: 2, reps: '15m', rir: '0', kilos: '0', rest: '30s' }] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza & Pista', exercises: [{ name: 'Empuje de Trineo Pesado (Sled Push)', muscleGroup: 'Trineo / Turf', setsCount: 4, reps: '20m', rir: '2', kilos: '50', rest: '90s' }, { name: 'Farmer Walk con Mancuernas', muscleGroup: 'Trineo / Turf', setsCount: 3, reps: '25m', rir: '2', kilos: '16 c/m', rest: '60s' }] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Cadena Posterior', muscleGroup: 'Isquios / Glúteos', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                ]
              }
            }
          },
          {
            id: 'tpl_fase1_hipertrofia',
            name: 'Fase 1: Hipertrofia & Volumen Biomecánico (3 Semanas)',
            author: 'Lic. Matías Quiroga (Admin)',
            totalWeeks: 3,
            activeDays: ['1', '2', '3'],
            description: 'Bloque de 3 semanas con sobrecarga por volumen acumulado. Enfoque en cadencias de 2s excéntricas y RIR 2.',
            sessions: {
              '1': {
                name: 'Día 1 - Tren Superior (Empujes & Tracciones)',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Face Pull con Cuerda', muscleGroup: 'Hombros', setsCount: 3, reps: '15', rir: '2', kilos: '12', rest: '45s' }] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Press de Banca Plano con Barra', muscleGroup: 'Pecho', setsCount: 4, reps: '8-10', rir: '2', kilos: '65', rest: '120s' }, { name: 'Remo con Barra T sobre Banco', muscleGroup: 'Espalda', setsCount: 4, reps: '10', rir: '2', kilos: '50', rest: '90s' }] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Pectoral', muscleGroup: 'Pecho', setsCount: 2, reps: '40s', rir: '0', kilos: '0', rest: '30s' }] }
                ]
              },
              '2': {
                name: 'Día 2 - Tren Inferior (Cuádriceps & Cadera)',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Movilidad de Cadera 90/90', muscleGroup: 'Core', setsCount: 2, reps: '10', rir: '0', kilos: '0', rest: '30s' }] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Sentadilla Trasera Barra Alta', muscleGroup: 'Cuádriceps', setsCount: 4, reps: '8-10', rir: '2', kilos: '75', rest: '120s' }, { name: 'Sentadilla Búlgara con Mancuernas', muscleGroup: 'Cuádriceps', setsCount: 3, reps: '10 c/p', rir: '2', kilos: '16', rest: '60s' }] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Descompresión Lumbar', muscleGroup: 'Core', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                ]
              },
              '3': {
                name: 'Día 3 - Pista de Trineo & Capacidad Anaeróbica',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Zancadas Dinámicas en Césped', muscleGroup: 'Cuádriceps', setsCount: 2, reps: '15m', rir: '0', kilos: '0', rest: '45s' }] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza & Pista', exercises: [{ name: 'Empuje de Trineo Pesado (Sled Push)', muscleGroup: 'Trineo / Turf', setsCount: 5, reps: '20m', rir: '1', kilos: '80', rest: '90s' }, { name: 'Farmer Walk Pesado', muscleGroup: 'Trineo / Turf', setsCount: 4, reps: '30m', rir: '2', kilos: '28 c/m', rest: '60s' }] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Cadena Posterior', muscleGroup: 'Isquios / Glúteos', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                ]
              }
            }
          },
          {
            id: 'tpl_fase2_fuerza',
            name: 'Fase 2: Fuerza Máxima & Intensidad Mecánica (3 Semanas)',
            author: 'Lic. Matías Quiroga (Admin)',
            totalWeeks: 3,
            activeDays: ['1', '2', '3'],
            description: 'Bloque de 3 semanas que sigue a la Fase 1. Aumento de cargas, series a RIR 1 y mayor pausa entre levantamientos.',
            sessions: {
              '1': {
                name: 'Día 1 - Empujes Pesados & Torso',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Dislocaciones con Banda', muscleGroup: 'Hombros', setsCount: 2, reps: '15', rir: '0', kilos: '0', rest: '30s' }] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Press de Banca Plano con Barra', muscleGroup: 'Pecho', setsCount: 5, reps: '5-6', rir: '1', kilos: '75', rest: '150s' }, { name: 'Press Militar de Pie con Barra', muscleGroup: 'Hombros', setsCount: 4, reps: '6-8', rir: '1', kilos: '42', rest: '120s' }] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Pectoral', muscleGroup: 'Pecho', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                ]
              },
              '2': {
                name: 'Día 2 - Fuerza Máxima Tren Inferior',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Movilidad de Tobillo & Cadera', muscleGroup: 'Core', setsCount: 2, reps: '10', rir: '0', kilos: '0', rest: '30s' }] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Sentadilla Trasera Barra Alta', muscleGroup: 'Cuádriceps', setsCount: 5, reps: '5', rir: '1', kilos: '90', rest: '180s' }, { name: 'Peso Muerto Rumano con Barra', muscleGroup: 'Isquios / Glúteos', setsCount: 4, reps: '6-8', rir: '1', kilos: '85', rest: '120s' }] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Descompresión Lumbar en Espaldar', muscleGroup: 'Core', setsCount: 2, reps: '60s', rir: '0', kilos: '0', rest: '30s' }] }
                ]
              },
              '3': {
                name: 'Día 3 - Trineo de Fuerza & Aceleración',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Saltos al Cajón con Amortiguación', muscleGroup: 'Cuádriceps', setsCount: 3, reps: '5', rir: '0', kilos: '0', rest: '60s' }] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza & Pista', exercises: [{ name: 'Empuje de Trineo Pesado (Sled Push)', muscleGroup: 'Trineo / Turf', setsCount: 6, reps: '15m', rir: '1', kilos: '100', rest: '120s' }, { name: 'Arrastre Atrás de Trineo', muscleGroup: 'Trineo / Turf', setsCount: 4, reps: '20m', rir: '1', kilos: '75', rest: '90s' }] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Cadena Posterior', muscleGroup: 'Isquios / Glúteos', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                ]
              }
            }
          },
          {
            id: 'tpl_trail_potencia',
            name: 'Potencia Atlética & Pista de Trineo (5 Días)',
            author: 'Lic. Matías Quiroga (Admin)',
            totalWeeks: 6,
            activeDays: ['1', '2', '3', '4', '5'],
            description: 'Plan avanzado de 5 días para corredores y atletas federados con rotación de empujes, tracciones y pista.',
            sessions: {
              '1': { name: 'Día 1 - Potencia & Trineo en Pista', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
              '2': { name: 'Día 2 - Fuerza Máxima Tren Inferior', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
              '3': { name: 'Día 3 - Torso & Estabilidad Escapular', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
              '4': { name: 'Día 4 - Cadena Posterior & Isquios', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
              '5': { name: 'Día 5 - Readaptación & Movilidad Funcional', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] }
            }
          }
        ]);

        // 2. BASE DE DATOS DE RUTINAS POR ALUMNO (CON HISTORIAL DE PLANIFICACIONES ANTERIORES)
        const athleteRoutines = ref({
          'usr_lucas': {
            hasRoutine: true,
            activeRoutine: {
              id: 'rt_lucas_active',
              name: 'Fase 2: Fuerza Máxima & Intensidad Mecánica',
              totalWeeks: 3,
              currentWeek: 3, // Completó la semana 3 de 3!
              startDate: '2026-10-24',
              selectedDay: '1',
              activeDays: ['1', '2', '3'],
              templateId: 'tpl_fase2_fuerza',
              sessions: {
                '1': {
                  name: 'Día 1 - Empujes Pesados & Torso',
                  blocks: [
                    { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Face Pull con Cuerda', muscleGroup: 'Hombros', setsCount: 3, reps: '15', rir: '2', kilos: '12', rest: '45s' }] },
                    { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Press de Banca Plano con Barra', muscleGroup: 'Pecho', setsCount: 5, reps: '5-6', rir: '1', kilos: '75', rest: '150s' }, { name: 'Remo con Barra T sobre Banco', muscleGroup: 'Espalda', setsCount: 4, reps: '8', rir: '1', kilos: '55', rest: '90s' }] },
                    { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Pectoral', muscleGroup: 'Pecho', setsCount: 2, reps: '40s', rir: '0', kilos: '0', rest: '30s' }] }
                  ]
                },
                '2': {
                  name: 'Día 2 - Fuerza Máxima Tren Inferior',
                  blocks: [
                    { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Movilidad de Cadera 90/90', muscleGroup: 'Core', setsCount: 2, reps: '10', rir: '0', kilos: '0', rest: '30s' }] },
                    { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Sentadilla Trasera Barra Alta', muscleGroup: 'Cuádriceps', setsCount: 5, reps: '5', rir: '1', kilos: '90', rest: '180s' }, { name: 'Peso Muerto Rumano con Barra', muscleGroup: 'Isquios / Glúteos', setsCount: 4, reps: '6-8', rir: '1', kilos: '85', rest: '120s' }] },
                    { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Descompresión Lumbar', muscleGroup: 'Core', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                  ]
                },
                '3': {
                  name: 'Día 3 - Trineo de Fuerza & Aceleración',
                  blocks: [
                    { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Zancadas Dinámicas en Césped', muscleGroup: 'Cuádriceps', setsCount: 2, reps: '15m', rir: '0', kilos: '0', rest: '45s' }] },
                    { blockNum: 2, name: 'Bloque 2: Fuerza & Pista', exercises: [{ name: 'Empuje de Trineo Pesado (Sled Push)', muscleGroup: 'Trineo / Turf', setsCount: 6, reps: '15m', rir: '1', kilos: '100', rest: '120s' }] },
                    { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Cadena Posterior', muscleGroup: 'Isquios / Glúteos', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                  ]
                }
              }
            },
            routineHistory: [
              {
                id: 'rt_lucas_hist_1',
                name: 'Fase 1: Hipertrofia & Volumen Biomecánico',
                totalWeeks: 3,
                completedDate: '2026-10-23',
                activeDays: ['1', '2', '3'],
                templateId: 'tpl_fase1_hipertrofia',
                sessions: {
                  '1': {
                    name: 'Día 1 - Tren Superior (Empujes & Tracciones)',
                    blocks: [
                      { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Face Pull con Cuerda', muscleGroup: 'Hombros', setsCount: 3, reps: '15', rir: '2', kilos: '12', rest: '45s' }] },
                      { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Press de Banca Plano con Barra', muscleGroup: 'Pecho', setsCount: 4, reps: '8-10', rir: '2', kilos: '65', rest: '120s' }, { name: 'Remo con Barra T sobre Banco', muscleGroup: 'Espalda', setsCount: 4, reps: '10', rir: '2', kilos: '50', rest: '90s' }] },
                      { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Pectoral', muscleGroup: 'Pecho', setsCount: 2, reps: '40s', rir: '0', kilos: '0', rest: '30s' }] }
                    ]
                  },
                  '2': {
                    name: 'Día 2 - Tren Inferior (Cuádriceps & Cadera)',
                    blocks: [
                      { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Movilidad de Cadera 90/90', muscleGroup: 'Core', setsCount: 2, reps: '10', rir: '0', kilos: '0', rest: '30s' }] },
                      { blockNum: 2, name: 'Bloque 2: Fuerza Principal', exercises: [{ name: 'Sentadilla Trasera Barra Alta', muscleGroup: 'Cuádriceps', setsCount: 4, reps: '8-10', rir: '2', kilos: '75', rest: '120s' }, { name: 'Sentadilla Búlgara con Mancuernas', muscleGroup: 'Cuádriceps', setsCount: 3, reps: '10 c/p', rir: '2', kilos: '16', rest: '60s' }] },
                      { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Descompresión Lumbar', muscleGroup: 'Core', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                    ]
                  },
                  '3': {
                    name: 'Día 3 - Pista de Trineo & Capacidad Anaeróbica',
                    blocks: [
                      { blockNum: 1, name: 'Bloque 1: Activación', exercises: [{ name: 'Zancadas Dinámicas en Césped', muscleGroup: 'Cuádriceps', setsCount: 2, reps: '15m', rir: '0', kilos: '0', rest: '45s' }] },
                      { blockNum: 2, name: 'Bloque 2: Fuerza & Pista', exercises: [{ name: 'Empuje de Trineo Pesado (Sled Push)', muscleGroup: 'Trineo / Turf', setsCount: 5, reps: '20m', rir: '1', kilos: '80', rest: '90s' }] },
                      { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma', exercises: [{ name: 'Estiramiento Cadena Posterior', muscleGroup: 'Isquios / Glúteos', setsCount: 2, reps: '45s', rir: '0', kilos: '0', rest: '30s' }] }
                    ]
                  }
                }
              },
              {
                id: 'rt_lucas_hist_0',
                name: 'Rutina Principiante: Adaptación Anatómica',
                totalWeeks: 2,
                completedDate: '2026-10-02',
                activeDays: ['1', '2', '3'],
                templateId: 'tpl_principiante',
                sessions: {
                  '1': { name: 'Día 1 - Patrones Básicos', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Vuelta a la Calma', exercises: [] }] }
                }
              }
            ]
          },
          'usr_felipe': {
            hasRoutine: true,
            activeRoutine: {
              id: 'rt_felipe_active',
              name: 'Plan Trail Running & Fuerza Integral (5 Días)',
              totalWeeks: 8,
              currentWeek: 4,
              startDate: '2026-10-20',
              selectedDay: '1',
              activeDays: ['1', '2', '3', '4', '5'],
              templateId: 'tpl_trail_potencia',
              sessions: {
                '1': { name: 'Día 1 - Potencia & Trineo en Pista', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
                '2': { name: 'Día 2 - Fuerza Máxima Tren Inferior', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
                '3': { name: 'Día 3 - Torso & Estabilidad Escapular', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
                '4': { name: 'Día 4 - Cadena Posterior & Isquios', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
                '5': { name: 'Día 5 - Readaptación & Movilidad Funcional', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] }
              }
            },
            routineHistory: []
          },
          'usr_pepe': {
            hasRoutine: false,
            activeRoutine: null,
            routineHistory: []
          },
          'usr_luisa': {
            hasRoutine: true,
            activeRoutine: {
              id: 'rt_luisa_active',
              name: 'Preparación Atletismo Pista & Salto (4 Días)',
              totalWeeks: 6,
              currentWeek: 2,
              startDate: '2026-11-01',
              selectedDay: '1',
              activeDays: ['1', '2', '3', '4'],
              templateId: null,
              sessions: {
                '1': { name: 'Día 1 - Velocidad & Potencia Pista', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
                '2': { name: 'Día 2 - Fuerza Isquios & Glúteos', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
                '3': { name: 'Día 3 - Pliometría & Core', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] },
                '4': { name: 'Día 4 - Torso & Fuerza de Apoyo', blocks: [{ blockNum: 1, name: 'Activación', exercises: [] }, { blockNum: 2, name: 'Fuerza', exercises: [] }, { blockNum: 3, name: 'Estiramiento', exercises: [] }] }
              }
            },
            routineHistory: []
          },
          'usr_ana': { hasRoutine: false, activeRoutine: null, routineHistory: [] },
          'usr_cintia': { hasRoutine: false, activeRoutine: null, routineHistory: [] }
        });

        // 3. COMPUTED PROPERTIES DEL ALUMNO Y SU RUTINA
        const currentAthlete = computed(() => {
          if (!selectedAthleteId.value) return null;
          return systemUsers.value.find(u => u.id === selectedAthleteId.value);
        });

        const selectedAthleteName = computed(() => {
          return currentAthlete.value ? currentAthlete.value.name : '';
        });

        const currentAthleteData = computed(() => {
          if (!selectedAthleteId.value) return null;
          return athleteRoutines.value[selectedAthleteId.value] || null;
        });

        const currentAthleteRoutine = computed(() => {
          return currentAthleteData.value ? currentAthleteData.value.activeRoutine : null;
        });

        const currentAthleteHistory = computed(() => {
          return currentAthleteData.value ? (currentAthleteData.value.routineHistory || []) : [];
        });

        const isCurrentRoutineCompleted = computed(() => {
          const r = currentAthleteRoutine.value;
          if (!r) return false;
          return r.currentWeek >= r.totalWeeks;
        });

        // 4. ACCIONES DE GESTIÓN: PLANTILLAS, CLONACIÓN Y ROTACIÓN DE FASES

        // Helper para clonar profundamente una rutina sin modificar la plantilla base
        const deepClone = (obj) => JSON.parse(JSON.stringify(obj));

        // Asignar una plantilla preestablecida de la biblioteca al alumno seleccionado
        const assignPresetTemplateToAthlete = (template) => {
          if (!selectedAthleteId.value) {
            showSweetAlert('Elegí un Alumno', 'Primero debés seleccionar al alumno en la parte superior.', 'warning');
            return;
          }

          let athleteEntry = athleteRoutines.value[selectedAthleteId.value];
          if (!athleteEntry) {
            athleteEntry = { hasRoutine: false, activeRoutine: null, routineHistory: [] };
            athleteRoutines.value[selectedAthleteId.value] = athleteEntry;
          }

          // Si ya tenía una rutina activa previa, la archivamos en su historial para no perderla
          if (athleteEntry.hasRoutine && athleteEntry.activeRoutine) {
            athleteEntry.routineHistory.unshift({
              ...deepClone(athleteEntry.activeRoutine),
              archivedDate: new Date().toISOString().split('T')[0]
            });
          }

          // Clonar la plantilla preestablecida (inmutable para la biblioteca)
          const clonedSessions = deepClone(template.sessions);
          athleteEntry.activeRoutine = {
            id: 'rt_' + Date.now(),
            name: template.name,
            totalWeeks: template.totalWeeks,
            currentWeek: 1,
            startDate: new Date().toISOString().split('T')[0],
            selectedDay: template.activeDays[0] || '1',
            activeDays: [...template.activeDays],
            templateId: template.id,
            sessions: clonedSessions
          };
          athleteEntry.hasRoutine = true;

          isPresetLibraryModalOpen.value = false;
          showSweetAlert('¡Plantilla Asignada!', `Se asignó "${template.name}" a ${selectedAthleteName.value}. Las modificaciones que hagas solo afectarán a este alumno.`, 'success');
        };

        // Reactivar una rutina previa guardada en el historial del alumno (ej: volver a Rutina 1 tras 3 semanas de Rutina 2)
        const reactivateRoutineFromHistory = (histIdx) => {
          const athleteEntry = athleteRoutines.value[selectedAthleteId.value];
          if (!athleteEntry || !athleteEntry.routineHistory[histIdx]) return;

          const chosenHist = athleteEntry.routineHistory[histIdx];

          // Archivar la que estaba activa actualmente
          if (athleteEntry.activeRoutine) {
            athleteEntry.routineHistory.push({
              ...deepClone(athleteEntry.activeRoutine),
              archivedDate: new Date().toISOString().split('T')[0]
            });
          }

          // Reactivar la elegida removiéndola del índice
          athleteEntry.routineHistory.splice(histIdx, 1);
          athleteEntry.activeRoutine = {
            ...deepClone(chosenHist),
            currentWeek: 1,
            startDate: new Date().toISOString().split('T')[0],
            selectedDay: chosenHist.activeDays[0] || '1'
          };
          athleteEntry.hasRoutine = true;

          showSweetAlert('¡Fase Reactivada!', `Se cargó nuevamente "${chosenHist.name}" para ${selectedAthleteName.value}.`, 'success');
        };

        // Guardar la rutina actual de este alumno como una nueva Plantilla Preestablecida (Exclusivo Admin)
        const saveCurrentRoutineAsPresetTemplate = () => {
          const r = currentAthleteRoutine.value;
          if (!r) return;

          const newTemplate = {
            id: 'tpl_' + Date.now(),
            name: r.name + ' (Plantilla)',
            author: currentUser.value ? currentUser.value.name : 'Lic. Matías Quiroga (Admin)',
            totalWeeks: r.totalWeeks,
            activeDays: [...r.activeDays],
            description: `Plantilla creada a partir de la planificación de ${selectedAthleteName.value}.`,
            sessions: deepClone(r.sessions)
          };

          routineTemplates.value.push(newTemplate);
          showSweetAlert('¡Guardada en Biblioteca!', `"${newTemplate.name}" ahora está disponible en la Biblioteca de Rutinas Preestablecidas para cualquier alumno.`, 'success');
        };

        // Crear una nueva rutina desde cero
        const createNewRoutineForAthlete = () => {
          if (!selectedAthleteId.value) return;
          let athleteEntry = athleteRoutines.value[selectedAthleteId.value];
          if (!athleteEntry) {
            athleteEntry = { hasRoutine: false, activeRoutine: null, routineHistory: [] };
            athleteRoutines.value[selectedAthleteId.value] = athleteEntry;
          }

          if (athleteEntry.hasRoutine && athleteEntry.activeRoutine) {
            athleteEntry.routineHistory.unshift({
              ...deepClone(athleteEntry.activeRoutine),
              archivedDate: new Date().toISOString().split('T')[0]
            });
          }

          athleteEntry.activeRoutine = {
            id: 'rt_' + Date.now(),
            name: 'Nueva Planificación Personalizada (3 Días)',
            totalWeeks: 6,
            currentWeek: 1,
            startDate: new Date().toISOString().split('T')[0],
            selectedDay: '1',
            activeDays: ['1', '2', '3'],
            sessions: {
              '1': {
                name: 'Día 1 - Tren Superior (Empujes & Tracciones)',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación & Movilidad', exercises: [] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza Principal & Hipertrofia', exercises: [] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma & Estiramiento', exercises: [] }
                ]
              },
              '2': {
                name: 'Día 2 - Tren Inferior (Cuádriceps & Cadera)',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación & Movilidad', exercises: [] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza Principal & Hipertrofia', exercises: [] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma & Estiramiento', exercises: [] }
                ]
              },
              '3': {
                name: 'Día 3 - Potencia, Trineo & Core',
                blocks: [
                  { blockNum: 1, name: 'Bloque 1: Activación & Movilidad', exercises: [] },
                  { blockNum: 2, name: 'Bloque 2: Fuerza Principal & Hipertrofia', exercises: [] },
                  { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma & Estiramiento', exercises: [] }
                ]
              }
            }
          };
          athleteEntry.hasRoutine = true;
          showSweetAlert('¡Planificación Creada!', `Se inició una nueva rutina vacía para ${selectedAthleteName.value}. Podés asignarle ejercicios a cada bloque.`, 'success');
        };

        const confirmResetRoutine = () => {
          if (!selectedAthleteId.value) return;
          const r = currentAthleteRoutine.value;
          if (r && r.currentWeek < r.totalWeeks) {
            // Advierte si aún no terminó
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                title: '¿Finalizar Rutina Actual?',
                text: `A ${selectedAthleteName.value} le restan ${r.totalWeeks - r.currentWeek} semanas para terminar su ciclo. ¿Deseás archivarla en su historial y cargar una nueva?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#FF6B00',
                cancelButtonColor: '#333',
                confirmButtonText: 'Sí, Cargar Nueva Rutina',
                cancelButtonText: 'Continuar con la Actual',
                background: '#181818',
                color: '#fff'
              }).then((result) => {
                if (result.isConfirmed) {
                  createNewRoutineForAthlete();
                }
              });
              return;
            }
          }
          createNewRoutineForAthlete();
        };

        const addDayToRoutine = () => {
          const r = currentAthleteRoutine.value;
          if (!r || r.activeDays.length >= 5) return;
          const nextDayNum = String(r.activeDays.length + 1);
          r.activeDays.push(nextDayNum);
          if (!r.sessions[nextDayNum]) {
            r.sessions[nextDayNum] = {
              name: `Día ${nextDayNum} - Sesión Complementaria`,
              blocks: [
                { blockNum: 1, name: 'Bloque 1: Activación & Movilidad', exercises: [] },
                { blockNum: 2, name: 'Bloque 2: Fuerza Principal & Hipertrofia', exercises: [] },
                { blockNum: 3, name: 'Bloque 3: Vuelta a la Calma & Estiramiento', exercises: [] }
              ]
            };
          }
          r.selectedDay = nextDayNum;
          showSweetAlert('Día Habilitado', `Se agregó el Día ${nextDayNum} a la rutina de ${selectedAthleteName.value}.`, 'success');
        };

        const removeCurrentDay = () => {
          const r = currentAthleteRoutine.value;
          if (!r || r.activeDays.length <= 1) return;
          const dayToRemove = r.selectedDay;
          r.activeDays = r.activeDays.filter(d => d !== dayToRemove);
          r.selectedDay = r.activeDays[0];
          showSweetAlert('Día Removido', `Se quitó el Día ${dayToRemove} de la planificación.`, 'info');
        };

        // Ampliar semanas modifica SOLO a este alumno, sin afectar la plantilla base
        const extendRoutineWeeks = (extraWeeks) => {
          const r = currentAthleteRoutine.value;
          if (!r) return;
          const n = Number(extraWeeks) || 1;
          r.totalWeeks += n;
          showSweetAlert('Ciclo Ampliado', `Se extendió la rutina en +${n} semanas únicamente para ${selectedAthleteName.value}. Duración total: ${r.totalWeeks} semanas.`, 'success');
        };

        // Reiniciar ciclo solo cuando concluyó o con confirmación
        const restartRoutineCycle = () => {
          const r = currentAthleteRoutine.value;
          if (!r) return;
          if (r.currentWeek < r.totalWeeks) {
            showSweetAlert('Rutina en Curso', `La rutina actual de ${selectedAthleteName.value} aún está en la Semana ${r.currentWeek} de ${r.totalWeeks}. Podés reiniciar cuando el ciclo esté concluido.`, 'info');
            return;
          }
          r.currentWeek = 1;
          r.startDate = new Date().toISOString().split('T')[0];
          showSweetAlert('Ciclo Reiniciado', `La rutina de ${selectedAthleteName.value} recomenzó desde la Semana 1.`, 'success');
        };

        // Métricas de Socios para Tesorería / Padrón
        const sociosAlDiaCount = computed(() => {
          return systemSociosList.value.filter(s => s.payment_status === 'al_dia').length;
        });

        const sociosPendientesCount = computed(() => {
          return systemSociosList.value.filter(s => s.payment_status !== 'al_dia').length;
        });

        const sociosConExcepcionCount = computed(() => {
          return systemSociosList.value.filter(s => s.exception_reason && s.exception_reason.trim() !== '').length;
        });

        const totalMonthlyRevenue = computed(() => {
          return systemSociosList.value.reduce((acc, s) => {
            return acc + (Number(s.custom_price) || Number(s.base_price) || 50000);
          }, 0);
        });

        const activeSessionBlocks = computed(() => {
          if (!currentAthleteRoutine.value || !currentAthleteRoutine.value.sessions) return [];
          const session = currentAthleteRoutine.value.sessions[currentAthleteRoutine.value.selectedDay];
          return session ? session.blocks : [];
        });

        const openAddExerciseModal = (day, blockNum) => {
          currentBlockToAddExercise.value = { day, blockNum };
          exerciseSearchQuery.value = '';
          exerciseFilterMuscle.value = 'Todos';
          newExerciseInRoutine.value = {
            id: '',
            name: '',
            muscleGroup: '',
            setsCount: 3,
            reps: '10-12',
            rir: '2',
            kilos: '50',
            rest: '60s',
            notes: ''
          };
          isAddExerciseModalOpen.value = true;
        };

        const selectExerciseForRoutine = (ex) => {
          newExerciseInRoutine.value.id = ex.id;
          newExerciseInRoutine.value.name = ex.name;
          newExerciseInRoutine.value.muscleGroup = ex.muscleGroup;
        };

        const confirmAddExerciseToRoutine = () => {
          if (!newExerciseInRoutine.value.name) return;
          const { day, blockNum } = currentBlockToAddExercise.value;
          const r = currentAthleteRoutine.value;
          if (r && r.sessions[day]) {
            const block = r.sessions[day].blocks.find(b => b.blockNum === blockNum);
            if (block) {
              block.exercises.push({
                name: newExerciseInRoutine.value.name,
                muscleGroup: newExerciseInRoutine.value.muscleGroup,
                setsCount: newExerciseInRoutine.value.setsCount,
                reps: newExerciseInRoutine.value.reps,
                rir: newExerciseInRoutine.value.rir,
                kilos: newExerciseInRoutine.value.kilos,
                rest: newExerciseInRoutine.value.rest,
                notes: newExerciseInRoutine.value.notes
              });
            }
          }
          isAddExerciseModalOpen.value = false;
          showSweetAlert('¡Ejercicio Añadido!', `Se agregó ${newExerciseInRoutine.value.name} al Bloque ${blockNum} del Día ${day}.`, 'success');
        };

        const removeExerciseFromBlock = (day, blockNum, exIdx) => {
          const r = currentAthleteRoutine.value;
          if (r && r.sessions[day]) {
            const block = r.sessions[day].blocks.find(b => b.blockNum === blockNum);
            if (block && block.exercises) {
              block.exercises.splice(exIdx, 1);
            }
          }
        };

        const handleSaveRoutine = () => {
          if (!selectedAthleteId.value) return;
          const r = currentAthleteRoutine.value;
          const athName = selectedAthleteName.value;

          // Registro de auditoría
          const now = new Date();
          const dStr = now.toLocaleDateString('es-AR', { day: '2-digit', month: '2-digit', year: 'numeric' });
          const tStr = now.toLocaleTimeString('es-AR', { hour: '2-digit', minute: '2-digit' });
          const modName = currentUser.value ? currentUser.value.name : 'Administración';
          const modRole = currentUser.value ? (currentUser.value.role === 'staff' ? 'Profesor' : (currentUser.value.role === 'admin' ? 'Admin' : 'SuperAdmin')) : 'Admin';

          r.lastModifiedBy = modName;
          r.lastModifiedRole = modRole;
          r.lastModifiedAt = `${dStr} a las ${tStr} hs`;

          showSweetAlert('¡Rutina Guardada!', `La planificación "${r.name}" (${r.activeDays.length} días) quedó guardada y activa para ${athName}.`, 'success');

          // Al guardar rutina se vuelve a dejar listo para la selección de otro alumno
          selectedAthleteId.value = '';
        };



        // =========================================================================
        // MÓDULO 6: PADRÓN DE STAFF & PROFESORES (ABM)
        // =========================================================================
        const isNewStaffModalOpen = ref(false);
        const newStaffForm = ref({
          name: '',
          nickname: '',
          dni: '',
          email: '',
          phone: '',
          role: 'staff',
          shift: 'Turno Mañana (07:00 a 12:00)',
          password: ''
        });

        const staffList = ref([
          {
            id: 'usr_admin',
            name: 'Lic. Matías Quiroga',
            nickname: 'Mati',
            dni: '32100456',
            email: 'matias@enmovimiento.com',
            phone: '+54 9 3546 513159',
            role: 'admin',
            shift: 'Rotativo / Ambos Turnos',
            status: 'active'
          },
          {
            id: 'usr_staff',
            name: 'Prof. Ariadna Gómez',
            nickname: 'Ari',
            dni: '35112233',
            email: 'ariadna@enmovimiento.com',
            phone: '+54 9 3546 778899',
            role: 'staff',
            shift: 'Turno Tarde (15:00 a 22:00)',
            status: 'active'
          }
        ]);

        const openNewStaffModal = () => {
          newStaffForm.value = {
            name: '',
            nickname: '',
            dni: '',
            email: '',
            phone: '',
            role: 'staff',
            shift: 'Turno Mañana (07:00 a 12:00)',
            password: ''
          };
          isNewStaffModalOpen.value = true;
        };

        const handleCreateStaff = () => {
          // Validar DNI y correo únicos
          const exists = systemUsers.value.some(u => u.dni === newStaffForm.value.dni || u.email.toLowerCase() === newStaffForm.value.email.toLowerCase());
          if (exists) {
            showSweetAlert('Datos Duplicados', 'Ya existe un usuario registrado con ese DNI o correo electrónico.', 'error');
            return;
          }

          const newStaffMember = {
            id: 'usr_' + Date.now(),
            name: newStaffForm.value.name,
            nickname: newStaffForm.value.nickname || newStaffForm.value.name.split(' ')[0],
            role: newStaffForm.value.role,
            dni: newStaffForm.value.dni,
            email: newStaffForm.value.email.toLowerCase(),
            phone: newStaffForm.value.phone || '',
            shift: newStaffForm.value.shift,
            status: 'active',
            password: newStaffForm.value.password || 'staff123'
          };

          systemUsers.value.push(newStaffMember);
          staffList.value.push(newStaffMember);

          isNewStaffModalOpen.value = false;
          showSweetAlert('¡Profesor Registrado!', `Se dio de alta a ${newStaffMember.name} con usuario DNI ${newStaffMember.dni}.`, 'success');
        };

        const toggleStaffStatus = (staff) => {
          staff.status = staff.status === 'active' ? 'suspended' : 'active';
          showSweetAlert('Estado Actualizado', `El estado de ${staff.name} ahora es: ${staff.status === 'active' ? 'Activo' : 'Suspendido'}.`, 'info');
        };

        // =========================================================================
        // MÓDULO 7: RECONOCIMIENTOS A ATLETAS (MURO PÚBLICO & ADMIN)
        // =========================================================================
        const isNewRecognitionModalOpen = ref(false);
        const newRecognitionForm = ref({
          athleteName: '',
          achievementTitle: '',
          category: 'Carrera & Trail',
          badgeLabel: '1° Puesto 21K Trail',
          achievementDate: new Date().toISOString().split('T')[0],
          imageUrl: '/images/review-felipe.jpg',
          technicalDescription: ''
        });

        const athleteRecognitions = ref([
          {
            id: 'rec-1',
            athlete_name: 'Felipe Rossi',
            achievement_title: '1° Puesto Categoría - Carrera 21K Champaquí',
            category: 'Carrera & Trail',
            badge_label: '1° Puesto 21K',
            achievement_date: '2026-11-10',
            image_url: '/images/review-felipe.jpg',
            technicalDescription: 'Gran superación en senderos de montaña gracias al bloque de fuerza de cadera y potencia en trineo.'
          },
          {
            id: 'rec-2',
            athlete_name: 'Cintia Gómez',
            achievement_title: 'Alta Médica & Retorno al Deporte tras LCA',
            category: 'Readaptación Kinesiología',
            badge_label: 'Alta Biomecánica',
            achievement_date: '2026-11-05',
            image_url: '/images/review-cintia.jpg',
            technicalDescription: '9 meses de readaptación neuromuscular progresiva sin recurrencia de dolor o inestabilidad.'
          },
          {
            id: 'rec-3',
            athlete_name: 'Ana Suárez',
            achievement_title: 'Récord Personal en Sentadilla Trasera (110 Kg)',
            category: 'Fuerza & Powerlifting',
            badge_label: 'Récord 110 Kg',
            achievement_date: '2026-10-28',
            image_url: '/images/buzo-logo.jpg',
            technicalDescription: 'Mejora de técnica en paralelismo y control excéntrico de 3 segundos.'
          }
        ]);

        const openNewRecognitionModal = () => {
          newRecognitionForm.value = {
            athleteName: '',
            achievementTitle: '',
            category: 'Carrera & Trail',
            badgeLabel: 'Podio Regional',
            achievementDate: new Date().toISOString().split('T')[0],
            imageUrl: '/images/review-felipe.jpg',
            technicalDescription: ''
          };
          isNewRecognitionModalOpen.value = true;
        };

        
        const handleRecognitionImageUpload = (event) => {
          const file = event.target.files && event.target.files[0];
          if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
              newRecognitionForm.value.imageUrl = e.target.result;
            };
            reader.readAsDataURL(file);
          }
        };

        const handleCreateRecognition = () => {
          const newRec = {
            id: 'rec-' + Date.now(),
            athlete_name: newRecognitionForm.value.athleteName,
            achievement_title: newRecognitionForm.value.achievementTitle,
            category: newRecognitionForm.value.category,
            badge_label: newRecognitionForm.value.badgeLabel,
            achievement_date: newRecognitionForm.value.achievementDate,
            image_url: newRecognitionForm.value.imageUrl,
            technicalDescription: newRecognitionForm.value.technicalDescription
          };

          athleteRecognitions.value.unshift(newRec);

          // También agregar o actualizar el muro público de athletePosts
          if (typeof athletePosts !== 'undefined' && athletePosts.value) {
            athletePosts.value.unshift({
              id: newRec.id,
              athleteName: newRec.athlete_name,
              category: newRec.category,
              achievement: newRec.achievement_title,
              date: newRec.achievement_date,
              story: newRec.technicalDescription,
              image: newRec.image_url
            });
          }

          isNewRecognitionModalOpen.value = false;
          showSweetAlert('¡Reconocimiento Publicado!', `Se publicó el logro de ${newRec.athlete_name} en el muro de atletas.`, 'success');
        };

        const removeRecognition = (id) => {
          athleteRecognitions.value = athleteRecognitions.value.filter(r => r.id !== id);
          if (typeof athletePosts !== 'undefined' && athletePosts.value) {
            athletePosts.value = athletePosts.value.filter(p => p.id !== id);
          }
          showSweetAlert('Logro Eliminado', 'Se quitó el reconocimiento del panel y del muro.', 'info');
        };


        const isBirthdayToday = computed(() => {
          if (!currentUser.value || !currentUser.value.birthDate) return false;
          const today = new Date();
          const todayMonth = today.getMonth() + 1;
          const todayDay = today.getDate();
          const parts = currentUser.value.birthDate.split('-');
          if (parts.length === 3) {
            return parseInt(parts[1], 10) === todayMonth && parseInt(parts[2], 10) === todayDay;
          }
          return false;
        });

        // Notificaciones gestionadas exclusivamente por SweetAlert2


        // SweetAlert2 Dark/Orange Integration (ÚNICA NOTIFICACIÓN MODAL EN PANTALLA)
        const showSweetAlert = (title, message = '', icon = 'success') => {
          if (typeof Swal !== 'undefined') {
            return Swal.fire({
              title: title,
              text: message,
              icon: icon,
              background: '#181818',
              color: '#FFFFFF',
              confirmButtonColor: '#FF6B00',
              cancelButtonColor: '#2A2A2A',
              iconColor: icon === 'success' ? '#FF6B00' : (icon === 'error' ? '#EF4444' : '#3B82F6'),
              buttonsStyling: true,
              customClass: {
                popup: 'border border-[#FF6B00]/40 rounded-3xl shadow-2xl font-sans',
                title: 'text-white font-black text-xl',
                htmlContainer: 'text-gray-300 text-sm leading-relaxed mt-2',
                confirmButton: 'px-6 py-2.5 rounded-xl font-bold text-xs bg-[#FF6B00] text-white hover:bg-[#FF8833] transition shadow-lg mt-4'
              }
            });
          }
        };

        const notifySuccess = (title, message = '') => showSweetAlert(title, message, 'success');
        const notifyError = (title, message = '') => showSweetAlert(title, message, 'error');
        const notifyInfo = (title, message = '') => showSweetAlert(title, message, 'info');
        const notifyToast = (title) => showSweetAlert(title, '', 'success');


        // Navigation
        const navigateTo = (mod) => {
          currentModule.value = mod;
          isBrowsingPublic.value = true;
          isMobileDrawerOpen.value = false;
          window.scrollTo({ top: 0, behavior: 'smooth' });
        };

        const navigateToApp = (mod) => {
          appCurrentModule.value = mod;
          isBrowsingPublic.value = false;
          isMobileDrawerOpen.value = false;
          window.scrollTo({ top: 0, behavior: 'smooth' });
        };

        const appNavClass = (mod) => {
          const isActive = appCurrentModule.value === mod && !isBrowsingPublic.value;
          return [
            'w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-left group',
            isActive ? 'drawer-item-active' : 'drawer-item-inactive'
          ];
        };

        const publicNavClass = (mod) => {
          const isActive = currentModule.value === mod && (!currentUser.value || isBrowsingPublic.value);
          return [
            'w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition text-left group',
            isActive ? 'drawer-item-active' : 'drawer-item-inactive'
          ];
        };

        // Auth
        const openLoginModal = (tab = 'login') => {
          authModalTab.value = tab;
          isAuthModalOpen.value = true;
        };

        
        const inspectProfile = (role) => {
          const target = systemUsers.value.find(u => u.role === role);
          if (target) {
            currentUser.value = target;
            initProfileForm();
            if (role === 'admin') appCurrentModule.value = 'admin_sala';
            else if (role === 'staff') appCurrentModule.value = 'admin_sala';
            else if (role === 'socio') appCurrentModule.value = 'socio_turnos';
            notifyInfo('Modo Inspección', 'Ahora estás visualizando la interfaz como ' + target.name + ' (' + role + ').');
          }
        };

        const restoreSuperAdmin = () => {
          const superAdminUser = systemUsers.value.find(u => u.role === 'superadmin');
          if (superAdminUser) {
            currentUser.value = superAdminUser;
            initProfileForm();
            appCurrentModule.value = 'superadmin_tenants';
            notifySuccess('SuperAdmin Restaurado', 'Volviste al control raíz de la plataforma.');
          }
        };

        const initProfileForm = () => {
          if (!currentUser.value) return;
          profileForm.value = {
            name: currentUser.value.name,
            nickname: currentUser.value.nickname || '',
            email: currentUser.value.email,
            phone: currentUser.value.phone || '',
            birthDate: currentUser.value.birthDate || '',
            emergencyContactName: currentUser.value.emergencyContactName || '',
            emergencyContactPhone: currentUser.value.emergencyContactPhone || ''
          };
        };

        // ===================================================
        // PWA MODE, PERSISTENCIA DE SESIÓN Y GESTOS TÁCTILES
        // ===================================================
        const SESSION_STORAGE_KEY = 'kinetic_pwa_session';
        const SESSION_TTL_MS = 7 * 24 * 60 * 60 * 1000; // 7 días de validez

        const detectPwaMode = () => {
          if (typeof window === 'undefined') return false;
          const params = new URLSearchParams(window.location.search);
          const isStandalone = (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) || window.navigator.standalone === true;
          return isStandalone || params.get('mode') === 'pwa' || params.get('source') === 'pwa';
        };

        const isPwaMode = ref(detectPwaMode());
        const isMobileViewport = ref(typeof window !== 'undefined' ? window.innerWidth < 1024 : false);
        const rememberMe = ref(true);

        const persistUserSession = (user) => {
          const payload = JSON.stringify({
            userId: user.id,
            loginAt: Date.now(),
            expiresAt: Date.now() + SESSION_TTL_MS
          });
          localStorage.removeItem(SESSION_STORAGE_KEY);
          sessionStorage.removeItem(SESSION_STORAGE_KEY);
          if (rememberMe.value) {
            localStorage.setItem(SESSION_STORAGE_KEY, payload);
          } else {
            sessionStorage.setItem(SESSION_STORAGE_KEY, payload);
          }
        };

        const clearUserSession = () => {
          localStorage.removeItem(SESSION_STORAGE_KEY);
          sessionStorage.removeItem(SESSION_STORAGE_KEY);
        };

        const checkAndRestoreSession = () => {
          const raw = localStorage.getItem(SESSION_STORAGE_KEY) || sessionStorage.getItem(SESSION_STORAGE_KEY);
          if (!raw) return;
          try {
            const parsed = JSON.parse(raw);
            if (!parsed || !parsed.expiresAt || Date.now() > parsed.expiresAt) {
              clearUserSession();
          localStorage.removeItem('kinetic_sanctum_token');
          apiToken.value = '';
              if (currentUser.value) {
                currentUser.value = null;
                isBrowsingPublic.value = true;
              }
              notifyInfo('Sesión Expirada', 'Por seguridad, tu sesión venció. Volvé a iniciar sesión.');
              return;
            }
            if (!currentUser.value) {
              const foundUser = systemUsers.value.find(u => u.id === parsed.userId);
              if (foundUser) {
                currentUser.value = foundUser;
                isBrowsingPublic.value = false;
                initProfileForm();
                if (foundUser.role === 'superadmin') {
                  appCurrentModule.value = 'superadmin_tenants';
                } else if (foundUser.role === 'admin' || foundUser.role === 'staff') {
                  appCurrentModule.value = 'admin_sala';
                } else {
                  appCurrentModule.value = (isPwaMode.value || isMobileViewport.value) ? 'socio_entrenamiento' : 'socio_turnos';
                  restoreWorkoutProgress();
                }
              }
            }
          } catch (e) {
            clearUserSession();
          }
        };

        const quickTestLogin = (roleKey) => {
          if (roleKey === 'admin') {
            loginInput.value = { identifier: '32100456', password: 'admin123' };
          } else if (roleKey === 'staff') {
            loginInput.value = { identifier: '35112233', password: 'admin123' };
          } else {
            loginInput.value = { identifier: '38450123', password: 'admin123' };
          }
          handleLogin();
        };

        // Gestos táctiles (Mejores Prácticas Mobile: Edge Swipe para Drawer + Swipe entre ejercicios)
        let touchStartX = 0;
        let touchStartY = 0;
        let touchStartTime = 0;

        const handleAppTouchStart = (e) => {
          if (!e.touches || e.touches.length === 0) return;
          touchStartX = e.touches[0].clientX;
          touchStartY = e.touches[0].clientY;
          touchStartTime = Date.now();
        };

        const handleAppTouchEnd = (e) => {
          if (!e.changedTouches || e.changedTouches.length === 0) return;
          const deltaX = e.changedTouches[0].clientX - touchStartX;
          const deltaY = e.changedTouches[0].clientY - touchStartY;
          const elapsed = Date.now() - touchStartTime;

          // Ignorar gestos muy lentos o predominantemente verticales (scroll)
          if (elapsed > 600 || Math.abs(deltaX) < Math.abs(deltaY) * 1.4) return;

          // 1. Abrir Drawer deslizando desde el borde izquierdo hacia la derecha
          if (!isMobileDrawerOpen.value && isMobileViewport.value && touchStartX <= 65 && deltaX > 65) {
            isMobileDrawerOpen.value = true;
            return;
          }

          // 2. Cerrar Drawer deslizando hacia la izquierda cuando está abierto
          if (isMobileDrawerOpen.value && deltaX < -55) {
            isMobileDrawerOpen.value = false;
            return;
          }

          // 3. Navegar ejercicios en Modo Entrenamiento Activo
          if (!isMobileDrawerOpen.value && appCurrentModule.value === 'socio_entrenamiento' && isWorkoutActive.value && touchStartX > 65) {
            if (deltaX < -70) {
              nextWorkoutStep();
            } else if (deltaX > 70) {
              prevWorkoutStep();
            }
          }
        };

        // ===================================================
        // MOTOR DE ANATOMÍA MUSCULAR Y PREVENCIÓN DE LESIONES
        // ===================================================
        const injuryCatalog = [
          { key: 'lumbar', label: 'Lumbar / Hernia L5-S1' },
          { key: 'rodilla', label: 'Rodilla / Menisco / Tendón' },
          { key: 'hombro', label: 'Hombro / Manguito Rotador' },
          { key: 'cervical', label: 'Cervical / Cuello' },
          { key: 'muneca_codo', label: 'Muñeca / Codo' },
          { key: 'tobillo', label: 'Tobillo / Aquiles' }
        ];

        const getInjuryLabel = (key) => {
          return injuryCatalog.find(i => i.key === key)?.label || key;
        };

        const anatomyModalExercise = ref(null);

        const openAnatomyModal = (ex) => {
          if (!ex) return;
          anatomyModalExercise.value = ex;
        };

        const getMuscleFill = (keys) => {
          if (!anatomyModalExercise.value) return '#2B2B2B';
          const prim = anatomyModalExercise.value.primaryKeys || [];
          const sec = anatomyModalExercise.value.secondaryKeys || [];
          if (keys.some(k => prim.includes(k))) return '#FF6B00';
          if (keys.some(k => sec.includes(k))) return '#F59E0B';
          return '#2B2B2B';
        };

        const getExerciseMeta = (exName) => {
          if (!exName) return {};
          const norm = exName.toLowerCase();
          const exact = exerciseCatalogue.value.find(e => e.name.toLowerCase() === norm);
          if (exact) return exact;
          // Fuzzy keyword match for routine exercises vs catalogue
          const fuzzy = exerciseCatalogue.value.find(e => {
            const words = e.name.toLowerCase().split(' ').filter(w => w.length > 4);
            return words.some(w => norm.includes(w));
          });
          return fuzzy || {};
        };

        const getExerciseInjuryWarning = (exName, athleteInjuries) => {
          if (!athleteInjuries || !athleteInjuries.length || !exName) return null;
          const meta = getExerciseMeta(exName);
          const contras = meta.contraindications || [];
          const hit = athleteInjuries.find(inj => contras.includes(inj));
          if (!hit) return null;
          return {
            injuryKey: hit,
            injuryLabel: getInjuryLabel(hit),
            reason: meta.contraindicationReason || 'Puede sobrecargar la zona lesionada.',
            safeAlternative: meta.safeAlternative || ''
          };
        };

        const currentAthleteInjuries = computed(() => {
          if (!selectedAthleteId.value) return [];
          const u = systemUsers.value.find(x => x.id === selectedAthleteId.value);
          return u?.injuries || [];
        });

        const toggleSelectedAthleteInjury = (injKey) => {
          if (!selectedAthleteId.value) return;
          const u = systemUsers.value.find(x => x.id === selectedAthleteId.value);
          if (!u) return;
          const current = u.injuries || [];
          if (current.includes(injKey)) {
            u.injuries = current.filter(k => k !== injKey);
          } else {
            u.injuries = [...current, injKey];
          }
        };

        const replaceRoutineExerciseWithSafe = (dayKey, blockNum, exIdx, safeName) => {
          const routine = currentAthleteRoutine.value;
          if (!routine || !routine.days || !routine.days[dayKey]) return;
          const block = routine.days[dayKey].blocks.find(b => b.blockNum === blockNum);
          if (!block || !block.exercises[exIdx]) return;
          const safeMeta = getExerciseMeta(safeName);
          block.exercises[exIdx] = {
            ...block.exercises[exIdx],
            name: safeName,
            muscleGroup: safeMeta.muscleGroup || block.exercises[exIdx].muscleGroup
          };
          notifySuccess('Sustitución Segura Aplicada', 'Se reemplazó por "' + safeName + '" para proteger al alumno.');
        };

        const apiToken = ref(localStorage.getItem('kinetic_sanctum_token') || '');

        const syncSanctumTokenInBackground = async (identifier, password) => {
          try {
            const resp = await fetch('/api/v1/auth/login', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
              body: JSON.stringify({ identifier, password })
            });
            if (resp.ok) {
              const data = await resp.json();
              if (data.token) {
                apiToken.value = data.token;
                localStorage.setItem('kinetic_sanctum_token', data.token);
              }
            }
          } catch (e) {
            // Static Netlify fallback: no Laravel backend
          }
        };

        const hitlAuditResult = ref(null);
        const isAuditingHitl = ref(false);
        let hitlAbortController = null;

        const cancelHitlAudit = () => {
          if (hitlAbortController) {
            hitlAbortController.abort();
            hitlAbortController = null;
          }
          isAuditingHitl.value = false;
          notifyToast('Evaluación HITL cancelada por el usuario.');
        };

        const runHitlClinicalAudit = async () => {
          // Heurística Nielsen #5 (Prevención de errores): evitar consultas vacías/inválidas
          if (!selectedAthleteId.value) {
            notifyError('Alumno no seleccionado', 'Seleccioná un alumno del padrón antes de ejecutar la auditoría clínica HITL.');
            return;
          }

          const routine = currentAthleteRoutine.value;
          const activeDay = routine?.days?.[routine.selectedDay];
          const dayExercises = activeDay
            ? activeDay.blocks.flatMap(b => b.exercises || [])
            : [];

          const exercisesPayload = (dayExercises.length > 0 ? dayExercises : workoutExercises.value).map(ex => ({
            nombre: ex.name,
            impacto_axial: (ex.name.toLowerCase().includes('peso muerto') || ex.name.toLowerCase().includes('sentadilla')) ? 'Alto' : 'Bajo'
          }));

          if (exercisesPayload.length === 0) {
            notifyError('Rutina vacía', 'Agregá al menos un ejercicio a la rutina antes de auditar.');
            return;
          }

          isAuditingHitl.value = true;
          hitlAbortController = new AbortController();

          const athleteObj = systemUsers.value.find(u => u.id === selectedAthleteId.value);
          const clinicalNotes = (athleteObj?.injuries || []).map(k => getInjuryLabel(k));

          try {
            const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            if (apiToken.value) {
              headers['Authorization'] = 'Bearer ' + apiToken.value;
            }

            const resp = await fetch('/api/v1/rutinas/evaluar-adaptacion', {
              method: 'POST',
              headers,
              signal: hitlAbortController.signal,
              body: JSON.stringify({
                gym_id: 'tenant_calamuchita_01',
                alumno_id: String(athleteObj?.dni || selectedAthleteId.value),
                profesor_id: String(currentUser.value?.id || 'usr_admin'),
                antecedentes_clinicos: clinicalNotes,
                bloque_ejercicios_propuesto: exercisesPayload
              })
            });

            if (resp.status === 401) {
              notifyError('Sesión API no autorizada (401)', 'Volvé a iniciar sesión para renovar tu token Sanctum de seguridad.');
              return;
            }
            if (resp.status === 429) {
              notifyError('Límite de Cuota / Rate Limit (429)', 'Demasiadas consultas seguidas. Esperá unos segundos antes de reintentar.');
              return;
            }
            if (!resp.ok) {
              throw new Error('HTTP ' + resp.status);
            }

            const data = await resp.json();
            if (data.requiere_aprobacion_hitl) {
              const sub = (data.propuestas_sustitucion && data.propuestas_sustitucion[0]) ? data.propuestas_sustitucion[0] : null;
              hitlAuditResult.value = {
                status: 'PENDIENTE_HITL',
                adaptationLogId: data.adaptation_log_id || null,
                title: 'Bloqueo Preventivo (' + (data.zona_conflicto || 'Riesgo Clínico') + ')',
                reason: data.analisis_agente?.conflicto_detectado || 'Riesgo biomecánico detectado.',
                substitution: sub ? (sub.nombre + ' — ' + sub.justificacion) : null,
                telemetry: data.telemetry || null
              };
            } else {
              hitlAuditResult.value = {
                status: 'APROBADO_HITL',
                adaptationLogId: null,
                title: 'Rutina Validada Biomecánicamente',
                reason: data.mensaje || 'Sin conflictos clínicos detectados.',
                substitution: null,
                telemetry: data.telemetry || null
              };
            }
          } catch (err) {
            if (err.name === 'AbortError') return;
            // Fallback offline determinístico para Netlify estático
            const hasAxialRisk = exercisesPayload.some(ex =>
              ex.nombre.toLowerCase().includes('peso muerto') || ex.nombre.toLowerCase().includes('sentadilla')
            ) || clinicalNotes.length > 0;
            if (hasAxialRisk) {
              hitlAuditResult.value = {
                status: 'PENDIENTE_HITL',
                adaptationLogId: null,
                title: 'Bloqueo Preventivo Local (Modo Offline)',
                reason: 'Se detectaron ejercicios de carga axial alta o lesiones activas (' + (clinicalNotes.join(', ') || 'Lumbar') + ').',
                substitution: 'Puente de glúteos unipodal sobre banco (4x12, sin cizallamiento lumbar).',
                telemetry: { provider: 'deterministic-offline', latency_ms: 2, tokens_total: 0 }
              };
            } else {
              hitlAuditResult.value = {
                status: 'APROBADO_HITL',
                adaptationLogId: null,
                title: 'Rutina Validada (Modo Offline)',
                reason: 'Sin conflictos clínicos detectados.',
                substitution: null,
                telemetry: { provider: 'deterministic-offline', latency_ms: 1, tokens_total: 0 }
              };
            }
          } finally {
            isAuditingHitl.value = false;
            hitlAbortController = null;
          }
        };

        const approveHitlClinicalSubstitution = async () => {
          if (!hitlAuditResult.value) return;
          let signature = 'SIGN_LOCAL_' + Date.now().toString(36).toUpperCase();
          try {
            const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            if (apiToken.value) {
              headers['Authorization'] = 'Bearer ' + apiToken.value;
            }
            const resp = await fetch('/api/v1/kinesiologia/aprobar-sustitucion', {
              method: 'POST',
              headers,
              body: JSON.stringify({
                adaptation_log_id: hitlAuditResult.value.adaptationLogId,
                decision: 'APROBADA_POR_PROFESIONAL'
              })
            });
            if (resp.ok) {
              const data = await resp.json();
              if (data.firma_digital) signature = data.firma_digital;
            }
          } catch (e) {}

          hitlAuditResult.value = {
            ...hitlAuditResult.value,
            status: 'APROBADO_HITL',
            signature,
            title: 'Sustitución Clínica Aprobada (' + (currentUser.value?.name || 'Profe') + ')',
            reason: 'Aprobación registrada con firma HITL en auditoría kinesiológica.'
          };
          notifySuccess('Firma HITL Registrada', 'Desbloqueo aprobado con firma ' + signature);
        };

        const handleLogin = () => {
          const id = loginInput.value.identifier.trim().toLowerCase();
          const pass = loginInput.value.password.trim();

          const user = systemUsers.value.find(u => 
            (u.dni === id || u.email.toLowerCase() === id) && u.password === pass
          );

          if (!user) {
            notifyError('Credenciales Incorrectas', 'Verificá tu DNI o Correo y Contraseña.');
            return;
          }

          currentUser.value = user;
          isAuthModalOpen.value = false;
          isBrowsingPublic.value = false;
          initProfileForm();
          persistUserSession(user);
          syncSanctumTokenInBackground(id, pass);

          if (user.role === 'superadmin') {
            appCurrentModule.value = 'superadmin_tenants';
          } else if (user.role === 'admin' || user.role === 'staff') {
            appCurrentModule.value = 'admin_sala';
          } else {
            appCurrentModule.value = (isPwaMode.value || isMobileViewport.value) ? 'socio_entrenamiento' : 'socio_turnos';
                  restoreWorkoutProgress();
          }

          notifySuccess('¡Bienvenido, ' + greetingName.value + '!', 'Sesión iniciada correctamente.');
        };

        const showLegalTermsModal = () => {
          Swal.fire({
            title: 'Marco Legal & Deslinde Médico',
            html: '<div class="text-left text-xs text-gray-300 space-y-2 leading-relaxed">' +
                  '<p><strong class="text-[#FF6B00]">1. Consentimiento Informado:</strong> Declarás que los datos de salud y antecedentes declarados son verídicos y te comprometés a presentar Apto Médico vigente.</p>' +
                  '<p><strong class="text-[#FF6B00]">2. Prescripción Adaptada:</strong> Las sugerencias biomecánicas asisten al profesional; ninguna carga o sustitución clínica se ejecuta sin supervisión docente.</p>' +
                  '<p><strong class="text-[#FF6B00]">3. Privacidad de Datos:</strong> Tu legajo clínico y logs de entrenamiento se resguardan bajo confidencialidad exclusiva del centro EN.MOVIMIENTO (Versión v1.0-2026).</p>' +
                  '</div>',
            icon: 'info',
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#FF6B00',
            background: '#161616',
            color: '#fff'
          });
        };

        const handleRegister = () => {
          if (!registerForm.value.termsAccepted) {
            notifyError('Marco Legal Obligatorio', 'Debés aceptar los Términos, Condiciones y Deslinde Médico para continuar.');
            return;
          }
          if (registerForm.value.password !== registerForm.value.passwordConfirmation) {
            notifyError('Contraseñas no coinciden', 'Verificá que ambas contraseñas sean idénticas.');
            return;
          }

          const dniExists = systemUsers.value.some(u => u.dni === registerForm.value.dni.trim());
          if (dniExists) {
            notifyError('DNI ya registrado', 'El DNI ' + registerForm.value.dni + ' ya pertenece a un socio existente.');
            return;
          }

          const emailExists = systemUsers.value.some(u => u.email.toLowerCase() === registerForm.value.email.trim().toLowerCase());
          if (emailExists) {
            notifyError('Correo ya registrado', 'El correo ' + registerForm.value.email + ' ya se encuentra en uso.');
            return;
          }

          const newUser = {
            id: 'usr_' + Date.now(),
            name: registerForm.value.fullName.trim(),
            termsAcceptedAt: new Date().toISOString(),
            termsVersion: 'v1.0-2026',
            medicalWaiverAccepted: true,
            nickname: registerForm.value.nickname ? registerForm.value.nickname.trim() : '',
            role: 'socio',
            dni: registerForm.value.dni.trim(),
            email: registerForm.value.email.trim(),
            password: registerForm.value.password,
            birthDate: registerForm.value.birthDate || '',
            phone: registerForm.value.phone || '',
            plan: '3 Días / Semana'
          };

          systemUsers.value.push(newUser);
          currentUser.value = newUser;
          isAuthModalOpen.value = false;
          isBrowsingPublic.value = false;
          initProfileForm();
          appCurrentModule.value = 'socio_turnos';

          notifySuccess('¡Cuenta Creada!', 'Bienvenido a EN.MOVIMIENTO. Ya podés reservar tus turnos.');
        };

        const handleRecovery = () => {
          notifyInfo('Recuperación Enviada', 'Si el DNI o correo existe, recibirás instrucciones para restablecer tu contraseña.');
          authModalTab.value = 'login';
        };

        const logout = () => {
          clearUserSession();
          currentUser.value = null;
          isBrowsingPublic.value = !isPwaMode.value;
          currentModule.value = 'inicio';
          isMobileDrawerOpen.value = false;
          notifyToast('Sesión cerrada correctamente');
        };

        const saveUserProfile = () => {
          if (!currentUser.value) return;
          currentUser.value.name = profileForm.value.name;
          currentUser.value.nickname = profileForm.value.nickname;
          currentUser.value.email = profileForm.value.email;
          currentUser.value.phone = profileForm.value.phone;
          currentUser.value.birthDate = profileForm.value.birthDate;
          currentUser.value.emergencyContactName = profileForm.value.emergencyContactName;
          currentUser.value.emergencyContactPhone = profileForm.value.emergencyContactPhone;
          notifySuccess('Perfil Guardado', 'Tus datos se actualizaron correctamente.');
        };

        // Acciones de SuperAdmin
        const handleCreateAdmin = () => {
          const dni = newAdminForm.value.dni.trim();
          if (systemUsers.value.some(u => u.dni === dni)) {
            notifyError('DNI Existente', 'Ya existe un usuario con este DNI.');
            return;
          }
          const email = newAdminForm.value.email.trim().toLowerCase();
          if (systemUsers.value.some(u => u.email.toLowerCase() === email)) {
            notifyError('Email Existente', 'Ya existe un usuario con este correo.');
            return;
          }

          const tenant = systemTenants.value.find(t => t.id === newAdminForm.value.tenantId);
          const tenantName = tenant ? tenant.name : 'EN.MOVIMIENTO';

          const newAdmin = {
            id: 'adm_' + Date.now(),
            name: newAdminForm.value.name.trim(),
            nickname: newAdminForm.value.name.trim().split(' ')[0],
            role: 'admin',
            dni: dni,
            email: email,
            password: newAdminForm.value.password.trim(),
            tenantId: newAdminForm.value.tenantId,
            tenantName: tenantName,
            phone: ''
          };

          if (tenant) {
            tenant.owner = newAdmin.name;
            tenant.ownerDni = newAdmin.dni;
          }

          systemUsers.value.push(newAdmin);
          newAdminForm.value = { name: '', dni: '', email: '', password: 'admin123', tenantId: systemTenants.value[0]?.id || 'tenant_enmovimiento' };
          notifySuccess('¡Admin Creado!', 'La cuenta para ' + newAdmin.name + ' ha sido asignada a ' + tenantName + '. Podés ingresar con DNI ' + newAdmin.dni);
        };

        // Acciones de Admin
        const handleAdminCreateSocio = () => {
          const dni = newSocioForm.value.dni.trim();
          const email = newSocioForm.value.email.trim().toLowerCase();

          if (systemUsers.value.some(u => u.dni === dni)) {
            showSweetAlert('DNI Duplicado', 'Ya existe un socio registrado con este número de documento.', 'error');
            return;
          }
          if (systemUsers.value.some(u => u.email.toLowerCase() === email)) {
            showSweetAlert('Email Duplicado', 'Ya existe un usuario con este correo electrónico.', 'error');
            return;
          }

          const basePrices = {
            'Pase Libre': 50000,
            '3 Días / Semana': 35000,
            '2 Días / Semana': 30000,
            'Readaptación Kine': 40000
          };

          const newSocio = {
            id: 'usr_' + Date.now(),
            name: newSocioForm.value.name.trim(),
            nickname: newSocioForm.value.nickname ? newSocioForm.value.nickname.trim() : newSocioForm.value.name.trim().split(' ')[0],
            role: 'socio',
            dni: dni,
            email: email,
            phone: newSocioForm.value.phone,
            birthDate: newSocioForm.value.birthDate || null,
            plan: newSocioForm.value.plan,
            base_price: basePrices[newSocioForm.value.plan] || 50000,
            custom_price: Number(newSocioForm.value.customPrice) || basePrices[newSocioForm.value.plan] || 50000,
            exception_reason: newSocioForm.value.exceptionReason || null,
            due_day: 10,
            payment_status: 'al_dia',
            emergencyContactName: newSocioForm.value.emergencyContactName,
            emergencyContactPhone: newSocioForm.value.emergencyContactPhone,
            medicalNotes: newSocioForm.value.medicalNotes || null,
            password: 'admin123'
          };

          systemUsers.value.push(newSocio);
          isNewSocioModalOpen.value = false;
          showSweetAlert('¡Socio Registrado!', `Se dio de alta a ${newSocio.name} con plan ${newSocio.plan} y cuota de $${newSocio.custom_price.toLocaleString('es-AR')}.`, 'success');
        };

        const handleCreateNotice = () => {
          newsItems.value.unshift({
            title: newNoticeForm.value.title.trim(),
            date: 'Hoy',
            tag: 'Aviso Nuevo',
            durationBadge: newNoticeForm.value.duration,
            body: newNoticeForm.value.body.trim()
          });
          newNoticeForm.value = { title: '', duration: 'Vigente por 48 horas', body: '' };
          notifySuccess('Aviso Publicado', 'El aviso ya está visible en la cartelera de novedades.');
        };

        const incrementOccupancy = () => {
          if (gymInfo.value.currentOccupancy < gymInfo.value.capacityMax) {
            gymInfo.value.currentOccupancy++;
            notifyToast('Aforo actualizado: ' + gymInfo.value.currentOccupancy + '/12');
          }
        };

        const decrementOccupancy = () => {
          if (gymInfo.value.currentOccupancy > 0) {
            gymInfo.value.currentOccupancy--;
            notifyToast('Aforo actualizado: ' + gymInfo.value.currentOccupancy + '/12');
          }
        };

        // DATOS DE GIMNASIO (HORARIO MAÑANA CORREGIDO A 07:00 A 12:00 HS)
        const gymInfo = ref({
          address: 'Mariano Moreno 26',
          hoursMorning: '07:00 a 12:00 hs',
          hoursAfternoon: '15:00 a 22:00 hs',
          capacityMax: 12
        });

        // 24 Reseñas de WhatsApp
        const memberReviews = ref([
          {
            id: 1,
            name: 'Cintia Suarez',
            tag: 'Socia activa (+1 año)',
            rating: '10 / 10',
            avatar: 'CS',
            textPlan: 'Porque si veo cómo arranqué ya hace un poquito más de un año y teniendo en cuenta mis intereses u objetivos creo que es sumamente positivo el proceso.',
            textService: 'Nada que decir de tu atención licenciado, ni de Ariadna que a veces queda a cargo. Están atentos a cómo realizamos la rutina, siempre con un buen trato.'
          },
          {
            id: 2,
            name: 'Ani Salvay',
            tag: 'Rehabilitación 100% Recuperada',
            rating: '9.5 / 10',
            avatar: 'AS',
            textPlan: 'El plan es adecuado a mis necesidades. Valoro la diversidad y progresión de los ejercicios.',
            textService: 'Destaco tu conocimiento, disciplina y el trato afectuoso. Fui buscando una rehabilitación específica (recuperada 100%) y me recordó lo que significa estar EN MOVIMIENTO!!! Cuando falto... "mi cuerpo lo sabe".'
          },
          {
            id: 3,
            name: 'Felipe Ravallo',
            tag: 'Fuerza & Rendimiento Deportivo',
            rating: '20 / 10',
            avatar: 'FR',
            textPlan: '20/10 me gusta mucho el formato de entrenamiento. Siento que voy progresando con mi fuerza, estabilidad y elasticidad.',
            textService: '10/10 a mí me has atendido de lo mejor, nunca un inconveniente. Siento que hay un cambio tanto físico como mental desde que empecé con vos hasta el día de hoy con tu supervisión.'
          },
          {
            id: 4,
            name: 'Mariela',
            tag: 'Entrenamiento Adaptado y Progresivo',
            rating: '10 / 10',
            avatar: 'M',
            textPlan: 'Es eficaz, progresivo y se adapta a la condición de mi cuerpo. El plan es ideal para mi edad, la exigencia hace que me desafíe un poco más.',
            textService: 'Es excelente: calidez, respeto y comprensión son los rasgos más notorios. Son muy amables y respetuosos; Ari es re piola... ¡Se te extraña!'
          },
          {
            id: 5,
            name: 'Paula',
            tag: 'Fuerza & Seguridad Diaria (1.5 años)',
            rating: '10 / 10',
            avatar: 'P',
            textPlan: 'En este año y medio me siento más segura en movimientos diarios. Fuerza que no tenía, cero prácticamente.',
            textService: 'Están atentos a las necesidades o esfuerzo que pretendo alcanzar. Estoy mucho más cerca de lo que me imaginaba, creí que era imposible y con ustedes nada lo es.'
          },
          {
            id: 6,
            name: 'Nora Bianchi',
            tag: 'Salud, Movilidad y Vitalidad',
            rating: '10 / 10',
            avatar: 'NB',
            textPlan: '10 puntos porque es muy de acuerdo a mi edad. Sé que voy de a poquito.',
            textService: '10 puntos, sos una persona maravillosa, siempre con una sonrisa y dando ánimo. Me siento muy acompañada por vos y tu equipo ❤️ muchas gracias.'
          },
          {
            id: 7,
            name: 'Ceci',
            tag: 'Supervisión Individualizada',
            rating: '10 / 10',
            avatar: 'C',
            textPlan: 'Puedo lograr mis objetivos y cuando hay momentos que mi rendimiento baja por cansancio, fatiga o salud, vos acompañas el proceso, sabes cuándo exigir y cuándo no.',
            textService: 'Atención 10!! Acompañas mucho a cada alumno, personalizas y eso es indispensable y excelente. Siempre te recomiendo por tu profesionalismo como entrenador, persona y profe.'
          },
          {
            id: 8,
            name: 'Carolina B.',
            tag: 'Recuperación Funcional de Rodilla',
            rating: '10 / 10',
            avatar: 'CB',
            textPlan: 'Hasta el momento el entrenamiento me parece de 10, los ejercicios son variados y siento mejor mi rodilla que era algo que me preocupaba.',
            textService: 'Tu atención también de 10, tenés buen trato, generás buen clima en el gimnasio y estás atento a corregirme en los ejercicios.'
          },
          {
            id: 9,
            name: 'Tessa Bianchi',
            tag: 'Técnica & Corrección Continua',
            rating: '10 / 10',
            avatar: 'TB',
            textPlan: 'Todos los ejercicios planteados en los entrenamientos son los que me ayudan a llegar a mi objetivo, además de que está amoldado a lo que puedo dar.',
            textService: 'Siempre que digo que voy al gimnasio con vos hablo de cómo estás arriba de cada uno apoyando e incentivando. He ido a otros gimnasios donde no había nadie que me explique, todo lo contrario a vos.'
          },
          {
            id: 10,
            name: 'Mirta',
            tag: 'Planificación & Empatía',
            rating: '10 / 10',
            avatar: 'M',
            textPlan: 'Veo que la planificación de mis ejercicios y rutina son perfectamente adecuados a lo que necesito.',
            textService: 'Tu atención la veo enfocada a mi estado físico, muy empática... observando y corrigiendo posturas de manera sencilla y clara.'
          },
          {
            id: 11,
            name: 'Gaby',
            tag: 'Ambiente de Confianza & Constancia',
            rating: '10 / 10',
            avatar: 'G',
            textPlan: 'Es personalizado a cada uno de los que hacemos actividades en el espacio. Se incrementa gradualmente y da la posibilidad de responder.',
            textService: 'Tu atención es muy buena, con alegría y cordialidad, motiva a la actividad y se crea un ambiente de confianza. Cada mes es un logro y un avance.'
          },
          {
            id: 12,
            name: 'Celeste Arreguiz',
            tag: 'Motivación & Progresión Activa',
            rating: '10 / 10',
            avatar: 'CA',
            textPlan: '10 porque estamos con más ánimo, más activas, con ganas de seguir progresando...',
            textService: '10 porque sos responsable, atento, nos tiras siempre buena onda, siempre nos incentivas en todo... muy buen profesor sos.'
          },
          {
            id: 13,
            name: 'Javier',
            tag: 'Entrenamiento a Medida',
            rating: '10 / 10',
            avatar: 'J',
            textPlan: 'Está basado en las necesidades de la persona, es 100% personalizado.',
            textService: 'Un trato sumamente ameno y respetuoso con los clientes.'
          },
          {
            id: 14,
            name: 'María',
            tag: 'Salud Integral & Confianza',
            rating: '10 / 10',
            avatar: 'M',
            textPlan: '10 puntos porque me está haciendo bien a la salud.',
            textService: 'Porque sos responsable, sos educado y sabés lo que hacés. ¡Un abrazo!'
          },
          {
            id: 15,
            name: 'Fer Cárcar',
            tag: 'Plan Cuidado y Adaptado',
            rating: '10 / 10',
            avatar: 'FC',
            textPlan: 'Se nota un plan muy cuidado y adaptado, era exactamente lo que buscaba.',
            textService: 'Por tu atención, todo bárbaro.'
          },
          {
            id: 16,
            name: 'Cande Hormaeche',
            tag: 'Salud & Despeje Mental',
            rating: '10 / 10',
            avatar: 'CH',
            textPlan: 'Me parece que está muy bueno ya que se adapta a lo que uno quiere y no siempre es la misma rutina.',
            textService: 'Siempre buena onda y explicando todo. Me ayuda para la salud y a despejar cuando tengo la cabeza sobrepasada.'
          },
          {
            id: 17,
            name: 'Yami',
            tag: 'Tonificación & Resistencia',
            rating: '10 / 10',
            avatar: 'Y',
            textPlan: 'Noto mi cuerpo más tonificado y cuando puedo ir seguido noto más resistencia.',
            textService: '10, porque SOS atento cada vez que estoy en una mala posición o haciendo mal la fuerza.'
          },
          {
            id: 18,
            name: 'Walter',
            tag: 'Readaptación de Dolencias',
            rating: '10 / 10',
            avatar: 'W',
            textPlan: '10 porque se adecua a mis dolencias o necesidades específicas.',
            textService: '10 porque siempre estás atento a cómo hago los ejercicios y a corregir las posturas.'
          },
          {
            id: 19,
            name: 'Tali',
            tag: 'Descenso de Peso & Resistencia',
            rating: '10 / 10',
            avatar: 'T',
            textPlan: 'Vamos avanzando progresivamente a medida que el cuerpo va respondiendo a los ejercicios.',
            textService: 'Ari siempre está atenta todo el tiempo a que hagamos bien los ejercicios, y vos pendiente escribiendo todas las semanas.'
          },
          {
            id: 20,
            name: 'Maria Elena Iezzi',
            tag: 'Preparación Física para Running',
            rating: '10 / 10',
            avatar: 'ME',
            textPlan: 'Se adecua a mis necesidades con ejercicios específicos de running.',
            textService: 'Siempre atento a las consultas y con muy buena energía.'
          },
          {
            id: 21,
            name: 'Eli Gim',
            tag: 'Masa Muscular & Movilidad',
            rating: '10 / 10',
            avatar: 'EG',
            textPlan: 'Bien personalizado y va progresivamente adaptando el peso y ejercicios para ganar músculo sin perder flexibilidad.',
            textService: 'La atención de Mati y de las profes es excelente por la paciencia, la escucha y la buena onda que siempre tienen.'
          },
          {
            id: 22,
            name: 'Vero López',
            tag: 'Acompañamiento & Conexión',
            rating: '10 / 10',
            avatar: 'VL',
            textPlan: 'Me sentí súper cómoda con el proceso y el plan, sigo con incentivo para continuar.',
            textService: '¡Buenísima la atención! Atento a corregir y a ver cómo va reaccionando el cuerpo.'
          },
          {
            id: 23,
            name: 'Flavia Contreras',
            tag: 'Presencia & Guía',
            rating: '10 / 10',
            avatar: 'FC',
            textPlan: 'Me encanta el gym y el proceso que estamos llevando, es lo que necesitaba.',
            textService: 'Tu atención y presencia son un 10 de 10 💪.'
          },
          {
            id: 24,
            name: 'Marta Sanabria',
            tag: 'Constancia & Hábito de Salud',
            rating: '10 / 10',
            avatar: 'MS',
            textPlan: 'Mi objetivo es sostener el hábito del cuidado y el entrenamiento habitual y sostenido.',
            textService: 'Tu atención (10): presencia, calidez y acompañamiento en todo momento.'
          }
        ]);

        const visibleReviews = computed(() => {
          if (showAllReviews.value) return memberReviews.value;
          const total = memberReviews.value.length;
          if (total === 0) return [];
          const r1 = memberReviews.value[activeReviewIndex.value % total];
          const r2 = memberReviews.value[(activeReviewIndex.value + 1) % total];
          const r3 = memberReviews.value[(activeReviewIndex.value + 2) % total];
          return [r1, r2, r3];
        });

        const nextReview = () => {
          activeReviewIndex.value = (activeReviewIndex.value + 1) % memberReviews.value.length;
        };

        const prevReview = () => {
          activeReviewIndex.value = (activeReviewIndex.value - 1 + memberReviews.value.length) % memberReviews.value.length;
        };

        // FOTOS DE LA COMUNIDAD EN ACCIÓN (GALERÍA DE SOCIOS)
        const communityPhotos = ref([
          {
            id: 1,
            title: 'Turno Mañana — Fuerza & Movilidad',
            tag: 'Grupo Matutino',
            description: 'Entrenando desde temprano con enfoque en fuerza básica y movilidad articular.',
            horario: 'Lunes a Viernes • 07:00 a 12:00 hs',
            icon: '🌅'
          },
          {
            id: 2,
            title: 'Readaptación Funcional & Salud',
            tag: 'Rehabilitación',
            description: 'Socios recuperando patrones motores sin dolor en columna, rodilla y hombros.',
            horario: 'Atención personalizada',
            icon: '🩺'
          },
          {
            id: 3,
            title: 'Turno Tarde — Sobrecarga Progresiva',
            tag: 'Grupo Tarde / Noche',
            description: 'Microciclos de fuerza con barras olímpicas, racks y trineo de potencia.',
            horario: 'Lunes a Viernes • 15:00 a 22:00 hs',
            icon: '⚡'
          },
          {
            id: 4,
            title: 'Atletas de Running & Ciclismo',
            tag: 'Preparación Física',
            description: 'Ejercicios específicos de potencia, estabilidad unipodal y prevención de lesiones.',
            horario: 'Entrenamiento complementario',
            icon: '🏃'
          },
          {
            id: 5,
            title: 'Fuerza Femenina & Salud Articular',
            tag: 'Comunidad Femenina',
            description: 'Entrenamientos adaptados para todas las edades, ganando tono y seguridad en la vida diaria.',
            horario: 'Grupos reducidos de 10 a 12',
            icon: '💪'
          },
          {
            id: 6,
            title: 'Equipo & Staff — Matías y Profes',
            tag: 'Dirección Técnica',
            description: 'Supervisión cercana y constante, corrección en cada serie y asesoramiento integral.',
            horario: 'Lic. Matías Quiroga & Equipo',
            icon: '📋'
          }
        ]);

        // RECONOCIMIENTOS (POSTS / FEED DE LOGROS DEPORTIVOS)
        const athletePosts = ref([
          {
            id: 1,
            athleteName: 'Felipe Rossi',
            date: 'Octubre 2026',
            badge: '1° Puesto Podio',
            title: 'Campeón 21K Calamuchita Ultra Trail',
            description: 'Trabajamos 6 meses la potencia concéntrica en cuádriceps para trepadas y la estabilidad de tobillo en bajadas técnicas. Gran disciplina y constancia en cada turno de sala.',
            image: ''
          },
          {
            id: 2,
            athleteName: 'Ani Salvay',
            date: 'Septiembre 2026',
            badge: '100% Recuperada',
            title: 'Alta Médica y Regreso al Deporte',
            description: 'Llegó con limitación motriz severa tras intervención quirúrgica. Con progresión biomecánica neuromuscular recuperó su rango completo, fuerza y autonomía para moverse sin dolor.',
            image: ''
          },
          {
            id: 3,
            athleteName: 'Lucas Martínez',
            date: 'Noviembre 2026',
            badge: 'Récord Personal',
            title: '150 kg Sentadilla Libre (Técnica Impecable)',
            description: 'Constancia absoluta de 3 días semanales. Logró romper su marca con profundidad reglamentaria, control excéntrico y sin ninguna molestia lumbar.',
            image: ''
          },
          {
            id: 4,
            athleteName: 'Cintia Suarez',
            date: 'Noviembre 2026',
            badge: 'Consistencia +1 Año',
            title: 'Hábito Saludable Consolidado',
            description: 'Inició buscando recuperar vitalidad diaria. Hoy tiene una técnica de empuje y tracción intachable y es un ejemplo de energía positiva y compromiso en la sala.',
            image: ''
          },
          {
            id: 5,
            athleteName: 'Dr. Martín Gómez',
            date: 'Octubre 2026',
            badge: 'Finisher Destacado',
            title: 'Top 10 Categoría Master en Río Pinto (MTB)',
            description: 'Enfocamos la preparación en resistencia del core anteroposterior y compensación de cadena posterior para tolerar horas sobre la bicicleta sin sobrecargas.',
            image: ''
          },
          {
            id: 6,
            athleteName: 'Mariana Bellocq',
            date: 'Noviembre 2026',
            badge: 'Cero Dolor Lumbar',
            title: '18 Meses Libres de Crisis de Columna',
            description: 'El fortalecimiento glúteo y la reeducación del patrón de bisagra de cadera reemplazaron años de dolores posturales sedentarios.',
            image: ''
          }
        ]);

        // INSTALACIONES REALES DEL GIMNASIO (CUALITATIVO, SIN CANTIDADES FIJAS, SIN NUTRICIÓN)
        const gymFacilities = ref([
          {
            id: 1,
            title: 'Sala de Biomecánica & Fuerza Guiada',
            tag: 'Fuerza & Postura',
            image: '/images/gym-racks.jpg',
            description: 'Racks de sentadilla, barras olímpicas y mancuernas sobre piso amortiguado. Supervisión técnica continua y cupos reducidos para control postural estricto.',
            highlights: ['Supervisión 1:1 en sala', 'Cupos controlados (máx 12)', 'Sobrecarga progresiva']
          },
          {
            id: 2,
            title: 'Pista de Césped Sintético & Acondicionamiento',
            tag: 'Potencia & Acondicionamiento',
            image: '/images/gym-turf.jpg',
            description: 'Pista de césped de alta densidad equipada para empujes y arrastres de trineo de potencia, aceleración, trabajo metabólico y pliometría.',
            highlights: ['Trineo de potencia', 'Aceleración y agilidad', 'Transferencia deportiva']
          },
          {
            id: 3,
            title: 'Área de Entrenamiento Funcional & Movilidad',
            tag: 'Agilidad & Coordinación',
            image: '/images/gym-funcional.jpg',
            description: 'Circuitos funcionales dinámicos, pesas rusas (kettlebells), control motor y estabilidad de core para moverse con libertad y sin dolor.',
            highlights: ['Entrenamiento dinámico', 'Estabilidad del core', 'Circuitos adaptables']
          },
          {
            id: 4,
            title: 'Sector de Kinesiología & Readaptación Funcional',
            tag: 'Recuperación & Prevención',
            image: '/images/gym-rehab.jpg',
            description: 'Espacio adaptado para evaluación del movimiento, recuperación de lesiones y reentrenamiento neuromuscular asistido por el equipo profesional.',
            highlights: ['Evaluación articular', 'Prevención de lesiones', 'Readaptación progresiva']
          },
          {
            id: 5,
            title: 'Estaciones de Poleas & Biomecánica Guiada',
            tag: 'Precisión Articular',
            image: '/images/gym-poleas.jpg',
            description: 'Poleas regulables para vectores de resistencia precisos, seguros y adaptados a las palancas articulares individuales de cada alumno.',
            highlights: ['Vectores ajustables', 'Tensión constante', 'Cuidado articular']
          }
        ]);

        // Novedades
        const newsItems = ref([
          { 
            title: 'Nuevos Horarios de Sala', 
            date: '10 Nov 2026', 
            tag: 'Permanente',
            durationBadge: 'Permanente',
            body: 'La sala de entrenamiento funciona de Lunes a Viernes en dos bloques: Turno Mañana de 07:00 a 12:00 hs y Turno Tarde de 15:00 a 22:00 hs.' 
          },
          { 
            title: 'Taller de Biomecánica: Sentadilla Profunda', 
            date: '09 Nov 2026', 
            tag: 'Aviso 48 Horas',
            durationBadge: 'Vigente por 48 horas',
            body: 'Este sábado analizaremos técnica de sentadilla profunda y movilidad de tobillo con el Lic. Matías Quiroga. Cupos limitados a 12 atletas.' 
          },
          { 
            title: 'Incorporación de Mancuernas de Uretano', 
            date: '08 Nov 2026', 
            tag: 'Aviso 7 Días',
            durationBadge: 'Vigente por 7 días',
            body: 'Sumamos nuevo set de mancuernas calibradas para el bloque de fuerza y sobrecarga progresiva.' 
          }
        ]);

        // TURNOS Y RESERVAS (SOCIO) - ACTUALIZADO A HORARIO DE MAÑANA DE 07:00 A 12:00 HS
        const selectedBookingDay = ref('mon');
        const bookAsRecurring = ref(false);

        const weekDays = ref([
          { id: 'mon', label: 'Lunes', dateNumber: '10', month: 'Nov' },
          { id: 'tue', label: 'Martes', dateNumber: '11', month: 'Nov' },
          { id: 'wed', label: 'Miércoles', dateNumber: '12', month: 'Nov' },
          { id: 'thu', label: 'Jueves', dateNumber: '13', month: 'Nov' },
          { id: 'fri', label: 'Viernes', dateNumber: '14', month: 'Nov' }
        ]);

        const morningSlots = ref([
          { time: '07:00 - 08:00', occupied: 6 },
          { time: '08:00 - 09:00', occupied: 9 },
          { time: '09:00 - 10:00', occupied: 11 },
          { time: '10:00 - 11:00', occupied: 8 },
          { time: '11:00 - 12:00', occupied: 7 }
        ]);

        const afternoonSlots = ref([
          { time: '15:00 - 16:00', occupied: 7 },
          { time: '16:00 - 17:00', occupied: 9 },
          { time: '17:00 - 18:00', occupied: 12 },
          { time: '18:00 - 19:00', occupied: 11 },
          { time: '19:00 - 20:00', occupied: 10 },
          { time: '20:00 - 21:00', occupied: 8 },
          { time: '21:00 - 22:00', occupied: 5 }
        ]);

        const userReservations = ref([
          { id: 1, day: 'Lunes 10 Nov', dayId: 'mon', time: '10:00 - 11:00', isRecurring: false },
          { id: 2, day: 'Miércoles 12 Nov', dayId: 'wed', time: '18:00 - 19:00', isRecurring: true }
        ]);

        // Calendario Mensual Completo (30 Días de Noviembre 2026)
        const monthDaysAttendance = ref([
          { dayNumber: 1, dayLabel: 'Dom', attended: false, isToday: false },
          { dayNumber: 2, dayLabel: 'Lun', attended: true, isToday: false },
          { dayNumber: 3, dayLabel: 'Mar', attended: false, isToday: false },
          { dayNumber: 4, dayLabel: 'Mié', attended: true, isToday: false },
          { dayNumber: 5, dayLabel: 'Jue', attended: false, isToday: false },
          { dayNumber: 6, dayLabel: 'Vie', attended: true, isToday: false },
          { dayNumber: 7, dayLabel: 'Sáb', attended: false, isToday: false },
          { dayNumber: 8, dayLabel: 'Dom', attended: false, isToday: false },
          { dayNumber: 9, dayLabel: 'Lun', attended: true, isToday: false },
          { dayNumber: 10, dayLabel: 'Mar', attended: true, isToday: true },
          { dayNumber: 11, dayLabel: 'Mié', attended: true, isToday: false },
          { dayNumber: 12, dayLabel: 'Jue', attended: false, isToday: false },
          { dayNumber: 13, dayLabel: 'Vie', attended: true, isToday: false },
          { dayNumber: 14, dayLabel: 'Sáb', attended: false, isToday: false },
          { dayNumber: 15, dayLabel: 'Dom', attended: false, isToday: false },
          { dayNumber: 16, dayLabel: 'Lun', attended: true, isToday: false },
          { dayNumber: 17, dayLabel: 'Mar', attended: false, isToday: false },
          { dayNumber: 18, dayLabel: 'Mié', attended: true, isToday: false },
          { dayNumber: 19, dayLabel: 'Jue', attended: false, isToday: false },
          { dayNumber: 20, dayLabel: 'Vie', attended: true, isToday: false },
          { dayNumber: 21, dayLabel: 'Sáb', attended: false, isToday: false },
          { dayNumber: 22, dayLabel: 'Dom', attended: false, isToday: false },
          { dayNumber: 23, dayLabel: 'Lun', attended: true, isToday: false },
          { dayNumber: 24, dayLabel: 'Mar', attended: false, isToday: false },
          { dayNumber: 25, dayLabel: 'Mié', attended: true, isToday: false },
          { dayNumber: 26, dayLabel: 'Jue', attended: false, isToday: false },
          { dayNumber: 27, dayLabel: 'Vie', attended: true, isToday: false },
          { dayNumber: 28, dayLabel: 'Sáb', attended: false, isToday: false },
          { dayNumber: 29, dayLabel: 'Dom', attended: false, isToday: false },
          { dayNumber: 30, dayLabel: 'Lun', attended: false, isToday: false }
        ]);

        const isSlotBookedByUser = (dayId, time) => {
          return userReservations.value.some(r => r.dayId === dayId && r.time === time);
        };

        const bookSlot = (dayId, time) => {
          if (isSlotBookedByUser(dayId, time)) return;
          const dayObj = weekDays.value.find(d => d.id === dayId);
          const newId = Date.now();
          const recurring = bookAsRecurring.value;

          userReservations.value.push({
            id: newId,
            day: dayObj.label + ' ' + dayObj.dateNumber + ' ' + dayObj.month,
            dayId: dayId,
            time: time,
            isRecurring: recurring
          });

          const slot = [...morningSlots.value, ...afternoonSlots.value].find(s => s.time === time);
          if (slot && slot.occupied < 12) slot.occupied++;

          const msg = recurring 
            ? 'Turno recurrente fijado todos los ' + dayObj.label + ' a las ' + time + '.' 
            : 'Turno reservado para ' + time + '. Tu cupo quedó asegurado.';

          notifySuccess('¡Turno Asegurado!', msg);
        };

        const cancelReservationById = (id) => {
          const res = userReservations.value.find(r => r.id === id);
          if (res) {
            const slot = [...morningSlots.value, ...afternoonSlots.value].find(s => s.time === res.time);
            if (slot && slot.occupied > 0) slot.occupied--;
          }
          userReservations.value = userReservations.value.filter(r => r.id !== id);
          notifyInfo('Turno Cancelado', 'Tu cupo ha sido liberado para otro compañero de sala.');
        };

        const cancelReservationBySlot = (dayId, time) => {
          const res = userReservations.value.find(r => r.dayId === dayId && r.time === time);
          if (res) cancelReservationById(res.id);
        };

        // ENTRENAMIENTOS (3 BLOQUES)
        const workoutExercises = ref([
          {
            pattern: 'Patrón: Dominante de Rodilla (Fuerza Base)',
            name: 'Sentadilla Trasera con Barra Olímpica',
            series: '4',
            reps: '6 a 8',
            rest: '90 seg',
            cue: 'Control excéntrico en 3 segundos, apertura de rodillas en línea con los pies y torso neutro.'
          },
          {
            pattern: 'Patrón: Bisagra de Cadera (Cadena Posterior)',
            name: 'Peso Muerto Rumano con Mancuernas de Uretano',
            series: '4',
            reps: '8 a 10',
            rest: '75 seg',
            cue: 'Empuje de cadera hacia atrás manteniendo tensión constante en isquiotibiales y columna lumbar protegida.'
          },
          {
            pattern: 'Patrón: Tracción Vertical',
            name: 'Dominadas Asistidas con Banda o Jalón al Pecho en Polea',
            series: '3',
            reps: '10',
            rest: '60 seg',
            cue: 'Retracción escapular previa, codos hacia las costillas sin compensación cervical.'
          },
          {
            pattern: 'Patrón: Empuje Horizontal Unilateral',
            name: 'Press de Pecho con Mancuernas en Banco Plano',
            series: '3',
            reps: '10 a 12',
            rest: '60 seg',
            cue: 'Estabilidad de escápulas apoyadas, rango controlado a 45 grados de apertura humeral.'
          },
          {
            pattern: 'Patrón: Anti-Rotación & Estabilidad de Core',
            name: 'Press Pallof Isométrico en Polea',
            series: '3',
            reps: '30 seg / lado',
            rest: '45 seg',
            cue: 'Cadera fija mirando al frente, glúteos y transverso abdominal activos contra el torque de la polea.'
          }
        ]);

        // DOCUMENTOS DE SALUD
        // ===================================================
        // RUTINA INTERACTIVA MOBILE / PWA (PASO A PASO)
        // ===================================================
        const isWorkoutActive = ref(false);
        const isWorkoutCompleted = ref(false);
        const currentExerciseIndex = ref(0);
        const completedExercises = ref({});
        const completedSeries = ref({});
        const exerciseLogs = ref({});
        const workoutElapsedSeconds = ref(0);
        const restTimerSeconds = ref(0);
        const restTimerRunning = ref(false);
        let workoutTimerHandle = null;
        let restTimerHandle = null;

        const parseRestSeconds = (restStr) => {
          if (!restStr) return 60;
          const m = String(restStr).match(/(\d+)/);
          return m ? parseInt(m[1], 10) : 60;
        };

        const parseSeriesCount = (seriesStr) => {
          const n = parseInt(seriesStr, 10);
          return isNaN(n) || n < 1 ? 1 : Math.min(n, 8);
        };

        const allWorkoutSteps = computed(() => {
          const warmup = [
            { id: 'w1', block: 'Entrada en Calor', blockIcon: '🔥', blockColor: 'text-amber-400', pattern: 'Movilidad & Liberación', name: 'Foam Roller & Liberación Miofascial', series: '1', reps: '60 seg/zona', rest: '30 seg', restSeconds: 30, cue: 'Cuádriceps, glúteos y banda iliotibial con presión controlada.' },
            { id: 'w2', block: 'Entrada en Calor', blockIcon: '🔥', blockColor: 'text-amber-400', pattern: 'Movilidad Articular', name: 'Movilidad de Cadera 90/90', series: '2', reps: '8 reps', rest: '30 seg', restSeconds: 30, cue: 'Rotación interna y externa controlada manteniendo el tronco erguido.' },
            { id: 'w3', block: 'Entrada en Calor', blockIcon: '🔥', blockColor: 'text-amber-400', pattern: 'Activación Neuromuscular', name: 'Activación Glútea con Miniband', series: '2', reps: '12 reps', rest: '45 seg', restSeconds: 45, cue: 'Caminata lateral y puente de glúteo manteniendo rodillas alineadas.' }
          ];
          const main = workoutExercises.value.map((ex, i) => ({
            id: 'm' + i,
            block: 'Fuerza Principal',
            blockIcon: '⚡',
            blockColor: 'text-[#FF6B00]',
            pattern: ex.pattern,
            name: ex.name,
            series: ex.series,
            reps: ex.reps,
            rest: ex.rest,
            restSeconds: parseRestSeconds(ex.rest),
            cue: ex.cue
          }));
          const cooldown = [
            { id: 'c1', block: 'Vuelta a la Calma', blockIcon: '🧘', blockColor: 'text-blue-400', pattern: 'Elongación Muscular', name: 'Estiramiento Isquiotibial & Psoas', series: '2', reps: '40 seg/lado', rest: '20 seg', restSeconds: 20, cue: 'Postura de caballero, elongación suave sin rebote.' },
            { id: 'c2', block: 'Vuelta a la Calma', blockIcon: '🧘', blockColor: 'text-blue-400', pattern: 'Descarga Axial', name: 'Descompresión Espinal / Postura Niño', series: '1', reps: '60 seg', rest: '20 seg', restSeconds: 20, cue: 'Respiración profunda nasal expandiendo costillas posteriores.' },
            { id: 'c3', block: 'Vuelta a la Calma', blockIcon: '🧘', blockColor: 'text-blue-400', pattern: 'Regulación Autonómica', name: 'Respiración Diafragmática 4-4-6', series: '3', reps: '1 ciclo', rest: '15 seg', restSeconds: 15, cue: 'Inhalá 4 seg, retené 4 seg y exhalá lento en 6 seg.' }
          ];
          return [...warmup, ...main, ...cooldown];
        });

        const currentWorkoutStep = computed(() => allWorkoutSteps.value[currentExerciseIndex.value] || null);
        const currentStepSeriesCount = computed(() => currentWorkoutStep.value ? parseSeriesCount(currentWorkoutStep.value.series) : 1);
        const completedCount = computed(() => Object.values(completedExercises.value).filter(Boolean).length);
        const workoutProgressPercent = computed(() => {
          const total = allWorkoutSteps.value.length;
          return total ? Math.round((completedCount.value / total) * 100) : 0;
        });

        const formattedWorkoutTime = computed(() => {
          const mins = Math.floor(workoutElapsedSeconds.value / 60);
          const secs = workoutElapsedSeconds.value % 60;
          return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        });

        const startWorkoutClock = () => {
          if (workoutTimerHandle) clearInterval(workoutTimerHandle);
          workoutTimerHandle = setInterval(() => {
            workoutElapsedSeconds.value++;
          }, 1000);
        };

        const stopWorkoutClock = () => {
          if (workoutTimerHandle) {
            clearInterval(workoutTimerHandle);
            workoutTimerHandle = null;
          }
          if (restTimerHandle) {
            clearInterval(restTimerHandle);
            restTimerHandle = null;
          }
          restTimerRunning.value = false;
        };

        const startRestTimer = (seconds) => {
          if (restTimerHandle) clearInterval(restTimerHandle);
          restTimerSeconds.value = seconds || 60;
          restTimerRunning.value = true;
          restTimerHandle = setInterval(() => {
            if (restTimerSeconds.value > 1) {
              restTimerSeconds.value--;
            } else {
              clearInterval(restTimerHandle);
              restTimerHandle = null;
              restTimerRunning.value = false;
              restTimerSeconds.value = 0;
              if (navigator.vibrate) navigator.vibrate([80, 50, 80]);
              notifyToast('¡Descanso terminado! Vamos con la siguiente serie.');
            }
          }, 1000);
        };

        const startWorkoutSession = () => {
          isWorkoutCompleted.value = false;
          isWorkoutActive.value = true;
          startWorkoutClock();
          if (!isCurrentUserInRoom.value && currentUser.value) {
            checkInCurrentUser();
          }
        };

        const startWorkoutAtStep = (idx) => {
          currentExerciseIndex.value = idx;
          startWorkoutSession();
        };

        const pauseWorkoutToSummary = () => {
          isWorkoutActive.value = false;
        };

        const toggleSeriesCheck = (exIdx, sNum, restSecs) => {
          const key = exIdx + '_' + sNum;
          const nextState = !completedSeries.value[key];
          completedSeries.value = { ...completedSeries.value, [key]: nextState };
          if (nextState) {
            if (navigator.vibrate) navigator.vibrate(25);
            startRestTimer(restSecs);
          }
          saveWorkoutProgress();
        };

        const completeAndNextExercise = () => {
          completedExercises.value = { ...completedExercises.value, [currentExerciseIndex.value]: true };
          if (navigator.vibrate) navigator.vibrate(40);
          if (restTimerHandle) {
            clearInterval(restTimerHandle);
            restTimerHandle = null;
            restTimerRunning.value = false;
          }
          if (currentExerciseIndex.value < allWorkoutSteps.value.length - 1) {
            currentExerciseIndex.value++;
            saveWorkoutProgress();
          } else {
            isWorkoutActive.value = false;
            isWorkoutCompleted.value = true;
            stopWorkoutClock();
            saveWorkoutProgress();
            notifySuccess('¡Rutina Completada!', 'Excelente sesión en EN.MOVIMIENTO.');
          }
        };

        const prevWorkoutStep = () => {
          if (currentExerciseIndex.value > 0) currentExerciseIndex.value--;
        };

        const nextWorkoutStep = () => {
          if (currentExerciseIndex.value < allWorkoutSteps.value.length - 1) currentExerciseIndex.value++;
        };

        const goToWorkoutStep = (idx) => {
          currentExerciseIndex.value = idx;
        };

        const currentExerciseLog = computed(() => {
          return exerciseLogs.value[currentExerciseIndex.value] || { weightKg: 0, rpe: 7 };
        });

        const loggedExercisesSummary = computed(() => {
          return Object.entries(exerciseLogs.value)
            .filter(([, log]) => log && (Number(log.weightKg) > 0 || log.rpe))
            .map(([idx, log]) => ({
              name: allWorkoutSteps.value[Number(idx)]?.name || ('Ejercicio #' + (Number(idx) + 1)),
              weightKg: log.weightKg || 0,
              rpe: log.rpe || null
            }));
        });

        const getWorkoutStorageKey = () => {
          const uid = currentUser.value?.id || 'guest';
          return 'kinetic_workout_progress_' + uid;
        };

        const saveWorkoutProgress = () => {
          if (!currentUser.value) return;
          try {
            const todayStr = new Date().toISOString().slice(0, 10);
            localStorage.setItem(getWorkoutStorageKey(), JSON.stringify({
              savedDate: todayStr,
              isWorkoutActive: isWorkoutActive.value,
              isWorkoutCompleted: isWorkoutCompleted.value,
              currentExerciseIndex: currentExerciseIndex.value,
              completedExercises: completedExercises.value,
              completedSeries: completedSeries.value,
              exerciseLogs: exerciseLogs.value,
              workoutElapsedSeconds: workoutElapsedSeconds.value
            }));
          } catch (e) {}
        };

        const restoreWorkoutProgress = () => {
          if (!currentUser.value) return;
          try {
            const raw = localStorage.getItem(getWorkoutStorageKey());
            if (!raw) return;
            const parsed = JSON.parse(raw);
            const todayStr = new Date().toISOString().slice(0, 10);
            if (parsed && parsed.savedDate === todayStr) {
              currentExerciseIndex.value = parsed.currentExerciseIndex || 0;
              completedExercises.value = parsed.completedExercises || {};
              completedSeries.value = parsed.completedSeries || {};
              exerciseLogs.value = parsed.exerciseLogs || {};
              workoutElapsedSeconds.value = parsed.workoutElapsedSeconds || 0;
              isWorkoutCompleted.value = !!parsed.isWorkoutCompleted;
              if (parsed.isWorkoutActive && !parsed.isWorkoutCompleted) {
                isWorkoutActive.value = true;
                startWorkoutClock();
              }
            } else {
              localStorage.removeItem(getWorkoutStorageKey());
            }
          } catch (e) {}
        };

        const updateCurrentExerciseWeight = (val) => {
          const num = Math.max(0, parseFloat(val) || 0);
          const prev = exerciseLogs.value[currentExerciseIndex.value] || { weightKg: 0, rpe: 7 };
          exerciseLogs.value = { ...exerciseLogs.value, [currentExerciseIndex.value]: { ...prev, weightKg: num } };
          saveWorkoutProgress();
        };

        const adjustCurrentWeight = (delta) => {
          const curr = Number(currentExerciseLog.value.weightKg) || 0;
          updateCurrentExerciseWeight(Math.max(0, curr + delta));
        };

        const setCurrentExerciseRpe = (rpeVal) => {
          const prev = exerciseLogs.value[currentExerciseIndex.value] || { weightKg: 0, rpe: 7 };
          exerciseLogs.value = { ...exerciseLogs.value, [currentExerciseIndex.value]: { ...prev, rpe: rpeVal } };
          saveWorkoutProgress();
        };

        const resetWorkoutSession = () => {
          stopWorkoutClock();
          isWorkoutActive.value = false;
          isWorkoutCompleted.value = false;
          currentExerciseIndex.value = 0;
          completedExercises.value = {};
          completedSeries.value = {};
          exerciseLogs.value = {};
          workoutElapsedSeconds.value = 0;
          try { localStorage.removeItem(getWorkoutStorageKey()); } catch (e) {}
        };

        const userDocuments = ref([
          {
            id: 1,
            title: 'Certificado Médico de Apto Físico 2026',
            date: '15 Mar 2026',
            size: '1.4 MB PDF',
            status: 'Vigente (Vence 15/03/2027)'
          },
          {
            id: 2,
            title: 'Ficha de Evaluación Biomecánica Inicial',
            date: '20 Feb 2026',
            size: '850 KB PDF',
            status: 'Aprobado Lic. Matías Quiroga'
          }
        ]);

        // ATLETAS EN SALA (ADMIN LIVE - GESTIONADO REACTIVAMENTE)

        // PWA Install
        const deferredPrompt = ref(null);
        onMounted(() => {
          checkAndRestoreSession();
          window.addEventListener('resize', () => {
            isMobileViewport.value = window.innerWidth < 1024;
          });
          document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
              checkAndRestoreSession();
            }
          });
          if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('sw.js').catch(console.warn);
          }
          window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt.value = e;
          });
        });

        const triggerPwaInstall = async () => {
          if (deferredPrompt.value) {
            deferredPrompt.value.prompt();
            await deferredPrompt.value.userChoice;
            deferredPrompt.value = null;
          } else {
            notifyInfo('Instalar App', 'En Chrome pulsa los 3 puntos ⋮ y selecciona "Instalar aplicación", o en iPhone pulsa Compartir y "Agregar al inicio".');
          }
        };

        
        // ===================================================
        // TEST INTERACTIVO & CAPTURA DE LEADS (FUTUROS SOCIOS)
        // ===================================================
        const interactiveTestStep = ref(1);
        const testAnswers = ref({ q1: null, q2: null, q3: null });
        const leadFormName = ref('');
        const leadFormPhone = ref('');
        const adminSociosTab = ref('padron');
        const leadSearch = ref('');
        const leadFilterStatus = ref('all');

        const initialLeads = [
          {
            id: 1,
            name: 'Martina Morales',
            phone: '3546 401122',
            recommendedDiscipline: 'Sala de Biomecánica & Fuerza Guiada',
            goal: 'Ganar fuerza real, masa muscular y mejorar postura',
            date: '14/11/2026',
            status: 'Pendiente',
            notes: 'Interesada en turno mañana (08:00 hs).'
          },
          {
            id: 2,
            name: 'Esteban Gómez',
            phone: '3546 554433',
            recommendedDiscipline: 'Entrenamiento Funcional & Acondicionamiento',
            goal: 'Moverse sin dolor, agilidad y salud integral',
            date: '13/11/2026',
            status: 'Contactado',
            notes: 'Coordinando clase de prueba para el martes.'
          },
          {
            id: 3,
            name: 'Federico Baldi',
            phone: '3546 498877',
            recommendedDiscipline: 'Funcional Cross & Potencia',
            goal: 'Desafiarme con alta intensidad, potencia y WODs',
            date: '12/11/2026',
            status: 'Convertido',
            notes: 'Inscripto en Plan 3 Días / Semana.'
          }
        ];

        let savedLeads = null;
        try {
          const raw = localStorage.getItem('enmovimiento_leads');
          if (raw) savedLeads = JSON.parse(raw);
        } catch (e) {}
        const leadsList = ref(savedLeads || initialLeads);

        const testResult = computed(() => {
          const counts = { A: 0, B: 0, C: 0 };
          if (testAnswers.value.q1) counts[testAnswers.value.q1]++;
          if (testAnswers.value.q2) counts[testAnswers.value.q2]++;
          if (testAnswers.value.q3) counts[testAnswers.value.q3]++;

          let maxKey = 'A';
          if (counts.B > counts[maxKey]) maxKey = 'B';
          if (counts.C > counts[maxKey]) maxKey = 'C';

          if (maxKey === 'A') {
            return {
              type: 'A',
              title: 'Sala de Biomecánica & Fuerza Guiada',
              badge: 'Enfoque Técnico 1:1',
              icon: '🏋️',
              goal: 'Fuerza, masa muscular y salud postural',
              summary: 'Tu perfil encaja a la perfección con nuestro trabajo de Fuerza y Biomecánica. Con cupos de 12 personas y la supervisión del Lic. Matías Quiroga, vas a progresar semana a semana con una técnica segura, sobrecarga progresiva y cero improvisación.',
              features: ['Supervisión técnica permanente', 'Racks, barras olímpicas y mancuernas', 'Planificación adaptada a tus palancas']
            };
          } else if (maxKey === 'B') {
            return {
              type: 'B',
              title: 'Funcional Cross & Potencia',
              badge: 'Alta Exigencia & Desafío',
              icon: '⚡',
              goal: 'Potencia, intensidad y superación física',
              summary: 'Buscás superación, intensidad y dinamismo. Nuestro bloque de potencia combina levantamientos con barra, pesas rusas (kettlebells) y pista de trineo para llevar tu rendimiento al siguiente nivel sin descuidar la técnica.',
              features: ['Circuitos de alta intensidad', 'Empujes y arrastres de trineo en césped', 'Entorno dinámico y desafante']
            };
          } else {
            return {
              type: 'C',
              title: 'Entrenamiento Funcional & Acondicionamiento',
              badge: 'Salud Integral & Agilidad',
              icon: '🏃‍♂️',
              goal: 'Movilidad, agilidad y vitalidad diaria',
              summary: 'Tu prioridad es moverte con libertad, ganar energía y entrenar sin dolores articulares. Nuestros circuitos de movilidad, agilidad en pista y estabilidad de core son el camino ideal para una vida activa y saludable.',
              features: ['Movilidad articular y core', 'Circuitos ágiles sin impacto lesivo', 'Acondicionamiento metabólico continuo']
            };
          }
        });

        const selectTestAnswer = (qKey, optKey) => {
          testAnswers.value[qKey] = optKey;
        };

        const nextTestStep = () => {
          if (interactiveTestStep.value === 1 && !testAnswers.value.q1) return;
          if (interactiveTestStep.value === 2 && !testAnswers.value.q2) return;
          if (interactiveTestStep.value < 4) {
            interactiveTestStep.value++;
          }
        };

        const prevTestStep = () => {
          if (interactiveTestStep.value > 1) {
            interactiveTestStep.value--;
          }
        };

        const restartInteractiveTest = () => {
          testAnswers.value = { q1: null, q2: null, q3: null };
          interactiveTestStep.value = 1;
        };

        const submitLead = () => {
          if (!leadFormName.value.trim() || !leadFormPhone.value.trim()) {
            Swal.fire({
              icon: 'warning',
              title: 'Datos Incompletos',
              text: 'Por favor completá tu nombre y número de WhatsApp para reservar tu clase de prueba.',
              background: '#1A1A1A',
              color: '#fff',
              confirmButtonColor: '#FF6B00'
            });
            return;
          }

          const newLead = {
            id: Date.now(),
            name: leadFormName.value.trim(),
            phone: leadFormPhone.value.trim(),
            recommendedDiscipline: testResult.value.title,
            goal: testResult.value.goal,
            date: new Date().toLocaleDateString('es-AR'),
            status: 'Pendiente',
            notes: 'Interesado capturado desde el test interactivo de la web.'
          };

          leadsList.value.unshift(newLead);
          try {
            localStorage.setItem('enmovimiento_leads', JSON.stringify(leadsList.value));
          } catch(e) {}

          const cleanPhone = leadFormPhone.value.replace(/\D/g, '');
          const waMsg = encodeURIComponent('Hola Matías! Hice el test en la web de EN.MOVIMIENTO y mi perfil recomendado es ' + testResult.value.title + '. Mi nombre es ' + newLead.name + '. Me gustaría coordinar mi clase de prueba!');
          const waUrl = 'https://wa.me/5493546513159?text=' + waMsg;

          Swal.fire({
            icon: 'success',
            title: '¡Clase de Prueba Solicitada!',
            html: `
              <p style="font-size: 14px; color: #ddd; margin-bottom: 12px;">
                Excelente <strong>${newLead.name}</strong>. Guardamos tu solicitud para <strong>${testResult.value.title}</strong>.
              </p>
              <p style="font-size: 13px; color: #aaa; margin-bottom: 16px;">
                El Lic. Matías Quiroga se comunicará a la brevedad, o podés enviarle un WhatsApp directo ahora mismo:
              </p>
              <a href="${waUrl}" target="_blank" style="display: inline-block; padding: 10px 18px; border-radius: 10px; background: #FF6B00; color: #fff; font-weight: bold; font-size: 13px; text-decoration: none;">
                Abrir WhatsApp con Matías
              </a>
            `,
            background: '#181818',
            color: '#fff',
            showConfirmButton: true,
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#333'
          });

          leadFormName.value = '';
          leadFormPhone.value = '';
        };

        const updateLeadStatus = (lead, newStatus) => {
          lead.status = newStatus;
          try {
            localStorage.setItem('enmovimiento_leads', JSON.stringify(leadsList.value));
          } catch(e) {}
        };

        const filteredLeads = computed(() => {
          return leadsList.value.filter(l => {
            const matchesSearch = !leadSearch.value || l.name.toLowerCase().includes(leadSearch.value.toLowerCase()) || l.phone.includes(leadSearch.value);
            const matchesStatus = leadFilterStatus.value === 'all' || l.status === leadFilterStatus.value;
            return matchesSearch && matchesStatus;
          });
        });

        const convertLeadToSocio = (lead) => {
          adminSociosTab.value = 'padron';
          openNewSocioModal();
          newSocioData.value.name = lead.name;
          newSocioData.value.phone = lead.phone;
          newSocioData.value.notes = 'Prospecto del test web. Disciplina sugerida: ' + lead.recommendedDiscipline;
          lead.status = 'Convertido';
          try {
            localStorage.setItem('enmovimiento_leads', JSON.stringify(leadsList.value));
          } catch(e) {}
        };
        
        
        // =========================================================================
        // REFACTOR Y FUNCIONALIDADES DE AVANCE (COMITÉ AGÉNTICO)
        // =========================================================================

        // 1. Plan change handler in modal (sets default price)
        const handlePlanChangeInModal = (selectedPlan) => {
          if (!selectedPlan) return;
          newSocioForm.value.plan = selectedPlan;
          if (selectedPlan.includes('2 Días')) {
            newSocioForm.value.customPrice = 29000;
          } else if (selectedPlan.includes('3 Días')) {
            newSocioForm.value.customPrice = 35000;
          } else if (selectedPlan.includes('Pase Libre')) {
            newSocioForm.value.customPrice = 50000;
          }
        };

        watch(() => newSocioForm.value.plan, (newP) => {
          if (newP) handlePlanChangeInModal(newP);
        });

        // CTA Navegar directamente a rutina de socio
        const goToAthleteRoutine = (athleteId) => {
          selectedAthleteId.value = athleteId;
          navigateToApp('admin_rutinas');
        };

        // 2. Open athlete routine from padrón directly with CTA
        const openAthleteRoutineFromPadron = (socio) => {
          selectedAthleteId.value = socio.id;
          navigateToApp('admin_rutinas');
        };

        // 3. Header clean role label (no role for socio, no Tenant Owner)
        const cleanRoleLabel = computed(() => {
          if (!currentUser.value) return '';
          if (currentUser.value.role === 'admin') return 'Admin';
          if (currentUser.value.role === 'staff') return 'Profesor';
          if (currentUser.value.role === 'superadmin') return 'SuperAdmin';
          return '';
        });

        // 4. Live Room & Dynamic Check-In (Auto checkout on day change)
        const todayIsoStr = new Date().toISOString().split('T')[0];
        let initialLive = [];

        try {
          const storedLive = localStorage.getItem('enmovimiento_live_athletes');
          if (storedLive) {
            const parsed = JSON.parse(storedLive);
            // AUTO CHECKOUT RULE: Purge athletes from previous days
            initialLive = parsed.filter(a => a.checkInDate === todayIsoStr);
          }
        } catch(e) {}

        const liveAthletes = ref(initialLive);

        const saveLiveAthletes = () => {
          try {
            localStorage.setItem('enmovimiento_live_athletes', JSON.stringify(liveAthletes.value));
          } catch(e) {}
        };

        const isCurrentUserInRoom = computed(() => {
          if (!currentUser.value || currentUser.value.role !== 'socio') return false;
          return liveAthletes.value.some(a => a.name.toLowerCase() === currentUser.value.name.toLowerCase());
        });

        const checkInCurrentUser = () => {
          if (!currentUser.value) return;
          const now = new Date();
          const timeStr = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')} hs`;
          
          if (!liveAthletes.value.some(a => a.name.toLowerCase() === currentUser.value.name.toLowerCase())) {
            liveAthletes.value.push({
              id: Date.now(),
              athleteId: currentUser.value.id || 999,
              name: currentUser.value.name,
              slot: 'Turno en Curso',
              checkInTime: timeStr,
              checkInDate: todayIsoStr
            });
            saveLiveAthletes();
            showSweetAlert('¡Bienvenido a la Sala!', 'Registramos tu ingreso en vivo. ¡Buen entrenamiento!', 'success');
          }
        };

        const checkOutCurrentUser = () => {
          if (!currentUser.value) return;
          liveAthletes.value = liveAthletes.value.filter(a => a.name.toLowerCase() !== currentUser.value.name.toLowerCase());
          saveLiveAthletes();
          showSweetAlert('¡Sesión Finalizada!', 'Marcaste tu salida de sala con éxito. ¡A recuperar!', 'info');
        };

        const checkOutAthlete = (athId) => {
          liveAthletes.value = liveAthletes.value.filter(a => a.athleteId !== athId && a.id !== athId);
          saveLiveAthletes();
          showSweetAlert('Salida Registrada', 'El atleta ha salido de la sala.', 'info');
        };

        // Manual check-in modal
        const isManualCheckInModalOpen = ref(false);
        const manualCheckInAthleteId = ref('');

        const openManualCheckInModal = () => {
          manualCheckInAthleteId.value = '';
          isManualCheckInModalOpen.value = true;
        };

        const confirmManualCheckIn = () => {
          const socio = systemSociosList.value.find(s => s.id === Number(manualCheckInAthleteId.value));
          if (!socio) return;
          
          const now = new Date();
          const timeStr = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')} hs`;
          
          if (!liveAthletes.value.some(a => a.athleteId === socio.id)) {
            liveAthletes.value.push({
              id: Date.now(),
              athleteId: socio.id,
              name: socio.name,
              slot: 'Turno en Curso',
              checkInTime: timeStr,
              checkInDate: todayIsoStr
            });
            saveLiveAthletes();
            isManualCheckInModalOpen.value = false;
            showSweetAlert('Ingreso Manual Exitoso', `${socio.name} fue registrado en la sala.`, 'success');
          } else {
            isManualCheckInModalOpen.value = false;
            showSweetAlert('Ya Presente', `${socio.name} ya figura en sala.`, 'warning');
          }
        };

        // 5. Historial de Fases Modal
        const isRoutineHistoryModalOpen = ref(false);

        // 6. ABM de Plantillas Maestras (Biblioteca de Rutinas)
        const isEditingTemplateModalOpen = ref(false);
        const editingTemplateForm = ref({
          id: null,
          name: '',
          totalWeeks: 3,
          daysCount: 3,
          description: '',
          days: []
        });

        const openEditTemplate = (template) => {
          editingTemplateForm.value = JSON.parse(JSON.stringify(template));
          isEditingTemplateModalOpen.value = true;
        };

        const openCreateTemplate = () => {
          editingTemplateForm.value = {
            id: null,
            name: '',
            totalWeeks: 3,
            daysCount: 3,
            description: '',
            days: [
              { dayNumber: 1, dayName: 'Día 1 - Tren Superior', block1: [], block2: [], block3: [] },
              { dayNumber: 2, dayName: 'Día 2 - Tren Inferior', block1: [], block2: [], block3: [] },
              { dayNumber: 3, dayName: 'Día 3 - Fullbody & Potencia', block1: [], block2: [], block3: [] }
            ]
          };
          isEditingTemplateModalOpen.value = true;
        };

        const saveEditingTemplate = () => {
          if (!editingTemplateForm.value.name.trim()) return;
          
          if (editingTemplateForm.value.id) {
            // Edit existing
            const idx = routineTemplates.value.findIndex(t => t.id === editingTemplateForm.value.id);
            if (idx !== -1) {
              routineTemplates.value[idx] = JSON.parse(JSON.stringify(editingTemplateForm.value));
            }
            showSweetAlert('Plantilla Modificada', `Se guardaron los cambios en "${editingTemplateForm.value.name}".`, 'success');
          } else {
            // Create new
            const newT = {
              ...JSON.parse(JSON.stringify(editingTemplateForm.value)),
              id: 'template-' + Date.now(),
              badge: `${editingTemplateForm.value.totalWeeks} Semanas`,
              tags: [`${editingTemplateForm.value.daysCount} Días`, 'Personalizada']
            };
            routineTemplates.value.push(newT);
            showSweetAlert('Plantilla Creada', `Se creó la plantilla "${newT.name}" en la biblioteca.`, 'success');
          }
          isEditingTemplateModalOpen.value = false;
        };

        const deletePresetTemplate = (templateId) => {
          Swal.fire({
            title: '¿Eliminar plantilla?',
            text: 'Esta plantilla se quitará de la biblioteca maestra.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            background: '#1A1A1A',
            color: '#fff',
            confirmButtonColor: '#e11d48'
          }).then((res) => {
            if (res.isConfirmed) {
              routineTemplates.value = routineTemplates.value.filter(t => t.id !== templateId);
              showSweetAlert('Plantilla Eliminada', 'Se quitó la plantilla de la biblioteca.', 'info');
            }
          });
        };

        // 7. Navegador Horario & Calendario de Turnos (Admin Sala)
        const selectedScheduleDateObj = ref(new Date());

        const formattedSalaScheduleDate = computed(() => {
          const d = selectedScheduleDateObj.value;
          const days = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
          const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
          return `${days[d.getDay()]}, ${d.getDate()} de ${months[d.getMonth()]}`;
        });

        const navigateScheduleDay = (delta) => {
          const curr = new Date(selectedScheduleDateObj.value);
          curr.setDate(curr.getDate() + delta);
          selectedScheduleDateObj.value = curr;
        };

        const resetScheduleToToday = () => {
          selectedScheduleDateObj.value = new Date();
        };

        // Mock booked athletes per slot (dynamic distribution)
        const morningScheduleSlots = computed(() => {
          return [
            { time: '07:00 hs', bookedCount: 5, athletes: ['Lucas Martínez', 'Luisa Gómez', 'Felipe Rossi', 'Ana Suárez', 'Pepe Rodríguez'] },
            { time: '08:00 hs', bookedCount: 9, athletes: ['Cintia Suárez', 'Esteban Gómez', 'Martina Morales', 'Federico Baldi', 'Santiago Rossi', 'Laura Rossi', 'Ani Salvay', 'Javier López', 'Carla Ruiz'] },
            { time: '09:00 hs', bookedCount: 12, athletes: ['Lucas Martínez', 'Luisa Gómez', 'Felipe Rossi', 'Ana Suárez', 'Pepe Rodríguez', 'Cintia Suárez', 'Esteban Gómez', 'Martina Morales', 'Federico Baldi', 'Santiago Rossi', 'Laura Rossi', 'Ani Salvay'] },
            { time: '10:00 hs', bookedCount: 7, athletes: ['Lucas Martínez', 'Luisa Gómez', 'Felipe Rossi', 'Pepe Rodríguez', 'Martina Morales', 'Santiago Rossi', 'Laura Rossi'] },
            { time: '11:00 hs', bookedCount: 4, athletes: ['Ana Suárez', 'Cintia Suárez', 'Esteban Gómez', 'Federico Baldi'] }
          ];
        });

        const afternoonScheduleSlots = computed(() => {
          return [
            { time: '15:00 hs', bookedCount: 6, athletes: ['Lucas Martínez', 'Felipe Rossi', 'Pepe Rodríguez', 'Laura Rossi', 'Javier López', 'Carla Ruiz'] },
            { time: '16:00 hs', bookedCount: 8, athletes: ['Luisa Gómez', 'Ana Suárez', 'Cintia Suárez', 'Esteban Gómez', 'Martina Morales', 'Santiago Rossi', 'Ani Salvay', 'Federico Baldi'] },
            { time: '17:00 hs', bookedCount: 11, athletes: ['Lucas Martínez', 'Luisa Gómez', 'Felipe Rossi', 'Ana Suárez', 'Pepe Rodríguez', 'Cintia Suárez', 'Esteban Gómez', 'Martina Morales', 'Laura Rossi', 'Ani Salvay', 'Carla Ruiz'] },
            { time: '18:00 hs', bookedCount: 12, athletes: ['Lucas Martínez', 'Luisa Gómez', 'Felipe Rossi', 'Ana Suárez', 'Pepe Rodríguez', 'Cintia Suárez', 'Esteban Gómez', 'Martina Morales', 'Federico Baldi', 'Santiago Rossi', 'Laura Rossi', 'Ani Salvay'] },
            { time: '19:00 hs', bookedCount: 10, athletes: ['Lucas Martínez', 'Luisa Gómez', 'Felipe Rossi', 'Ana Suárez', 'Pepe Rodríguez', 'Cintia Suárez', 'Martina Morales', 'Santiago Rossi', 'Laura Rossi', 'Javier López'] },
            { time: '20:00 hs', bookedCount: 7, athletes: ['Esteban Gómez', 'Federico Baldi', 'Santiago Rossi', 'Laura Rossi', 'Ani Salvay', 'Carla Ruiz', 'Pepe Rodríguez'] },
            { time: '21:00 hs', bookedCount: 3, athletes: ['Lucas Martínez', 'Luisa Gómez', 'Felipe Rossi'] }
          ];
        });

        const isSlotDetailModalOpen = ref(false);
        const selectedSlotDetail = ref({ time: '', bookedCount: 0, athletes: [] });

        const openSlotDetailModal = (slot) => {
          selectedSlotDetail.value = slot;
          isSlotDetailModalOpen.value = true;
        };

        const openReassignModal = (athleteName) => {
          Swal.fire({
            title: `Reasignar Turno a ${athleteName}`,
            html: `
              <p style="font-size: 13px; color: #aaa; margin-bottom: 12px;">Elegí el nuevo horario para notificar al socio:</p>
              <select id="swal-new-slot" style="width: 100%; background: #222; color: #fff; padding: 10px; border-radius: 8px; border: 1px solid #444;">
                <option value="08:00 hs">Mañana • 08:00 hs</option>
                <option value="09:00 hs">Mañana • 09:00 hs</option>
                <option value="16:00 hs">Tarde • 16:00 hs</option>
                <option value="17:00 hs">Tarde • 17:00 hs</option>
                <option value="19:00 hs">Tarde • 19:00 hs</option>
              </select>
            `,
            showCancelButton: true,
            confirmButtonText: '<svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -5v5h5"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 5v-5h-5"/></svg> Reasignar y Notificar',
            cancelButtonText: 'Cancelar',
            background: '#181818',
            color: '#fff',
            confirmButtonColor: '#FF6B00'
          }).then((res) => {
            if (res.isConfirmed) {
              const newHour = document.getElementById('swal-new-slot').value;
              showSweetAlert('Turno Reasignado', `Se reprogramó el turno de ${athleteName} a las ${newHour} y se envió una notificación a su perfil.`, 'success');
            }
          });
        };

        const confirmCancelSlot = (athleteName) => {
          Swal.fire({
            title: `¿Cancelar reserva de ${athleteName}?`,
            text: 'Se liberará el cupo de la sala y se notificará al alumno.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, cancelar turno',
            cancelButtonText: 'Volver',
            background: '#1A1A1A',
            color: '#fff',
            confirmButtonColor: '#e11d48'
          }).then((res) => {
            if (res.isConfirmed) {
              selectedSlotDetail.value.athletes = selectedSlotDetail.value.athletes.filter(a => a !== athleteName);
              selectedSlotDetail.value.bookedCount = selectedSlotDetail.value.athletes.length;
              showSweetAlert('Turno Cancelado', `Se liberó el cupo de ${athleteName} para este horario.`, 'info');
            }
          });
        };

        // 8. SuperAdmin: Tenant Modules Configuration
        const isTenantModulesModalOpen = ref(false);
        const selectedTenantForModules = ref({
          name: '',
          modules: { aforo: true, rutinas: true, socios: true, pagos: true, staff: true, reconocimientos: true }
        });

        // Initialize tenant modules if not present
        systemTenants.value.forEach(t => {
          if (!t.modules) {
            t.modules = { aforo: true, rutinas: true, socios: true, pagos: true, staff: true, reconocimientos: true };
          }
        });

        const openTenantModulesModal = (tenant) => {
          if (!tenant.modules) {
            tenant.modules = { aforo: true, rutinas: true, socios: true, pagos: true, staff: true, reconocimientos: true };
          }
          selectedTenantForModules.value = tenant;
          isTenantModulesModalOpen.value = true;
        };

        const saveTenantModules = () => {
          isTenantModulesModalOpen.value = false;
          showSweetAlert('Configuración Guardada', `Módulos actualizados para ${selectedTenantForModules.value.name}.`, 'success');
        };

        const getTenantModulesSummary = (tenant) => {
          if (!tenant.modules) return 'Full Pack';
          const total = Object.values(tenant.modules).filter(Boolean).length;
          return total === 6 ? 'Full Pack (6/6)' : `Personalizado (${total}/6)`;
        };

        // 9. Paginación Universal
        // Socios Padrón
        const socioPage = ref(1);
        const socioPerPage = ref(10);
        const socioTotalPages = computed(() => Math.ceil(systemSociosList.value.length / socioPerPage.value) || 1);
        const paginatedSocios = computed(() => {
          const start = (socioPage.value - 1) * socioPerPage.value;
          return systemSociosList.value.slice(start, start + socioPerPage.value);
        });

        // Leads
        const leadPage = ref(1);
        const leadPerPage = ref(10);
        const leadTotalPages = computed(() => Math.ceil(filteredLeads.value.length / leadPerPage.value) || 1);
        const paginatedLeads = computed(() => {
          const start = (leadPage.value - 1) * leadPerPage.value;
          return filteredLeads.value.slice(start, start + leadPerPage.value);
        });

        // Pagos
        const paymentPage = ref(1);
        const paymentPerPage = ref(10);
        const paymentTotalPages = computed(() => Math.ceil(filteredPaymentHistory.value.length / paymentPerPage.value) || 1);
        const paginatedPayments = computed(() => {
          const start = (paymentPage.value - 1) * paymentPerPage.value;
          return filteredPaymentHistory.value.slice(start, start + paymentPerPage.value);
        });

        
        
        // =========================================================================
        // NAVEGADOR DE SALA: +/- 15 DÍAS & DATEPICKER DIRECTO
        // =========================================================================
        
        // =========================================================================
        // CALENDARIO BIMESTRAL (MES EN CURSO + MES SIGUIENTE)
        // =========================================================================
        const isMonthCalendarModalOpen = ref(false);
        const calendarBaseMonthOffset = ref(0);

        const calendarTwoMonths = computed(() => {
          const result = [];
          const now = new Date();
          const todayIso = `${now.getFullYear()}-${String(now.getMonth()+1).padStart(2,'0')}-${String(now.getDate()).padStart(2,'0')}`;
          
          const selDate = selectedScheduleDateObj.value;
          const selIso = `${selDate.getFullYear()}-${String(selDate.getMonth()+1).padStart(2,'0')}-${String(selDate.getDate()).padStart(2,'0')}`;

          const monthNames = [
            'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 
            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
          ];

          for (let m = 0; m < 2; m++) {
            const targetMonthDate = new Date(now.getFullYear(), now.getMonth() + calendarBaseMonthOffset.value + m, 1);
            const year = targetMonthDate.getFullYear();
            const month = targetMonthDate.getMonth();
            const monthTitle = `${monthNames[month]} ${year}`;

            const totalDays = new Date(year, month + 1, 0).getDate();

            let firstDayIndex = targetMonthDate.getDay() - 1;
            if (firstDayIndex === -1) firstDayIndex = 6;

            const days = [];
            for (let d = 1; d <= totalDays; d++) {
              const iso = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
              days.push({
                day: d,
                year,
                month,
                iso,
                isToday: iso === todayIso,
                isSelected: iso === selIso
              });
            }

            result.push({
              year,
              month,
              monthTitle,
              firstDayIndex,
              days
            });
          }
          return result;
        });

        const openMonthCalendarModal = () => {
          calendarBaseMonthOffset.value = 0;
          isMonthCalendarModalOpen.value = true;
        };

        const navigateCalendarMonths = (delta) => {
          calendarBaseMonthOffset.value += delta;
        };

        const selectMonthCalendarDay = (dayObj) => {
          selectedScheduleDateObj.value = new Date(dayObj.year, dayObj.month, dayObj.day);
          const d = selectedScheduleDateObj.value;
          selectedScheduleDateIso.value = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
          isMonthCalendarModalOpen.value = false;
        };

        const selectedScheduleDateIso = ref(new Date().toISOString().split('T')[0]);

        const onScheduleDateIsoChange = () => {
          if (selectedScheduleDateIso.value) {
            const parts = selectedScheduleDateIso.value.split('-');
            const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            selectedScheduleDateObj.value = d;
          }
        };

        const scheduleDatePills = computed(() => {
          const pills = [];
          const base = new Date(selectedScheduleDateObj.value);
          const days = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
          const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
          const now = new Date();
          const todayIsoStr = `${now.getFullYear()}-${String(now.getMonth()+1).padStart(2,'0')}-${String(now.getDate()).padStart(2,'0')}`;

          for (let i = -15; i <= 15; i++) {
            const d = new Date(base);
            d.setDate(d.getDate() + i);
            const iso = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
            const isSelected = i === 0;
            const isToday = iso === todayIsoStr;
            pills.push({
              dateObj: d,
              isoStr: iso,
              dayOfWeek: days[d.getDay()],
              dayNum: d.getDate(),
              monthName: months[d.getMonth()],
              isSelected,
              isToday
            });
          }
          return pills;
        });

        const selectSchedulePill = (dateObj) => {
          selectedScheduleDateObj.value = new Date(dateObj);
          const d = selectedScheduleDateObj.value;
          selectedScheduleDateIso.value = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
        };

        // =========================================================================
        // GESTIÓN Y MODIFICACIÓN DE SOCIOS (ADMIN vs PROFE)
        // =========================================================================
        const isEditSocioModalOpen = ref(false);
        const editSocioForm = ref({
          id: '',
          name: '',
          nickname: '',
          dni: '',
          phone: '',
          email: '',
          emergencyContactName: '',
          emergencyContactPhone: '',
          plan: '3 Días / Semana',
          customPrice: 35000,
          exceptionReason: '',
          clinicalNotes: ''
        });

        const openEditSocioModal = (socio) => {
          editSocioForm.value = {
            id: socio.id,
            name: socio.name,
            nickname: socio.nickname || '',
            dni: socio.dni,
            phone: socio.phone || '',
            email: socio.email || '',
            emergencyContactName: socio.emergencyContactName || '',
            emergencyContactPhone: socio.emergencyContactPhone || '',
            plan: socio.plan || '3 Días / Semana',
            customPrice: socio.custom_price || socio.base_price || 35000,
            exceptionReason: socio.exception_reason || '',
            clinicalNotes: socio.clinicalNotes || ''
          };
          isEditSocioModalOpen.value = true;
        };

        const handleEditPlanChange = (planName) => {
          if (planName === '2 Días / Semana') {
            editSocioForm.value.customPrice = 29000;
          } else if (planName === '3 Días / Semana') {
            editSocioForm.value.customPrice = 35000;
          } else if (planName === 'Pase Libre') {
            editSocioForm.value.customPrice = 50000;
          }
        };

        const handleSaveEditSocio = () => {
          const socio = systemUsers.value.find(u => u.id === editSocioForm.value.id);
          if (socio) {
            socio.name = editSocioForm.value.name;
            socio.nickname = editSocioForm.value.nickname;
            socio.phone = editSocioForm.value.phone;
            socio.emergencyContactName = editSocioForm.value.emergencyContactName;
            socio.emergencyContactPhone = editSocioForm.value.emergencyContactPhone;
            socio.clinicalNotes = editSocioForm.value.clinicalNotes;

            // Restricción: solo el Admin / SuperAdmin puede modificar planes y precios
            if (currentUser.value && currentUser.value.role !== 'staff') {
              socio.plan = editSocioForm.value.plan;
              socio.custom_price = Number(editSocioForm.value.customPrice);
              socio.exception_reason = editSocioForm.value.exceptionReason;
            }

            showSweetAlert('Ficha Actualizada', `La ficha de ${socio.name} ha sido actualizada correctamente.`, 'success');
          }
          isEditSocioModalOpen.value = false;
        };

        // =========================================================================
        // ACCESO RÁPIDO A PERFILES (TESTING FACILITADO)
        // =========================================================================
        const quickLogin = (userId) => {
          const target = systemUsers.value.find(u => u.id === userId);
          if (target) {
            currentUser.value = target;
            isBrowsingPublic.value = false;
            isAuthModalOpen.value = false;

            if (target.role === 'superadmin') {
              appCurrentModule.value = 'superadmin_tenants';
            } else if (target.role === 'admin' || target.role === 'staff') {
              appCurrentModule.value = 'admin_sala';
            } else {
              appCurrentModule.value = 'socio_turnos';
            }

            showSweetAlert('Sesión Iniciada', `Has ingresado como ${target.name} (${roleLabel.value}).`, 'success');
          }
        };

        
        // =========================================================================
        // BANCO DE EJERCICIOS DEL GIMNASIO (ABM BIOMECÁNICO)
        // =========================================================================
        
        // =========================================================================
        // GESTIÓN DINÁMICA DE GRUPOS MUSCULARES / PATRONES
        // =========================================================================
        const initialGroups = [
          'Cuádriceps',
          'Isquios / Glúteos',
          'Pecho',
          'Espalda',
          'Hombros',
          'Brazos',
          'Core',
          'Trineo / Turf'
        ];

        let loadedGroups = initialGroups;
        try {
          const savedGroups = localStorage.getItem('enmovimiento_muscle_groups');
          if (savedGroups) {
            loadedGroups = JSON.parse(savedGroups);
          }
        } catch(e) {}

        const muscleGroupsList = ref(loadedGroups);
        const isNewGroupModalOpen = ref(false);
        const newGroupNameInput = ref('');

        const openNewGroupModal = () => {
          newGroupNameInput.value = '';
          isNewGroupModalOpen.value = true;
        };

        const handleCreateMuscleGroup = () => {
          const val = newGroupNameInput.value.trim();
          if (!val) return;

          if (muscleGroupsList.value.some(g => g.toLowerCase() === val.toLowerCase())) {
            showSweetAlert('Grupo Existente', `El grupo "${val}" ya se encuentra registrado.`, 'warning');
            return;
          }

          muscleGroupsList.value.push(val);
          try {
            localStorage.setItem('enmovimiento_muscle_groups', JSON.stringify(muscleGroupsList.value));
          } catch(e) {}

          if (exerciseForm.value) {
            exerciseForm.value.muscleGroup = val;
          }

          showSweetAlert('Grupo Creado', `El grupo muscular "${val}" ha sido agregado al sistema.`, 'success');
          isNewGroupModalOpen.value = false;
        };

        const exerciseAbmSearch = ref('');
        const exerciseAbmMuscleFilter = ref('Todos');
        const exerciseAbmOriginFilter = ref('todos');
        const exerciseAbmPage = ref(1);
        const exerciseAbmPerPage = ref(10);

        const isExerciseModalOpen = ref(false);
        const exerciseForm = ref({
          isEditing: false,
          id: null,
          name: '',
          muscleGroup: 'Cuádriceps',
          equipment: 'Barra Olímpica',
          pattern: 'Dominante de Rodilla',
          difficulty: 'Intermedio',
          description: ''
        });

        const customGymExercisesCount = computed(() => {
          return exerciseCatalogue.value.filter(e => e.customGym).length;
        });

        const getMuscleBadgeColor = (muscle) => {
          const map = {
            'Cuádriceps': 'bg-blue-500/20 text-blue-400 border border-blue-500/30',
            'Isquios / Glúteos': 'bg-purple-500/20 text-purple-400 border border-purple-500/30',
            'Pecho': 'bg-amber-500/20 text-amber-400 border border-amber-500/30',
            'Espalda': 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30',
            'Hombros': 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/30',
            'Brazos': 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30',
            'Core': 'bg-rose-500/20 text-rose-400 border border-rose-500/30',
            'Trineo / Turf': 'bg-[#FF6B00]/20 text-[#FF6B00] border border-[#FF6B00]/30'
          };
          return map[muscle] || 'bg-gray-700 text-gray-300';
        };

        const filteredAbmExercises = computed(() => {
          let list = exerciseCatalogue.value;
          if (exerciseAbmMuscleFilter.value !== 'Todos') {
            list = list.filter(e => e.muscleGroup === exerciseAbmMuscleFilter.value);
          }
          if (exerciseAbmOriginFilter.value === 'propios') {
            list = list.filter(e => e.customGym);
          } else if (exerciseAbmOriginFilter.value === 'base') {
            list = list.filter(e => !e.customGym);
          }
          if (exerciseAbmSearch.value && exerciseAbmSearch.value.trim() !== '') {
            const q = exerciseAbmSearch.value.toLowerCase().trim();
            list = list.filter(e => 
              e.name.toLowerCase().includes(q) || 
              (e.description && e.description.toLowerCase().includes(q)) ||
              (e.equipment && e.equipment.toLowerCase().includes(q)) ||
              (e.pattern && e.pattern.toLowerCase().includes(q))
            );
          }
          return list;
        });

        const exerciseAbmTotalPages = computed(() => {
          return Math.ceil(filteredAbmExercises.value.length / exerciseAbmPerPage.value) || 1;
        });

        const paginatedAbmExercises = computed(() => {
          const start = (exerciseAbmPage.value - 1) * exerciseAbmPerPage.value;
          return filteredAbmExercises.value.slice(start, start + exerciseAbmPerPage.value);
        });

        const openCreateExerciseModal = () => {
          exerciseForm.value = {
            isEditing: false,
            id: null,
            name: '',
            muscleGroup: 'Cuádriceps',
            equipment: 'Barra Olímpica',
            pattern: 'Dominante de Rodilla',
            difficulty: 'Intermedio',
            description: ''
          };
          isExerciseModalOpen.value = true;
        };

        const openEditExerciseModal = (ex) => {
          exerciseForm.value = {
            isEditing: true,
            id: ex.id,
            name: ex.name,
            muscleGroup: ex.muscleGroup,
            equipment: ex.equipment || 'Barra Olímpica',
            pattern: ex.pattern || 'Dominante de Rodilla',
            difficulty: ex.difficulty || 'Intermedio',
            description: ex.description || ''
          };
          isExerciseModalOpen.value = true;
        };

        const handleSaveExerciseForm = () => {
          if (!exerciseForm.value.name.trim()) return;

          if (exerciseForm.value.isEditing) {
            const existing = exerciseCatalogue.value.find(e => e.id === exerciseForm.value.id);
            if (existing) {
              existing.name = exerciseForm.value.name.trim();
              existing.muscleGroup = exerciseForm.value.muscleGroup;
              existing.equipment = exerciseForm.value.equipment;
              existing.pattern = exerciseForm.value.pattern;
              existing.difficulty = exerciseForm.value.difficulty;
              existing.description = exerciseForm.value.description.trim();
              showSweetAlert('Ejercicio Actualizado', `Se guardaron los cambios para "${existing.name}".`, 'success');
            }
          } else {
            const newId = Date.now();
            const newEx = {
              id: newId,
              name: exerciseForm.value.name.trim(),
              muscleGroup: exerciseForm.value.muscleGroup,
              equipment: exerciseForm.value.equipment,
              pattern: exerciseForm.value.pattern,
              difficulty: exerciseForm.value.difficulty,
              description: exerciseForm.value.description.trim(),
              customGym: true,
              createdBy: currentUser.value ? currentUser.value.name : 'Staff EN.MOVIMIENTO'
            };
            exerciseCatalogue.value.unshift(newEx);
            showSweetAlert('Ejercicio Registrado', `"${newEx.name}" fue agregado al banco de ejercicios de EN.MOVIMIENTO y ya está disponible en el prescriptor de rutinas.`, 'success');
          }

          // Persistir ejercicios personalizados en localStorage
          try {
            const customOnes = exerciseCatalogue.value.filter(e => e.customGym);
            localStorage.setItem('enmovimiento_custom_exercises', JSON.stringify(customOnes));
          } catch(e) {}

          isExerciseModalOpen.value = false;
        };

        const deleteExerciseFromCatalogue = (exId) => {
          const ex = exerciseCatalogue.value.find(e => e.id === exId);
          if (!ex) return;

          showSweetAlert(
            '¿Eliminar Ejercicio?',
            `Se quitará "${ex.name}" del catálogo del gimnasio.`,
            'warning',
            true,
            'Sí, eliminar',
            'Cancelar',
            () => {
              exerciseCatalogue.value = exerciseCatalogue.value.filter(e => e.id !== exId);
              try {
                const customOnes = exerciseCatalogue.value.filter(e => e.customGym);
                localStorage.setItem('enmovimiento_custom_exercises', JSON.stringify(customOnes));
              } catch(e) {}
              showSweetAlert('Eliminado', 'El ejercicio ha sido retirado del catálogo.', 'info');
            }
          );
        };
</script>

<template>
<div id="app" @touchstart.passive="handleAppTouchStart" @touchend.passive="handleAppTouchEnd" class="min-h-screen flex flex-col lg:flex-row relative overflow-x-hidden">

    <!-- ================= MODO PWA STANDALONE: PANTALLA EXCLUSIVA DE LOGIN ================= -->
    <div v-if="isPwaMode && !currentUser" class="min-h-screen w-full bg-[#0d0d0d] flex flex-col items-center justify-center p-5 relative overflow-y-auto">
      <div class="w-full max-w-md space-y-6 animate-fadeIn my-auto py-4">
        
        <!-- Branding App -->
        <div class="text-center space-y-3">
          <div class="w-24 h-24 mx-auto rounded-full border-2 border-[#FF6B00] overflow-hidden bg-black p-1 shadow-2xl logo-animate">
            <img src="/images/logoEnMovimientoV2.png" alt="Logo EN.MOVIMIENTO" class="w-full h-full object-contain rounded-full">
          </div>
          <div>
            <h1 class="text-2xl font-black text-white tracking-wider">
              EN.<span class="text-[#FF6B00]">MOVIMIENTO</span>
            </h1>
            <p class="text-[11px] uppercase tracking-widest text-gray-400 font-bold mt-1">
              App Oficial • Entrenamiento & Sala
            </p>
          </div>
        </div>

        <!-- Card Auth PWA -->
        <div class="bg-[#141414] border border-[#2A2A2A] rounded-3xl p-6 shadow-2xl space-y-5">
          
          <!-- Tabs -->
          <div class="grid grid-cols-3 bg-[#0d0d0d] p-1 rounded-xl border border-[#252525] text-xs font-bold">
            <button @click="authModalTab = 'login'" :class="authModalTab === 'login' ? 'bg-[#FF6B00] text-white shadow' : 'text-gray-400 hover:text-white'" class="py-2 rounded-lg transition">Ingresar</button>
            <button @click="authModalTab = 'register'" :class="authModalTab === 'register' ? 'bg-[#FF6B00] text-white shadow' : 'text-gray-400 hover:text-white'" class="py-2 rounded-lg transition">Crear Cuenta</button>
            <button @click="authModalTab = 'recovery'" :class="authModalTab === 'recovery' ? 'bg-[#FF6B00] text-white shadow' : 'text-gray-400 hover:text-white'" class="py-2 rounded-lg transition">Recuperar</button>
          </div>

          <!-- PWA LOGIN TAB -->
          <div v-if="authModalTab === 'login'" class="space-y-4">
            <form @submit.prevent="handleLogin" class="space-y-4">
              <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1.5">DNI o Correo Electrónico</label>
                <input 
                  v-model="loginInput.identifier" 
                  type="text" 
                  placeholder="Ingresa tu DNI" autocomplete="off" 
                  class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-3.5 text-base text-white placeholder-gray-600 outline-none transition"
                  required
                >
              </div>

              <div>
                <div class="flex items-center justify-between mb-1.5">
                  <label class="text-xs font-bold text-gray-300 uppercase">Contraseña / PIN</label>
                  <button type="button" @click="authModalTab = 'recovery'" class="text-[11px] text-[#FF6B00] hover:underline font-semibold">
                    ¿Olvidaste tu clave?
                  </button>
                </div>
                <input 
                  v-model="loginInput.password" 
                  type="password" 
                  placeholder="••••••••" autocomplete="off" 
                  class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-3.5 text-base text-white placeholder-gray-600 outline-none transition"
                  required
                >
              </div>

              <!-- Recuérdame -->
              <label class="flex items-center gap-3 p-3 rounded-xl bg-[#1A1A1A] border border-[#252525] cursor-pointer select-none">
                <input v-model="rememberMe" type="checkbox" class="w-5 h-5 rounded accent-[#FF6B00] cursor-pointer">
                <div class="text-xs">
                  <span class="font-bold text-white block">Recuérdame en este dispositivo</span>
                  <span class="text-[10px] text-gray-400">Mantiene tu sesión activa por 7 días por seguridad.</span>
                </div>
              </label>

              <button 
                type="submit" 
                class="w-full py-4 rounded-xl bg-gradient-to-r from-[#FF6B00] to-[#E65100] hover:from-[#FF8833] hover:to-[#FF6B00] text-white font-black text-sm uppercase tracking-wider neon-glow shadow-lg transition active:scale-[0.98]"
              >
                Ingresar a Mi App →
              </button>
            </form>

            <!-- Acceso rápido QA en PWA -->
            <div class="pt-3 border-t border-[#222] space-y-2">
              <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider block text-center">Acceso Rápido de Prueba (1 Toque)</span>
              <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="quickTestLogin('admin')" class="py-2 px-2 rounded-lg bg-[#1A1A1A] hover:bg-[#242424] border border-orange-500/30 text-[11px] font-bold text-[#FF6B00] transition">Admin</button>
                <button type="button" @click="quickTestLogin('staff')" class="py-2 px-2 rounded-lg bg-[#1A1A1A] hover:bg-[#242424] border border-blue-500/30 text-[11px] font-bold text-blue-400 transition">Profe</button>
                <button type="button" @click="quickTestLogin('socio')" class="py-2 px-2 rounded-lg bg-[#1A1A1A] hover:bg-[#242424] border border-emerald-500/30 text-[11px] font-bold text-emerald-400 transition">Socio</button>
              </div>
            </div>
          </div>

          <!-- PWA REGISTER TAB -->
          <form v-else-if="authModalTab === 'register'" @submit.prevent="handleRegister" class="space-y-3">
            <div>
              <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Nombre y Apellido *</label>
              <input v-model="registerForm.fullName" type="text" placeholder="Ej: Lucas Fernández" class="w-full bg-[#1A1A1A] border border-[#2A2A2A] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none focus:border-[#FF6B00]" required>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
              <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">DNI *</label>
                <input v-model="registerForm.dni" type="text" placeholder="Sin puntos" class="w-full bg-[#1A1A1A] border border-[#2A2A2A] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none focus:border-[#FF6B00]" required>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Teléfono *</label>
                <input v-model="registerForm.phone" type="text" placeholder="3546..." class="w-full bg-[#1A1A1A] border border-[#2A2A2A] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none focus:border-[#FF6B00]" required>
              </div>
            </div>
            <div>
              <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Email *</label>
              <input v-model="registerForm.email" type="email" placeholder="tu@email.com" class="w-full bg-[#1A1A1A] border border-[#2A2A2A] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none focus:border-[#FF6B00]" required>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
              <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Contraseña *</label>
                <input v-model="registerForm.password" type="password" placeholder="••••••" class="w-full bg-[#1A1A1A] border border-[#2A2A2A] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none focus:border-[#FF6B00]" required>
              </div>
              <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Confirmar *</label>
                <input v-model="registerForm.passwordConfirmation" type="password" placeholder="••••••" class="w-full bg-[#1A1A1A] border border-[#2A2A2A] rounded-xl px-3.5 py-2.5 text-sm text-white outline-none focus:border-[#FF6B00]" required>
              </div>
            </div>
            <div class="p-3 rounded-xl bg-[#1A1A1A] border border-[#252525] space-y-1.5">
              <label class="flex items-start gap-2.5 text-xs text-gray-300 cursor-pointer select-none">
                <input v-model="registerForm.termsAccepted" type="checkbox" class="w-4 h-4 mt-0.5 rounded accent-[#FF6B00] shrink-0 cursor-pointer" required>
                <span>Acepto los <button type="button" @click="showLegalTermsModal" class="text-[#FF6B00] underline font-bold">Términos, Condiciones y Deslinde Médico</button> de EN.MOVIMIENTO.</span>
              </label>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#FF6B00] text-white font-black text-sm uppercase tracking-wider shadow-lg mt-2">
              Crear Mi Cuenta →
            </button>
          </form>

          <!-- PWA RECOVERY TAB -->
          <form v-else-if="authModalTab === 'recovery'" @submit.prevent="handleRecovery" class="space-y-4">
            <p class="text-xs text-gray-400">Ingresá tu DNI o correo electrónico para recibir instrucciones de recuperación.</p>
            <input v-model="recoveryInput" type="text" placeholder="DNI o Correo electrónico" class="w-full bg-[#1A1A1A] border border-[#2A2A2A] rounded-xl px-4 py-3 text-sm text-white outline-none focus:border-[#FF6B00]" required>
            <button type="submit" class="w-full py-3.5 rounded-xl bg-[#FF6B00] text-white font-black text-sm uppercase tracking-wider shadow-lg">
              Enviar Recuperación
            </button>
          </form>

        </div>

        <p class="text-center text-[11px] text-gray-600">
          Mariano Moreno 26 • Santa Rosa de Calamuchita
        </p>
      </div>
    </div>

    <!-- CONTENIDO NORMAL (WEB O PWA LOGUEADO) -->
    <template v-if="!(isPwaMode && !currentUser)">

    <!-- BACKDROP MOBILE DRAWER -->
    <div 
      v-if="isMobileDrawerOpen" 
      @click="isMobileDrawerOpen = false"
      class="fixed inset-0 bg-black/85 backdrop-blur-sm z-50 lg:hidden transition-opacity"
    ></div>

    <!-- ================= BARRA LATERAL PERMANENTE (DESKTOP) & DRAWER (MOBILE) ================= -->
    <aside 
      :class="[
        'w-[280px] bg-[#141414] border-r border-[#2A2A2A] fixed top-0 bottom-0 left-0 z-50 flex flex-col transition-transform duration-300 shadow-2xl',
        isMobileDrawerOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <!-- 1. Identidad del Gimnasio con Logo Oficial Transparente -->
      <div class="p-4 border-b border-[#2A2A2A] bg-black/80 flex items-center justify-between shrink-0">
        <button @click="navigateTo('inicio')" class="flex items-center gap-3 text-left group">
          <div class="w-12 h-12 rounded-full border-2 border-[#FF6B00] overflow-hidden bg-black p-0.5 shrink-0 shadow-lg logo-animate group-hover:scale-105 transition-transform">
            <img src="/images/logoEnMovimientoV2.png" alt="Logo EN.MOVIMIENTO" class="w-full h-full object-contain rounded-full">
          </div>
          <div class="min-w-0">
            <h1 class="text-sm font-black text-white tracking-wider leading-none">
              EN.<span class="text-[#FF6B00]">MOVIMIENTO</span>
            </h1>
            <span class="text-[9px] uppercase tracking-wider text-gray-400 block mt-1 truncate">
              Salud & Rendimiento
            </span>
          </div>
        </button>

        <button @click="isMobileDrawerOpen = false" class="p-1.5 rounded-lg text-gray-400 hover:text-white lg:hidden">
          ✕
        </button>
      </div>

      <!-- 2. Widget de Estado / Ficha de Usuario -->
      <!-- Visitante -->
      <div v-if="!currentUser" class="p-3 border-b border-[#2A2A2A] bg-gradient-to-r from-[#FF6B00]/10 via-[#1A1A1A] to-[#1A1A1A] shrink-0">
        <div class="flex items-center justify-between text-[11px] mb-1">
          <span class="flex items-center gap-1.5 font-bold text-[#FF6B00]">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> SALA EN VIVO
          </span>
          <span class="text-gray-400 font-mono text-[10px]">Turno Actual</span>
        </div>
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-gray-200">En Sala Ahora:</span>
          <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 font-black text-xs font-mono">
            {{ liveAthletes.length }} / 12
          </span>
        </div>
      </div>

      <!-- Usuario Autenticado -->
      <div v-else class="p-3.5 border-b border-[#2A2A2A] bg-[#161616] shrink-0 space-y-2">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#FF6B00] to-[#CC5500] text-black font-black flex items-center justify-center text-sm shadow-md shrink-0">
            {{ userInitials }}
          </div>
          <div class="min-w-0 flex-1">
            <span class="text-xs font-extrabold text-white block truncate leading-tight">{{ currentUser.name }}</span>
            <span class="text-[10px] font-bold text-[#FF6B00] uppercase tracking-wider block truncate mt-0.5">
              {{ roleLabel }}
            </span>
          </div>
        </div>
      </div>

      <!-- 3. Enlaces de Navegación -->
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5 text-xs font-semibold no-scrollbar">

        <!-- ENLACES PÚBLICOS DE EN.MOVIMIENTO (Ocultos en PWA instalada) -->
        <template v-if="!isPwaMode">
        <div class="px-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-gray-500">
          Gimnasio EN.MOVIMIENTO
        </div>

        <button 
          @click="navigateTo('inicio')" 
          :class="publicNavClass('inicio')"
        >
          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-orange-500/15 text-[#FF6B00] border-orange-500/30 group-hover:bg-[#FF6B00] group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg></div>
          <span class="text-xs font-semibold">Inicio & Metodología</span>
        </button>

        <button 
          @click="navigateTo('comunidad')" 
          :class="publicNavClass('comunidad')"
        >
          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-emerald-500/15 text-emerald-400 border-emerald-500/30 group-hover:bg-emerald-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20l1.3 -3.9a9 8 0 1 1 3.4 2.9l-4.7 1"/><line x1="12" y1="12" x2="12.01" y2="12"/><line x1="8" y1="12" x2="8.01" y2="12"/><line x1="16" y1="12" x2="16.01" y2="12"/></svg></div>
          <span class="text-xs font-semibold">Nuestra Comunidad</span>
        </button>

        <!-- MÓDULO PÚBLICO: RECONOCIMIENTOS A ATLETAS -->
        <button 
          @click="navigateTo('reconocimientos')" 
          :class="publicNavClass('reconocimientos')"
        >
          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-amber-500/15 text-amber-400 border-amber-500/30 group-hover:bg-amber-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21l8 0"/><path d="M12 17l0 4"/><path d="M7 4l10 0"/><path d="M17 4v8a5 5 0 0 1 -10 0v-8"/><path d="M5 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M19 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/></svg></div>
          <span class="text-xs font-semibold">Reconocimientos</span>
        </button>

        <button 
          @click="navigateTo('instalaciones')" 
          :class="publicNavClass('instalaciones')"
        >
          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-sky-500/15 text-sky-400 border-sky-500/30 group-hover:bg-sky-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="16" cy="5" r="1"/><path d="M5 20l5 -.5l1 -2"/><path d="M18 20v-5l-5.5 -2.5l1.5 -3.5l3.5 2l3.5 -1.5"/></svg></div>
          <span class="text-xs font-semibold">Instalaciones del Gym</span>
        </button>

        <button 
          @click="navigateTo('novedades')" 
          :class="publicNavClass('novedades')"
        >
          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-purple-500/15 text-purple-400 border-purple-500/30 group-hover:bg-purple-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a3 3 0 0 1 0 6"/><path d="M10 8v11a1 1 0 0 1 -1 1h-1a1 1 0 0 1 -1 -1v-5"/><path d="M12 8h0l4.524 -3.77a.9 .9 0 0 1 1.476 .692v14.156a.9 .9 0 0 1 -1.476 .692l-4.524 -3.77h-8a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1h8z"/></svg></div>
          <span class="text-xs font-semibold">Novedades & Avisos</span>
        </button>

        <button 
          @click="navigateTo('planes')" 
          :class="publicNavClass('planes')"
        >
          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-emerald-500/15 text-emerald-400 border-emerald-500/30 group-hover:bg-emerald-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="7" y1="15" x2="7.01" y2="15"/><line x1="11" y1="15" x2="13" y2="15"/></svg></div>
          <span class="text-xs font-semibold">Tarifas & Planes</span>
        </button>

        <button 
          @click="navigateTo('ubicacion')" 
          :class="publicNavClass('ubicacion')"
        >
          <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-rose-500/15 text-rose-400 border-rose-500/30 group-hover:bg-rose-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="11" r="3"/><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z"/></svg></div>
          <span class="text-xs font-semibold">Ubicación & Contacto</span>
        </button>

        </template>

        <!-- SECCIÓN PRIVADA (SOLO LOGUEADOS) -->
        <template v-if="currentUser">
          
          <!-- SECCIÓN SUPERADMIN (MARCOS ISCOVICH - ROOT) -->
          <template v-if="currentUser.role === 'superadmin'">
            <div class="pt-3 pb-1 px-2 border-t border-[#262626] text-[10px] font-bold uppercase tracking-wider text-amber-400">
              Panel SuperAdmin (KineticOS)
            </div>
            <button @click="navigateToApp('superadmin_tenants')" :class="appNavClass('superadmin_tenants')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-amber-500/15 text-amber-400 border-amber-500/30 group-hover:bg-amber-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21l18 0"/><path d="M9 8l1 0"/><path d="M9 12l1 0"/><path d="M9 16l1 0"/><path d="M14 8l1 0"/><path d="M14 12l1 0"/><path d="M14 16l1 0"/><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16"/></svg></div>
              <span class="text-xs font-semibold">Tenants & Gimnasios</span>
            </button>
            <button @click="navigateToApp('superadmin_admins')" :class="appNavClass('superadmin_admins')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-blue-500/15 text-blue-400 border-blue-500/30 group-hover:bg-blue-500 group-hover:text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/></svg></div>
              <span class="text-xs font-semibold">Crear & Gestionar Admins</span>
            </button>
          </template>

          <!-- SECCIÓN ADMIN (LIC. MATÍAS QUIROGA - TENANT) -->
          <template v-else-if="currentUser.role === 'admin'">
            <div class="pt-3 pb-1 px-2 border-t border-[#262626] text-[10px] font-bold uppercase tracking-wider text-[#FF6B00]">
              Gestión Integral (EN.MOVIMIENTO)
            </div>
            <button @click="navigateToApp('admin_sala')" :class="appNavClass('admin_sala')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-[#FF6B00]/20 text-[#FF6B00] border-[#FF6B00]/40 group-hover:bg-[#FF6B00] group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13" cy="4" r="1"/><path d="M4 17l5 1l.75 -1.5"/><path d="M15 21l0 -4l-4 -3l1 -6"/><path d="M7 12l0 -3l5 -1l3 3l3 1"/></svg></div>
              <div class="flex items-center justify-between flex-1">
                <span class="text-xs font-semibold">Sala en Vivo (12 Cupos)</span>
                <span class="text-[9px] bg-emerald-500/20 text-emerald-400 px-1.5 py-0.5 rounded font-mono">{{ liveAthletes.length }}/12</span>
              </div>
            </button>
            <button @click="navigateToApp('admin_socios')" :class="appNavClass('admin_socios')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-blue-500/15 text-blue-400 border-blue-500/30 group-hover:bg-blue-500 group-hover:text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg></div>
              <span class="text-xs font-semibold">Padrón de Socios & Fichas</span>
            </button>
            <button @click="navigateToApp('admin_pagos')" :class="appNavClass('admin_pagos')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-emerald-500/15 text-emerald-400 border-emerald-500/30 group-hover:bg-emerald-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="7" y1="15" x2="7.01" y2="15"/><line x1="11" y1="15" x2="13" y2="15"/></svg></div>
              <span class="text-xs font-semibold">Membresías & Pagos</span>
            </button>
            <button @click="navigateToApp('admin_rutinas')" :class="appNavClass('admin_rutinas')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-amber-500/15 text-amber-400 border-amber-500/30 group-hover:bg-amber-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/><path d="M9 12h6"/><path d="M9 16h6"/></svg></div>
              <span class="text-xs font-semibold">Prescripción de Rutinas</span>
            </button>
            <button @click="navigateToApp('admin_ejercicios')" :class="appNavClass('admin_ejercicios')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-orange-500/15 text-[#FF6B00] border-orange-500/30 group-hover:bg-[#FF6B00] group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h1"/><path d="M6 8h-2a1 1 0 0 0 -1 1v6a1 1 0 0 0 1 1h2"/><path d="M6 7v10"/><path d="M9 9v6"/><path d="M6 12h12"/><path d="M15 9v6"/><path d="M18 7v10"/><path d="M18 8h2a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-2"/><path d="M22 12h-1"/></svg></div>
              <span class="text-xs font-semibold">Banco de Ejercicios (ABM)</span>
            </button>
            <button @click="navigateToApp('admin_staff')" :class="appNavClass('admin_staff')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-purple-500/15 text-purple-400 border-purple-500/30 group-hover:bg-purple-500 group-hover:text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M15 19l2 2l4 -4"/></svg></div>
              <span class="text-xs font-semibold">Staff de Profesores (ABM)</span>
            </button>
            <button @click="navigateToApp('admin_novedades')" :class="appNavClass('admin_novedades')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-purple-500/15 text-purple-400 border-purple-500/30 group-hover:bg-purple-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a3 3 0 0 1 0 6"/><path d="M10 8v11a1 1 0 0 1 -1 1h-1a1 1 0 0 1 -1 -1v-5"/><path d="M12 8h0l4.524 -3.77a.9 .9 0 0 1 1.476 .692v14.156a.9 .9 0 0 1 -1.476 .692l-4.524 -3.77h-8a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1h8z"/></svg></div>
              <span class="text-xs font-semibold">Publicar Avisos</span>
            </button>
            <button @click="navigateToApp('admin_reconocimientos')" :class="appNavClass('admin_reconocimientos')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-amber-500/15 text-amber-400 border-amber-500/30 group-hover:bg-amber-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21l8 0"/><path d="M12 17l0 4"/><path d="M7 4l10 0"/><path d="M17 4v8a5 5 0 0 1 -10 0v-8"/><path d="M5 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M19 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/></svg></div>
              <span class="text-xs font-semibold">Reconocimientos a Atletas</span>
            </button>
            <button @click="navigateToApp('socio_perfil')" :class="appNavClass('socio_perfil')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-gray-700/30 text-gray-300 border-gray-600/30 group-hover:bg-gray-600 group-hover:text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37.996 .608 2.296 .07 2.572 -1.065z"/><circle cx="12" cy="12" r="3"/></svg></div>
              <span class="text-xs font-semibold">Mi Perfil Admin</span>
            </button>
          </template>

          <!-- SECCIÓN STAFF (PROFESORES / ASISTENTES) -->
          <template v-else-if="currentUser.role === 'staff'">
            <div class="pt-3 pb-1 px-2 border-t border-[#262626] text-[10px] font-bold uppercase tracking-wider text-emerald-400">
              Staff de Profesores
            </div>
            <button @click="navigateToApp('admin_sala')" :class="appNavClass('admin_sala')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-[#FF6B00]/20 text-[#FF6B00] border-[#FF6B00]/40 group-hover:bg-[#FF6B00] group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13" cy="4" r="1"/><path d="M4 17l5 1l.75 -1.5"/><path d="M15 21l0 -4l-4 -3l1 -6"/><path d="M7 12l0 -3l5 -1l3 3l3 1"/></svg></div>
              <div class="flex items-center justify-between flex-1">
                <span class="text-xs font-semibold">Sala en Vivo (12 Cupos)</span>
                <span class="text-[9px] bg-emerald-500/20 text-emerald-400 px-1.5 py-0.5 rounded font-mono">{{ liveAthletes.length }}/12</span>
              </div>
            </button>
            <button @click="navigateToApp('admin_socios')" :class="appNavClass('admin_socios')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-blue-500/15 text-blue-400 border-blue-500/30 group-hover:bg-blue-500 group-hover:text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg></div>
              <span class="text-xs font-semibold">Padrón & Fichas de Socios</span>
            </button>
            <button @click="navigateToApp('admin_rutinas')" :class="appNavClass('admin_rutinas')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-amber-500/15 text-amber-400 border-amber-500/30 group-hover:bg-amber-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/><path d="M9 12h6"/><path d="M9 16h6"/></svg></div>
              <span class="text-xs font-semibold">Crear & Prescribir Rutinas</span>
            </button>
            <button @click="navigateToApp('admin_ejercicios')" :class="appNavClass('admin_ejercicios')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-orange-500/15 text-[#FF6B00] border-orange-500/30 group-hover:bg-[#FF6B00] group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h1"/><path d="M6 8h-2a1 1 0 0 0 -1 1v6a1 1 0 0 0 1 1h2"/><path d="M6 7v10"/><path d="M9 9v6"/><path d="M6 12h12"/><path d="M15 9v6"/><path d="M18 7v10"/><path d="M18 8h2a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-2"/><path d="M22 12h-1"/></svg></div>
              <span class="text-xs font-semibold">Banco de Ejercicios (ABM)</span>
            </button>
            <button @click="navigateToApp('admin_novedades')" :class="appNavClass('admin_novedades')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-purple-500/15 text-purple-400 border-purple-500/30 group-hover:bg-purple-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a3 3 0 0 1 0 6"/><path d="M10 8v11a1 1 0 0 1 -1 1h-1a1 1 0 0 1 -1 -1v-5"/><path d="M12 8h0l4.524 -3.77a.9 .9 0 0 1 1.476 .692v14.156a.9 .9 0 0 1 -1.476 .692l-4.524 -3.77h-8a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1h8z"/></svg></div>
              <span class="text-xs font-semibold">Publicar Avisos</span>
            </button>
            <button @click="navigateToApp('socio_perfil')" :class="appNavClass('socio_perfil')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-gray-700/30 text-gray-300 border-gray-600/30 group-hover:bg-gray-600 group-hover:text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37.996 .608 2.296 .07 2.572 -1.065z"/><circle cx="12" cy="12" r="3"/></svg></div>
              <span class="text-xs font-semibold">Mi Perfil Profe</span>
            </button>
          </template>

          <!-- SECCIÓN SOCIO (ALUMNO / ATLETA) -->
          <template v-else-if="currentUser.role === 'socio'">
            <div class="pt-3 pb-1 px-2 border-t border-[#262626] text-[10px] font-bold uppercase tracking-wider text-[#FF6B00]">
              Portal del Socio
            </div>
            <button @click="navigateToApp('socio_turnos')" :class="appNavClass('socio_turnos')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-emerald-500/15 text-emerald-400 border-emerald-500/30 group-hover:bg-emerald-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4"/><circle cx="18" cy="18" r="4"/><path d="M15 3v4"/><path d="M7 3v4"/><path d="M3 11h16"/><path d="M18 16.496v1.504l1 1"/></svg></div>
              <span class="text-xs font-semibold">Turnos & Calendario</span>
            </button>
            <button @click="navigateToApp('socio_entrenamiento')" :class="appNavClass('socio_entrenamiento')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-orange-500/15 text-[#FF6B00] border-orange-500/30 group-hover:bg-[#FF6B00] group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h1"/><path d="M6 8h-2a1 1 0 0 0 -1 1v6a1 1 0 0 0 1 1h2"/><path d="M6 7v10"/><path d="M9 9v6"/><path d="M6 12h12"/><path d="M15 9v6"/><path d="M18 7v10"/><path d="M18 8h2a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-2"/><path d="M22 12h-1"/></svg></div>
              <span class="text-xs font-semibold">Mi Entrenamiento</span>
            </button>
            <button @click="navigateToApp('socio_documentos')" :class="appNavClass('socio_documentos')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-blue-500/15 text-blue-400 border-blue-500/30 group-hover:bg-blue-500 group-hover:text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/><line x1="9" y1="9" x2="10" y2="9"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="15" y2="17"/></svg></div>
              <span class="text-xs font-semibold">Salud & Certificados</span>
            </button>
            <button @click="navigateToApp('socio_perfil')" :class="appNavClass('socio_perfil')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-gray-700/30 text-gray-300 border-gray-600/30 group-hover:bg-gray-600 group-hover:text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37.996 .608 2.296 .07 2.572 -1.065z"/><circle cx="12" cy="12" r="3"/></svg></div>
              <span class="text-xs font-semibold">Mi Perfil & Datos</span>
            </button>
          </template>

        </template>
      </nav>

      <!-- 4. Footer inferior del Drawer -->
      <div v-if="currentUser" class="p-3 border-t border-[#2A2A2A] bg-black/60 shrink-0 space-y-2">
        <button 
          @click="logout"
          class="w-full py-2.5 px-3 rounded-xl bg-[#202020] hover:bg-rose-950/40 text-gray-300 hover:text-rose-400 border border-[#2A2A2A] hover:border-rose-800/50 text-xs font-bold flex items-center justify-center gap-2 transition"
        >
          <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/><path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/></svg>
          <span>Cerrar Sesión</span>
        </button>

        <button 
          @click="triggerPwaInstall"
          class="w-full py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#FF6B00]/20 to-[#E65100]/20 hover:from-[#FF6B00]/30 hover:to-[#E65100]/30 text-[#FF6B00] border border-[#FF6B00]/40 text-xs font-extrabold flex items-center justify-center gap-2 transition hover:scale-[1.02]"
        >
          <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="3" width="12" height="18" rx="3"/><line x1="11" y1="18" x2="13" y2="18"/></svg>
          <span>Instalar App en Celular</span>
        </button>
      </div>

      <div v-else class="p-3 border-t border-[#2A2A2A] bg-black/60 shrink-0">
        <button 
          @click="triggerPwaInstall"
          class="w-full py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#FF6B00]/20 to-[#E65100]/20 hover:from-[#FF6B00]/30 hover:to-[#E65100]/30 text-[#FF6B00] border border-[#FF6B00]/40 text-xs font-extrabold flex items-center justify-center gap-2 transition hover:scale-[1.02]"
        >
          <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="3" width="12" height="18" rx="3"/><line x1="11" y1="18" x2="13" y2="18"/></svg>
          <span>Instalar App en Celular</span>
        </button>
      </div>
    </aside>

    <!-- ================= CONTENEDOR PRINCIPAL ================= -->
    <div class="flex-1 min-w-0 lg:pl-[280px] flex flex-col min-h-screen">

      <!-- HEADER MÓVIL (lg:hidden) -->
      <header class="header-mobile sticky top-0 z-40 bg-[#121212]/95 backdrop-blur-md border-b border-[#2A2A2A] h-16 px-4 flex lg:hidden items-center justify-between">
        <button @click="isMobileDrawerOpen = true" class="p-2 rounded-xl bg-[#1A1A1A] text-gray-200 border border-[#2A2A2A]">
          <span class="text-lg">☰</span>
        </button>

        <div class="flex items-center gap-2">
          <img src="/images/logoEnMovimientoV2.png" alt="Logo" class="w-8 h-8 object-contain">
          <span class="text-xs font-black text-white">EN.<span class="text-[#FF6B00]">MOVIMIENTO</span></span>
        </div>

        <div class="flex items-center gap-2">
          <template v-if="!currentUser">
            <button 
              @click="openLoginModal('login')" 
              class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-[#FF6B00] to-[#E65100] hover:from-[#FF8833] hover:to-[#FF6B00] text-white text-xs font-extrabold flex items-center gap-1.5 shadow transition active:scale-95"
            >
              <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><circle cx="12" cy="16" r="1"/><path d="M8 11v-4a4 4 0 0 1 8 0v4"/></svg> Iniciar Sesión
            </button>
          </template>
          <template v-else>
            <button @click="logout" class="px-2.5 py-1.5 rounded-lg bg-[#202020] text-gray-400 text-xs font-bold">
              Salir
            </button>
          </template>
        </div>
      </header>

      


      <!-- HEADER ESCRITORIO (hidden lg:flex) -->
      <header class="header-desktop hidden lg:flex sticky top-0 z-40 bg-[#121212]/90 backdrop-blur-md border-b border-[#2A2A2A] h-16 px-8 items-center justify-between">
        <div class="flex items-center gap-3 text-xs text-gray-400">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#1A1A1A] border border-[#2A2A2A] text-gray-300 font-semibold">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Sede: Mariano Moreno 26
          </span>
          <span class="text-gray-500 hidden xl:inline">Santa Rosa de Calamuchita • Lunes a Viernes</span>
          <span v-if="currentUser" class="text-gray-400 font-mono text-[11px] bg-[#1E1E1E] px-2 py-0.5 rounded border border-[#2A2A2A]">
            Módulo: <strong class="text-[#FF6B00]">{{ appModuleTitle }}</strong>
          </span>
        </div>

        <div class="flex items-center gap-4">
          <!-- Si NO está logueado -->
          <template v-if="!currentUser">
            

            <!-- BOTÓN INICIAR SESIÓN -->
            <button 
              @click="openLoginModal('login')" 
              class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#FF6B00] to-[#E65100] hover:from-[#FF8833] hover:to-[#FF6B00] text-white text-xs font-extrabold shadow-lg neon-glow flex items-center gap-2 transition hover:scale-105 active:scale-95"
            >
              <span>🔐</span>
              <span>Iniciar Sesión</span>
            </button>
          </template>

          <!-- Si ESTÁ logueado -->
          <template v-else>
            <div class="flex items-center gap-3">
              <span class="text-xs text-gray-300 font-medium">
                Hola, <strong class="text-white">{{ greetingName }}</strong><span v-if="currentUser.role !== 'socio'" class="text-gray-400"> | {{ roleLabel }}</span>
              </span>
              <button 
                @click="logout" 
                class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#2C2C2C] text-gray-300 hover:text-white text-xs font-bold transition flex items-center gap-1.5"
              >
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/><path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/></svg> <span>Cerrar Sesión</span>
              </button>
            </div>
          </template>
        </div>
      </header>

      <!-- ================= CONTENIDO PRINCIPAL: MÓDULOS PÚBLICOS ================= -->
      <template v-if="!currentUser || isBrowsingPublic">

        <!-- MÓDULO 1: INICIO & METODOLOGÍA (CON LOS 4 PILARES Y PERFIL DE MATÍAS) -->
        <main v-if="currentModule === 'inicio'" class="flex-1 p-4 sm:p-8 max-w-7xl mx-auto w-full space-y-12 animate-fadeIn">
          
          <!-- Banner Hero -->
          <section class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-[#1C1C1C] via-[#161616] to-[#0F0F0F] border border-[#2A2A2A] p-8 sm:p-12 shadow-2xl">
            <div class="max-w-3xl space-y-6">
              <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FF6B00]/15 text-[#FF6B00] text-xs font-extrabold tracking-wide uppercase border border-[#FF6B00]/30">
                <svg class="w-4 h-4 inline-block shrink-0 text-[#FF6B00]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 3l0 7l6 0l-8 11l0 -7l-6 0z"/></svg> Método Científico en Movimiento
              </div>

              <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-tight">
                Salud, Rendimiento y Prevención con <span class="text-[#FF6B00]">Base Biomecánica</span>.
              </h2>

              <p class="text-sm sm:text-base text-gray-300 leading-relaxed">
                En <strong>EN.MOVIMIENTO</strong> no entrenamos por repetición automática. Evaluamos tus patrones de movimiento, tus asimetrías y tus objetivos reales para diseñar una prescripción de ejercicio segura, progresiva y adaptada a tu cuerpo.
              </p>

              <div class="flex flex-wrap items-center gap-4 pt-2">
                <button 
                  @click="openLoginModal('login')"
                  class="px-6 py-3.5 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] text-white font-extrabold text-sm neon-glow shadow-xl flex items-center gap-2 transition hover:scale-105"
                >
                  <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><circle cx="12" cy="16" r="1"/><path d="M8 11v-4a4 4 0 0 1 8 0v4"/></svg> Iniciar Sesión / Reservar Turno
                </button>

                <a 
                  href="https://wa.me/5493546513159?text=Hola%20Mati!%20Quiero%20conocer%20m%C3%A1s%20sobre%20En.Movimiento" 
                  target="_blank"
                  class="px-6 py-3.5 rounded-xl bg-[#222] hover:bg-[#2C2C2C] text-gray-200 font-bold text-sm border border-[#333] flex items-center gap-2 transition"
                >
                  <svg class="w-4 h-4 inline-block shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20l1.3 -3.9a9 8 0 1 1 3.4 2.9l-4.7 1"/><line x1="12" y1="12" x2="12" y2="12.01"/><line x1="8" y1="12" x2="8" y2="12.01"/><line x1="16" y1="12" x2="16" y2="12.01"/></svg> Charlar con Matías por WhatsApp
                </a>
              </div>
            </div>
          </section>

          <!-- LOS 4 PILARES METODOLÓGICOS DEL MOVIMIENTO SALUDABLE -->
          <section class="space-y-6">
            <div class="text-center max-w-2xl mx-auto">
              <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Metodología de Prescripción</span>
              <h3 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Los 4 Pilares del Movimiento Saludable</h3>
              <p class="text-xs sm:text-sm text-gray-400 mt-2">
                Estructura integral de sala con máximo 12 atletas por turno, garantizando supervisión constante de cada movimiento.
              </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              <!-- Pilar 1 -->
              <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] hover:border-[#FF6B00]/60 transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#FF6B00]/15 text-[#FF6B00] flex items-center justify-center text-lg font-black">
                  1
                </div>
                <h4 class="text-base font-bold text-white">Fuerza Base & Progresión</h4>
                <p class="text-xs text-gray-400 leading-relaxed">
                  Sobrecarga progresiva controlada en microciclos planificados con autorregulación del esfuerzo para ganar fuerza sin lesionarte.
                </p>
              </div>

              <!-- Pilar 2 -->
              <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] hover:border-[#FF6B00]/60 transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#FF6B00]/15 text-[#FF6B00] flex items-center justify-center text-lg font-black">
                  2
                </div>
                <h4 class="text-base font-bold text-white">Salud Articular & Core</h4>
                <p class="text-xs text-gray-400 leading-relaxed">
                  Control motor, estabilidad de raquis lumbar, movilidad de cadera y tobillo para prevenir patologías por sobreuso.
                </p>
              </div>

              <!-- Pilar 3 -->
              <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] hover:border-[#FF6B00]/60 transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#FF6B00]/15 text-[#FF6B00] flex items-center justify-center text-lg font-black">
                  3
                </div>
                <h4 class="text-base font-bold text-white">Potencia & Capacidad</h4>
                <p class="text-xs text-gray-400 leading-relaxed">
                  Arrastres de trineo sobre césped sintético, kettlebells y patrones de aceleración atlética transferibles al deporte.
                </p>
              </div>

              <!-- Pilar 4 -->
              <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] hover:border-[#FF6B00]/60 transition space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#FF6B00]/15 text-[#FF6B00] flex items-center justify-center text-lg font-black">
                  4
                </div>
                <h4 class="text-base font-bold text-white">Hábitos & Recuperación</h4>
                <p class="text-xs text-gray-400 leading-relaxed">
                  Orientación de hábitos sostenibles en el tiempo para potenciar la recuperación física, el descanso y la adherencia.
                </p>
              </div>
            </div>
          </section>

          <!-- Perfil del Director: Lic. Matías Quiroga (Dirección Técnica • Con Años de Experiencia) -->
          <section class="bg-[#181818] p-8 rounded-3xl border border-[#2A2A2A] flex flex-col md:flex-row items-center gap-8">
            <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-2xl overflow-hidden border-2 border-[#FF6B00] shrink-0 shadow-xl bg-black">
              <img src="/images/logoEnMovimientoV2.png" alt="Director EN.MOVIMIENTO" class="w-full h-full object-contain p-2">
            </div>
            <div class="space-y-3 text-center md:text-left">
              <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Dirección Técnica</span>
              <h3 class="text-2xl font-black text-white">Lic. Matías Quiroga</h3>
              <p class="text-xs sm:text-sm text-gray-300 leading-relaxed">
                Especialista en Actividad Física, Readaptación Deportiva y Biomecánica Aplicada. Con años de experiencia acompañando a deportistas y personas que buscan transformar su calidad de vida y rendimiento en Santa Rosa de Calamuchita.
              </p>
              <div class="pt-2 flex flex-wrap gap-2 justify-center md:justify-start text-[11px] font-semibold text-gray-400">
                <span class="px-3 py-1 rounded-full bg-[#242424] border border-gray-800">✓ Sala de 12 cupos máximos</span>
                <span class="px-3 py-1 rounded-full bg-[#242424] border border-gray-800">✓ Atención personalizada</span>
                <span class="px-3 py-1 rounded-full bg-[#242424] border border-gray-800">✓ Evaluación constante</span>
              </div>
            </div>
          </section>

          <!-- PEDAGOGÍA DE SALA: ¿CÓMO PLANIFICAMOS TU SESIÓN? (EL MÉTODO DE LOS 3 BLOQUES) -->
          <section class="space-y-6 pt-4">
            <div class="text-center max-w-3xl mx-auto space-y-2">
              <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FF6B00]/15 text-[#FF6B00] text-xs font-black uppercase tracking-wider border border-[#FF6B00]/30">
                <svg class="w-4 h-4 inline-block shrink-0 text-[#FF6B00]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6v6h-6z"/><path d="M14 4h6v6h-6z"/><path d="M4 14h6v6h-6z"/><path d="M14 14h6v6h-6z"/></svg> Arquitectura de Cada Entrenamiento
              </div>
              <h3 class="text-2xl sm:text-3xl font-black text-white">¿Cómo Planificamos tu Sesión?</h3>
              <p class="text-xs sm:text-sm text-gray-400 leading-relaxed">
                En EN.MOVIMIENTO no improvisamos ni copiamos rutinas de internet. Cada clase de 60 minutos está estructurada en 3 bloques biomecánicos diseñados por el <strong>Lic. Matías Quiroga</strong> para maximizar resultados y proteger tus articulaciones.
              </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
              <!-- Bloque 1 -->
              <div class="bg-gradient-to-b from-[#1E1E1E] to-[#141414] p-6 rounded-2xl border border-[#2A2A2A] hover:border-[#FF6B00]/60 transition shadow-xl space-y-4 relative overflow-hidden group">
                <div class="flex items-center justify-between">
                  <span class="px-2.5 py-1 rounded-lg bg-[#FF6B00]/20 text-[#FF6B00] text-xs font-black uppercase font-mono tracking-wider border border-[#FF6B00]/30">
                    Bloque 1 • 15'
                  </span>
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#FF6B00]/20 to-[#CC5500]/10 border border-[#FF6B00]/40 flex items-center justify-center p-2.5 shadow-md shadow-[#FF6B00]/10 group-hover:scale-110 transition-transform"><svg class="w-6 h-6 text-[#FF6B00]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="16" cy="5" r="1"/><path d="M5 20l5 -.5l1 -2"/><path d="M18 20v-5l-5.5 -2.5l1.5 -3.5l3.5 2l3.5 -1.5"/></svg></div>
                </div>
                <div>
                  <h4 class="text-base font-bold text-white">Activación & Movilidad Articular</h4>
                  <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                    Entrada en calor neuromuscular, movilidad de cadera y tobillos, liberación miofascial y activación isométrica del core para preparar el sistema nervioso.
                  </p>
                </div>
                <div class="pt-2 border-t border-[#262626] text-[11px] text-gray-400 flex items-center gap-2">
                  <span class="text-[#FF6B00]">✓</span> Entrada en calor sin fatiga residual
                </div>
              </div>

              <!-- Bloque 2 -->
              <div class="bg-gradient-to-b from-[#222] to-[#161616] p-6 rounded-2xl border-2 border-[#FF6B00]/80 shadow-2xl space-y-4 relative overflow-hidden group">
                <div class="flex items-center justify-between">
                  <span class="px-2.5 py-1 rounded-lg bg-[#FF6B00] text-black text-xs font-black uppercase font-mono tracking-wider">
                    Bloque 2 • 35' Principal
                  </span>
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#FF6B00]/20 to-[#CC5500]/10 border border-[#FF6B00]/40 flex items-center justify-center p-2.5 shadow-md shadow-[#FF6B00]/10 group-hover:scale-110 transition-transform"><svg class="w-6 h-6 text-[#FF6B00]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h1"/><path d="M6 8h-2a1 1 0 0 0 -1 1v6a1 1 0 0 0 1 1h2"/><path d="M6 7v10"/><path d="M9 9v6"/><path d="M6 12h12"/><path d="M15 9v6"/><path d="M18 7v10"/><path d="M18 8h2a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-2"/><path d="M22 12h-1"/></svg></div>
                </div>
                <div>
                  <h4 class="text-base font-bold text-white">Fuerza & Biomecánica Principal</h4>
                  <p class="text-xs text-gray-300 mt-2 leading-relaxed">
                    El núcleo de la sesión: levantamientos básicos con barra, mancuernas y poleas con sobrecarga progresiva adaptada a tus palancas corporales.
                  </p>
                </div>
                <div class="pt-2 border-t border-[#333] text-[11px] text-emerald-400 font-semibold flex items-center gap-2">
                  <span>✓</span> Supervisión técnica 1:1 en sala (12 cupos)
                </div>
              </div>

              <!-- Bloque 3 -->
              <div class="bg-gradient-to-b from-[#1E1E1E] to-[#141414] p-6 rounded-2xl border border-[#2A2A2A] hover:border-[#FF6B00]/60 transition shadow-xl space-y-4 relative overflow-hidden group">
                <div class="flex items-center justify-between">
                  <span class="px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-400 text-xs font-black uppercase font-mono tracking-wider border border-emerald-500/30">
                    Bloque 3 • 10'
                  </span>
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-teal-600/10 border border-emerald-500/40 flex items-center justify-center p-2.5 shadow-md shadow-emerald-500/10 group-hover:scale-110 transition-transform"><svg class="w-6 h-6 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 3l0 7l6 0l-8 11l0 -7l-6 0z"/></svg></div>
                </div>
                <div>
                  <h4 class="text-base font-bold text-white">Acondicionamiento & Vuelta a la Calma</h4>
                  <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                    Transferencia atlética en pista de césped sintético con trineo, patrones metabólicos o descarga espinal y respiración para optimizar la recuperación.
                  </p>
                </div>
                <div class="pt-2 border-t border-[#262626] text-[11px] text-gray-400 flex items-center gap-2">
                  <span class="text-emerald-400">✓</span> Adaptado a tu objetivo específico
                </div>
              </div>
            </div>
          </section>

          <!-- TEST INTERACTIVO: ¿CUÁL ES TU ENTRENAMIENTO IDEAL? (CAPTURA DE LEADS) -->
          <section class="p-6 sm:p-10 rounded-3xl bg-gradient-to-br from-[#1C1C1C] via-[#171717] to-[#101010] border-2 border-[#FF6B00]/50 shadow-2xl space-y-6 relative overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#2A2A2A] pb-4">
              <div>
                <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider flex items-center gap-1.5">
                  <svg class="w-4 h-4 inline-block shrink-0 text-[#FF6B00]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="9"/></svg> Test Rápido de Orientación
                </span>
                <h3 class="text-xl sm:text-2xl font-black text-white mt-1">¿Cuál es tu Entrenamiento Ideal?</h3>
                <p class="text-xs text-gray-400 mt-0.5">Respondé 3 preguntas simples y descubrí la disciplina perfecta para vos en EN.MOVIMIENTO.</p>
              </div>
              <div class="flex items-center gap-2">
                <span v-for="step in 3" :key="step" :class="['w-7 h-7 rounded-full flex items-center justify-center text-xs font-black transition', interactiveTestStep === step ? 'bg-[#FF6B00] text-white shadow-lg neon-glow' : interactiveTestStep > step ? 'bg-emerald-500 text-black' : 'bg-[#2A2A2A] text-gray-500']">
                  {{ interactiveTestStep > step ? '✓' : step }}
                </span>
                <span :class="['px-2.5 py-1 rounded-full text-xs font-bold font-mono transition', interactiveTestStep === 4 ? 'bg-[#FF6B00] text-black' : 'bg-[#252525] text-gray-400']">
                  Resultado
                </span>
              </div>
            </div>

            <!-- PREGUNTA 1 -->
            <div v-if="interactiveTestStep === 1" class="space-y-4 animate-fadeIn">
              <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Paso 1 de 3 • Tu Objetivo Principal</span>
              <h4 class="text-lg font-bold text-white">¿Qué te gustaría cambiar o mejorar principalmente en tu vida?</h4>
              
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <button 
                  @click="selectTestAnswer('q1', 'A')" 
                  :class="['p-5 rounded-2xl border text-left transition group space-y-2 flex flex-col justify-between', testAnswers.q1 === 'A' ? 'bg-[#FF6B00]/15 border-[#FF6B00] text-white shadow-xl' : 'bg-[#181818] border-[#2A2A2A] text-gray-300 hover:border-gray-600']"
                >
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#FF6B00]/25 to-[#CC5500]/10 border border-[#FF6B00]/50 flex items-center justify-center p-2 shadow-lg shadow-[#FF6B00]/15 group-hover:scale-110 group-hover:border-[#FF6B00] transition-all">
                    <svg class="w-8 h-8" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6 22H58" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                      <rect x="10" y="14" width="5" height="16" rx="2" fill="#FF6B00" stroke="#FFFFFF" stroke-width="1.8"/>
                      <rect x="6" y="16" width="4" height="12" rx="1.5" fill="#FFA040" stroke="#FFFFFF" stroke-width="1.5"/>
                      <rect x="49" y="14" width="5" height="16" rx="2" fill="#FF6B00" stroke="#FFFFFF" stroke-width="1.8"/>
                      <rect x="54" y="16" width="4" height="12" rx="1.5" fill="#FFA040" stroke="#FFFFFF" stroke-width="1.5"/>
                      <circle cx="32" cy="24" r="5" fill="#FFE5D0" stroke="#FFFFFF" stroke-width="2"/>
                      <path d="M22 22L27 28L32 32L37 28L42 22" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M32 32V44" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                      <rect x="28" y="38" width="8" height="4" rx="1" fill="#FF6B00" stroke="#FFFFFF" stroke-width="1.5"/>
                      <path d="M32 44L23 54H18" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M32 44L41 54H46" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div>
                    <strong class="block text-sm font-bold text-white">Fuerza & Masa Muscular</strong>
                    <p class="text-xs text-gray-400 mt-1">Aumentar fuerza física, tono muscular y mejorar mi postura corporal.</p>
                  </div>
                  <span class="text-[11px] font-bold text-[#FF6B00]">Opción A →</span>
                </button>

                <button 
                  @click="selectTestAnswer('q1', 'B')" 
                  :class="['p-5 rounded-2xl border text-left transition group space-y-2 flex flex-col justify-between', testAnswers.q1 === 'B' ? 'bg-[#FF6B00]/15 border-[#FF6B00] text-white shadow-xl' : 'bg-[#181818] border-[#2A2A2A] text-gray-300 hover:border-gray-600']"
                >
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500/25 to-rose-600/10 border border-amber-500/50 flex items-center justify-center p-2 shadow-lg shadow-amber-500/15 group-hover:scale-110 group-hover:border-amber-400 transition-all">
                    <svg class="w-8 h-8" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M22 26C22 17 42 17 42 26" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                      <circle cx="32" cy="38" r="16" fill="#1C1C1C" stroke="#FFFFFF" stroke-width="2.2"/>
                      <path d="M20 46C23 51 41 51 44 46" fill="#FF6B00"/>
                      <path d="M33 28L25 40H33L31 48L41 36H33L35 28H33Z" fill="#FBBF24" stroke="#FFFFFF" stroke-width="1.5" stroke-linejoin="round"/>
                      <path d="M12 24L16 28" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"/>
                      <path d="M52 24L48 28" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                  </div>
                  <div>
                    <strong class="block text-sm font-bold text-white">Desafío & Alta Intensidad</strong>
                    <p class="text-xs text-gray-400 mt-1">Superar mis límites atléticos, potencia, WODs y exigencia física.</p>
                  </div>
                  <span class="text-[11px] font-bold text-[#FF6B00]">Opción B →</span>
                </button>

                <button 
                  @click="selectTestAnswer('q1', 'C')" 
                  :class="['p-5 rounded-2xl border text-left transition group space-y-2 flex flex-col justify-between', testAnswers.q1 === 'C' ? 'bg-[#FF6B00]/15 border-[#FF6B00] text-white shadow-xl' : 'bg-[#181818] border-[#2A2A2A] text-gray-300 hover:border-gray-600']"
                >
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500/25 to-teal-600/10 border border-emerald-500/50 flex items-center justify-center p-2 shadow-lg shadow-emerald-500/15 group-hover:scale-110 group-hover:border-emerald-400 transition-all">
                    <svg class="w-8 h-8" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="40" cy="16" r="4.5" fill="#FFE5D0" stroke="#FFFFFF" stroke-width="2"/>
                      <path d="M36 21L28 32L34 38" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M34 23L38 29L30 35L27 28Z" fill="#10B981" stroke="#FFFFFF" stroke-width="1.5" stroke-linejoin="round"/>
                      <path d="M34 25L44 26L48 21" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M28 27L22 30L17 26" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M30 35L38 42L44 40" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M28 35L20 44L14 54" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M8 56H26" stroke="#10B981" stroke-width="2" stroke-linecap="round"/>
                      <path d="M34 56H48" stroke="#10B981" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                  </div>
                  <div>
                    <strong class="block text-sm font-bold text-white">Salud Integral & Agilidad</strong>
                    <p class="text-xs text-gray-400 mt-1">Moverme sin dolores articulares, ganar vitalidad diaria y resistencia ágil.</p>
                  </div>
                  <span class="text-[11px] font-bold text-[#FF6B00]">Opción C →</span>
                </button>
              </div>

              <div class="flex justify-end pt-3">
                <button 
                  @click="nextTestStep()" 
                  :disabled="!testAnswers.q1"
                  :class="['px-6 py-2.5 rounded-xl font-bold text-xs transition flex items-center gap-2', testAnswers.q1 ? 'bg-[#FF6B00] hover:bg-[#FF8833] text-white shadow-lg neon-glow cursor-pointer' : 'bg-gray-800 text-gray-500 cursor-not-allowed']"
                >
                  <span>Siguiente Pregunta</span>
                  <span>→</span>
                </button>
              </div>
            </div>

            <!-- PREGUNTA 2 -->
            <div v-else-if="interactiveTestStep === 2" class="space-y-4 animate-fadeIn">
              <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Paso 2 de 3 • Tu Estilo de Entrenamiento</span>
              <h4 class="text-lg font-bold text-white">¿Qué tipo de dinámica te hace sentir más cómodo/a al entrenar?</h4>
              
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <button 
                  @click="selectTestAnswer('q2', 'A')" 
                  :class="['p-5 rounded-2xl border text-left transition group space-y-2 flex flex-col justify-between', testAnswers.q2 === 'A' ? 'bg-[#FF6B00]/15 border-[#FF6B00] text-white shadow-xl' : 'bg-[#181818] border-[#2A2A2A] text-gray-300 hover:border-gray-600']"
                >
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500/25 to-indigo-600/10 border border-blue-500/50 flex items-center justify-center p-2 shadow-lg shadow-blue-500/15 group-hover:scale-110 group-hover:border-blue-400 transition-all">
                    <svg class="w-8 h-8" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <rect x="12" y="10" width="40" height="44" rx="4" fill="#1C1C1C" stroke="#FFFFFF" stroke-width="2.2"/>
                      <rect x="22" y="6" width="20" height="8" rx="2" fill="#3B82F6" stroke="#FFFFFF" stroke-width="1.8"/>
                      <path d="M20 24H44" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                      <path d="M20 32H38" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                      <path d="M20 40H44" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
                      <circle cx="44" cy="42" r="8" fill="#10B981" stroke="#FFFFFF" stroke-width="2"/>
                      <path d="M41 42L43 44L47 40" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div>
                    <strong class="block text-sm font-bold text-white">Sesiones Guiadas Paso a Paso</strong>
                    <p class="text-xs text-gray-400 mt-1">Barras, mancuernas y descansos controlados con corrección técnica 1:1.</p>
                  </div>
                  <span class="text-[11px] font-bold text-[#FF6B00]">Opción A →</span>
                </button>

                <button 
                  @click="selectTestAnswer('q2', 'B')" 
                  :class="['p-5 rounded-2xl border text-left transition group space-y-2 flex flex-col justify-between', testAnswers.q2 === 'B' ? 'bg-[#FF6B00]/15 border-[#FF6B00] text-white shadow-xl' : 'bg-[#181818] border-[#2A2A2A] text-gray-300 hover:border-gray-600']"
                >
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#FF6B00]/25 to-rose-600/10 border border-[#FF6B00]/50 flex items-center justify-center p-2 shadow-lg shadow-[#FF6B00]/15 group-hover:scale-110 group-hover:border-[#FF6B00] transition-all">
                    <svg class="w-8 h-8" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M32 8C32 8 38 18 38 24C38 27 36 30 34 32C37 32 46 34 46 44C46 52 39 58 32 58C25 58 18 52 18 44C18 36 24 28 26 24C28 20 32 8 32 8Z" fill="#FF6B00" stroke="#FFFFFF" stroke-width="2.2" stroke-linejoin="round"/>
                      <path d="M32 26C32 26 36 33 36 37C36 39 35 41 33 42C35 42 40 44 40 48C40 53 36 56 32 56C28 56 24 53 24 48C24 43 27 38 28 36C29 34 32 26 32 26Z" fill="#FBBF24" stroke="#FFFFFF" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div>
                    <strong class="block text-sm font-bold text-white">Entrenamientos Variados & Retadores</strong>
                    <p class="text-xs text-gray-400 mt-1">Mezcla de levantamiento olímpico, pesas rusas y desafíos contra el reloj.</p>
                  </div>
                  <span class="text-[11px] font-bold text-[#FF6B00]">Opción B →</span>
                </button>

                <button 
                  @click="selectTestAnswer('q2', 'C')" 
                  :class="['p-5 rounded-2xl border text-left transition group space-y-2 flex flex-col justify-between', testAnswers.q2 === 'C' ? 'bg-[#FF6B00]/15 border-[#FF6B00] text-white shadow-xl' : 'bg-[#181818] border-[#2A2A2A] text-gray-300 hover:border-gray-600']"
                >
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-500/25 to-pink-600/10 border border-purple-500/50 flex items-center justify-center p-2 shadow-lg shadow-purple-500/15 group-hover:scale-110 group-hover:border-purple-400 transition-all">
                    <svg class="w-8 h-8" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M32 12C43.0457 12 52 20.9543 52 32C52 35.8 50.9 39.4 49 42.4" stroke="#A855F7" stroke-width="3" stroke-linecap="round"/>
                      <path d="M48 35L49 43L41 42" stroke="#A855F7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                      <path d="M32 52C20.9543 52 12 43.0457 12 32C12 28.2 13.1 24.6 15 21.6" stroke="#EC4899" stroke-width="3" stroke-linecap="round"/>
                      <path d="M16 29L15 21L23 22" stroke="#EC4899" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                      <circle cx="32" cy="32" r="6" fill="#A855F7" stroke="#FFFFFF" stroke-width="2"/>
                    </svg>
                  </div>
                  <div>
                    <strong class="block text-sm font-bold text-white">Circuitos Dinámicos en Sala</strong>
                    <p class="text-xs text-gray-400 mt-1">Estaciones dinámicas combinando fuerza, trineo en césped y movilidad.</p>
                  </div>
                  <span class="text-[11px] font-bold text-[#FF6B00]">Opción C →</span>
                </button>
              </div>

              <div class="flex justify-between pt-3">
                <button @click="prevTestStep()" class="px-5 py-2.5 rounded-xl bg-[#252525] hover:bg-[#333] text-gray-300 font-bold text-xs transition">
                  ← Anterior
                </button>
                <button 
                  @click="nextTestStep()" 
                  :disabled="!testAnswers.q2"
                  :class="['px-6 py-2.5 rounded-xl font-bold text-xs transition flex items-center gap-2', testAnswers.q2 ? 'bg-[#FF6B00] hover:bg-[#FF8833] text-white shadow-lg neon-glow cursor-pointer' : 'bg-gray-800 text-gray-500 cursor-not-allowed']"
                >
                  <span>Siguiente Pregunta</span>
                  <span>→</span>
                </button>
              </div>
            </div>

            <!-- PREGUNTA 3 -->
            <div v-else-if="interactiveTestStep === 3" class="space-y-4 animate-fadeIn">
              <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Paso 3 de 3 • Tu Experiencia Previa</span>
              <h4 class="text-lg font-bold text-white">¿Cuál es tu situación deportiva en este momento?</h4>
              
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <button 
                  @click="selectTestAnswer('q3', 'A')" 
                  :class="['p-5 rounded-2xl border text-left transition group space-y-2 flex flex-col justify-between', testAnswers.q3 === 'A' ? 'bg-[#FF6B00]/15 border-[#FF6B00] text-white shadow-xl' : 'bg-[#181818] border-[#2A2A2A] text-gray-300 hover:border-gray-600']"
                >
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500/25 to-teal-600/10 border border-emerald-500/50 flex items-center justify-center p-2 shadow-lg shadow-emerald-500/15 group-hover:scale-110 group-hover:border-emerald-400 transition-all">
                    <svg class="w-8 h-8" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M32 52V28" stroke="#10B981" stroke-width="3" stroke-linecap="round"/>
                      <path d="M32 38C26 38 18 32 18 22C28 22 32 30 32 38Z" fill="#10B981" stroke="#FFFFFF" stroke-width="2" stroke-linejoin="round"/>
                      <path d="M32 32C38 32 46 26 46 16C36 16 32 24 32 32Z" fill="#34D399" stroke="#FFFFFF" stroke-width="2" stroke-linejoin="round"/>
                      <path d="M22 52H42" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                  </div>
                  <div>
                    <strong class="block text-sm font-bold text-white">Principiante / Retomando</strong>
                    <p class="text-xs text-gray-400 mt-1">Hace mucho no entreno o nunca hice pesas. Necesito que me cuiden y enseñen.</p>
                  </div>
                  <span class="text-[11px] font-bold text-[#FF6B00]">Opción A →</span>
                </button>

                <button 
                  @click="selectTestAnswer('q3', 'B')" 
                  :class="['p-5 rounded-2xl border text-left transition group space-y-2 flex flex-col justify-between', testAnswers.q3 === 'B' ? 'bg-[#FF6B00]/15 border-[#FF6B00] text-white shadow-xl' : 'bg-[#181818] border-[#2A2A2A] text-gray-300 hover:border-gray-600']"
                >
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500/25 to-yellow-600/10 border border-amber-500/50 flex items-center justify-center p-2 shadow-lg shadow-amber-500/15 group-hover:scale-110 group-hover:border-amber-400 transition-all">
                    <svg class="w-8 h-8" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 54H44" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                      <path d="M32 44V54" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                      <path d="M22 14H42V30C42 35.5 37.5 40 32 40C26.5 40 22 35.5 22 30V14Z" fill="#F59E0B" stroke="#FFFFFF" stroke-width="2.2"/>
                      <path d="M22 18H14C14 26 20 28 22 28" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                      <path d="M42 18H50C50 26 44 28 42 28" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                      <path d="M32 20L34 24L38 25L35 28L36 32L32 30L28 32L29 28L26 25L30 24L32 20Z" fill="#FEF08A"/>
                    </svg>
                  </div>
                  <div>
                    <strong class="block text-sm font-bold text-white">Intermedio / Avanzado</strong>
                    <p class="text-xs text-gray-400 mt-1">Ya entreno con frecuencia y busco una planificación seria para progresar de verdad.</p>
                  </div>
                  <span class="text-[11px] font-bold text-[#FF6B00]">Opción B →</span>
                </button>

                <button 
                  @click="selectTestAnswer('q3', 'C')" 
                  :class="['p-5 rounded-2xl border text-left transition group space-y-2 flex flex-col justify-between', testAnswers.q3 === 'C' ? 'bg-[#FF6B00]/15 border-[#FF6B00] text-white shadow-xl' : 'bg-[#181818] border-[#2A2A2A] text-gray-300 hover:border-gray-600']"
                >
                  <span class="text-3xl">🎾</span>
                  <div>
                    <strong class="block text-sm font-bold text-white">Complemento de Salud / Deporte</strong>
                    <p class="text-xs text-gray-400 mt-1">Juego al pádel, corro o tengo una vida activa y quiero reforzar articulaciones.</p>
                  </div>
                  <span class="text-[11px] font-bold text-[#FF6B00]">Opción C →</span>
                </button>
              </div>

              <div class="flex justify-between pt-3">
                <button @click="prevTestStep()" class="px-5 py-2.5 rounded-xl bg-[#252525] hover:bg-[#333] text-gray-300 font-bold text-xs transition">
                  ← Anterior
                </button>
                <button 
                  @click="nextTestStep()" 
                  :disabled="!testAnswers.q3"
                  :class="['px-6 py-2.5 rounded-xl font-bold text-xs transition flex items-center gap-2', testAnswers.q3 ? 'bg-[#FF6B00] hover:bg-[#FF8833] text-white shadow-lg neon-glow cursor-pointer' : 'bg-gray-800 text-gray-500 cursor-not-allowed']"
                >
                  <span>Ver Mi Entrenamiento Ideal</span>
                  <span>✨</span>
                </button>
              </div>
            </div>

            <!-- RESULTADO Y CAPTURA DE LEAD (FUTURO SOCIO) -->
            <div v-else-if="interactiveTestStep === 4" class="space-y-6 animate-fadeIn">
              <div class="bg-gradient-to-r from-[#222] via-[#1B1B1B] to-[#141414] p-6 rounded-2xl border-2 border-[#FF6B00] shadow-2xl flex flex-col md:flex-row items-center gap-6">
                <div class="w-20 h-20 rounded-2xl bg-black border border-[#FF6B00] flex items-center justify-center text-4xl shrink-0 shadow-lg">
                  {{ testResult.icon }}
                </div>
                <div class="space-y-2 text-center md:text-left flex-1">
                  <span class="px-3 py-1 rounded-full bg-[#FF6B00]/20 text-[#FF6B00] text-xs font-black uppercase tracking-wider border border-[#FF6B00]/40">
                    {{ testResult.badge }}
                  </span>
                  <h4 class="text-2xl font-black text-white">{{ testResult.title }}</h4>
                  <p class="text-xs sm:text-sm text-gray-300 leading-relaxed">{{ testResult.summary }}</p>
                  <div class="pt-1 flex flex-wrap gap-2 justify-center md:justify-start">
                    <span v-for="(f, fIdx) in testResult.features" :key="fIdx" class="px-2.5 py-1 rounded bg-[#252525] text-gray-300 text-[11px] font-semibold border border-gray-800">
                      ✓ {{ f }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- FORMULARIO DE CAPTURA DEL PROSPECTO / LEAD -->
              <div class="bg-[#181818] p-6 sm:p-8 rounded-2xl border border-[#2A2A2A] space-y-4 shadow-xl">
                <div class="border-b border-[#252525] pb-3">
                  <span class="text-xs font-bold text-emerald-400 uppercase tracking-wider">Paso Final • Evaluación Sin Cargo</span>
                  <h5 class="text-lg font-bold text-white mt-0.5">Agendá tu Clase de Prueba Gratuita con Matías</h5>
                  <p class="text-xs text-gray-400 mt-1">Dejanos tu nombre y WhatsApp para que el Lic. Matías Quiroga reserve tu cupo en sala y coordine tu sesión inicial.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                  <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1">Nombre y Apellido *</label>
                    <input 
                      v-model="leadFormName" 
                      type="text" 
                      placeholder="Ej: Laura Rossi" 
                      class="w-full px-4 py-2.5 rounded-xl bg-[#121212] border border-[#333] text-white text-xs focus:border-[#FF6B00] focus:outline-none"
                    >
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1">WhatsApp / Teléfono *</label>
                    <input 
                      v-model="leadFormPhone" 
                      type="tel" 
                      placeholder="Ej: 3546 401234" 
                      class="w-full px-4 py-2.5 rounded-xl bg-[#121212] border border-[#333] text-white text-xs focus:border-[#FF6B00] focus:outline-none"
                    >
                  </div>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-3">
                  <button 
                    @click="restartInteractiveTest()" 
                    class="text-xs text-gray-400 hover:text-white underline transition"
                  >
                    <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -5v5h5"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 5v-5h-5"/></svg> Repetir el test
                  </button>

                  <button 
                    @click="submitLead()" 
                    class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] text-white text-xs font-black uppercase tracking-wider shadow-xl neon-glow transition hover:scale-105 flex items-center justify-center gap-2"
                  >
                    <svg class="w-4 h-4 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l14 0"/><path d="M13 18l6 -6"/><path d="M13 6l6 6"/></svg>
                    <span>Reservar Mi Clase de Prueba</span>
                  </button>
                </div>
              </div>
            </div>
          </section>

        </main>

        <!-- MÓDULO 2: NUESTRA COMUNIDAD (FOTOS DE COMUNIDAD + 24 OPINIONES CON SÓLO NOMBRE) -->
        <main v-else-if="currentModule === 'comunidad'" class="flex-1 p-4 sm:p-8 max-w-7xl mx-auto w-full space-y-12 animate-fadeIn">
          
          <!-- SECCIÓN 1: NUESTRA COMUNIDAD EN ACCIÓN (FOTOS / GALERÍA DE SOCIOS) -->
          <section class="space-y-6">
            <div class="border-b border-[#2A2A2A] pb-6">
              <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Espíritu de Sala</span>
              <h2 class="text-3xl font-black text-white mt-1">Nuestra Comunidad en Acción</h2>
              <p class="text-sm text-gray-400 mt-1">
                La energía, el compañerismo y el esfuerzo compartido de quienes eligen entrenar en EN.MOVIMIENTO.
              </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <div 
                v-for="photo in communityPhotos" 
                :key="photo.id"
                class="bg-[#1A1A1A] rounded-2xl overflow-hidden border border-[#2A2A2A] hover:border-[#FF6B00] transition group flex flex-col shadow-lg"
              >
                <!-- Placeholder elegante para fotos reales de la comunidad -->
                <div class="relative h-60 bg-gradient-to-br from-[#1C1C1C] via-[#222] to-[#161616] flex items-center justify-center p-6 text-center border-b border-[#2A2A2A] overflow-hidden">
                  <div class="absolute inset-0 bg-[radial-gradient(#FF6B00_1px,transparent_1px)] [background-size:16px_16px] opacity-10"></div>
                  
                  <div class="relative z-10 space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-black/60 border-2 border-dashed border-[#FF6B00]/60 flex items-center justify-center text-2xl mx-auto shadow-inner group-hover:scale-110 transition-transform">
                      {{ photo.icon }}
                    </div>
                    <div>
                      <span class="px-2.5 py-0.5 rounded bg-[#FF6B00]/20 text-[#FF6B00] text-[10px] font-extrabold uppercase">
                        {{ photo.tag }}
                      </span>
                      <h4 class="text-sm font-bold text-white mt-2">{{ photo.title }}</h4>
                      <p class="text-xs text-gray-400 mt-1 max-w-xs mx-auto">{{ photo.description }}</p>
                    </div>
                  </div>

                  <div class="absolute bottom-2 right-2 px-2 py-0.5 rounded bg-black/80 text-[10px] text-gray-400 border border-gray-800">
                    Próximamente fotos
                  </div>
                </div>

                <div class="p-3.5 flex items-center justify-between text-xs text-gray-400 bg-[#161616]">
                  <span class="flex items-center gap-1 font-medium">
                    <span>⏰</span> {{ photo.horario }}
                  </span>
                  <span class="text-[#FF6B00] font-bold">10-12 Cupos</span>
                </div>
              </div>
            </div>
          </section>

          <!-- SECCIÓN 2: OPINIONES REALES DE WHATSAPP (SÓLO NOMBRE DE SOCIO, SIN INICIALES) -->
          <section class="space-y-6 pt-6 border-t border-[#2A2A2A]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Testimonios Directos</span>
                <h3 class="text-2xl font-black text-white mt-1">Lo que dicen quienes entrenan acá</h3>
                <p class="text-xs sm:text-sm text-gray-400 mt-0.5">
                  24 opiniones auténticas de socios que asisten a la sala.
                </p>
              </div>

              <!-- Controles del Carrusel -->
              <div class="flex items-center gap-3">
                <button 
                  @click="prevReview" 
                  class="w-10 h-10 rounded-xl bg-[#1A1A1A] hover:bg-[#252525] border border-[#2A2A2A] text-white flex items-center justify-center text-sm font-bold transition hover:scale-105 active:scale-95"
                >
                  ◀
                </button>
                <span class="text-xs text-gray-400 font-mono">
                  {{ activeReviewIndex + 1 }} - {{ Math.min(activeReviewIndex + 3, memberReviews.length) }} de {{ memberReviews.length }}
                </span>
                <button 
                  @click="nextReview" 
                  class="w-10 h-10 rounded-xl bg-[#1A1A1A] hover:bg-[#252525] border border-[#2A2A2A] text-white flex items-center justify-center text-sm font-bold transition hover:scale-105 active:scale-95"
                >
                  ▶
                </button>
              </div>
            </div>

            <!-- Grilla de 3 Tarjetas (Sólo Nombre del Socio, Sin Icono de Iniciales) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <div 
                v-for="rev in visibleReviews" 
                :key="rev.id"
                class="bg-gradient-to-b from-[#1C1C1C] to-[#141414] p-6 rounded-2xl border border-[#2A2A2A] hover:border-[#FF6B00]/70 transition shadow-xl flex flex-col justify-between space-y-4"
              >
                <div>
                  <div class="flex items-center justify-between mb-3">
                    <div>
                      <!-- SÓLO EL NOMBRE DE PILA DEL SOCIO (SIN APELLIDO) -->
                      <h4 class="text-base font-extrabold text-white tracking-wide">
                        {{ rev.name.split(' ')[0] }}
                      </h4>
                      <span class="text-[11px] text-gray-400 block mt-0.5">{{ rev.tag }}</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-400 font-mono font-bold text-xs">
                      {{ rev.rating }}
                    </span>
                  </div>

                  <div class="space-y-3 text-xs text-gray-300 leading-relaxed pt-2 border-t border-[#222]">
                    <p v-if="rev.textPlan">
                      <strong class="text-gray-400 block text-[10px] uppercase font-bold text-[#FF6B00]">Sobre el plan:</strong>
                      "{{ rev.textPlan }}"
                    </p>
                    <p v-if="rev.textService">
                      <strong class="text-gray-400 block text-[10px] uppercase font-bold text-emerald-400">Sobre la atención:</strong>
                      "{{ rev.textService }}"
                    </p>
                  </div>
                </div>

                <div class="pt-2 text-[10px] text-gray-500 flex items-center justify-between border-t border-[#1F1F1F]">
                  <span>✓ Opinión verificada de WhatsApp</span>
                  <span class="text-amber-400">★★★★★</span>
                </div>
              </div>
            </div>

            <!-- Toggle Carrusel o Todas -->
            <div class="text-center pt-2">
              <button 
                @click="showAllReviews = !showAllReviews"
                class="px-6 py-2.5 rounded-xl bg-[#1C1C1C] hover:bg-[#242424] text-gray-300 hover:text-white border border-[#2A2A2A] text-xs font-bold transition"
              >
                {{ showAllReviews ? 'Mostrar en Carrusel Deslizante' : 'Ver Todas las 24 Opiniones Juntas' }}
              </button>
            </div>
          </section>

        </main>

        <!-- MÓDULO 3: RECONOCIMIENTOS (FORMATO POST / FEED ELEGANTE Y COMPACTO) -->
        <main v-else-if="currentModule === 'reconocimientos'" class="flex-1 p-4 sm:p-8 max-w-7xl mx-auto w-full space-y-8 animate-fadeIn">
          <div class="border-b border-[#2A2A2A] pb-6">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/15 text-amber-400 text-xs font-extrabold uppercase border border-amber-500/30 mb-2">
              <svg class="w-4 h-4 inline-block shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21l8 0"/><path d="M12 17l0 4"/><path d="M7 4l10 0"/><path d="M17 4v8a5 5 0 0 1 -10 0v-8"/><path d="M5 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M19 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/></svg> Logros & Superación
            </div>
            <h2 class="text-3xl font-black text-white">Reconocimientos</h2>
            <p class="text-sm text-gray-400 mt-1">
              Celebrando las metas, marcas personales y el compromiso de los atletas que entrenan en EN.MOVIMIENTO.
            </p>
          </div>

          <!-- Muro de Posts de Reconocimiento (100% Sincronizado con Admin) -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div 
              v-for="post in athleteRecognitions" 
              :key="post.id"
              class="bg-[#1A1A1A] rounded-3xl border border-[#2A2A2A] hover:border-[#FF6B00]/60 transition overflow-hidden shadow-2xl flex flex-col justify-between group"
            >
              <div class="space-y-4">
                <div class="h-56 bg-black relative overflow-hidden cursor-pointer" @click="selectedPhoto = post">
                  <img 
                    :src="post.image_url || '/images/gym-flyer.jpg'" 
                    :alt="post.athlete_name"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                    @error="$event.target.src='/images/gym-flyer.jpg'"
                  >
                  <div class="absolute inset-0 bg-gradient-to-t from-[#1A1A1A] via-transparent to-transparent"></div>
                  <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-black/80 text-[10px] font-black text-[#FF6B00] border border-[#FF6B00]/40 uppercase tracking-wider backdrop-blur-md">
                    {{ post.badge_label }}
                  </span>
                </div>

                <div class="p-6 pt-0 space-y-3">
                  <div class="flex items-center justify-between text-xs text-gray-500 font-mono">
                    <span class="font-bold text-gray-300">{{ post.athlete_name }}</span>
                    <span>{{ post.achievement_date }}</span>
                  </div>
                  <h3 class="text-lg font-black text-white leading-snug">{{ post.achievement_title }}</h3>
                  <p class="text-xs text-gray-400 leading-relaxed">{{ post.technicalDescription }}</p>
                </div>
              </div>

              <div class="p-6 pt-0 border-t border-[#242424] mt-4 flex items-center justify-between text-[11px] text-gray-500">
                <span class="text-gray-400 font-mono">{{ post.category }}</span>
                <span class="text-[#FF6B00] font-bold">✓ Certificado por Matías</span>
              </div>
            </div>
          </div>
        </main>

        <!-- MÓDULO 4: INSTALACIONES Y ÁREAS DE ENTRENAMIENTO -->
        <main v-else-if="currentModule === 'instalaciones'" class="flex-1 p-4 sm:p-8 max-w-7xl mx-auto w-full space-y-8 animate-fadeIn">
          <div class="border-b border-[#2A2A2A] pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
              <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Espacio Real de Entrenamiento</span>
              <h2 class="text-3xl font-black text-white mt-1">Áreas & Espacios de Entrenamiento</h2>
              <p class="text-sm text-gray-400 mt-1">
                Instalaciones diseñadas bajo criterio biomecánico y de salud en Mariano Moreno 26, Santa Rosa de Calamuchita.
              </p>
            </div>
            <div class="flex items-center gap-2">
              <span class="px-3 py-1.5 rounded-full bg-[#1F1F1F] text-gray-300 text-xs font-semibold border border-gray-800">
                Máximo 12 atletas por turno
              </span>
              <span class="px-3 py-1.5 rounded-full bg-emerald-500/15 text-emerald-400 text-xs font-bold border border-emerald-500/30">
                ✓ Turnos disponibles
              </span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div 
              v-for="area in gymFacilities" 
              :key="area.id"
              class="bg-[#1A1A1A] rounded-2xl border border-[#2A2A2A] overflow-hidden hover:border-[#FF6B00]/60 transition shadow-xl group flex flex-col justify-between"
            >
              <div>
                <div class="h-52 overflow-hidden relative bg-black cursor-pointer" @click="selectedPhoto = area">
                  <img :src="area.image" :alt="area.title" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" @error="$event.target.src='/images/gym-flyer.jpg'">
                  <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                  <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-black/80 text-[10px] font-bold text-[#FF6B00] border border-[#FF6B00]/40 backdrop-blur-sm">
                    {{ area.tag }}
                  </span>
                  <span class="absolute bottom-3 left-3 px-2 py-0.5 rounded bg-black/80 text-[10px] font-bold text-white border border-gray-700">
                    🔍 Click para ampliar
                  </span>
                </div>
                <div class="p-5 space-y-3">
                  <h3 class="text-base font-bold text-white">{{ area.title }}</h3>
                  <p class="text-xs text-gray-400 leading-relaxed">{{ area.description }}</p>
                  
                  <div class="pt-1 flex flex-wrap gap-1.5">
                    <span v-for="(chip, cIdx) in area.highlights" :key="cIdx" class="px-2 py-0.5 rounded bg-[#252525] text-gray-300 text-[10px] font-medium border border-[#333]">
                      ✓ {{ chip }}
                    </span>
                  </div>
                </div>
              </div>
              <div class="px-5 pb-5 pt-3 border-t border-[#242424] flex items-center justify-between text-[11px] text-gray-400">
                <span>Atención profesional</span>
                <button 
                  @click="navigateTo('inicio')"
                  class="text-[#FF6B00] hover:text-[#FF8833] font-bold flex items-center gap-1 transition cursor-pointer"
                >
                  <span>Hacer test</span> <span>→</span>
                </button>
              </div>
            </div>
          </div>
        </main>

        <!-- MÓDULO 5: NOVEDADES & AVISOS -->
        <main v-else-if="currentModule === 'novedades'" class="flex-1 p-4 sm:p-8 max-w-7xl mx-auto w-full space-y-8 animate-fadeIn">
          <div class="border-b border-[#2A2A2A] pb-6">
            <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Cartelera Digital</span>
            <h2 class="text-3xl font-black text-white mt-1">Novedades & Avisos de Sala</h2>
            <p class="text-sm text-gray-400 mt-1">
              Información de horarios, talleres y actividades del gimnasio.
            </p>
          </div>

          <div class="p-6 rounded-2xl bg-gradient-to-r from-[#FF6B00]/15 via-[#1C1C1C] to-[#141414] border border-[#FF6B00]/40 flex items-center justify-between shadow-xl">
            <div>
              <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Hoy en EN.MOVIMIENTO</span>
              <h3 class="text-xl font-black text-white mt-0.5">{{ greetingMessage }}, {{ greetingName }}!</h3>
              <p class="text-xs text-gray-300 mt-1">Recordá llegar 5 minutos antes de tu turno para iniciar la entrada en calor.</p>
            </div>
            <span class="text-3xl hidden sm:block">🏃‍♂️</span>
          </div>

          <div v-if="isBirthdayToday" class="p-6 rounded-2xl bg-gradient-to-r from-purple-950/60 via-[#1C1C1C] to-[#141414] border border-purple-500/50 flex items-center gap-4 shadow-xl">
            
            <div>
              <h3 class="text-lg font-black text-purple-300">¡Muy Feliz Cumpleaños, {{ greetingName }}!</h3>
              <p class="text-xs text-gray-300">De parte de todo el equipo de EN.MOVIMIENTO te deseamos un excelente día y un año lleno de salud y superación.</p>
            </div>
          </div>

          <div class="space-y-4">
            <div 
              v-for="(aviso, idx) in newsItems" 
              :key="idx"
              class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-lg"
            >
              <div class="space-y-1">
                <div class="flex items-center gap-2">
                  <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#FF6B00]/20 text-[#FF6B00]">
                    {{ aviso.tag }}
                  </span>
                  <span class="text-xs text-gray-500 font-mono">{{ aviso.date }}</span>
                  <span class="text-[10px] text-gray-400 bg-[#252525] px-2 py-0.5 rounded border border-gray-800">
                    {{ aviso.durationBadge }}
                  </span>
                </div>
                <h4 class="text-base font-bold text-white">{{ aviso.title }}</h4>
                <p class="text-xs text-gray-300 leading-relaxed">{{ aviso.body }}</p>
              </div>
            </div>
          </div>
        </main>

        <!-- MÓDULO 6: TARIFAS & PLANES -->
        <main v-else-if="currentModule === 'planes'" class="flex-1 p-4 sm:p-8 max-w-7xl mx-auto w-full space-y-8 animate-fadeIn">
          <div class="border-b border-[#2A2A2A] pb-6">
            <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Inversión en tu Salud</span>
            <h2 class="text-3xl font-black text-white mt-1">Planes & Membresías de Sala</h2>
            <p class="text-sm text-gray-400 mt-1">
              Todos los planes incluyen evaluación biomecánica inicial y planificación personalizada.
            </p>
          </div>

          <!-- BANNER PROMO TRIMESTRAL: CONGELÁ TU CUOTA (-10% OFF) -->
          <div class="p-6 sm:p-8 rounded-3xl bg-gradient-to-r from-[#FF6B00]/20 via-[#1C1C1C] to-[#121212] border-2 border-[#FF6B00] shadow-2xl flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2 text-center md:text-left">
              <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FF6B00] text-black text-xs font-black uppercase">
                Beneficio Exclusivo
              </div>
              <h3 class="text-2xl font-black text-white">Promo 3 Meses • Congelá tu Cuota (-10% OFF)</h3>
              <p class="text-xs sm:text-sm text-gray-300 max-w-2xl leading-relaxed">
                Asegurá tu turno fijo en sala por los próximos 90 días, protegé tu arancel ante cualquier aumento y entrená con la tranquilidad de una planificación biomecánica completa y continua.
              </p>
            </div>
            <a 
              href="https://wa.me/5493546513159?text=Hola%20Mati!%20Quiero%20aprovechar%20la%20Promo%20Trimestral%20con%2010%25%20de%20descuento%20y%20cuota%20congelada" 
              target="_blank"
              class="px-6 py-3.5 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] text-white text-xs font-black uppercase tracking-wider neon-glow shadow-xl transition hover:scale-105 shrink-0 text-center cursor-pointer"
            >
              Quiero Congelar mi Cuota
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#1A1A1A] p-8 rounded-3xl border border-[#2A2A2A] hover:border-[#FF6B00]/50 transition flex flex-col justify-between space-y-6 shadow-xl">
              <div>
                <span class="text-xs font-bold text-gray-400 uppercase">Frecuencia Moderada</span>
                <h3 class="text-xl font-bold text-white mt-1">2 Días por Semana</h3>
                <div class="mt-4 flex items-baseline gap-1">
                  <span class="text-3xl font-black text-white">$24.000</span>
                  <span class="text-xs text-gray-400">/ mes</span>
                </div>
                <ul class="mt-6 space-y-3 text-xs text-gray-300">
                  <li class="flex items-center gap-2">✓ 8 sesiones mensuales reservadas</li>
                  <li class="flex items-center gap-2">✓ Planificación adaptada a tu objetivo</li>
                  <li class="flex items-center gap-2">✓ Máximo 12 cupos por turno</li>
                </ul>
              </div>
              <a 
                href="https://wa.me/5493546513159?text=Hola%20Mati!%20Quiero%20anotarme%20en%20el%20plan%20de%202%20d%C3%ADas" 
                target="_blank"
                class="w-full py-3 rounded-xl bg-[#252525] hover:bg-[#333] text-white text-xs font-bold text-center transition block"
              >
                Consultar por WhatsApp
              </a>
            </div>

            <div class="bg-gradient-to-b from-[#222] to-[#181818] p-8 rounded-3xl border-2 border-[#FF6B00] transition flex flex-col justify-between space-y-6 shadow-2xl relative">
              <span class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-1 rounded-full bg-[#FF6B00] text-black text-[10px] font-black uppercase tracking-wider">
                Más Elegido
              </span>
              <div>
                <span class="text-xs font-bold text-[#FF6B00] uppercase">Frecuencia Óptima</span>
                <h3 class="text-xl font-bold text-white mt-1">3 Días por Semana</h3>
                <div class="mt-4 flex items-baseline gap-1">
                  <span class="text-3xl font-black text-white">$29.000</span>
                  <span class="text-xs text-gray-400">/ mes</span>
                </div>
                <ul class="mt-6 space-y-3 text-xs text-gray-200">
                  <li class="flex items-center gap-2">✓ 12 sesiones mensuales</li>
                  <li class="flex items-center gap-2">✓ Progresión de fuerza continua</li>
                  <li class="flex items-center gap-2">✓ Seguimiento biomecánico directo</li>
                  <li class="flex items-center gap-2">✓ Turno fijo semanal disponible</li>
                </ul>
              </div>
              <a 
                href="https://wa.me/5493546513159?text=Hola%20Mati!%20Quiero%20anotarme%20en%20el%20plan%20de%203%20d%C3%ADas" 
                target="_blank"
                class="w-full py-3 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] text-white text-xs font-extrabold text-center transition block shadow-lg neon-glow"
              >
                Empezar este Plan
              </a>
            </div>

            <div class="bg-[#1A1A1A] p-8 rounded-3xl border border-[#2A2A2A] hover:border-[#FF6B00]/50 transition flex flex-col justify-between space-y-6 shadow-xl">
              <div>
                <span class="text-xs font-bold text-gray-400 uppercase">Máxima Frecuencia</span>
                <h3 class="text-xl font-bold text-white mt-1">Pase Libre / Alto Rendimiento</h3>
                <div class="mt-4 flex items-baseline gap-1">
                  <span class="text-3xl font-black text-white">$35.000</span>
                  <span class="text-xs text-gray-400">/ mes</span>
                </div>
                <ul class="mt-6 space-y-3 text-xs text-gray-300">
                  <li class="flex items-center gap-2">✓ Hasta 5 sesiones semanales</li>
                  <li class="flex items-center gap-2">✓ Planificación avanzada deportiva</li>
                  <li class="flex items-center gap-2">✓ Prioridad en reserva de cupos</li>
                </ul>
              </div>
              <a 
                href="https://wa.me/5493546513159?text=Hola%20Mati!%20Quiero%20consultar%20por%20el%20Pase%20Libre" 
                target="_blank"
                class="w-full py-3 rounded-xl bg-[#252525] hover:bg-[#333] text-white text-xs font-bold text-center transition block"
              >
                Consultar Disponibilidad
              </a>
            </div>
          </div>
        </main>

        <!-- MÓDULO 7: UBICACIÓN & CONTACTO (HORARIO MAÑANA CORREGIDO: 07:00 A 12:00 HS) -->
        <main v-else-if="currentModule === 'ubicacion'" class="flex-1 p-4 sm:p-8 max-w-7xl mx-auto w-full space-y-8 animate-fadeIn">
          <div class="border-b border-[#2A2A2A] pb-6">
            <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Dónde Estamos</span>
            <h2 class="text-3xl font-black text-white mt-1">Ubicación & Horarios de Atención</h2>
            <p class="text-sm text-gray-400 mt-1">
              En pleno corazón de Santa Rosa de Calamuchita.
            </p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <div class="bg-[#1A1A1A] p-8 rounded-2xl border border-[#2A2A2A] space-y-6 shadow-xl">
              <div>
                <span class="text-xs font-bold text-[#FF6B00] uppercase">Dirección Física</span>
                <h3 class="text-xl font-bold text-white mt-1">{{ gymInfo.address }}</h3>
                <p class="text-xs text-gray-400 mt-1">Santa Rosa de Calamuchita, Valle de Calamuchita, Córdoba, Argentina.</p>
              </div>

              <div class="space-y-3 pt-4 border-t border-[#252525]">
                <span class="text-xs font-bold text-gray-300 uppercase block">Horarios de Entrada a Sala</span>
                <div class="flex items-center justify-between text-xs bg-[#121212] p-3 rounded-xl border border-gray-800">
                  <span class="font-bold text-white">Turno Mañana:</span>
                  <!-- CORREGIDO: 07:00 a 12:00 hs -->
                  <span class="text-[#FF6B00] font-mono font-bold">{{ gymInfo.hoursMorning }}</span>
                </div>
                <div class="flex items-center justify-between text-xs bg-[#121212] p-3 rounded-xl border border-gray-800">
                  <span class="font-bold text-white">Turno Tarde / Noche:</span>
                  <span class="text-[#FF6B00] font-mono font-bold">{{ gymInfo.hoursAfternoon }}</span>
                </div>
                <span class="text-[11px] text-gray-500 block">Días de Apertura: Lunes a Viernes (Fines de semana cerrado).</span>
              </div>

              <div class="pt-4 border-t border-[#252525]">
                <a 
                  href="https://wa.me/5493546513159?text=Hola%20Mati!%20Quiero%20hacerte%20una%20consulta%20sobre%20En.Movimiento" 
                  target="_blank"
                  class="w-full py-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-sm flex items-center justify-center gap-2 transition shadow-lg"
                >
                  <span class="flex items-center justify-center gap-2"><svg class="w-4 h-4 inline-block shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20l1.3 -3.9a9 8 0 1 1 3.4 2.9l-4.7 1"/><line x1="12" y1="12" x2="12" y2="12.01"/><line x1="8" y1="12" x2="8" y2="12.01"/><line x1="16" y1="12" x2="16" y2="12.01"/></svg> <span>Escribir Directo al WhatsApp de Matías</span></span>
                </a>
              </div>
            </div>

            <div class="bg-[#1A1A1A] p-8 rounded-2xl border border-[#2A2A2A] shadow-2xl flex flex-col items-center justify-center text-center relative overflow-hidden group">
              <div class="absolute -top-24 -right-24 w-64 h-64 bg-[#FF6B00]/10 rounded-full blur-3xl pointer-events-none"></div>
              <div class="relative z-10 flex flex-col items-center">
                <div class="w-48 h-48 sm:w-56 sm:h-56 rounded-full bg-[#121212]/80 border border-[#FF6B00]/30 p-6 flex items-center justify-center mb-6 shadow-[0_0_40px_rgba(255,107,0,0.2)]">
                  <img 
                    src="/images/logoEnMovimientoV2.png" 
                    alt="EN.MOVIMIENTO Logo Oficial" 
                    class="w-full h-full object-contain animate-logoGlow select-none"
                  >
                </div>
                <span class="text-[11px] font-bold tracking-widest text-[#FF6B00] uppercase mb-1">Centro de Salud & Rendimiento</span>
                <h4 class="text-xl font-extrabold text-white tracking-tight">EN.MOVIMIENTO</h4>
                <p class="text-xs text-gray-400 max-w-sm mt-2 leading-relaxed">
                  Evaluación biomecánica personalizada, readaptación funcional y entrenamiento de fuerza en Santa Rosa de Calamuchita.
                </p>
              </div>
              <div class="w-full pt-6 mt-6 border-t border-[#252525] relative z-10 text-center">
                <span class="text-xs text-gray-400">¿Tenés dudas sobre cómo llegar o tu nivel actual?</span>
                <p class="text-xs text-[#FF6B00] font-bold mt-1">Acercate a charlar con Matías en Mariano Moreno 26.</p>
              </div>
            </div>
          </div>
        </main>

        <!-- FOOTER LIMPIO Y PROFESIONAL -->
        <footer class="py-8 bg-black/95 border-t border-[#222] text-center text-xs text-gray-500 mt-auto w-full shrink-0">
          <div class="max-w-7xl mx-auto px-4 flex flex-col items-center gap-3">
            <div class="flex items-center justify-center gap-2.5">
              <img src="/images/logoEnMovimientoV2.png" alt="Logo" class="w-8 h-8 object-contain">
              <span class="text-gray-200 font-bold text-sm">EN.MOVIMIENTO • Centro de Actividad Física y Rendimiento</span>
            </div>
            <p class="text-gray-400">Mariano Moreno 26, Santa Rosa de Calamuchita • WhatsApp: 3546-513159</p>
            <div class="w-full max-w-md h-[1px] bg-[#222] my-1"></div>
            <div class="flex flex-wrap items-center justify-center gap-2 text-xs text-gray-500">
              <span>EN.MOVIMIENTO</span>
              <span>•</span>
              <span>Powered by <strong class="text-[#FF6B00]">KineticOS</strong></span>
              <span>•</span>
              <span>© 2026. Todos los derechos reservados.</span>
            </div>
          </div>
        </footer>

      </template>

      <!-- ================= CONTENIDO PRINCIPAL: MÓDULOS DE LA APLICACIÓN (LOGUEADO) ================= -->
      <div v-else class="flex-1 p-4 sm:p-6 lg:p-8 animate-fadeIn max-w-7xl mx-auto w-full flex flex-col">

        <!-- 1. MÓDULOS SUPERADMIN (MARCOS ISCOVICH - ROOT) -->
        <template v-if="currentUser.role === 'superadmin'">

          <!-- VISTA SUPERADMIN: TENANTS & GIMNASIOS -->
          <div v-if="appCurrentModule === 'superadmin_tenants'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-black text-amber-400 uppercase tracking-wider">SuperAdmin Root</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Gestión de Tenants & Gimnasios</h2>
                <p class="text-xs text-gray-400 mt-0.5">Control centralizado de plataformas conectadas al motor KineticOS.</p>
              </div>
              <button 
                @click="openNewTenantModal" 
                class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-black font-extrabold text-xs transition flex items-center gap-2"
              >
                <span>➕</span> Registrar Nuevo Tenant
              </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div 
                v-for="tenant in systemTenants" 
                :key="tenant.id"
                class="bg-[#1A1A1A] p-6 rounded-2xl border-2 border-amber-500/40 hover:border-amber-500 transition space-y-4 shadow-xl flex flex-col justify-between"
              >
                <div class="space-y-4">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                      <div class="w-12 h-12 rounded-xl bg-black border border-[#FF6B00] p-1 shrink-0">
                        <img :src="tenant.logo || 'images/logoEnMovimientoV2.png'" alt="Logo Tenant" class="w-full h-full object-contain">
                      </div>
                      <div>
                        <h3 class="text-base font-bold text-white">{{ tenant.name }}</h3>
                        <span class="text-xs text-gray-400 block">{{ tenant.city }}</span>
                        <span class="text-[10px] text-gray-500 font-mono block">{{ tenant.address }}</span>
                      </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-400 text-xs font-bold shrink-0">
                      ✓ {{ tenant.status }}
                    </span>
                  </div>

                  <div class="grid grid-cols-2 gap-3 text-xs pt-2 border-t border-[#252525]">
                    <div>
                      <span class="text-gray-500 block">Dueño / Admin:</span>
                      <strong class="text-white">{{ tenant.owner }}</strong>
                      <span v-if="tenant.ownerDni" class="text-[10px] text-gray-400 block font-mono">DNI: {{ tenant.ownerDni }}</span>
                    </div>
                    <div>
                      <span class="text-gray-500 block">Capacidad de Sala:</span>
                      <strong v-if="tenant.capacity" class="text-[#FF6B00]">{{ tenant.capacity }} cupos / turno</strong>
                      <strong v-else class="text-emerald-400">Aforo Libre (Sin cupos)</strong>
                    </div>
                    <div>
                      <span class="text-gray-500 block">Plan KineticOS:</span>
                      <strong class="text-amber-400">{{ tenant.plan }}</strong>
                    </div>
                    <div>
                      <span class="text-gray-500 block">ID del Tenant:</span>
                      <strong class="text-gray-300 font-mono text-[10px]">{{ tenant.id }}</strong>
                    </div>
                  </div>
                </div>

                <div class="pt-3 border-t border-[#222] flex items-center justify-between">
                  <button 
                    @click="newAdminForm.tenantId = tenant.id; navigateToApp('superadmin_admins')" 
                    class="text-xs text-[#FF6B00] hover:text-[#FF8833] font-bold flex items-center gap-1 transition"
                  >
                    <span>Asignar / Crear Admins para este Tenant</span>
                    <span>→</span>
                  </button>
                  <span class="text-[10px] text-gray-500 font-mono">Sede Operativa</span>
                </div>
              </div>
            </div>
          </div>

          <!-- VISTA SUPERADMIN: CREAR & GESTIONAR ADMINS -->
          <div v-else-if="appCurrentModule === 'superadmin_admins'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4">
              <span class="text-xs font-black text-amber-400 uppercase tracking-wider">SuperAdmin Root</span>
              <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Cuentas de Administrador (Dueños de Tenant)</h2>
              <p class="text-xs text-gray-400 mt-0.5">Creá las credenciales para que cada dueño de gimnasio ingrese a administrar su sede.</p>
            </div>

            
          <!-- PANEL EXCLUSIVO PARA SUPERADMIN (DEVELOPER ROOT): INSPECCIÓN DE PERFILES -->
          <div v-if="currentUser.role === 'superadmin'" class="bg-[#181818] p-6 rounded-2xl border-2 border-amber-500/50 space-y-4 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#252525]">
              <div>
                <span class="text-[10px] font-black uppercase text-amber-400 tracking-wider">Entorno de Inspección para Desarrollador Root</span>
                <h3 class="text-base font-black text-white mt-0.5">Inspección de Vistas de Cada Perfil</h3>
                <p class="text-xs text-gray-400">Revisá la interfaz exacta de cada rol (Admin, Staff, Socio) desde tu propio perfil sin modificar tu rol.</p>
              </div>
              <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-400 font-mono text-xs font-bold">
                DEV ROOT • DNI 32876399
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
              <button 
                @click="inspectProfile('admin')"
                class="p-4 rounded-xl bg-[#141414] hover:bg-[#202020] border border-[#2A2A2A] hover:border-blue-500/60 text-left transition group shadow-md"
              >
                <div class="flex items-center gap-3">
                  <span class="text-2xl">🛡️</span>
                  <div>
                    <strong class="block text-xs font-bold text-white group-hover:text-blue-400">Admin (Dueño de Sede)</strong>
                    <span class="text-[10px] text-gray-400 block mt-0.5">Lic. Matías Quiroga</span>
                    <span class="text-[9px] text-blue-400 font-mono">Sala en Vivo • 12 Cupos</span>
                  </div>
                </div>
              </button>

              <button 
                @click="inspectProfile('staff')"
                class="p-4 rounded-xl bg-[#141414] hover:bg-[#202020] border border-[#2A2A2A] hover:border-emerald-500/60 text-left transition group shadow-md"
              >
                <div class="flex items-center gap-3">
                  <span class="text-2xl">📋</span>
                  <div>
                    <strong class="block text-xs font-bold text-white group-hover:text-emerald-400">Staff de Profesores</strong>
                    <span class="text-[10px] text-gray-400 block mt-0.5">Prof. Ariadna Gómez</span>
                    <span class="text-[9px] text-emerald-400 font-mono">Control de Asistencias</span>
                  </div>
                </div>
              </button>

              <button 
                @click="inspectProfile('socio')"
                class="p-4 rounded-xl bg-[#141414] hover:bg-[#202020] border border-[#2A2A2A] hover:border-[#FF6B00]/60 text-left transition group shadow-md"
              >
                <div class="flex items-center gap-3">
                  <span class="text-2xl">🥋</span>
                  <div>
                    <strong class="block text-xs font-bold text-white group-hover:text-[#FF6B00]">Socio / Alumno</strong>
                    <span class="text-[10px] text-gray-400 block mt-0.5">Lucas Martínez</span>
                    <span class="text-[9px] text-[#FF6B00] font-mono">Turnos • Rutina • Docs</span>
                  </div>
                </div>
              </button>
            </div>
          </div>

          <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4">
              <h3 class="text-base font-bold text-white flex items-center gap-2">
                <span>➕</span> Crear Nueva Cuenta de Admin
              </h3>

              <form @submit.prevent="handleCreateAdmin" class="space-y-4">
                <!-- Selector de Tenant / Gimnasio destino -->
                <div class="bg-[#141414] p-4 rounded-xl border border-amber-500/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                  <div class="flex-1">
                    <label class="block text-[11px] font-bold text-amber-400 uppercase mb-1">
                      🏢 Asignar esta cuenta al Tenant / Gimnasio:
                    </label>
                    <select 
                      v-model="newAdminForm.tenantId" 
                      required 
                      class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-3 py-2.5 text-xs text-white outline-none cursor-pointer"
                    >
                      <option v-for="t in systemTenants" :key="t.id" :value="t.id">
                        {{ t.name }} — {{ t.city }} ({{ t.capacity ? t.capacity + ' cupos/turno' : 'Aforo Libre' }})
                      </option>
                    </select>
                  </div>
                  <button 
                    type="button" 
                    @click="openNewTenantModal" 
                    class="px-4 py-2.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-400 font-bold text-xs border border-amber-500/40 transition shrink-0 flex items-center gap-1.5 self-start sm:self-end"
                  >
                    <span>➕</span> Registrar Nuevo Tenant
                  </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                  <div>
                    <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Nombre Completo</label>
                    <input v-model="newAdminForm.name" type="text" placeholder="Ej: Lic. Matías Quiroga" required class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-3 py-2.5 text-xs text-white outline-none">
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">DNI (Para Login)</label>
                    <input v-model="newAdminForm.dni" type="text" placeholder="Ej: 32100456" required class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-3 py-2.5 text-xs text-white outline-none">
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Correo Electrónico</label>
                    <input v-model="newAdminForm.email" type="email" placeholder="matias@enmovimiento.com" required class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-3 py-2.5 text-xs text-white outline-none">
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Contraseña Inicial</label>
                    <input v-model="newAdminForm.password" type="text" placeholder="admin123" required class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-3 py-2.5 text-xs text-white outline-none">
                  </div>
                </div>

                <div class="sm:col-span-2 lg:col-span-4 flex justify-end">
                  <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-black font-extrabold text-xs transition shadow-lg">
                    Crear Cuenta de Admin Tenant
                  </button>
                </div>
              </form>
            </div>

            
          

          <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4">
              <h3 class="text-base font-bold text-white">Admins Registrados en el Sistema</h3>
              <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-gray-300">
                  <thead class="text-[10px] text-gray-400 uppercase bg-[#141414] border-b border-[#2A2A2A]">
                    <tr>
                      <th class="py-3 px-4">Admin / Nombre</th>
                      <th class="py-3 px-4">DNI</th>
                      <th class="py-3 px-4">Email</th>
                      <th class="py-3 px-4">Tenant Asignado</th>
                      <th class="py-3 px-4">Rol</th>
                      <th class="py-3 px-4">Estado</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="user in systemAdminsList" :key="user.id" class="border-b border-[#222] hover:bg-[#1E1E1E]">
                      <td class="py-3 px-4 font-bold text-white">{{ user.name }}</td>
                      <td class="py-3 px-4 font-mono text-amber-300">{{ user.dni }}</td>
                      <td class="py-3 px-4 text-gray-400">{{ user.email }}</td>
                      <td class="py-3 px-4">EN.MOVIMIENTO</td>
                      <td class="py-3 px-4"><span class="px-2 py-0.5 rounded bg-blue-500/20 text-blue-400 font-bold uppercase text-[9px]">{{ user.role }}</span></td>
                      <td class="py-3 px-4"><span class="text-emerald-400 font-bold">✓ Activo</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </template>

        <!-- 2. MÓDULOS ADMIN (LIC. MATÍAS QUIROGA - DUEÑO TENANT) -->
        <template v-else-if="currentUser.role === 'admin' || currentUser.role === 'staff'">

          <!-- VISTA ADMIN: CONTROL DE SALA EN VIVO -->
          <div v-if="appCurrentModule === 'admin_sala'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-wider">Supervisión en Tiempo Real</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Sala en Vivo & Calendario de Turnos</h2>
                <p class="text-xs text-gray-400 mt-0.5">Control de aforo, check-in automático y grilla horaria en Mariano Moreno 26.</p>
              </div>

              <!-- Indicador de Aforo en Vivo Dinámico -->
              <div class="flex items-center gap-4 bg-[#181818] px-4 py-2.5 rounded-2xl border border-[#2A2A2A] shadow-lg">
                <div class="text-right">
                  <span class="text-[10px] text-gray-400 uppercase font-bold block">Aforo en Sala Ahora</span>
                  <div class="flex items-center gap-1.5">
                    <span class="text-xl font-black text-emerald-400 font-mono">{{ liveAthletes.length }}</span>
                    <span class="text-xs text-gray-500 font-mono">/ {{ gymInfo.capacityMax }} cupos</span>
                  </div>
                </div>
                <button 
                  @click="openManualCheckInModal" 
                  class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-lg shadow-emerald-600/20 cursor-pointer"
                >
                  <span>📍</span>
                  <span>+ Ingreso Manual</span>
                </button>
              </div>
            </div>

            <!-- SECCIÓN 1: ATLETAS PRESENTES EN SALA AHORA (DINÁMICO CON CHECK-OUT) -->
            <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4 shadow-xl">
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <span>🏋️</span>
                    <span>Atletas Presentes en Sala</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-400 text-xs font-mono font-bold">
                      {{ liveAthletes.length }} en vivo
                    </span>
                  </h3>
                  <p class="text-xs text-gray-400 mt-0.5">Alumnos que hicieron check-in o iniciaron rutina hoy. La salida se marca al terminar o automáticamente al cambiar el día.</p>
                </div>
              </div>

              <div v-if="liveAthletes.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 pt-1">
                <div 
                  v-for="atleta in liveAthletes" 
                  :key="atleta.id" 
                  class="bg-[#141414] p-3.5 rounded-xl border border-gray-800 hover:border-emerald-500/50 transition flex items-center justify-between shadow-md"
                >
                  <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#FF6B00]/20 to-[#FF6B00]/5 text-[#FF6B00] font-black flex items-center justify-center text-xs border border-[#FF6B00]/30 shadow-inner">
                      {{ atleta.name.substring(0,2).toUpperCase() }}
                    </div>
                    <div>
                      <h4 class="text-xs font-bold text-white">{{ atleta.name }}</h4>
                      <div class="flex items-center gap-2 text-[10px] text-gray-400 font-mono mt-0.5">
                        <span>🕒 {{ atleta.checkInTime }}</span>
                        <span class="text-emerald-400">✓ En Sala</span>
                      </div>
                    </div>
                  </div>
                  <button 
                    @click="checkOutAthlete(atleta.athleteId)"
                    title="Marcar salida del alumno"
                    class="px-2 py-1 rounded-lg bg-[#222] hover:bg-rose-950/60 text-gray-400 hover:text-rose-400 text-[10px] font-bold transition cursor-pointer border border-[#333]"
                  >
                    Salida
                  </button>
                </div>
              </div>

              <div v-else class="p-8 text-center bg-[#141414] rounded-xl border border-[#222] text-xs text-gray-500">
                <span>🏃‍♂️ No hay atletas en sala en este momento. Los alumnos ingresan al iniciar rutina o mediante el botón de ingreso manual.</span>
              </div>
            </div>

            <!-- SECCIÓN 2: CALENDARIO DE TURNOS & NAVEGADOR HORARIO DE SALA -->
            <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-5 shadow-xl">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#252525] pb-4">
                <div>
                  <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <span>📅</span>
                    <span>Grilla de Turnos & Ocupación Horaria</span>
                  </h3>
                  <p class="text-xs text-gray-400 mt-0.5">Pasa el cursor sobre la hora para ver quiénes asisten; haz clic para gestionar turnos.</p>
                </div>

                <!-- Selector de Día con Modal de Calendario Completo (Mes en curso + Mes siguiente) -->
                <div class="flex flex-wrap items-center gap-2">
                  <button 
                    @click="navigateScheduleDay(-1)" 
                    class="px-3 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-bold transition cursor-pointer"
                    title="Día anterior"
                  >
                    ← Anterior
                  </button>

                  <button 
                    @click="openMonthCalendarModal"
                    class="flex items-center gap-2 bg-[#141414] hover:bg-[#222] border-2 border-[#333] hover:border-[#FF6B00] rounded-xl px-4 py-2 transition cursor-pointer group shadow-lg"
                    title="Abrir calendario completo del mes en curso y mes siguiente"
                  >
                    <svg class="w-4 h-4 text-[#FF6B00]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <rect x="3" y="4" width="18" height="18" rx="2" stroke-width="2"/>
                      <line x1="16" y1="2" x2="16" y2="6" stroke-width="2"/>
                      <line x1="8" y1="2" x2="8" y2="6" stroke-width="2"/>
                      <line x1="3" y1="10" x2="21" y2="10" stroke-width="2"/>
                    </svg>
                    <span class="text-white text-xs font-black font-mono tracking-wide">{{ formattedSalaScheduleDate }}</span>
                    <span class="text-[11px] text-[#FF6B00] font-bold group-hover:translate-x-0.5 transition-transform flex items-center gap-0.5">
                      <span>▾</span> <span>Ver Mes Completo</span>
                    </span>
                  </button>

                  <button 
                    @click="navigateScheduleDay(1)" 
                    class="px-3 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-bold transition cursor-pointer"
                    title="Día siguiente"
                  >
                    Siguiente →
                  </button>

                  <button 
                    @click="resetScheduleToToday" 
                    class="px-3 py-2 rounded-xl bg-[#FF6B00]/20 hover:bg-[#FF6B00] text-[#FF6B00] hover:text-white text-xs font-bold transition cursor-pointer"
                  >
                    Hoy
                  </button>
                </div>
              </div>

              <!-- BLOQUE TURNO MAÑANA (07:00 a 11:00) -->
              <div class="space-y-2">
                <span class="text-[11px] font-bold text-amber-400 uppercase tracking-wider flex items-center gap-1.5">
                  <svg class="w-4 h-4 inline-block shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7"/></svg> Turno Mañana (07:00 a 12:00 hs)
                </span>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                  <div 
                    v-for="slot in morningScheduleSlots" 
                    :key="slot.time"
                    @click="openSlotDetailModal(slot)"
                    class="bg-[#141414] p-3 rounded-xl border border-gray-800 hover:border-[#FF6B00] transition cursor-pointer relative group flex flex-col justify-between space-y-2"
                  >
                    <div class="flex items-center justify-between">
                      <span class="text-xs font-black text-white font-mono">{{ slot.time }}</span>
                      <span :class="['text-[10px] font-bold font-mono px-1.5 py-0.5 rounded', slot.bookedCount >= 12 ? 'bg-rose-500/20 text-rose-400' : slot.bookedCount >= 8 ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-400']">
                        {{ slot.bookedCount }}/12
                      </span>
                    </div>

                    <!-- Barra de Aforo -->
                    <div class="w-full h-1.5 bg-[#222] rounded-full overflow-hidden">
                      <div 
                        :style="{ width: Math.min(100, (slot.bookedCount / 12) * 100) + '%' }"
                        :class="['h-full transition-all', slot.bookedCount >= 12 ? 'bg-rose-500' : slot.bookedCount >= 8 ? 'bg-amber-500' : 'bg-emerald-500']"
                      ></div>
                    </div>

                    <!-- Tooltip al hacer hover -->
                    <div class="hidden group-hover:block absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2.5 rounded-xl bg-black/95 border border-[#FF6B00]/50 shadow-2xl z-30 pointer-events-none text-left">
                      <span class="text-[10px] font-bold text-[#FF6B00] block mb-1">Inscriptos {{ slot.time }}:</span>
                      <ul v-if="slot.athletes.length > 0" class="text-[10px] text-gray-300 space-y-0.5">
                        <li v-for="(ath, aIdx) in slot.athletes" :key="aIdx" class="truncate">• {{ ath }}</li>
                      </ul>
                      <span v-else class="text-[10px] text-gray-500 italic">Sin reservas</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- BLOQUE TURNO TARDE (15:00 a 21:00) -->
              <div class="space-y-2 pt-2">
                <span class="text-[11px] font-bold text-blue-400 uppercase tracking-wider flex items-center gap-1.5">
                  <svg class="w-4 h-4 inline-block shrink-0 text-purple-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"/></svg> Turno Tarde (15:00 a 22:00 hs)
                </span>
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
                  <div 
                    v-for="slot in afternoonScheduleSlots" 
                    :key="slot.time"
                    @click="openSlotDetailModal(slot)"
                    class="bg-[#141414] p-3 rounded-xl border border-gray-800 hover:border-[#FF6B00] transition cursor-pointer relative group flex flex-col justify-between space-y-2"
                  >
                    <div class="flex items-center justify-between">
                      <span class="text-xs font-black text-white font-mono">{{ slot.time }}</span>
                      <span :class="['text-[10px] font-bold font-mono px-1.5 py-0.5 rounded', slot.bookedCount >= 12 ? 'bg-rose-500/20 text-rose-400' : slot.bookedCount >= 8 ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-400']">
                        {{ slot.bookedCount }}/12
                      </span>
                    </div>

                    <!-- Barra de Aforo -->
                    <div class="w-full h-1.5 bg-[#222] rounded-full overflow-hidden">
                      <div 
                        :style="{ width: Math.min(100, (slot.bookedCount / 12) * 100) + '%' }"
                        :class="['h-full transition-all', slot.bookedCount >= 12 ? 'bg-rose-500' : slot.bookedCount >= 8 ? 'bg-amber-500' : 'bg-emerald-500']"
                      ></div>
                    </div>

                    <!-- Tooltip al hacer hover -->
                    <div class="hidden group-hover:block absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2.5 rounded-xl bg-black/95 border border-[#FF6B00]/50 shadow-2xl z-30 pointer-events-none text-left">
                      <span class="text-[10px] font-bold text-[#FF6B00] block mb-1">Inscriptos {{ slot.time }}:</span>
                      <ul v-if="slot.athletes.length > 0" class="text-[10px] text-gray-300 space-y-0.5">
                        <li v-for="(ath, aIdx) in slot.athletes" :key="aIdx" class="truncate">• {{ ath }}</li>
                      </ul>
                      <span v-else class="text-[10px] text-gray-500 italic">Sin reservas</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- VISTA ADMIN: PADRÓN DE SOCIOS -->
          <div v-else-if="appCurrentModule === 'admin_socios'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-blue-400 uppercase tracking-wider">Administración de Alumnos & Prospectos</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Padrón de Socios & Leads Web</h2>
                <p class="text-xs text-gray-400 mt-0.5">Altas de nuevos alumnos, control de cuotas y seguimiento de interesados del test web.</p>
              </div>
              <div class="flex items-center gap-2">
                <button 
                  @click="openNewSocioModal()" 
                  class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-blue-600/20 cursor-pointer"
                >
                  <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 11h6"/><path d="M19 8v6"/></svg>
                  <span>+ Registrar Nuevo Socio</span>
                </button>
              </div>
            </div>

            <!-- SUB-PESTAÑAS: PADRÓN DE ACTIVOS vs LEADS WEB -->
            <div class="flex flex-wrap items-center gap-3 border-b border-[#252525] pb-3">
              <button 
                @click="adminSociosTab = 'padron'"
                :class="[
                  'px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 cursor-pointer',
                  adminSociosTab === 'padron' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'bg-[#181818] text-gray-400 hover:text-white border border-[#2A2A2A]'
                ]"
              >
                <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg>
                <span>Socios Activos en Padrón ({{ systemSociosList.length }})</span>
              </button>

              <button 
                @click="adminSociosTab = 'leads'"
                :class="[
                  'px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2 cursor-pointer',
                  adminSociosTab === 'leads' ? 'bg-[#FF6B00] text-white shadow-lg neon-glow' : 'bg-[#181818] text-gray-400 hover:text-white border border-[#2A2A2A]'
                ]"
              >
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="9"/></svg>
                <span>Prospectos & Leads del Test Web</span>
                <span class="px-2 py-0.5 rounded-full bg-black/40 text-[10px] font-black text-white ml-1">
                  {{ leadsList.length }}
                </span>
              </button>
            </div>

            <!-- SUB-VISTA 1: PADRÓN DE SOCIOS ACTIVOS -->
            <div v-if="adminSociosTab === 'padron'" class="space-y-4 animate-fadeIn">
              <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4 shadow-xl">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                  <div>
                    <h3 class="text-base font-bold text-white">Alumnos Registrados en el Sistema</h3>
                    <p class="text-xs text-gray-400">Total de {{ systemSociosList.length }} atletas con cuenta activa en EN.MOVIMIENTO.</p>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-400 text-xs font-bold border border-emerald-500/30">
                      ✓ {{ systemSociosList.length }} Al Día
                    </span>
                  </div>
                </div>

                <div class="overflow-x-auto">
                  <table class="w-full text-xs text-left text-gray-300">
                    <thead class="text-[10px] text-gray-400 uppercase bg-[#141414] border-b border-[#2A2A2A]">
                      <tr>
                        <th class="py-3 px-4">Alumno</th>
                        <th class="py-3 px-4">DNI</th>
                        <th class="py-3 px-4">Plan Asignado</th>
                        <th class="py-3 px-4">Asistencias Mes</th>
                        <th v-if="currentUser.role !== 'staff'" class="py-3 px-4">Estado Cuota</th>
                        <th v-else class="py-3 px-4">Ficha Técnica</th>
                        <th class="py-3 px-4 text-right">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="s in paginatedSocios" :key="s.id" class="border-b border-[#222] hover:bg-[#1E1E1E]">
                        <td class="py-3 px-4 font-bold text-white">
                          {{ s.name }} <span v-if="s.nickname" class="text-gray-400 font-normal">({{ s.nickname }})</span>
                        </td>
                        <td class="py-3 px-4 font-mono text-gray-300">{{ s.dni }}</td>
                        <td class="py-3 px-4 text-[#FF6B00] font-semibold">{{ s.plan || '3 Días / Semana' }}</td>
                        <td class="py-3 px-4 font-mono">{{ s.attendedSessions !== undefined && s.attendedSessions !== null ? s.attendedSessions : 0 }}</td>
                        <td v-if="currentUser.role !== 'staff'" class="py-3 px-4">
                          <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 font-bold text-[10px]">
                            Al Día
                          </span>
                        </td>
                        <td v-else class="py-3 px-4">
                          <span class="px-2 py-0.5 rounded bg-blue-500/20 text-blue-400 font-bold text-[10px]">
                            Apto Médico Vigente
                          </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                          <div class="flex items-center justify-end gap-2">
                            <button 
                              @click="openEditSocioModal(s)" 
                              class="px-2.5 py-1 rounded-lg bg-[#252525] hover:bg-blue-600 hover:text-white text-gray-300 text-[11px] font-semibold transition cursor-pointer"
                              title="Modificar ficha del alumno"
                            >
                              <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4"/><line x1="13.5" y1="6.5" x2="17.5" y2="10.5"/></svg> <span>Editar</span>
                            </button>
                            <button 
                              @click="goToAthleteRoutine(s.id)" 
                              class="px-3 py-1.5 rounded-xl bg-[#FF6B00] hover:bg-[#e05e00] text-white text-[11px] font-bold transition cursor-pointer shadow-md shadow-[#FF6B00]/30"
                            >
                              <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/><path d="M9 14l2 2l4 -4"/></svg> <span>Ver Rutina</span>
                            </button>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!-- PAGINADO PADRÓN DE SOCIOS -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-[#252525] text-xs text-gray-400">
                  <div class="flex items-center gap-2">
                    <span>Mostrar</span>
                    <select v-model="socioPerPage" @change="socioPage = 1" class="px-2.5 py-1 rounded-lg bg-[#141414] border border-[#2E2E2E] text-white text-xs focus:outline-none cursor-pointer">
                      <option :value="5">5</option>
                      <option :value="10">10</option>
                      <option :value="25">25</option>
                      <option :value="50">50</option>
                    </select>
                    <span>alumnos por página</span>
                  </div>
                  <div class="flex items-center gap-2 self-end sm:self-auto">
                    <span>Página {{ socioPage }} de {{ socioTotalPages }} ({{ systemSociosList.length }} total)</span>
                    <button @click="socioPage--" :disabled="socioPage <= 1" class="px-2.5 py-1 rounded bg-[#222] hover:bg-[#333] text-gray-300 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition">
                      ← Anterior
                    </button>
                    <button @click="socioPage++" :disabled="socioPage >= socioTotalPages" class="px-2.5 py-1 rounded bg-[#222] hover:bg-[#333] text-gray-300 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition">
                      Siguiente →
                    </button>
                  </div>
                </div>

              </div>
            </div>

            <!-- SUB-VISTA 2: PROSPECTOS & LEADS WEB (DEL TEST DE ENTRENAMIENTO) -->
            <div v-else-if="adminSociosTab === 'leads'" class="space-y-6 animate-fadeIn">
              <!-- TARJETAS DE MÉTRICAS DE LEADS -->
              <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="bg-[#181818] p-5 rounded-2xl border border-[#2A2A2A] shadow-md">
                  <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Prospectos</span>
                  <div class="text-2xl font-black text-white mt-1">{{ leadsList.length }}</div>
                  <span class="text-[10px] text-gray-400">Capturados desde la web</span>
                </div>

                <div class="bg-[#181818] p-5 rounded-2xl border border-amber-500/30 shadow-md">
                  <span class="text-[10px] font-bold text-amber-400 uppercase tracking-wider">Pendientes de Contacto</span>
                  <div class="text-2xl font-black text-amber-400 mt-1">
                    {{ leadsList.filter(l => l.status === 'Pendiente').length }}
                  </div>
                  <span class="text-[10px] text-gray-400">Esperan clase de prueba</span>
                </div>

                <div class="bg-[#181818] p-5 rounded-2xl border border-blue-500/30 shadow-md">
                  <span class="text-[10px] font-bold text-blue-400 uppercase tracking-wider">Contactados</span>
                  <div class="text-2xl font-black text-blue-400 mt-1">
                    {{ leadsList.filter(l => l.status === 'Contactado').length }}
                  </div>
                  <span class="text-[10px] text-gray-400">Coordinando fecha</span>
                </div>

                <div class="bg-[#181818] p-5 rounded-2xl border border-emerald-500/30 shadow-md">
                  <span class="text-[10px] font-bold text-emerald-400 uppercase tracking-wider">Convertidos a Alumnos</span>
                  <div class="text-2xl font-black text-emerald-400 mt-1">
                    {{ leadsList.filter(l => l.status === 'Convertido').length }}
                  </div>
                  <span class="text-[10px] text-emerald-400/80 font-bold">¡Socios activos!</span>
                </div>
              </div>

              <!-- FILTROS Y BÚSQUEDA DE LEADS -->
              <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4 shadow-xl">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                  <div class="flex-1 max-w-md">
                    <input 
                      v-model="leadSearch" 
                      type="text" 
                      placeholder="Buscar por nombre o teléfono..." 
                      class="w-full px-4 py-2 rounded-xl bg-[#121212] border border-[#333] text-white text-xs focus:border-[#FF6B00] focus:outline-none"
                    >
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-400">Estado:</span>
                    <select 
                      v-model="leadFilterStatus" 
                      class="px-3 py-2 rounded-xl bg-[#121212] border border-[#333] text-white text-xs focus:border-[#FF6B00] focus:outline-none cursor-pointer"
                    >
                      <option value="all">Todos los estados</option>
                      <option value="Pendiente">Pendientes</option>
                      <option value="Contactado">Contactados</option>
                      <option value="Convertido">Convertidos</option>
                    </select>
                  </div>
                </div>

                <!-- TABLA DE LEADS -->
                <div class="overflow-x-auto">
                  <table class="w-full text-xs text-left text-gray-300">
                    <thead class="text-[10px] text-gray-400 uppercase bg-[#141414] border-b border-[#2A2A2A]">
                      <tr>
                        <th class="py-3 px-4">Interesado / Prospecto</th>
                        <th class="py-3 px-4">WhatsApp / Teléfono</th>
                        <th class="py-3 px-4">Disciplina Sugerida</th>
                        <th class="py-3 px-4">Objetivo Declarado</th>
                        <th class="py-3 px-4">Fecha</th>
                        <th class="py-3 px-4">Estado</th>
                        <th class="py-3 px-4 text-right">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="lead in paginatedLeads" :key="lead.id" class="border-b border-[#222] hover:bg-[#1E1E1E]">
                        <td class="py-3 px-4 font-bold text-white">
                          {{ lead.name }}
                          <span v-if="lead.notes" class="block text-[10px] text-gray-400 font-normal mt-0.5">{{ lead.notes }}</span>
                        </td>
                        <td class="py-3 px-4 font-mono">
                          <a 
                            :href="'https://wa.me/549' + lead.phone.replace(/\D/g, '')" 
                            target="_blank" 
                            class="text-emerald-400 hover:text-emerald-300 flex items-center gap-1 font-bold cursor-pointer"
                          >
                            <span>💬</span>
                            <span>{{ lead.phone }}</span>
                          </a>
                        </td>
                        <td class="py-3 px-4">
                          <span class="px-2.5 py-1 rounded bg-[#FF6B00]/15 text-[#FF6B00] font-bold text-[11px] border border-[#FF6B00]/30">
                            {{ lead.recommendedDiscipline }}
                          </span>
                        </td>
                        <td class="py-3 px-4 text-xs text-gray-300 max-w-xs">{{ lead.goal }}</td>
                        <td class="py-3 px-4 text-gray-400 font-mono text-[11px]">{{ lead.date }}</td>
                        <td class="py-3 px-4">
                          <select 
                            :value="lead.status" 
                            @change="updateLeadStatus(lead, $event.target.value)"
                            :class="[
                              'px-2.5 py-1 rounded text-[10px] font-bold border cursor-pointer',
                              lead.status === 'Pendiente' ? 'bg-amber-500/20 text-amber-300 border-amber-500/40' :
                              lead.status === 'Contactado' ? 'bg-blue-500/20 text-blue-300 border-blue-500/40' :
                              'bg-emerald-500/20 text-emerald-300 border-emerald-500/40'
                            ]"
                          >
                            <option value="Pendiente" class="bg-[#181818] text-amber-300">Pendiente</option>
                            <option value="Contactado" class="bg-[#181818] text-blue-300">Contactado</option>
                            <option value="Convertido" class="bg-[#181818] text-emerald-300">Convertido</option>
                          </select>
                        </td>
                        <td class="py-3 px-4 text-right space-x-2">
                          <a 
                            :href="'https://wa.me/549' + lead.phone.replace(/\D/g, '') + '?text=Hola%20' + encodeURIComponent(lead.name) + '!%20Te%20escribo%20desde%20EN.MOVIMIENTO%20para%20coordinar%20tu%20clase%20de%20prueba%20en%20' + encodeURIComponent(lead.recommendedDiscipline)" 
                            target="_blank"
                            class="px-2.5 py-1 rounded-lg bg-emerald-600/30 hover:bg-emerald-600 text-emerald-300 hover:text-white text-[11px] font-bold transition inline-flex items-center gap-1 cursor-pointer"
                          >
                            <span>💬</span>
                            <span>Escribir</span>
                          </a>
                          <button 
                            @click="convertLeadToSocio(lead)"
                            class="px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-[11px] font-bold transition inline-flex items-center gap-1 cursor-pointer"
                          >
                            <span>👤</span>
                            <span>Convertir</span>
                          </button>
                        </td>
                      </tr>
                      <tr v-if="filteredLeads.length === 0">
                        <td colspan="7" class="py-8 text-center text-gray-500 text-xs">
                          No se encontraron prospectos con los filtros actuales.
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!-- PAGINADO LEADS -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-[#252525] text-xs text-gray-400">
                  <div class="flex items-center gap-2">
                    <span>Mostrar</span>
                    <select v-model="leadPerPage" @change="leadPage = 1" class="px-2.5 py-1 rounded-lg bg-[#141414] border border-[#2E2E2E] text-white text-xs focus:outline-none cursor-pointer">
                      <option :value="5">5</option>
                      <option :value="10">10</option>
                      <option :value="25">25</option>
                      <option :value="50">50</option>
                    </select>
                    <span>prospectos por página</span>
                  </div>
                  <div class="flex items-center gap-2 self-end sm:self-auto">
                    <span>Página {{ leadPage }} de {{ leadTotalPages }} ({{ filteredLeads.length }} total)</span>
                    <button @click="leadPage--" :disabled="leadPage <= 1" class="px-2.5 py-1 rounded bg-[#222] hover:bg-[#333] text-gray-300 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition">
                      ← Anterior
                    </button>
                    <button @click="leadPage++" :disabled="leadPage >= leadTotalPages" class="px-2.5 py-1 rounded bg-[#222] hover:bg-[#333] text-gray-300 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition">
                      Siguiente →
                    </button>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <!-- VISTA ADMIN: MEMBRESÍAS & HISTORIAL DE PAGOS (MÓDULO 4) -->
          <div v-else-if="appCurrentModule === 'admin_pagos'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-emerald-400 uppercase tracking-wider">Tesorería & Facturación</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Membresías & Historial de Pagos</h2>
                <p class="text-xs text-gray-400 mt-0.5">Control de cobros mensuales, medios de pago y excepciones arancelarias personalizadas.</p>
              </div>
              <button 
                @click="openRecordPaymentModal()" 
                class="px-4 py-2.5 rounded-xl bg-[#FF6B00] hover:bg-[#e05e00] text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-[#FF6B00]/20"
              >
                <span>💳</span>
                <span>+ Registrar Cobro</span>
              </button>
            </div>

            <!-- Métricas Financieras Rápidas & Estado del Padrón -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
              <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525]">
                <span class="text-[10px] uppercase font-bold text-gray-400">Total Socios en Padrón</span>
                <p class="text-2xl font-black text-white mt-1">{{ systemSociosList.length }} <span class="text-xs font-normal text-blue-400">alumnos</span></p>
                <div class="flex items-center gap-1.5 mt-1 text-[11px] text-emerald-400">
                  <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                  <span>100% Activos en Sede</span>
                </div>
              </div>
              <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525]">
                <span class="text-[10px] uppercase font-bold text-gray-400">Cuotas al Día</span>
                <p class="text-2xl font-black text-emerald-400 mt-1">{{ sociosAlDiaCount }} <span class="text-xs font-normal text-gray-400">/ {{ systemSociosList.length }}</span></p>
                <span class="text-[11px] text-emerald-400/80 mt-1 block">Sin morosidad registrada</span>
              </div>
              <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525]">
                <span class="text-[10px] uppercase font-bold text-gray-400">Excepciones & Convenios</span>
                <p class="text-2xl font-black text-amber-400 mt-1">{{ sociosConExcepcionCount }} <span class="text-xs font-normal text-gray-400">socios</span></p>
                <span class="text-[11px] text-gray-400 mt-1 block">Tarifas especiales acordadas</span>
              </div>
              <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525]">
                <span class="text-[10px] uppercase font-bold text-gray-400">Recaudación Mensual Estimada</span>
                <p class="text-2xl font-black text-white mt-1">${{ totalMonthlyRevenue.toLocaleString('es-AR') }} <span class="text-xs font-normal text-emerald-400">ARS</span></p>
                <span class="text-[11px] text-gray-500 mt-1 block">Proyección mes en curso</span>
              </div>
            </div>

            <!-- SECCIÓN 1: EXCEPCIONES Y TARIFAS ESPECIALES POR SOCIO (REGLA DE NEGOCIO PEPE $50K vs LUISA $30K) -->
            <div class="bg-[#181818] p-6 rounded-2xl border border-[#252525] space-y-4">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#252525]">
                <div>
                  <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <span>⚖️</span>
                    <span>Tarifas Especiales & Excepciones por Alumno</span>
                  </h3>
                  <p class="text-xs text-gray-400 mt-0.5">Mismo plan pero diferente arancel acordado (ej. Pepe paga $50.000 y Luisa $30.000 por convenio de atleta federado).</p>
                </div>
              </div>

              <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-300">
                  <thead class="text-[11px] uppercase bg-[#141414] text-gray-400 border-b border-[#2A2A2A]">
                    <tr>
                      <th class="p-3">Socio / Alumno</th>
                      <th class="p-3">Plan Base</th>
                      <th class="p-3">Precio Regular</th>
                      <th class="p-3">Precio Acordado</th>
                      <th class="p-3">Motivo de Excepción</th>
                      <th class="p-3">Vencimiento</th>
                      <th class="p-3 text-right">Acción</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-[#242424]">
                    <tr v-for="socio in systemSociosList" :key="socio.id" class="hover:bg-[#1E1E1E] transition">
                      <td class="p-3 font-bold text-white flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-[10px] font-black">
                          {{ socio.name.charAt(0) }}
                        </div>
                        <div>
                          <div>{{ socio.name }}</div>
                          <div class="text-[10px] text-gray-500">DNI: {{ socio.dni }}</div>
                        </div>
                      </td>
                      <td class="p-3"><span class="px-2 py-0.5 rounded bg-gray-800 text-gray-300 text-[11px] font-semibold">{{ socio.plan }}</span></td>
                      <td class="p-3 text-gray-400 font-mono line-through" v-if="socio.custom_price && socio.custom_price !== socio.base_price">
                        ${{ socio.base_price?.toLocaleString('es-AR') }}
                      </td>
                      <td class="p-3 text-gray-400 font-mono" v-else>
                        ${{ socio.base_price?.toLocaleString('es-AR') }}
                      </td>
                      <td class="p-3 font-mono font-bold" :class="socio.custom_price && socio.custom_price < socio.base_price ? 'text-amber-400' : 'text-emerald-400'">
                        ${{ (socio.custom_price || socio.base_price)?.toLocaleString('es-AR') }}
                      </td>
                      <td class="p-3">
                        <span v-if="socio.exception_reason" class="px-2 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20 text-[10px]">
                          {{ socio.exception_reason }}
                        </span>
                        <span v-else class="text-[10px] text-gray-500 italic">Tarifa estándar</span>
                      </td>
                      <td class="p-3 text-gray-400">Día {{ socio.due_day || 10 }} c/mes</td>
                      <td class="p-3 text-right">
                        <button 
                          @click="openPricingModal(socio)" 
                          class="px-2.5 py-1 rounded-lg bg-[#252525] hover:bg-[#333] text-gray-200 hover:text-white text-[11px] font-medium transition"
                        >
                          ✏️ Modificar
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- SECCIÓN 2: HISTORIAL GENERAL DE COBROS Y COMPROBANTES -->
            <div class="bg-[#181818] p-6 rounded-2xl border border-[#252525] space-y-4">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#252525]">
                <div>
                  <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <span>🧾</span>
                    <span>Libro de Ingresos & Comprobantes Emitidos</span>
                  </h3>
                  <p class="text-xs text-gray-400 mt-0.5">Registro cronológico de cobros con medio de pago y número de recibo.</p>
                </div>
                <div class="relative w-full sm:w-64">
                  <input 
                    v-model="paymentFilterSearch" 
                    type="text" 
                    placeholder="Buscar por socio o recibo..." 
                    class="w-full bg-[#121212] border border-[#2E2E2E] rounded-xl px-3 py-1.5 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-[#FF6B00]"
                  >
                </div>
              </div>

              <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-300">
                  <thead class="text-[11px] uppercase bg-[#141414] text-gray-400 border-b border-[#2A2A2A]">
                    <tr>
                      <th class="p-3">Recibo N°</th>
                      <th class="p-3">Fecha</th>
                      <th class="p-3">Socio</th>
                      <th class="p-3">Período Cubierto</th>
                      <th class="p-3">Medio de Pago</th>
                      <th class="p-3">Monto Cobrado</th>
                      <th class="p-3">Cobrado por</th>
                      <th class="p-3 text-right">Estado</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-[#242424]">
                    <tr v-for="p in filteredPaymentHistory" :key="p.id" class="hover:bg-[#1E1E1E] transition">
                      <td class="p-3 font-mono text-[#FF6B00] font-bold">{{ p.receipt_number }}</td>
                      <td class="p-3 text-gray-400">{{ p.payment_date }}</td>
                      <td class="p-3 font-bold text-white">{{ p.user_name }}</td>
                      <td class="p-3 text-gray-300">{{ p.period_covered }}</td>
                      <td class="p-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold" :class="{
                          'bg-emerald-500/20 text-emerald-400': p.payment_method === 'Efectivo',
                          'bg-blue-500/20 text-blue-400': p.payment_method === 'Transferencia',
                          'bg-sky-500/20 text-sky-400': p.payment_method === 'Mercado Pago',
                          'bg-purple-500/20 text-purple-400': p.payment_method === 'Débito'
                        }">{{ p.payment_method }}</span>
                      </td>
                      <td class="p-3 font-mono font-bold text-white">${{ p.amount?.toLocaleString('es-AR') }}</td>
                      <td class="p-3 text-gray-400 text-[11px]">{{ p.received_by }}</td>
                      <td class="p-3 text-right">
                        <span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold">✓ Acreditado</span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <!-- PAGINADO MEMBRESÍAS & PAGOS -->
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-[#252525] text-xs text-gray-400">
                <div class="flex items-center gap-2">
                  <span>Mostrar</span>
                  <select v-model="paymentPerPage" @change="paymentPage = 1" class="px-2.5 py-1 rounded-lg bg-[#141414] border border-[#2E2E2E] text-white text-xs focus:outline-none cursor-pointer">
                    <option :value="5">5</option>
                    <option :value="10">10</option>
                    <option :value="25">25</option>
                    <option :value="50">50</option>
                  </select>
                  <span>cobros por página</span>
                </div>
                <div class="flex items-center gap-2 self-end sm:self-auto">
                  <span>Página {{ paymentPage }} de {{ paymentTotalPages }} ({{ filteredPaymentHistory.length }} total)</span>
                  <button @click="paymentPage--" :disabled="paymentPage <= 1" class="px-2.5 py-1 rounded bg-[#222] hover:bg-[#333] text-gray-300 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition">
                    ← Anterior
                  </button>
                  <button @click="paymentPage++" :disabled="paymentPage >= paymentTotalPages" class="px-2.5 py-1 rounded bg-[#222] hover:bg-[#333] text-gray-300 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition">
                    Siguiente →
                  </button>
                </div>
              </div>

            </div>
          </div>

          <!-- VISTA ADMIN: PRESCRIPCIÓN DE RUTINAS (MÓDULO 5 - PLANILLA METODOLÓGICA MATÍAS) -->
          <div v-else-if="appCurrentModule === 'admin_rutinas'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Metodología & Biomecánica (Planilla Matías)</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Prescriptor & Creador de Rutinas</h2>
                <p class="text-xs text-gray-400 mt-0.5">Control de biblioteca de plantillas preestablecidas, historial de fases y vigencia por semanas.</p>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <!-- Botón Biblioteca Preestablecida (disponible siempre para asignar o explorar) -->
                                <!-- Botón Historial de Fases en Modal (Sin abarrotar la pantalla) -->
                <button 
                  v-if="currentAthleteRoutine && currentAthleteHistory && currentAthleteHistory.length > 0"
                  @click="isRoutineHistoryModalOpen = true" 
                  class="px-3 py-2 rounded-xl bg-blue-600/20 hover:bg-blue-600/30 text-blue-300 text-xs font-bold transition border border-blue-500/40 flex items-center gap-1.5 cursor-pointer shadow-md"
                  title="Consultar y reactivar fases anteriores archivadas de este alumno"
                >
                  <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8l0 4l2 2"/><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"/></svg>
                  <span>Historial de Fases ({{ currentAthleteHistory.length }})</span>
                </button>
                <div class="flex items-center gap-1.5">
                  <button 
                    @click="runHitlClinicalAudit" 
                    :disabled="isAuditingHitl"
                    class="px-3.5 py-2 rounded-xl bg-rose-600/20 hover:bg-rose-600/30 disabled:opacity-60 text-rose-300 text-xs font-bold transition border border-rose-500/40 flex items-center gap-1.5 cursor-pointer shadow-md"
                  >
                    <svg v-if="isAuditingHitl" class="w-3.5 h-3.5 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="9" stroke-opacity="0.25"/><path d="M21 12a9 9 0 0 0 -9 -9" stroke-linecap="round"/></svg>
                    <span v-else>🛡️</span>
                    <span>{{ isAuditingHitl ? 'Evaluando IA / HITL...' : 'Auditoría Clínica HITL' }}</span>
                  </button>
                  <button 
                    v-if="isAuditingHitl"
                    @click="cancelHitlAudit"
                    class="px-2.5 py-2 rounded-xl bg-[#222] hover:bg-rose-900/60 text-gray-200 text-xs font-bold border border-[#3A3A3A] transition cursor-pointer"
                    title="Cancelar evaluación en curso"
                  >
                    ✕ Cancelar
                  </button>
                </div>
                <button 
                  @click="isPresetLibraryModalOpen = true" 
                  class="px-3.5 py-2 rounded-xl bg-purple-600/20 hover:bg-purple-600/30 text-purple-300 text-xs font-bold transition border border-purple-500/40 flex items-center gap-1.5 cursor-pointer shadow-md"
                >
                  <span>⚡</span>
                  <span>Biblioteca Preestablecida ({{ routineTemplates.length }})</span>
                </button>

                <template v-if="currentAthleteRoutine">
                  <!-- Guardar como Plantilla (Exclusivo Admin / SuperAdmin) -->
                  <button 
                    v-if="currentUser.role === 'admin' || currentUser.role === 'superadmin'"
                    @click="saveCurrentRoutineAsPresetTemplate()" 
                    class="px-3 py-2 rounded-xl bg-[#252525] hover:bg-[#333] text-amber-400 hover:text-amber-300 text-xs font-bold transition border border-amber-500/30 flex items-center gap-1.5 cursor-pointer"
                    title="Guarda esta rutina como plantilla en la biblioteca global"
                  >
                    <span>⭐</span>
                    <span>Guardar en Biblioteca</span>
                  </button>

                  <button 
                    @click="confirmResetRoutine()" 
                    class="px-3 py-2 rounded-xl bg-[#252525] hover:bg-[#333] text-gray-200 text-xs font-semibold transition border border-[#3A3A3A] flex items-center gap-1.5 cursor-pointer"
                  >
                    <span>📋</span>
                    <span>Nueva Rutina</span>
                  </button>

                  <button 
                    @click="handleSaveRoutine()" 
                    class="px-4 py-2.5 rounded-xl bg-[#FF6B00] hover:bg-[#e05e00] text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-[#FF6B00]/20 cursor-pointer"
                  >
                    <span>💾</span>
                    <span>Guardar Cambios</span>
                  </button>
                </template>
              </div>
            </div>

            <!-- BANNER DE AUDITORÍA KINESIOLÓGICA HITL -->
            <div v-if="hitlAuditResult" :class="hitlAuditResult.status === 'PENDIENTE_HITL' ? 'bg-rose-950/30 border-rose-500/60' : 'bg-emerald-950/30 border-emerald-500/60'" class="p-4 rounded-2xl border-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4 animate-fadeIn">
              <div class="space-y-1">
                <div class="flex items-center gap-2">
                  <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider" :class="hitlAuditResult.status === 'PENDIENTE_HITL' ? 'bg-rose-500 text-white' : 'bg-emerald-500 text-black'">
                    {{ hitlAuditResult.status }}
                  </span>
                  <strong class="text-xs text-white">{{ hitlAuditResult.title }}</strong>
                </div>
                <p class="text-xs text-gray-300">{{ hitlAuditResult.reason }}</p>
                <p v-if="hitlAuditResult.substitution" class="text-[11px] text-amber-300 font-semibold">
                  💡 Sustitución Segura Sugerida: {{ hitlAuditResult.substitution }}
                </p>
                <div v-if="hitlAuditResult.telemetry || hitlAuditResult.signature" class="flex flex-wrap items-center gap-2 pt-1 text-[10px] font-mono text-gray-400">
                  <span v-if="hitlAuditResult.telemetry" class="px-2 py-0.5 rounded bg-black/50 border border-white/10">
                    ⚡ {{ hitlAuditResult.telemetry.provider }} · {{ hitlAuditResult.telemetry.latency_ms }}ms · {{ hitlAuditResult.telemetry.tokens_total }} tokens
                  </span>
                  <span v-if="hitlAuditResult.signature" class="px-2 py-0.5 rounded bg-emerald-500/15 border border-emerald-500/30 text-emerald-300">
                    🔏 Firma HITL: {{ hitlAuditResult.signature }}
                  </span>
                </div>
              </div>
              <div class="flex items-center gap-2 shrink-0">
                <button v-if="hitlAuditResult.status === 'PENDIENTE_HITL'" @click="approveHitlClinicalSubstitution" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black transition shadow">
                  ✓ Aprobar Sustitución (Firma HITL)
                </button>
                <button @click="hitlAuditResult = null" class="px-3 py-2 rounded-xl bg-[#222] text-gray-400 hover:text-white text-xs font-bold">
                  Cerrar
                </button>
              </div>
            </div>

            <!-- SELECTOR PRINCIPAL DE ALUMNO (OBLIGATORIO PRIMERO) -->
            <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/15 border-blue-500/30 border flex items-center justify-center text-blue-400 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg></div>
                <div>
                  <label class="block text-xs font-bold text-gray-300 uppercase">Elegir Alumno / Atleta para Prescribir o Editar</label>
                  <p class="text-[11px] text-gray-400">Seleccioná a quién vas a consultar o diseñar su planificación de entrenamiento.</p>
                </div>
              </div>
              <div class="w-full sm:w-80">
                <select 
                  v-model="selectedAthleteId" 
                  class="w-full bg-[#121212] border-2 border-[#FF6B00] focus:border-[#FF8833] rounded-xl px-4 py-2.5 text-xs text-white font-bold outline-none cursor-pointer"
                >
                  <option value="">-- Seleccionar Alumno del Padrón --</option>
                  <option v-for="socio in systemSociosList" :key="socio.id" :value="socio.id">
                    {{ socio.name }} (DNI: {{ socio.dni }}) — {{ socio.plan }}
                  </option>
                </select>
              </div>
            </div>

            <!-- ESTADO 1: NINGÚN ALUMNO SELECCIONADO (PLACEHOLDER CLARO) -->
            <div v-if="!selectedAthleteId" class="bg-[#181818] p-12 rounded-3xl border border-[#252525] text-center space-y-4 shadow-xl">
              <div class="w-20 h-20 rounded-2xl bg-[#FF6B00]/10 border border-[#FF6B00]/30 flex items-center justify-center text-4xl mx-auto text-[#FF6B00]">
                🏋️
              </div>
              <h3 class="text-xl font-black text-white">Seleccioná un Alumno para Empezar</h3>
              <p class="text-xs text-gray-400 max-w-md mx-auto leading-relaxed">
                Elegí un socio registrado en el selector superior para ver su rutina activa, gestionar los días de sala que tiene asignados o asignarle una plantilla preestablecida de la biblioteca.
              </p>
            </div>

            <!-- ESTADO 2: ALUMNO SELECCIONADO PERO NO TIENE RUTINA TODAVÍA -->
            <div v-else-if="!currentAthleteData?.hasRoutine || !currentAthleteRoutine" class="bg-[#181818] p-12 rounded-3xl border border-[#252525] text-center space-y-4 shadow-xl">
              <div class="w-16 h-16 rounded-2xl bg-blue-500/10 border border-blue-500/30 flex items-center justify-center text-3xl mx-auto text-blue-400">
                📋
              </div>
              <h3 class="text-xl font-bold text-white">{{ selectedAthleteName }} no tiene una rutina activa</h3>
              <p class="text-xs text-gray-400 max-w-md mx-auto leading-relaxed">
                Este alumno aún no cuenta con una planificación asignada. Podés asignarle una rutina preestablecida de Matías o crear una nueva desde cero.
              </p>
              <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                                <!-- Botón Historial de Fases en Modal (Sin abarrotar la pantalla) -->
                <button 
                  v-if="currentAthleteRoutine && currentAthleteHistory && currentAthleteHistory.length > 0"
                  @click="isRoutineHistoryModalOpen = true" 
                  class="px-3 py-2 rounded-xl bg-blue-600/20 hover:bg-blue-600/30 text-blue-300 text-xs font-bold transition border border-blue-500/40 flex items-center gap-1.5 cursor-pointer shadow-md"
                  title="Consultar y reactivar fases anteriores archivadas de este alumno"
                >
                  <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8l0 4l2 2"/><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"/></svg>
                  <span>Historial de Fases ({{ currentAthleteHistory.length }})</span>
                </button>
                <button 
                  @click="isPresetLibraryModalOpen = true" 
                  class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white text-xs font-bold transition shadow-lg shadow-purple-600/30 cursor-pointer flex items-center gap-2"
                >
                  <span>⚡</span>
                  <span>Elegir Rutina Preestablecida (Biblioteca)</span>
                </button>
                <button 
                  @click="createNewRoutineForAthlete()" 
                  class="px-5 py-2.5 rounded-xl bg-[#252525] hover:bg-[#333] text-gray-200 hover:text-white text-xs font-bold transition border border-[#3A3A3A] cursor-pointer"
                >
                  + Diseñar Rutina desde Cero
                </button>
              </div>
            </div>

            <!-- ESTADO 3: ALUMNO CON RUTINA ACTIVA (EDITOR COMPLETO, CONTROL DE VIGENCIA E HISTORIAL) -->
            <div v-else class="space-y-6">

              <!-- PANEL DE LESIONES ACTIVAS DEL ALUMNO (ALERTA PREVENTIVA) -->
              <div class="bg-[#161616] p-4 rounded-2xl border border-rose-500/30 space-y-2.5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                  <div class="flex items-center gap-2 text-xs">
                    <span class="text-base">🩺</span>
                    <strong class="text-white">Lesiones / Patologías del Alumno:</strong>
                    <span v-if="!currentAthleteInjuries.length" class="text-emerald-400 font-semibold">Sin lesiones registradas</span>
                    <span v-else class="text-rose-400 font-bold">{{ currentAthleteInjuries.length }} activa(s) — El sistema alertará ejercicios contraindicados</span>
                  </div>
                </div>
                <div class="flex flex-wrap gap-1.5">
                  <button 
                    v-for="inj in injuryCatalog" 
                    :key="inj.key"
                    @click="toggleSelectedAthleteInjury(inj.key)"
                    :class="[
                      'px-2.5 py-1 rounded-lg text-[11px] font-bold border transition cursor-pointer',
                      currentAthleteInjuries.includes(inj.key) 
                        ? 'bg-rose-500/20 border-rose-500 text-rose-300' 
                        : 'bg-[#1D1D1D] border-[#2C2C2C] text-gray-400 hover:text-white'
                    ]"
                  >
                    {{ currentAthleteInjuries.includes(inj.key) ? '✓ ' : '+ ' }}{{ inj.label }}
                  </button>
                </div>
              </div>

              <!-- BANNER DE AUDITORÍA Y TRAZABILIDAD METODOLÓGICA -->
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-[#161616] px-4 py-2.5 rounded-xl border border-[#2A2A2A] text-xs">
                <div class="flex items-center gap-2 text-gray-300">
                  <span class="text-amber-400 text-sm">🕒</span>
                  <span class="text-gray-400">Auditoría:</span>
                  <span class="text-white font-semibold">
                    Última modificación realizada por <strong class="text-amber-400">{{ currentAthleteRoutine.lastModifiedBy || 'Lic. Matías Quiroga' }}</strong> ({{ currentAthleteRoutine.lastModifiedRole || 'Admin' }})
                  </span>
                </div>
                <span class="text-[11px] text-gray-400 font-mono self-end sm:self-auto">
                  {{ currentAthleteRoutine.lastModifiedAt || '15/11/2026 a las 10:00 hs' }}
                </span>
              </div>

              <!-- SECCIÓN A: ALERTA DE VIGENCIA DE RUTINA & REINICIO/AMPLIACIÓN -->
              <div 
                class="p-5 rounded-2xl border-2 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-xl transition"
                :class="isCurrentRoutineCompleted 
                  ? 'bg-emerald-500/10 border-emerald-500/40' 
                  : (currentAthleteRoutine.currentWeek >= currentAthleteRoutine.totalWeeks - 1 
                      ? 'bg-amber-500/10 border-amber-500/40' 
                      : 'bg-[#181818] border-[#2A2A2A]')"
              >
                <div class="flex items-center gap-3">
                  <span class="text-3xl" v-if="isCurrentRoutineCompleted">🏁</span>
                  <span class="text-3xl" v-else-if="currentAthleteRoutine.currentWeek >= currentAthleteRoutine.totalWeeks - 1">⚠️</span>
                  <span class="text-3xl" v-else>⏱️</span>
                  <div>
                    <h4 class="text-xs font-black uppercase tracking-wider" :class="isCurrentRoutineCompleted ? 'text-emerald-400' : (currentAthleteRoutine.currentWeek >= currentAthleteRoutine.totalWeeks - 1 ? 'text-amber-400' : 'text-gray-300')">
                      {{ isCurrentRoutineCompleted ? '¡Ciclo de Rutina Completado!' : (currentAthleteRoutine.currentWeek >= currentAthleteRoutine.totalWeeks - 1 ? 'Rutina Próxima a Vencer' : 'Rutina en Curso') }} 
                      (Semana {{ currentAthleteRoutine.currentWeek }} de {{ currentAthleteRoutine.totalWeeks }})
                    </h4>
                    <p class="text-xs text-gray-300 mt-0.5">
                      <span v-if="isCurrentRoutineCompleted">
                        {{ selectedAthleteName }} completó las {{ currentAthleteRoutine.totalWeeks }} semanas de esta fase. Ya podés <strong>reiniciar el ciclo</strong>, cargar la <strong>siguiente fase</strong> o reactivar una rutina de su historial.
                      </span>
                      <span v-else-if="currentAthleteRoutine.currentWeek >= currentAthleteRoutine.totalWeeks - 1">
                        A {{ selectedAthleteName }} le queda <strong>1 semana</strong> para concluir esta fase. Podés ampliar semanas si lo requiere este alumno.
                      </span>
                      <span v-else>
                        Plan en ejecución regular. Faltan {{ currentAthleteRoutine.totalWeeks - currentAthleteRoutine.currentWeek }} semanas para la finalización del microciclo.
                      </span>
                    </p>
                  </div>
                </div>

                <!-- Acciones de Vigencia (Input de semanas personalizadas + Reiniciar cuando corresponda) -->
                <div class="flex flex-wrap items-center gap-3">
                  <!-- Input numérico para ampliar semanas (SOLO MODIFICA A ESTE ALUMNO) -->
                  <div class="flex items-center gap-1.5 bg-[#141414] px-3 py-1.5 rounded-xl border border-gray-700">
                    <span class="text-[11px] text-gray-300 font-bold">+</span>
                    <input 
                      v-model.number="weeksToExtend" 
                      type="number" 
                      min="1" 
                      max="12" 
                      class="w-12 bg-transparent text-white font-mono font-bold text-xs text-center outline-none border-b border-amber-400"
                    >
                    <button 
                      @click="extendRoutineWeeks(weeksToExtend)" 
                      class="text-xs font-bold text-amber-400 hover:text-white transition cursor-pointer ml-1"
                    >
                      Ampliar Semanas
                    </button>
                  </div>

                  <!-- Botón Reiniciar Mismo Ciclo: Activo cuando concluyó la rutina -->
                  <button 
                    @click="restartRoutineCycle()" 
                    :disabled="!isCurrentRoutineCompleted"
                    :class="isCurrentRoutineCompleted 
                      ? 'bg-emerald-500 hover:bg-emerald-400 text-black font-black cursor-pointer shadow-md' 
                      : 'bg-gray-800 text-gray-500 cursor-not-allowed border border-gray-700'"
                    class="px-3.5 py-1.5 rounded-xl text-xs transition flex items-center gap-1.5"
                    :title="isCurrentRoutineCompleted ? 'Reanudar desde Semana 1' : 'Se habilitará al completar la semana final'"
                  >
                    <span>🔄</span>
                    <span>Reiniciar Mismo Ciclo</span>
                  </button>

                  <button 
                    @click="confirmResetRoutine()" 
                    class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition cursor-pointer shadow-md"
                  >
                    📋 Cargar Siguiente Fase
                  </button>
                </div>
              </div>

              <!-- SECCIÓN C: CONFIGURACIÓN GENERAL DE LA RUTINA ACTIVA -->
              <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525] grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-[11px] uppercase font-bold text-gray-400 mb-1">Nombre de la Rutina en Curso</label>
                  <input 
                    v-model="currentAthleteRoutine.name" 
                    type="text" 
                    class="w-full bg-[#121212] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-[#FF6B00]"
                    placeholder="Ej: Fase 1: Hipertrofia & Volumen Biomecánico"
                  >
                </div>
                <div>
                  <label class="block text-[11px] uppercase font-bold text-gray-400 mb-1">Duración Total (Semanas)</label>
                  <div class="flex items-center gap-2">
                    <input 
                      v-model.number="currentAthleteRoutine.totalWeeks" 
                      type="number" 
                      min="1" 
                      max="52"
                      class="w-full bg-[#121212] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-[#FF6B00] font-mono font-bold"
                    >
                    <span class="text-xs text-gray-400 whitespace-nowrap">semanas</span>
                  </div>
                </div>
                <div>
                  <label class="block text-[11px] uppercase font-bold text-gray-400 mb-1">Semana en Curso</label>
                  <div class="flex items-center gap-2">
                    <input 
                      v-model.number="currentAthleteRoutine.currentWeek" 
                      type="number" 
                      min="1" 
                      :max="currentAthleteRoutine.totalWeeks"
                      class="w-full bg-[#121212] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-[#FF6B00] font-mono font-bold"
                      :class="isCurrentRoutineCompleted ? 'text-emerald-400' : 'text-amber-400'"
                    >
                    <span class="text-xs text-gray-400 whitespace-nowrap">de {{ currentAthleteRoutine.totalWeeks }}</span>
                  </div>
                </div>
              </div>

              <!-- SECCIÓN D: SELECTOR DINÁMICO DE DÍAS (SOLO MUESTRA LOS DÍAS CARGADOS PARA ESTE ALUMNO) -->
              <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525] space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                  <div class="flex items-center gap-2">
                    <span class="text-xs font-bold uppercase text-gray-400">Días Asignados a este Alumno:</span>
                    <span class="px-2 py-0.5 rounded-full bg-blue-500/10 text-blue-400 font-bold text-[10px]">
                      {{ currentAthleteRoutine.activeDays.length }} Días Semanales
                    </span>
                  </div>
                  <div class="flex items-center gap-2">
                    <button 
                      v-if="currentAthleteRoutine.activeDays.length < 5"
                      @click="addDayToRoutine()" 
                      class="px-3 py-1.5 rounded-xl bg-[#252525] hover:bg-[#333] border border-dashed border-gray-600 hover:border-white text-gray-300 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                    >
                      <span>➕</span>
                      <span>Habilitar Día {{ currentAthleteRoutine.activeDays.length + 1 }}</span>
                    </button>
                    <button 
                      v-if="currentAthleteRoutine.activeDays.length > 1"
                      @click="removeCurrentDay()" 
                      class="px-2.5 py-1.5 rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-400 text-xs font-semibold transition border border-red-500/30 cursor-pointer"
                    >
                      <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg> Quitar Día {{ currentAthleteRoutine.selectedDay }}
                    </button>
                  </div>
                </div>

                <!-- Pestañas de Días Activos -->
                <div class="flex flex-wrap items-center gap-2">
                  <button 
                    v-for="dayKey in currentAthleteRoutine.activeDays" 
                    :key="dayKey"
                    @click="currentAthleteRoutine.selectedDay = dayKey"
                    :class="currentAthleteRoutine.selectedDay === dayKey 
                      ? 'bg-[#FF6B00] text-white shadow-md shadow-[#FF6B00]/30 font-bold' 
                      : 'bg-[#121212] text-gray-400 hover:text-white border border-[#2A2A2A]'"
                    class="px-4 py-2 rounded-xl text-xs transition flex items-center gap-2 cursor-pointer"
                  >
                    <span>📅</span>
                    <span>Día {{ dayKey }}</span>
                    <span class="text-[10px] opacity-75 font-normal">({{ currentAthleteRoutine.sessions[dayKey]?.blocks[1]?.exercises.length || 0 }} ejer.)</span>
                  </button>
                </div>

                <!-- Edición del Nombre del Día Seleccionado -->
                <div v-if="currentAthleteRoutine.sessions[currentAthleteRoutine.selectedDay]" class="pt-2 border-t border-[#252525] flex flex-col sm:flex-row sm:items-center gap-3">
                  <label class="text-xs font-bold text-white whitespace-nowrap flex items-center gap-1.5">
                    <span>✏️</span>
                    <span>Nombre para el Día {{ currentAthleteRoutine.selectedDay }}:</span>
                  </label>
                  <input 
                    v-model="currentAthleteRoutine.sessions[currentAthleteRoutine.selectedDay].name" 
                    type="text" 
                    class="flex-1 bg-[#121212] border border-[#2E2E2E] focus:border-[#FF6B00] rounded-xl px-3 py-1.5 text-xs text-white font-medium outline-none"
                    placeholder="Ej: Día 1 - Tren Superior Empujes / Día 2 - Tren Inferior Cuádriceps..."
                  >
                </div>
              </div>

              <!-- SECCIÓN E: SESIÓN ACTIVA: DESGLOSE DE LOS 3 BLOQUES ESTRUCTURALES -->
              <div v-if="currentAthleteRoutine.sessions[currentAthleteRoutine.selectedDay]" class="space-y-6">
                <div 
                  v-for="block in currentAthleteRoutine.sessions[currentAthleteRoutine.selectedDay].blocks" 
                  :key="block.blockNum"
                  class="bg-[#181818] p-6 rounded-2xl border border-[#252525] space-y-4"
                >
                  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#252525]">
                    <div class="flex items-center gap-3">
                      <span class="w-8 h-8 rounded-xl bg-[#FF6B00]/20 text-[#FF6B00] flex items-center justify-center font-black text-sm">
                        B{{ block.blockNum }}
                      </span>
                      <div>
                        <h4 class="text-sm font-bold text-white">{{ block.name }}</h4>
                        <p class="text-[11px] text-gray-400" v-if="block.blockNum === 1">Entrada en calor neuromuscular, movilidad articular y estabilidad de core.</p>
                        <p class="text-[11px] text-gray-400" v-else-if="block.blockNum === 2">Levantamientos principales, series efectivas, dosificación de RIR/RPE y sobrecarga en kilos.</p>
                        <p class="text-[11px] text-gray-400" v-else>Estiramientos miotendinosos, descompresión espinal y vuelta a la calma autonómica.</p>
                      </div>
                    </div>
                    <button 
                      @click="openAddExerciseModal(currentAthleteRoutine.selectedDay, block.blockNum)"
                      class="px-3 py-1.5 rounded-lg bg-[#252525] hover:bg-[#FF6B00]/20 hover:text-[#FF6B00] text-gray-300 text-xs font-semibold transition border border-[#333] flex items-center gap-1.5 self-start sm:self-auto cursor-pointer"
                    >
                      <span>➕</span>
                      <span>Agregar Ejercicio a B{{ block.blockNum }}</span>
                    </button>
                  </div>

                  <!-- Tabla de Ejercicios del Bloque -->
                  <div v-if="block.exercises && block.exercises.length > 0" class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-300">
                      <thead class="text-[10px] uppercase bg-[#141414] text-gray-400 border-b border-[#2A2A2A]">
                        <tr>
                          <th class="p-3">Ejercicio Biomecánico</th>
                          <th class="p-3">Grupo Muscular</th>
                          <th class="p-3">Dosificación</th>
                          <th class="p-3">RIR / Intensidad</th>
                          <th class="p-3">Carga (Kg)</th>
                          <th class="p-3">Descanso</th>
                          <th class="p-3 text-right">Quitar</th>
                        </tr>
                      </thead>
                      <tbody class="divide-y divide-[#242424]">
                        <tr v-for="(ex, exIdx) in block.exercises" :key="exIdx" class="hover:bg-[#1E1E1E] transition">
                          <td class="p-3 font-bold text-white">
                            <div class="flex items-center gap-2">
                              <img v-if="getExerciseMeta(ex.name).images?.length" :src="getExerciseMeta(ex.name).images[0]" class="w-9 h-9 rounded-lg object-cover border border-[#333] shrink-0 cursor-pointer" @click="openAnatomyModal(getExerciseMeta(ex.name))">
                              <div>
                                <div class="flex items-center gap-1.5 flex-wrap">
                                  <span>{{ ex.name }}</span>
                                  <span v-if="getExerciseInjuryWarning(ex.name, currentAthleteInjuries)" class="px-2 py-0.5 rounded bg-rose-500/20 border border-rose-500 text-rose-300 text-[10px] font-black">
                                    ⚠️ NO RECOMENDADO ({{ getExerciseInjuryWarning(ex.name, currentAthleteInjuries).injuryLabel }})
                                  </span>
                                </div>
                                <div v-if="getExerciseMeta(ex.name).primaryMuscles?.length" class="text-[10px] text-gray-400 font-normal mt-0.5">
                                  Activa: <span class="text-[#FF6B00] font-semibold">{{ getExerciseMeta(ex.name).primaryMuscles.join(', ') }}</span>
                                  <span v-if="getExerciseMeta(ex.name).secondaryMuscles?.length"> · {{ getExerciseMeta(ex.name).secondaryMuscles.slice(0,2).join(', ') }}</span>
                                </div>
                                <div v-if="getExerciseInjuryWarning(ex.name, currentAthleteInjuries)" class="mt-1.5 p-2 rounded-lg bg-rose-950/40 border border-rose-500/40 text-[10px] text-rose-200 flex flex-wrap items-center justify-between gap-2">
                                  <span>{{ getExerciseInjuryWarning(ex.name, currentAthleteInjuries).reason }}</span>
                                  <button 
                                    v-if="getExerciseInjuryWarning(ex.name, currentAthleteInjuries).safeAlternative"
                                    @click="replaceRoutineExerciseWithSafe(currentAthleteRoutine.selectedDay, block.blockNum, exIdx, getExerciseInjuryWarning(ex.name, currentAthleteInjuries).safeAlternative)"
                                    class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white font-black text-[10px] transition cursor-pointer shrink-0"
                                  >
                                    🔄 Usar: {{ getExerciseInjuryWarning(ex.name, currentAthleteInjuries).safeAlternative }}
                                  </button>
                                </div>
                              </div>
                            </div>
                          </td>
                          <td class="p-3">
                            <span class="px-2 py-0.5 rounded bg-gray-800 text-gray-300 text-[10px] font-semibold">{{ ex.muscleGroup }}</span>
                          </td>
                          <td class="p-3 font-mono text-amber-400 font-bold">{{ ex.setsCount }} series × {{ ex.reps }}</td>
                          <td class="p-3 font-mono text-gray-300">RIR {{ ex.rir || '2' }}</td>
                          <td class="p-3 font-mono font-bold text-emerald-400">{{ ex.kilos ? ex.kilos + ' kg' : 'Corporal' }}</td>
                          <td class="p-3 text-gray-400">{{ ex.rest || '60s' }}</td>
                          <td class="p-3 text-right">
                            <button 
                              @click="removeExerciseFromBlock(currentAthleteRoutine.selectedDay, block.blockNum, exIdx)"
                              class="text-red-400 hover:text-red-300 transition text-xs p-1 cursor-pointer"
                              title="Quitar ejercicio"
                            >
                              🗑️
                            </button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div v-else class="text-center py-6 text-gray-500 text-xs italic bg-[#141414] rounded-xl border border-dashed border-[#2A2A2A]">
                    No hay ejercicios asignados en este bloque. Haz clic en "+ Agregar Ejercicio a B{{ block.blockNum }}".
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- VISTA ADMIN / STAFF: BANCO DE EJERCICIOS DEL GIMNASIO (ABM BIOMECÁNICO) -->
          <div v-else-if="appCurrentModule === 'admin_ejercicios'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Metodología & Movimiento</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Banco de Ejercicios del Gimnasio</h2>
                <p class="text-xs text-gray-400 mt-0.5">ABM de ejercicios biomecánicos propios de cada sede, implementos, cues técnicos y asignación en rutinas.</p>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <button 
                  @click="openNewGroupModal" 
                  class="px-3.5 py-2.5 rounded-xl bg-[#222] hover:bg-[#333] text-gray-200 text-xs font-bold transition flex items-center gap-1.5 border border-gray-700 cursor-pointer"
                  title="Crear un nuevo grupo muscular o categoría biomecánica"
                >
                  <svg class="w-3.5 h-3.5 inline-block shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.5 7.5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/><path d="M3 6v5.172a2 2 0 0 0 .586 1.414l10 10a2 2 0 0 0 2.828 0l6 -6a2 2 0 0 0 0 -2.828l-10 -10a2 2 0 0 0 -1.414 -.586h-5.172a2 2 0 0 0 -2 2z"/></svg>
                  <span>+ Nuevo Grupo / Patrón</span>
                </button>
                <button 
                  @click="openCreateExerciseModal" 
                  class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#FF6B00] to-[#E65100] hover:from-[#FF8833] hover:to-[#FF6B00] text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-[#FF6B00]/30 cursor-pointer"
                >
                  <span>➕</span>
                  <span>+ Nuevo Ejercicio Propio</span>
                </button>
              </div>
            </div>

            <!-- TARJETAS DE ESTADÍSTICAS DEL BANCO DE EJERCICIOS -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div class="bg-[#181818] p-4 rounded-2xl border border-[#2A2A2A] flex items-center justify-between shadow-lg">
                <div>
                  <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider block">Total en Biblioteca</span>
                  <span class="text-2xl font-black text-white font-mono mt-0.5 block">{{ exerciseCatalogue.length }}</span>
                  <span class="text-[11px] text-gray-400">Listos para prescribir</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center text-xl">
                  🏋️
                </div>
              </div>

              <div class="bg-[#181818] p-4 rounded-2xl border border-[#2A2A2A] flex items-center justify-between shadow-lg">
                <div>
                  <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider block">Propios de EN.MOVIMIENTO</span>
                  <span class="text-2xl font-black text-[#FF6B00] font-mono mt-0.5 block">{{ customGymExercisesCount }}</span>
                  <span class="text-[11px] text-[#FF6B00] font-semibold">Creados en esta sede</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#FF6B00]/10 border border-[#FF6B00]/20 text-[#FF6B00] flex items-center justify-center text-xl">
                  ⭐
                </div>
              </div>

              <div class="bg-[#181818] p-4 rounded-2xl border border-[#2A2A2A] flex items-center justify-between shadow-lg">
                <div>
                  <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider block">Grupos Musculares</span>
                  <span class="text-2xl font-black text-emerald-400 font-mono mt-0.5 block">{{ muscleGroupsList.length }} Grupos</span>
                  <span class="text-[11px] text-emerald-400/80">Personalizables por sede</span>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl">
                  🏷️
                </div>
              </div>
            </div>

            <!-- BARRA DE FILTROS Y BÚSQUEDA -->
            <div class="bg-[#181818] p-4 rounded-2xl border border-[#2A2A2A] space-y-3 shadow-lg">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex-1 relative">
                  <input 
                    v-model="exerciseAbmSearch" 
                    type="text" 
                    placeholder="Buscar ejercicio por nombre, implemento (Barra, Polea, Trineo...) o técnica..."
                    class="w-full bg-[#141414] border border-[#2E2E2E] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white placeholder-gray-500 outline-none transition"
                  >
                </div>

                <div class="flex flex-wrap items-center gap-2">
                  <select 
                    v-model="exerciseAbmMuscleFilter" 
                    @change="exerciseAbmPage = 1"
                    class="bg-[#141414] border border-[#2E2E2E] text-white rounded-xl px-3 py-2 text-xs font-semibold focus:outline-none cursor-pointer"
                  >
                    <option value="Todos">Todos los Grupos Musculares</option>
                    <option v-for="grp in muscleGroupsList" :key="grp" :value="grp">{{ grp }}</option>
                  </select>

                  <select 
                    v-model="exerciseAbmOriginFilter" 
                    @change="exerciseAbmPage = 1"
                    class="bg-[#141414] border border-[#2E2E2E] text-white rounded-xl px-3 py-2 text-xs font-semibold focus:outline-none cursor-pointer"
                  >
                    <option value="todos">Todos los Orígenes</option>
                    <option value="propios">⭐ Solo Propios del Gym</option>
                    <option value="base">Biblioteca Base Kinetic</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- TABLA DE EJERCICIOS CON ACCIONES ABM -->
            <div class="bg-[#1A1A1A] rounded-2xl border border-[#2A2A2A] overflow-hidden shadow-xl">
              <div class="p-4 border-b border-[#2A2A2A] flex items-center justify-between">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                  <span>📋</span>
                  <span>Catálogo de Ejercicios Biomecánicos</span>
                  <span class="text-xs text-gray-400 font-mono">({{ filteredAbmExercises.length }} encontrados)</span>
                </h3>
              </div>

              <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-gray-300">
                  <thead class="text-[10px] text-gray-400 uppercase bg-[#141414] border-b border-[#2A2A2A]">
                    <tr>
                      <th class="py-3 px-4">Ejercicio & Patrón</th>
                      <th class="py-3 px-4">Grupo Muscular</th>
                      <th class="py-3 px-4">Implemento</th>
                      <th class="py-3 px-4">Dificultad</th>
                      <th class="py-3 px-4">Pautas Técnicas & Biomecánica</th>
                      <th class="py-3 px-4 text-right">Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr 
                      v-for="ex in paginatedAbmExercises" 
                      :key="ex.id" 
                      class="border-b border-[#222] hover:bg-[#1E1E1E] transition"
                    >
                      <td class="py-3.5 px-4 font-bold text-white">
                        <div class="flex items-center gap-3">
                          <img 
                            v-if="ex.images && ex.images.length" 
                            :src="ex.images[0]" 
                            :alt="ex.name" 
                            @click="openAnatomyModal(ex)"
                            class="w-12 h-12 rounded-xl object-cover border border-[#333] shrink-0 cursor-pointer hover:scale-105 transition"
                          >
                          <div>
                            <div class="flex items-center gap-2">
                              <span @click="openAnatomyModal(ex)" class="cursor-pointer hover:text-[#FF6B00] transition">{{ ex.name }}</span>
                          <span 
                            v-if="ex.customGym" 
                            class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase tracking-wider bg-[#FF6B00]/20 text-[#FF6B00] border border-[#FF6B00]/40 shrink-0"
                          >
                            Propio Gym
                          </span>
                        </div>
                            <span class="text-[10px] text-gray-400 font-normal block mt-0.5">
                              {{ ex.pattern || 'Patrón Motor Funcional' }}
                            </span>
                            <div v-if="ex.primaryMuscles && ex.primaryMuscles.length" class="flex flex-wrap gap-1 mt-1">
                              <span v-for="m in ex.primaryMuscles" :key="'p_'+m" class="px-1.5 py-0.5 rounded bg-[#FF6B00]/20 text-[#FF6B00] border border-[#FF6B00]/30 text-[9px] font-bold">🔥 {{ m }}</span>
                              <span v-for="m in (ex.secondaryMuscles || []).slice(0, 2)" :key="'s_'+m" class="px-1.5 py-0.5 rounded bg-amber-500/15 text-amber-300 border border-amber-500/20 text-[9px]">{{ m }}</span>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td class="py-3.5 px-4">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold font-mono" :class="getMuscleBadgeColor(ex.muscleGroup)">
                          {{ ex.muscleGroup }}
                        </span>
                      </td>
                      <td class="py-3.5 px-4 font-medium text-gray-300">
                        {{ ex.equipment || 'Mancuerna / Barra' }}
                      </td>
                      <td class="py-3.5 px-4">
                        <span class="text-[10px] font-bold font-mono" :class="ex.difficulty === 'Avanzado' ? 'text-red-400' : (ex.difficulty === 'Intermedio' ? 'text-amber-400' : 'text-emerald-400')">
                          {{ ex.difficulty || 'Intermedio' }}
                        </span>
                      </td>
                      <td class="py-3.5 px-4 text-gray-400 text-[11px] max-w-xs leading-relaxed">
                        {{ ex.description }}
                      </td>
                      <td class="py-3.5 px-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                          <button 
                            @click="openAnatomyModal(ex)" 
                            class="px-2.5 py-1 rounded-lg bg-[#FF6B00]/15 hover:bg-[#FF6B00] text-[#FF6B00] hover:text-white text-[11px] font-bold transition cursor-pointer border border-[#FF6B00]/40"
                            title="Ver fotos y músculos activados"
                          >
                            👁️ Anatomía
                          </button>
                          <button 
                            @click="openEditExerciseModal(ex)" 
                            class="px-2.5 py-1 rounded-lg bg-[#222] hover:bg-amber-600 hover:text-white text-gray-300 text-[11px] font-semibold transition cursor-pointer border border-[#333]"
                            title="Editar ejercicio"
                          >
                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4"/><line x1="13.5" y1="6.5" x2="17.5" y2="10.5"/></svg> <span>Editar</span>
                          </button>
                          <button 
                            @click="deleteExerciseFromCatalogue(ex.id)" 
                            class="px-2.5 py-1 rounded-lg bg-[#222] hover:bg-rose-950/80 text-gray-400 hover:text-rose-400 text-[11px] font-semibold transition cursor-pointer border border-[#333]"
                            title="Eliminar del catálogo"
                          >
                            🗑️
                          </button>
                        </div>
                      </td>
                    </tr>
                    <tr v-if="paginatedAbmExercises.length === 0">
                      <td colspan="6" class="p-8 text-center text-gray-500 text-xs">
                        No se encontraron ejercicios con los filtros seleccionados. Probá modificando el término de búsqueda o agregá un nuevo ejercicio.
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- PAGINADO DEL BANCO DE EJERCICIOS -->
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 border-t border-[#252525] text-xs text-gray-400">
                <div class="flex items-center gap-2">
                  <span>Mostrar</span>
                  <select v-model="exerciseAbmPerPage" @change="exerciseAbmPage = 1" class="px-2.5 py-1 rounded-lg bg-[#141414] border border-[#2E2E2E] text-white text-xs focus:outline-none cursor-pointer">
                    <option :value="5">5</option>
                    <option :value="10">10</option>
                    <option :value="25">25</option>
                    <option :value="50">50</option>
                  </select>
                  <span>ejercicios por página</span>
                </div>
                <div class="flex items-center gap-2 self-end sm:self-auto">
                  <span>Página {{ exerciseAbmPage }} de {{ exerciseAbmTotalPages }} ({{ filteredAbmExercises.length }} total)</span>
                  <button @click="exerciseAbmPage--" :disabled="exerciseAbmPage <= 1" class="px-2.5 py-1 rounded bg-[#222] hover:bg-[#333] text-gray-300 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition">
                    ← Anterior
                  </button>
                  <button @click="exerciseAbmPage++" :disabled="exerciseAbmPage >= exerciseAbmTotalPages" class="px-2.5 py-1 rounded bg-[#222] hover:bg-[#333] text-gray-300 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition">
                    Siguiente →
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- VISTA ADMIN: PADRÓN DE STAFF & PROFESORES (MÓDULO 6 - ABM) -->
          <div v-else-if="appCurrentModule === 'admin_staff'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-purple-400 uppercase tracking-wider">Cuerpo Técnico & Sala</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Padrón de Profesores & Staff</h2>
                <p class="text-xs text-gray-400 mt-0.5">Gestión de entrenadores de sala, credenciales por DNI y asignación de turnos.</p>
              </div>
              <button 
                @click="openNewStaffModal()" 
                class="px-4 py-2.5 rounded-xl bg-[#FF6B00] hover:bg-[#e05e00] text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-[#FF6B00]/20"
              >
                <span>👨‍🏫</span>
                <span>+ Registrar Profesor</span>
              </button>
            </div>

            <!-- Métricas de Staff -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525]">
                <span class="text-[10px] uppercase font-bold text-gray-400">Total Profesores Registrados</span>
                <p class="text-2xl font-black text-white mt-1">{{ staffList.length }} <span class="text-xs font-normal text-purple-400">profesionales</span></p>
                <span class="text-[11px] text-gray-500 mt-1 block">Acceso por DNI a sala y prescripción</span>
              </div>
              <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525]">
                <span class="text-[10px] uppercase font-bold text-gray-400">Turno Mañana (07:00 a 12:00)</span>
                <p class="text-2xl font-black text-emerald-400 mt-1">Cubierto</p>
                <span class="text-[11px] text-gray-400 mt-1 block">Lic. Matías Quiroga</span>
              </div>
              <div class="bg-[#181818] p-5 rounded-2xl border border-[#252525]">
                <span class="text-[10px] uppercase font-bold text-gray-400">Turno Tarde (15:00 a 22:00)</span>
                <p class="text-2xl font-black text-emerald-400 mt-1">Cubierto</p>
                <span class="text-[11px] text-gray-400 mt-1 block">Prof. Ariadna Gómez & Matías</span>
              </div>
            </div>

            <!-- Tabla de Profesores -->
            <div class="bg-[#181818] p-6 rounded-2xl border border-[#252525] space-y-4">
              <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-300">
                  <thead class="text-[11px] uppercase bg-[#141414] text-gray-400 border-b border-[#2A2A2A]">
                    <tr>
                      <th class="p-3">Nombre & Apellido</th>
                      <th class="p-3">DNI (Usuario de Login)</th>
                      <th class="p-3">Email</th>
                      <th class="p-3">Teléfono</th>
                      <th class="p-3">Rol / Cargo</th>
                      <th class="p-3">Turno Habitual</th>
                      <th class="p-3">Estado</th>
                      <th class="p-3 text-right">Acciones</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-[#242424]">
                    <tr v-for="staff in staffList" :key="staff.id" class="hover:bg-[#1E1E1E] transition">
                      <td class="p-3 font-bold text-white flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center text-[10px] font-black">
                          {{ staff.name.charAt(0) }}
                        </div>
                        <span>{{ staff.name }}</span>
                      </td>
                      <td class="p-3 font-mono font-bold text-white">{{ staff.dni }}</td>
                      <td class="p-3 text-gray-400">{{ staff.email }}</td>
                      <td class="p-3 text-gray-400">{{ staff.phone || '—' }}</td>
                      <td class="p-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold" :class="staff.role === 'admin' ? 'bg-[#FF6B00]/20 text-[#FF6B00]' : 'bg-purple-500/20 text-purple-400'">
                          {{ staff.role === 'admin' ? 'Head Coach / Admin' : 'Staff Profesor' }}
                        </span>
                      </td>
                      <td class="p-3 text-gray-300">{{ staff.shift || 'Turno Completo' }}</td>
                      <td class="p-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold" :class="staff.status === 'active' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400'">
                          {{ staff.status === 'active' ? '● Activo' : '● Suspendido' }}
                        </span>
                      </td>
                      <td class="p-3 text-right">
                        <button 
                          @click="toggleStaffStatus(staff)"
                          class="px-2.5 py-1 rounded-lg bg-[#252525] hover:bg-[#333] text-gray-200 text-[11px] transition"
                        >
                          {{ staff.status === 'active' ? 'Pausar' : 'Reactivar' }}
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
<!-- VISTA ADMIN: PUBLICAR AVISOS & NOVEDADES -->
          <div v-else-if="appCurrentModule === 'admin_novedades'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4">
              <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Cartelera de Sala</span>
              <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Publicar Novedades & Avisos</h2>
              <p class="text-xs text-gray-400 mt-0.5">Creá comunicados con fecha de vigencia configurable para los alumnos.</p>
            </div>

            
          

          <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4">
              <form @submit.prevent="handleCreateNotice" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                  <div class="sm:col-span-2">
                    <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Título del Aviso</label>
                    <input v-model="newNoticeForm.title" type="text" placeholder="Ej: Clínica de Movilidad de Tobillo y Sentadilla" required class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white outline-none">
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Duración del Aviso</label>
                    <select v-model="newNoticeForm.duration" class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white outline-none">
                      <option value="Vigente por 48 horas">Vigente por 48 horas</option>
                      <option value="Vigente por 7 días">Vigente por 7 días</option>
                      <option value="Permanente">Permanente</option>
                    </select>
                  </div>
                </div>

                <div>
                  <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Contenido / Descripción</label>
                  <textarea v-model="newNoticeForm.body" rows="3" placeholder="Detalles de la actividad, cupos o información relevante..." required class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl p-4 text-xs text-white outline-none"></textarea>
                </div>

                <div class="flex justify-end">
                  <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] text-white font-extrabold text-xs transition shadow-lg neon-glow">
                    Publicar Aviso en Cartelera
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- VISTA ADMIN: RECONOCIMIENTOS DE ATLETAS (MÓDULO 7) -->
          <div v-else-if="appCurrentModule === 'admin_reconocimientos'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Logros & Muro de Atletas</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Reconocimientos de la Comunidad</h2>
                <p class="text-xs text-gray-400 mt-0.5">Gestión de logros deportivos, recuperaciones kine y récords visibles en el muro público.</p>
              </div>
              <button 
                @click="openNewRecognitionModal()" 
                class="px-4 py-2.5 rounded-xl bg-[#FF6B00] hover:bg-[#e05e00] text-white text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-[#FF6B00]/20"
              >
                <span>🏆</span>
                <span>+ Publicar Logro</span>
              </button>
            </div>

            <!-- Grid de Reconocimientos Actuales -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <div 
                v-for="rec in athleteRecognitions" 
                :key="rec.id" 
                class="bg-[#181818] rounded-2xl border border-[#252525] hover:border-amber-500/50 transition overflow-hidden shadow-xl flex flex-col justify-between"
              >
                <div>
                  <div class="h-44 relative bg-black overflow-hidden">
                    <img :src="rec.image_url" :alt="rec.athlete_name" class="w-full h-full object-cover" @error="$event.target.src='/images/gym-flyer.jpg'">
                    <span class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-black/80 text-[10px] font-bold text-amber-400 border border-amber-500/30">
                      {{ rec.badge_label }}
                    </span>
                  </div>
                  <div class="p-5 space-y-2">
                    <span class="text-[10px] uppercase font-bold text-gray-500">{{ rec.category }} • {{ rec.achievement_date }}</span>
                    <h3 class="text-base font-bold text-white">{{ rec.achievement_title }}</h3>
                    <p class="text-xs text-gray-400 font-semibold text-[#FF6B00]">Atleta: {{ rec.athlete_name }}</p>
                    <p class="text-xs text-gray-400 leading-relaxed italic">"{{ rec.technicalDescription }}"</p>
                  </div>
                </div>
                <div class="p-5 pt-0 flex items-center justify-between border-t border-[#222] mt-2">
                  <span class="text-[11px] text-emerald-400 font-bold">✓ Visible en Web Pública</span>
                  <button @click="removeRecognition(rec.id)" class="text-red-400 hover:text-red-300 text-xs">Eliminar</button>
                </div>
              </div>
            </div>
          </div>

        </template>

        <!-- 3. MÓDULOS SOCIO (LUCAS MARTÍNEZ / ALUMNOS) -->
        <template v-else-if="currentUser.role === 'socio'">

          <!-- VISTA SOCIO: TURNOS (HORARIO MAÑANA CORREGIDO 07:00 A 12:00 HS) -->
          <div v-if="appCurrentModule === 'socio_turnos'" class="space-y-8 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Mis Turnos de Sala</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Reserva de Turnos & Asistencias</h2>
                <p class="text-xs text-gray-400 mt-0.5">Elegí tu horario de entrenamiento (máximo 12 atletas por franja horaria).</p>
              </div>

              <!-- Opción Turno Fijo Semanal -->
              <label class="flex items-center gap-2.5 bg-[#1A1A1A] px-4 py-2.5 rounded-2xl border border-gray-800 cursor-pointer hover:border-[#FF6B00]/40 transition">
                <input type="checkbox" v-model="bookAsRecurring" class="accent-[#FF6B00] w-4 h-4 rounded">
                <span class="text-xs font-bold text-gray-200">🔁 Fijar turno recurrente semanal</span>
              </label>
            </div>

            <!-- Selector de Días de la Semana -->
            <div class="flex gap-2.5 overflow-x-auto pb-2 no-scrollbar">
              <button 
                v-for="day in weekDays" 
                :key="day.id"
                @click="selectedBookingDay = day.id"
                :class="[
                  'px-5 py-3 rounded-2xl border text-center transition shrink-0',
                  selectedBookingDay === day.id ? 'bg-[#FF6B00] border-[#FF6B00] text-white shadow-lg' : 'bg-[#181818] border-[#2A2A2A] text-gray-400 hover:text-white'
                ]"
              >
                <span class="block text-[10px] uppercase font-bold tracking-wider">{{ day.label }}</span>
                <span class="block text-lg font-black mt-0.5">{{ day.dateNumber }}</span>
                <span class="block text-[9px] text-gray-300 font-mono">{{ day.month }}</span>
              </button>
            </div>

            <!-- Grilla de Horarios: Mañana (07:00 a 12:00) y Tarde (15:00 a 22:00) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              
              <!-- Turno Mañana (07:00 a 12:00 hs) -->
              
          

          <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#252525]">
                  <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <svg class="w-4 h-4 inline-block shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7"/></svg> Turno Mañana (07:00 a 12:00 hs)
                  </h3>
                  <span class="text-[10px] text-gray-400 font-mono">12 Cupos Máx</span>
                </div>

                <div class="space-y-2.5">
                  <div 
                    v-for="slot in morningSlots" 
                    :key="slot.time"
                    class="bg-[#141414] p-3.5 rounded-xl border border-gray-800 flex items-center justify-between"
                  >
                    <div>
                      <span class="text-sm font-extrabold text-white font-mono">{{ slot.time }}</span>
                      <div class="flex items-center gap-2 mt-0.5">
                        <span class="text-[10px] text-gray-400">{{ 12 - slot.occupied }} cupos disponibles</span>
                        <div class="w-16 h-1.5 rounded-full bg-gray-800 overflow-hidden">
                          <div class="h-full bg-emerald-500" :style="{ width: (slot.occupied / 12 * 100) + '%' }"></div>
                        </div>
                      </div>
                    </div>

                    <div v-if="isSlotBookedByUser(selectedBookingDay, slot.time)">
                      <button @click="cancelReservationBySlot(selectedBookingDay, slot.time)" class="px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-400 font-bold text-xs border border-rose-500/30 transition">
                        ✓ Reservado (Cancelar)
                      </button>
                    </div>
                    <div v-else>
                      <button 
                        @click="bookSlot(selectedBookingDay, slot.time)"
                        :disabled="slot.occupied >= 12"
                        class="px-4 py-2 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] disabled:bg-gray-800 disabled:text-gray-500 text-white font-extrabold text-xs transition shadow neon-glow"
                      >
                        Reservar
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Turno Tarde / Noche (15:00 a 22:00 hs) -->
              
          

          <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#252525]">
                  <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <svg class="w-4 h-4 inline-block shrink-0 text-purple-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"/></svg> Turno Tarde / Noche (15:00 a 22:00 hs)
                  </h3>
                  <span class="text-[10px] text-gray-400 font-mono">12 Cupos Máx</span>
                </div>

                <div class="space-y-2.5">
                  <div 
                    v-for="slot in afternoonSlots" 
                    :key="slot.time"
                    class="bg-[#141414] p-3.5 rounded-xl border border-gray-800 flex items-center justify-between"
                  >
                    <div>
                      <span class="text-sm font-extrabold text-white font-mono">{{ slot.time }}</span>
                      <div class="flex items-center gap-2 mt-0.5">
                        <span class="text-[10px] text-gray-400">{{ 12 - slot.occupied }} cupos disponibles</span>
                        <div class="w-16 h-1.5 rounded-full bg-gray-800 overflow-hidden">
                          <div class="h-full bg-emerald-500" :style="{ width: (slot.occupied / 12 * 100) + '%' }"></div>
                        </div>
                      </div>
                    </div>

                    <div v-if="isSlotBookedByUser(selectedBookingDay, slot.time)">
                      <button @click="cancelReservationBySlot(selectedBookingDay, slot.time)" class="px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-400 font-bold text-xs border border-rose-500/30 transition">
                        ✓ Reservado (Cancelar)
                      </button>
                    </div>
                    <div v-else>
                      <button 
                        @click="bookSlot(selectedBookingDay, slot.time)"
                        :disabled="slot.occupied >= 12"
                        class="px-4 py-2 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] disabled:bg-gray-800 disabled:text-gray-500 text-white font-extrabold text-xs transition shadow neon-glow"
                      >
                        Reservar
                      </button>
                    </div>
                  </div>
                </div>
              </div>

            </div>
            <!-- BANNER DE CHECK-IN Y CONTROL DE SALA EN VIVO -->
            <div class="p-4 rounded-2xl bg-gradient-to-r from-[#1C1C1C] via-[#181818] to-[#121212] border-2 border-[#FF6B00]/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xl">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#FF6B00]/20 text-[#FF6B00] flex items-center justify-center text-xl shrink-0">
                  📍
                </div>
                <div>
                  <h4 class="text-xs font-black text-white uppercase tracking-wider">Aforo de Sala en Vivo (Mariano Moreno 26)</h4>
                  <p class="text-xs text-gray-300 mt-0.5">
                    <span v-if="isCurrentUserInRoom" class="text-emerald-400 font-bold">✓ Estás registrado en sala en este momento</span>
                    <span v-else class="text-gray-400">Marcá tu ingreso al llegar al gimnasio para habilitar tu presencia en el aforo real.</span>
                  </p>
                </div>
              </div>
              <button 
                v-if="!isCurrentUserInRoom"
                @click="checkInCurrentUser"
                class="px-5 py-2.5 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] text-white text-xs font-black uppercase tracking-wider shadow-lg neon-glow transition hover:scale-105 flex items-center gap-2 cursor-pointer shrink-0"
              >
                <span>📍</span>
                <span>Iniciar Rutina / Presente en Sala</span>
              </button>
              <button 
                v-else
                @click="checkOutCurrentUser"
                class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black uppercase tracking-wider shadow-lg transition hover:scale-105 flex items-center gap-2 cursor-pointer shrink-0"
              >
                <span>✓</span>
                <span>En Sala • Finalizar y Salir</span>
              </button>
            </div>


            <!-- Calendario Mensual Completo (30 Días de Noviembre 2026) -->
            <div class="bg-[#1A1A1A] p-6 rounded-3xl border border-[#2A2A2A] space-y-4">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#252525]">
                <div>
                  <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <span>📊</span> Calendario de Asistencia Mensual (Noviembre 2026)
                  </h3>
                  <p class="text-xs text-gray-400">Control visual de tus días de entrenamiento completados en el mes.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 font-bold text-xs font-mono">
                  12 Sesiones Completadas
                </span>
              </div>

              <div class="grid grid-cols-5 sm:grid-cols-7 gap-2 pt-2">
                <div 
                  v-for="d in monthDaysAttendance" 
                  :key="d.dayNumber"
                  :class="[
                    'p-2.5 rounded-xl border text-center transition relative',
                    d.attended ? 'bg-emerald-950/40 border-emerald-500/50 text-white' : d.isToday ? 'bg-[#FF6B00]/20 border-[#FF6B00] text-white' : 'bg-[#141414] border-gray-800 text-gray-500'
                  ]"
                >
                  <span class="block text-[10px] font-bold">{{ d.dayLabel }}</span>
                  <span class="block text-base font-black mt-0.5">{{ d.dayNumber }}</span>
                  <span v-if="d.attended" class="text-[9px] text-emerald-400 font-bold block mt-0.5">✓ Asistido</span>
                  <span v-else-if="d.isToday" class="text-[9px] text-[#FF6B00] font-bold block mt-0.5">Hoy</span>
                  <span v-else class="text-[9px] text-gray-600 block mt-0.5">-</span>
                </div>
              </div>
            </div>

          </div>

          <!-- VISTA SOCIO: MI ENTRENAMIENTO (3 BLOQUES: CALOR, FUERZA, ESTIRAMIENTO) -->
          <div v-else-if="appCurrentModule === 'socio_entrenamiento'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4">
              <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Planificación Activa</span>
              <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Mi Entrenamiento</h2>
              <p class="text-xs text-gray-400 mt-0.5">Rutina de sala diseñada por el Lic. Matías Quiroga. Modo lectura web.</p>
            </div>
            <!-- BANNER DE CHECK-IN Y CONTROL DE SALA EN VIVO -->
            <div class="p-4 rounded-2xl bg-gradient-to-r from-[#1C1C1C] via-[#181818] to-[#121212] border-2 border-[#FF6B00]/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xl">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#FF6B00]/20 text-[#FF6B00] flex items-center justify-center text-xl shrink-0">
                  📍
                </div>
                <div>
                  <h4 class="text-xs font-black text-white uppercase tracking-wider">Aforo de Sala en Vivo (Mariano Moreno 26)</h4>
                  <p class="text-xs text-gray-300 mt-0.5">
                    <span v-if="isCurrentUserInRoom" class="text-emerald-400 font-bold">✓ Estás registrado en sala en este momento</span>
                    <span v-else class="text-gray-400">Marcá tu ingreso al llegar al gimnasio para habilitar tu presencia en el aforo real.</span>
                  </p>
                </div>
              </div>
              <button 
                v-if="!isCurrentUserInRoom"
                @click="checkInCurrentUser"
                class="px-5 py-2.5 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] text-white text-xs font-black uppercase tracking-wider shadow-lg neon-glow transition hover:scale-105 flex items-center gap-2 cursor-pointer shrink-0"
              >
                <span>📍</span>
                <span>Iniciar Rutina / Presente en Sala</span>
              </button>
              <button 
                v-else
                @click="checkOutCurrentUser"
                class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black uppercase tracking-wider shadow-lg transition hover:scale-105 flex items-center gap-2 cursor-pointer shrink-0"
              >
                <span>✓</span>
                <span>En Sala • Finalizar y Salir</span>
              </button>
            </div>


            <!-- ====================================================================== -->
            <!-- MODO MOBILE / PWA: ENTRENAMIENTO ACTIVO INTERACTIVO PASO A PASO        -->
            <!-- ====================================================================== -->
            <div v-if="isPwaMode || isMobileViewport" class="space-y-4">

              <!-- ESTADO 1: PRE-RUTINA (LISTO PARA INICIAR) -->
              <div v-if="!isWorkoutActive && !isWorkoutCompleted" class="space-y-4">
                <div class="bg-[#161616] p-5 rounded-2xl border border-[#2A2A2A] space-y-4">
                  <div class="flex items-center justify-between">
                    <div>
                      <span class="text-[10px] font-bold uppercase tracking-widest text-[#FF6B00]">Rutina Móvil Interactiva</span>
                      <h3 class="text-lg font-black text-white mt-0.5">Sesión del Día Lista</h3>
                    </div>
                    <div class="px-3 py-1.5 rounded-xl bg-[#FF6B00]/15 border border-[#FF6B00]/30 text-[#FF6B00] font-mono text-xs font-bold">
                      {{ allWorkoutSteps.length }} Ejercicios
                    </div>
                  </div>

                  <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
                    <div class="bg-[#121212] p-2.5 rounded-xl border border-[#242424]">
                      <span class="text-base block">🔥</span>
                      <strong class="text-amber-400 block mt-0.5">Bloque 1</strong>
                      <span class="text-gray-400 text-[10px]">Movilidad</span>
                    </div>
                    <div class="bg-[#121212] p-2.5 rounded-xl border border-[#242424]">
                      <span class="text-base block">⚡</span>
                      <strong class="text-[#FF6B00] block mt-0.5">Bloque 2</strong>
                      <span class="text-gray-400 text-[10px]">Fuerza</span>
                    </div>
                    <div class="bg-[#121212] p-2.5 rounded-xl border border-[#242424]">
                      <span class="text-base block">🧘</span>
                      <strong class="text-blue-400 block mt-0.5">Bloque 3</strong>
                      <span class="text-gray-400 text-[10px]">Calma</span>
                    </div>
                  </div>

                  <button 
                    @click="startWorkoutSession"
                    class="w-full py-4 px-5 rounded-2xl bg-gradient-to-r from-[#FF6B00] to-[#E65100] text-white font-black text-sm uppercase tracking-wider neon-glow shadow-xl transition active:scale-[0.98] flex items-center justify-center gap-2.5 min-h-[54px]"
                  >
                    <span class="text-lg">▶</span>
                    <span>Iniciar Rutina Ahora</span>
                  </button>
                </div>

                <!-- Vista previa rápida de la lista de hoy -->
                <div class="space-y-2">
                  <div class="flex items-center justify-between px-1">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Vista rápida de ejercicios</span>
                    <span class="text-[10px] text-gray-500">Deslizá → desde el borde para menú</span>
                  </div>
                  <div 
                    v-for="(step, idx) in allWorkoutSteps" 
                    :key="step.id"
                    @click="startWorkoutAtStep(idx)"
                    class="bg-[#161616] p-3.5 rounded-xl border border-[#242424] flex items-center justify-between gap-3 active:bg-[#1E1E1E] cursor-pointer"
                  >
                    <div class="flex items-center gap-3 min-w-0">
                      <span class="w-7 h-7 rounded-lg bg-[#202020] border border-[#2E2E2E] text-xs font-mono font-bold text-gray-300 flex items-center justify-center shrink-0">
                        {{ idx + 1 }}
                      </span>
                      <div class="min-w-0">
                        <span class="text-[10px] font-bold uppercase block" :class="step.blockColor">{{ step.blockIcon }} {{ step.block }}</span>
                        <h4 class="text-xs font-bold text-white truncate">{{ step.name }}</h4>
                      </div>
                    </div>
                    <span class="text-[11px] font-mono text-gray-400 shrink-0">{{ step.series }}x{{ step.reps }}</span>
                  </div>
                </div>
              </div>

              <!-- ESTADO 2: MODO ENTRENAMIENTO ACTIVO (TARJETA PASO A PASO) -->
              <div v-else-if="isWorkoutActive && currentWorkoutStep" class="space-y-4 animate-fadeIn">
                
                <!-- Barra superior de progreso y cronómetro -->
                <div class="bg-[#161616] p-4 rounded-2xl border border-[#2A2A2A] space-y-2.5">
                  <div class="flex items-center justify-between text-xs">
                    <span class="font-black text-white">
                      Ejercicio {{ currentExerciseIndex + 1 }} <span class="text-gray-500 font-normal">de {{ allWorkoutSteps.length }}</span>
                    </span>
                    <div class="flex items-center gap-2">
                      <span class="px-2.5 py-1 rounded-lg bg-black border border-[#2A2A2A] font-mono text-xs font-bold text-[#FF6B00]">
                        ⏱ {{ formattedWorkoutTime }}
                      </span>
                      <button @click="pauseWorkoutToSummary" class="px-2.5 py-1 rounded-lg bg-[#222] text-gray-300 text-[11px] font-bold">
                        Lista
                      </button>
                    </div>
                  </div>
                  <!-- Progress Bar -->
                  <div class="w-full h-2.5 bg-[#0d0d0d] rounded-full overflow-hidden border border-[#252525]">
                    <div 
                      class="h-full bg-gradient-to-r from-[#FF6B00] to-emerald-400 transition-all duration-300"
                      :style="{ width: workoutProgressPercent + '%' }"
                    ></div>
                  </div>
                  <div class="flex items-center justify-between text-[10px] text-gray-400">
                    <span>Completados: <strong class="text-emerald-400">{{ completedCount }}/{{ allWorkoutSteps.length }}</strong></span>
                    <span>Deslizá izq/der para cambiar</span>
                  </div>
                </div>

                <!-- Tarjeta Principal del Ejercicio Actual (Alta Legibilidad) -->
                <div class="bg-[#161616] p-5 rounded-3xl border-2 border-[#FF6B00]/50 shadow-2xl space-y-5">
                  <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-black/60 border border-[#2A2A2A] text-[11px] font-bold uppercase tracking-wider" :class="currentWorkoutStep.blockColor">
                        <span>{{ currentWorkoutStep.blockIcon }}</span>
                        <span>{{ currentWorkoutStep.block }}</span>
                      </span>
                      <span v-if="completedExercises[currentExerciseIndex]" class="px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-400 text-[11px] font-black">
                        ✓ COMPLETADO
                      </span>
                    </div>
                    <span class="text-[11px] text-gray-400 uppercase font-mono font-bold block pt-1">
                      {{ currentWorkoutStep.pattern }}
                    </span>
                    <h3 class="text-2xl font-black text-white leading-tight">
                      {{ currentWorkoutStep.name }}
                    </h3>

                    <!-- Alerta Preventiva si el alumno tiene lesión incompatible -->
                    <div v-if="getExerciseInjuryWarning(currentWorkoutStep.name, currentUser?.injuries || [])" class="mt-2 p-3 rounded-2xl bg-rose-950/60 border-2 border-rose-500 text-xs text-rose-200 space-y-1">
                      <strong class="text-rose-300 block font-black">⚠️ PRECAUCIÓN POR TU LESIÓN ({{ getExerciseInjuryWarning(currentWorkoutStep.name, currentUser?.injuries || []).injuryLabel }})</strong>
                      <p class="text-[11px]">{{ getExerciseInjuryWarning(currentWorkoutStep.name, currentUser?.injuries || []).reason }}</p>
                      <p v-if="getExerciseInjuryWarning(currentWorkoutStep.name, currentUser?.injuries || []).safeAlternative" class="text-[11px] text-emerald-300 font-bold">
                        💡 Sugerencia: Consultá al profe para cambiarlo por "{{ getExerciseInjuryWarning(currentWorkoutStep.name, currentUser?.injuries || []).safeAlternative }}".
                      </p>
                    </div>

                    <!-- Fotos de Ejecución & Músculos Activados -->
                    <div v-if="getExerciseMeta(currentWorkoutStep.name).images?.length || getExerciseMeta(currentWorkoutStep.name).primaryMuscles?.length" class="mt-3 bg-[#111] p-3 rounded-2xl border border-[#262626] space-y-2.5">
                      <div v-if="getExerciseMeta(currentWorkoutStep.name).images?.length === 1" class="relative rounded-2xl overflow-hidden border border-[#FF6B00]/30 bg-[#121212] flex items-center justify-center">
                        <img :src="getExerciseMeta(currentWorkoutStep.name).images[0]" class="w-full max-h-60 object-contain" :alt="currentWorkoutStep.name" @click="openAnatomyModal(getExerciseMeta(currentWorkoutStep.name))">
                        <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-lg bg-black/80 text-[10px] font-bold text-[#FF6B00] border border-[#FF6B00]/30">Guía Anatómica EN.MOVIMIENTO</span>
                      </div>
                      <div v-else-if="getExerciseMeta(currentWorkoutStep.name).images?.length" class="grid grid-cols-2 gap-2">
                        <div class="relative rounded-xl overflow-hidden border border-[#2C2C2C] bg-black">
                          <img :src="getExerciseMeta(currentWorkoutStep.name).images[0]" class="w-full h-28 object-cover" alt="Inicio">
                          <span class="absolute bottom-1 left-1 px-1.5 py-0.5 rounded bg-black/80 text-[9px] font-bold text-gray-200">1. Inicio</span>
                        </div>
                        <div v-if="getExerciseMeta(currentWorkoutStep.name).images[1]" class="relative rounded-xl overflow-hidden border border-[#2C2C2C] bg-black">
                          <img :src="getExerciseMeta(currentWorkoutStep.name).images[1]" class="w-full h-28 object-cover" alt="Ejecución">
                          <span class="absolute bottom-1 left-1 px-1.5 py-0.5 rounded bg-black/80 text-[9px] font-bold text-[#FF6B00]">2. Ejecución</span>
                        </div>
                      </div>
                      <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap gap-1">
                          <span v-for="m in getExerciseMeta(currentWorkoutStep.name).primaryMuscles" :key="'mp_'+m" class="px-2 py-0.5 rounded-lg bg-[#FF6B00]/20 text-[#FF6B00] border border-[#FF6B00]/40 text-[10px] font-bold">🔥 {{ m }}</span>
                          <span v-for="m in (getExerciseMeta(currentWorkoutStep.name).secondaryMuscles || [])" :key="'ms_'+m" class="px-2 py-0.5 rounded-lg bg-amber-500/15 text-amber-300 border border-amber-500/30 text-[10px]">{{ m }}</span>
                        </div>
                        <button type="button" @click="openAnatomyModal(getExerciseMeta(currentWorkoutStep.name))" class="text-[10px] font-black text-[#FF6B00] underline">
                          Ver Mapa Muscular
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Métricas Series / Reps / Descanso -->
                  <div class="grid grid-cols-3 gap-2.5 text-center">
                    <div class="bg-[#111111] p-3 rounded-2xl border border-[#262626]">
                      <span class="text-[10px] text-gray-400 font-bold uppercase block">Series</span>
                      <strong class="text-xl font-black text-white font-mono mt-0.5 block">{{ currentWorkoutStep.series }}</strong>
                    </div>
                    <div class="bg-[#111111] p-3 rounded-2xl border border-[#262626]">
                      <span class="text-[10px] text-gray-400 font-bold uppercase block">Reps / Tiempo</span>
                      <strong class="text-xl font-black text-white font-mono mt-0.5 block">{{ currentWorkoutStep.reps }}</strong>
                    </div>
                    <div class="bg-[#111111] p-3 rounded-2xl border border-[#262626]">
                      <span class="text-[10px] text-gray-400 font-bold uppercase block">Descanso</span>
                      <strong class="text-xl font-black text-[#FF6B00] font-mono mt-0.5 block">{{ currentWorkoutStep.rest }}</strong>
                    </div>
                  </div>

                  <!-- Cue / Indicación Biomecánica -->
                  <div class="p-3.5 rounded-2xl bg-[#111111] border border-[#262626] space-y-1">
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#FF6B00] block">Indicaciones del Profe</span>
                    <p class="text-xs sm:text-sm text-gray-200 leading-relaxed">{{ currentWorkoutStep.cue }}</p>
                  </div>

                  <!-- Registro Rápido de Carga (kg) y Esfuerzo (RPE) -->
                  <div class="bg-[#111111] p-3.5 rounded-2xl border border-[#262626] space-y-3">
                    <div class="flex items-center justify-between gap-2">
                      <span class="text-[11px] font-bold text-gray-300 uppercase tracking-wider">Carga Real (kg)</span>
                      <div class="flex items-center gap-1.5">
                        <button type="button" @click="adjustCurrentWeight(-2.5)" class="w-9 h-9 rounded-xl bg-[#1C1C1C] border border-[#2E2E2E] text-white font-black text-sm active:scale-95">-</button>
                        <input 
                          type="number" 
                          step="0.5"
                          min="0"
                          :value="currentExerciseLog.weightKg"
                          @input="updateCurrentExerciseWeight($event.target.value)"
                          placeholder="0"
                          class="w-16 h-9 text-center bg-black border border-[#333] focus:border-[#FF6B00] rounded-xl text-sm font-mono font-black text-white outline-none"
                        >
                        <button type="button" @click="adjustCurrentWeight(2.5)" class="w-9 h-9 rounded-xl bg-[#1C1C1C] border border-[#2E2E2E] text-white font-black text-sm active:scale-95">+</button>
                      </div>
                    </div>
                    <div class="space-y-1.5">
                      <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Esfuerzo Percibido (RPE)</span>
                      <div class="grid grid-cols-4 gap-1.5">
                        <button 
                          v-for="opt in [{v: 6, l: '6 Suave'}, {v: 7, l: '7 Mod'}, {v: 8, l: '8 Fuerte'}, {v: 9, l: '9+ Máx'}]"
                          :key="opt.v"
                          type="button"
                          @click="setCurrentExerciseRpe(opt.v)"
                          :class="[
                            'py-2 rounded-xl text-[11px] font-bold border transition active:scale-95',
                            currentExerciseLog.rpe === opt.v 
                              ? 'bg-[#FF6B00]/20 border-[#FF6B00] text-[#FF6B00]' 
                              : 'bg-[#181818] border-[#282828] text-gray-400'
                          ]"
                        >
                          {{ opt.l }}
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Checklist Táctil de Series + Timer de Descanso -->
                  <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                      <span class="text-xs font-bold text-gray-300 uppercase tracking-wider">Marcá tus Series</span>
                      <span v-if="restTimerRunning" class="px-3 py-1 rounded-full bg-[#FF6B00]/20 border border-[#FF6B00] text-[#FF6B00] font-mono text-xs font-black animate-pulse">
                        ⏳ Descanso: {{ restTimerSeconds }}s
                      </span>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                      <button 
                        v-for="sNum in currentStepSeriesCount" 
                        :key="sNum"
                        @click="toggleSeriesCheck(currentExerciseIndex, sNum, currentWorkoutStep.restSeconds)"
                        :class="[
                          'py-3 rounded-xl font-mono text-xs font-black border-2 transition flex flex-col items-center justify-center min-h-[50px] active:scale-95',
                          completedSeries[currentExerciseIndex + '_' + sNum] 
                            ? 'bg-emerald-500/20 border-emerald-500 text-emerald-300' 
                            : 'bg-[#111111] border-[#2A2A2A] text-gray-300 hover:border-gray-500'
                        ]"
                      >
                        <span>{{ completedSeries[currentExerciseIndex + '_' + sNum] ? '✓' : 'S' + sNum }}</span>
                      </button>
                    </div>
                  </div>

                  <!-- Botón Principal Gigante: Completar y Pasar -->
                  <button 
                    @click="completeAndNextExercise"
                    class="w-full py-4 px-5 rounded-2xl bg-gradient-to-r from-[#FF6B00] to-[#E65100] text-white font-black text-sm uppercase tracking-wider neon-glow shadow-xl transition active:scale-[0.98] min-h-[56px] flex items-center justify-center gap-2"
                  >
                    <span>✓</span>
                    <span>{{ currentExerciseIndex === allWorkoutSteps.length - 1 ? 'Completar y Finalizar Rutina' : 'Completar y Siguiente →' }}</span>
                  </button>
                </div>

                <!-- Navegación Anterior / Siguiente + Puntos de salto -->
                <div class="flex items-center justify-between gap-2 pt-1">
                  <button 
                    @click="prevWorkoutStep" 
                    :disabled="currentExerciseIndex === 0"
                    class="px-4 py-3 rounded-xl bg-[#1A1A1A] border border-[#2A2A2A] text-xs font-bold text-gray-200 disabled:opacity-35 min-h-[46px]"
                  >
                    ← Anterior
                  </button>

                  <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-1 px-1">
                    <button 
                      v-for="(step, idx) in allWorkoutSteps" 
                      :key="step.id"
                      @click="goToWorkoutStep(idx)"
                      :class="[
                        'w-2.5 h-2.5 rounded-full transition-all shrink-0',
                        idx === currentExerciseIndex ? 'w-6 bg-[#FF6B00]' : (completedExercises[idx] ? 'bg-emerald-400' : 'bg-gray-600')
                      ]"
                      :aria-label="'Ir al ejercicio ' + (idx + 1)"
                    ></button>
                  </div>

                  <button 
                    @click="nextWorkoutStep" 
                    :disabled="currentExerciseIndex === allWorkoutSteps.length - 1"
                    class="px-4 py-3 rounded-xl bg-[#1A1A1A] border border-[#2A2A2A] text-xs font-bold text-gray-200 disabled:opacity-35 min-h-[46px]"
                  >
                    Siguiente →
                  </button>
                </div>
              </div>

              <!-- ESTADO 3: RUTINA COMPLETADA -->
              <div v-else-if="isWorkoutCompleted" class="bg-[#161616] p-6 rounded-3xl border-2 border-emerald-500/50 text-center space-y-5 animate-fadeIn">
                <div class="w-16 h-16 mx-auto rounded-full bg-emerald-500/20 border-2 border-emerald-500 flex items-center justify-center text-3xl">
                  🏆
                </div>
                <div>
                  <span class="text-xs font-black uppercase tracking-widest text-emerald-400">Entrenamiento Completado</span>
                  <h3 class="text-2xl font-black text-white mt-1">¡Excelente trabajo hoy!</h3>
                  <p class="text-xs text-gray-400 mt-1">Completaste {{ completedCount }} de {{ allWorkoutSteps.length }} ejercicios en {{ formattedWorkoutTime }}.</p>
                  <div v-if="loggedExercisesSummary.length > 0" class="mt-4 bg-[#111] border border-[#252525] rounded-2xl p-3 text-left space-y-1.5 max-h-40 overflow-y-auto">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#FF6B00] block">Resumen de Cargas & Esfuerzo</span>
                    <div v-for="item in loggedExercisesSummary" :key="item.name" class="flex items-center justify-between text-[11px] border-b border-[#1E1E1E] pb-1 last:border-none last:pb-0">
                      <span class="text-gray-200 truncate pr-2">{{ item.name }}</span>
                      <span class="font-mono text-emerald-400 shrink-0">{{ item.weightKg }} kg · RPE {{ item.rpe || '-' }}</span>
                    </div>
                  </div>
                </div>
                <div class="space-y-2.5 pt-2">
                  <button 
                    v-if="isCurrentUserInRoom"
                    @click="checkOutCurrentUser"
                    class="w-full py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white font-black text-sm uppercase tracking-wider shadow-lg min-h-[52px]"
                  >
                    ✓ Marcar Salida de Sala
                  </button>
                  <button 
                    @click="resetWorkoutSession"
                    class="w-full py-3.5 rounded-2xl bg-[#222] border border-[#333] text-gray-200 font-bold text-xs uppercase tracking-wider min-h-[48px]"
                  >
                    Volver a Mi Rutina
                  </button>
                </div>
              </div>
            </div>

            <!-- ====================================================================== -->
            <!-- MODO WEB DESKTOP: SOLO CONSULTA (3 BLOQUES CLÁSICOS)                   -->
            <!-- ====================================================================== -->
            <div v-else class="space-y-6">
              <div class="px-4 py-2.5 rounded-xl bg-[#161616] border border-[#2A2A2A] flex items-center justify-between text-xs text-gray-400">
                <span>💻 <strong class="text-gray-200">Modo Consulta Web:</strong> Visualización completa de tu planificación.</span>
                <span class="text-[#FF6B00] font-semibold">En la App móvil podés iniciarla paso a paso</span>
              </div>
<!-- Bloque 1: Entrada en Calor & Movilidad -->
            
          

          <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4">
              <div class="flex items-center justify-between pb-3 border-b border-[#252525]">
                <h3 class="text-base font-bold text-amber-400 flex items-center gap-2">
                  <span>🔥</span> Bloque 1: Entrada en Calor & Movilidad Articular
                </h3>
                <span class="text-xs text-gray-400 font-mono">10 - 12 Minutos</span>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div class="bg-[#141414] p-4 rounded-xl border border-gray-800 space-y-1">
                  <h4 class="font-bold text-white">Foam Roller & Liberación Miofascial</h4>
                  <p class="text-gray-400">Cuádriceps, glúteos y banda iliotibial (60 seg por zona).</p>
                </div>
                <div class="bg-[#141414] p-4 rounded-xl border border-gray-800 space-y-1">
                  <h4 class="font-bold text-white">Movilidad de Cadera 90/90</h4>
                  <p class="text-gray-400">Rotación interna y externa controlada (2 series x 8 reps).</p>
                </div>
                <div class="bg-[#141414] p-4 rounded-xl border border-gray-800 space-y-1">
                  <h4 class="font-bold text-white">Activación Glútea con Miniband</h4>
                  <p class="text-gray-400">Caminata lateral y puente de glúteo isométrica (2 x 12 reps).</p>
                </div>
              </div>
            </div>

            <!-- Bloque 2: Fuerza Principal & Biomecánica -->
            
          

          <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4">
              <div class="flex items-center justify-between pb-3 border-b border-[#252525]">
                <h3 class="text-base font-bold text-[#FF6B00] flex items-center gap-2">
                  <span>⚡</span> Bloque 2: Fuerza Principal & Sobrecarga Biomecánica
                </h3>
                <span class="text-xs text-gray-400 font-mono">35 - 40 Minutos</span>
              </div>
              <div class="space-y-3">
                <div 
                  v-for="(ex, idx) in workoutExercises" 
                  :key="idx"
                  class="bg-[#141414] p-4 rounded-xl border border-gray-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs"
                >
                  <div class="space-y-1">
                    <span class="text-[10px] text-gray-400 uppercase font-mono font-bold">{{ ex.pattern }}</span>
                    <div class="flex items-start gap-3">
                      <img v-if="getExerciseMeta(ex.name).images?.length" :src="getExerciseMeta(ex.name).images[0]" @click="openAnatomyModal(getExerciseMeta(ex.name))" class="w-16 h-16 rounded-xl object-cover border border-[#333] shrink-0 cursor-pointer hover:scale-105 transition" title="Ver fotos y anatomía">
                      <div class="space-y-1">
                        <h4 class="text-sm font-bold text-white flex items-center gap-2 flex-wrap">
                          <span>{{ ex.name }}</span>
                          <span v-if="getExerciseInjuryWarning(ex.name, currentUser?.injuries || [])" class="px-2 py-0.5 rounded bg-rose-500/20 border border-rose-500 text-rose-300 text-[10px] font-black">
                            ⚠️ NO RECOMENDADO ({{ getExerciseInjuryWarning(ex.name, currentUser?.injuries || []).injuryLabel }})
                          </span>
                        </h4>
                        <p class="text-gray-400 text-[11px]">{{ ex.cue }}</p>
                        <div v-if="getExerciseMeta(ex.name).primaryMuscles?.length" class="flex flex-wrap gap-1 pt-0.5">
                          <span v-for="m in getExerciseMeta(ex.name).primaryMuscles" :key="'dp_'+m" class="px-1.5 py-0.5 rounded bg-[#FF6B00]/20 text-[#FF6B00] text-[9px] font-bold">🔥 {{ m }}</span>
                          <span v-for="m in (getExerciseMeta(ex.name).secondaryMuscles || [])" :key="'ds_'+m" class="px-1.5 py-0.5 rounded bg-amber-500/15 text-amber-300 text-[9px]">{{ m }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="flex items-center gap-4 text-xs font-mono shrink-0">
                    <div><span class="text-gray-500 block text-[9px]">SERIES</span><strong class="text-white">{{ ex.series }}</strong></div>
                    <div><span class="text-gray-500 block text-[9px]">REPS</span><strong class="text-white">{{ ex.reps }}</strong></div>
                    <div><span class="text-gray-500 block text-[9px]">DESCANSO</span><strong class="text-[#FF6B00]">{{ ex.rest }}</strong></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Bloque 3: Estiramiento & Vuelta a la Calma -->
            
          

          <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4">
              <div class="flex items-center justify-between pb-3 border-b border-[#252525]">
                <h3 class="text-base font-bold text-blue-400 flex items-center gap-2">
                  <span>🧘</span> Bloque 3: Estiramiento & Vuelta a la Calma
                </h3>
                <span class="text-xs text-gray-400 font-mono">8 - 10 Minutos</span>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div class="bg-[#141414] p-4 rounded-xl border border-gray-800 space-y-1">
                  <h4 class="font-bold text-white">Estiramiento Isquiotibial & Psoas</h4>
                  <p class="text-gray-400">Postura de caballero, elongación sin rebote (40 seg x lado).</p>
                </div>
                <div class="bg-[#141414] p-4 rounded-xl border border-gray-800 space-y-1">
                  <h4 class="font-bold text-white">Descompresión Espinal / Niño</h4>
                  <p class="text-gray-400">Postura del niño con brazos extendidos relajando hombros.</p>
                </div>
                <div class="bg-[#141414] p-4 rounded-xl border border-gray-800 space-y-1">
                  <h4 class="font-bold text-white">Respiración Diafragmática 4-7-8</h4>
                  <p class="text-gray-400">Bajar frecuencia cardíaca y activar sistema parasimpático.</p>
                </div>
              </div>
            </div>
          
            </div>
          </div><!-- VISTA SOCIO: DOCUMENTOS & SALUD -->
          <div v-else-if="appCurrentModule === 'socio_documentos'" class="space-y-6 flex-1">
            <div class="border-b border-[#2A2A2A] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div>
                <span class="text-xs font-bold text-blue-400 uppercase tracking-wider">Legajo Deportivo</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Salud & Certificados Médicos</h2>
                <p class="text-xs text-gray-400 mt-0.5">Tus aptos físicos, estudios y fichas de readaptación kinesiológica.</p>
              </div>
              <button @click="showUploadDocModal = true" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs transition">
                + Subir Documento
              </button>
            </div>

            <div class="space-y-4">
              <div 
                v-for="doc in userDocuments" 
                :key="doc.id"
                class="bg-[#1A1A1A] p-5 rounded-2xl border border-[#2A2A2A] flex items-center justify-between gap-4"
              >
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-xl bg-blue-500/15 border-blue-500/30 border flex items-center justify-center text-blue-400 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8l0 4l2 2"/><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"/></svg></div>
                  <div>
                    <h4 class="text-sm font-bold text-white">{{ doc.title }}</h4>
                    <span class="text-[10px] text-gray-400 font-mono">{{ doc.date }} • {{ doc.size }}</span>
                  </div>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 font-bold text-xs">
                  {{ doc.status }}
                </span>
              </div>
            </div>
          </div>

        </template>

        <!-- VISTA UNIVERSAL: MI PERFIL & DATOS PERSONALES -->
        <div v-if="appCurrentModule === 'socio_perfil'" class="space-y-6 flex-1">
          <div class="border-b border-[#2A2A2A] pb-4">
            <span class="text-xs font-bold text-[#FF6B00] uppercase tracking-wider">Configuración de Cuenta</span>
            <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Mis Datos Personales</h2>
            <p class="text-xs text-gray-400 mt-0.5">Actualizá tu información de contacto, apodo para saludos y datos de emergencia.</p>
          </div>

          
          <div class="bg-[#1A1A1A] p-6 rounded-2xl border border-[#2A2A2A] space-y-4">
            <form @submit.prevent="saveUserProfile" class="space-y-4">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Nombre Completo</label>
                  <input v-model="profileForm.name" type="text" required class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white outline-none">
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Apodo (Para el saludo dinámico)</label>
                  <input v-model="profileForm.nickname" type="text" placeholder="Ej: Tito" class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white outline-none">
                  <span class="text-[10px] text-gray-500 mt-1 block">Si tenés apodo, el sistema te saludará por tu apodo en vez de tu nombre.</span>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">DNI (Identificador Único)</label>
                  <input :value="currentUser.dni" type="text" disabled class="w-full bg-[#181818] border border-gray-800 text-gray-500 rounded-xl px-4 py-2.5 text-xs outline-none cursor-not-allowed">
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Correo Electrónico</label>
                  <input v-model="profileForm.email" type="email" required class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white outline-none">
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Teléfono Móvil / WhatsApp</label>
                  <input v-model="profileForm.phone" type="text" placeholder="+54 9 3546..." class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white outline-none">
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Fecha de Nacimiento (Opcional)</label>
                  <input v-model="profileForm.birthDate" type="date" class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white outline-none">
                </div>
              </div>

              <div class="pt-4 border-t border-[#252525]">
                <h4 class="text-xs font-bold text-gray-300 uppercase mb-3">Contacto en caso de Emergencia</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Nombre de Contacto</label>
                    <input v-model="profileForm.emergencyContactName" type="text" placeholder="Familiar o amigo..." class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white outline-none">
                  </div>
                  <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Teléfono de Emergencia</label>
                    <input v-model="profileForm.emergencyContactPhone" type="text" placeholder="Número de contacto..." class="w-full bg-[#121212] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-2.5 text-xs text-white outline-none">
                  </div>
                </div>
              </div>

              <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] text-white font-extrabold text-xs transition shadow-lg neon-glow">
                  Guardar Cambios de Perfil
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- FOOTER LIMPIO EN VISTA INTERNA -->
        <footer class="py-6 border-t border-[#222] text-center text-xs text-gray-500 mt-auto pt-8">
          <div class="flex flex-wrap items-center justify-center gap-2">
            <span>EN.MOVIMIENTO</span>
            <span>•</span>
            <span>Powered by <strong class="text-[#FF6B00]">KineticOS</strong></span>
            <span>•</span>
            <span>© 2026. Todos los derechos reservados.</span>
          </div>
        </footer>

      </div>

    </div>

    </template>

    <!-- ================= BOTÓN FLOTANTE WHATSAPP DERECHA ================= -->
    <a 
      v-if="!currentUser && !isPwaMode"
      href="https://wa.me/5493546513159?text=Hola%20Mati!%20Te%20contacto%20desde%20la%20p%C3%A1gina%20de%20En.Movimiento"
      target="_blank"
      class="fixed bottom-6 right-6 z-40 flex items-center gap-3 group"
      aria-label="Contactar por WhatsApp con Matías"
    >
      <span class="hidden md:inline-block px-3 py-1.5 rounded-full bg-black/90 text-white text-xs font-bold border border-emerald-500/40 shadow-xl opacity-0 group-hover:opacity-100 transition-opacity">
        ¿Dudas? Hablá con Matías
      </span>
      <div class="w-14 h-14 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white flex items-center justify-center shadow-[0_0_25px_rgba(16,185,129,0.5)] transition hover:scale-110 relative">
        <span class="absolute inset-0 rounded-full bg-emerald-500 animate-ping opacity-25"></span>
        <svg class="w-7 h-7 fill-current relative z-10" viewBox="0 0 24 24">
          <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.149.929 3.182 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.768-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.275.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.043.072.043.419-.101.824z"/>
        </svg>
      </div>
    </a>

    
    <!-- ================= MODAL DE CREACIÓN DE NUEVO TENANT ================= -->
    <div 
      v-if="isNewTenantModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isNewTenantModalOpen = false"
    >
      <div class="bg-[#181818] border border-amber-500/50 w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-500/15 border-amber-500/30 border flex items-center justify-center text-amber-400 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21l18 0"/><path d="M9 8l1 0"/><path d="M9 12l1 0"/><path d="M9 16l1 0"/><path d="M14 8l1 0"/><path d="M14 12l1 0"/><path d="M14 16l1 0"/><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Registrar Nuevo <span class="text-amber-400">Tenant / Gimnasio</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">KineticOS Multi-Tenant Architecture</span>
            </div>
          </div>
          <button @click="isNewTenantModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition">
            ✕
          </button>
        </div>

        <form @submit.prevent="handleCreateTenant" class="p-6 space-y-4 bg-[#141414]">
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nombre del Gimnasio / Tenant *</label>
            <input 
              v-model="newTenantForm.name" 
              type="text" 
              placeholder="Ej: EN.MOVIMIENTO Río Tercero o Calamuchita Fitness" 
              class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-4 py-2.5 text-xs text-white placeholder-gray-600 outline-none"
              required
            >
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Ciudad / Localidad</label>
              <input 
                v-model="newTenantForm.city" 
                type="text" 
                placeholder="Ej: Santa Rosa de Calamuchita" 
                class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-4 py-2.5 text-xs text-white placeholder-gray-600 outline-none"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Dirección Física</label>
              <input 
                v-model="newTenantForm.address" 
                type="text" 
                placeholder="Ej: Mariano Moreno 26 o Calle 123" 
                class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-4 py-2.5 text-xs text-white placeholder-gray-600 outline-none"
              >
            </div>
          </div>

          <div class="space-y-4 pt-1">
            <div>
              <label class="block text-xs font-bold text-amber-400 uppercase mb-1">
                Modalidad de Capacidad de Sala *
              </label>
              <select 
                v-model="newTenantForm.capacityType" 
                class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-4 py-2.5 text-xs text-white outline-none cursor-pointer"
              >
                <option value="fixed">🎯 Cupos Limitados por Turno (Boutique / Biomecánica - ej. 12 cupos)</option>
                <option value="unlimited">🏢 Aforo Libre / Sin Límite de Cupos (Gimnasio Convencional / Musculación)</option>
              </select>
              <span class="text-[10px] text-gray-400 mt-1 block">
                {{ newTenantForm.capacityType === 'fixed' ? 'Requiere reserva previa de turnos por horario.' : 'No bloquea turnos por cupo; solo visualiza y registra atletas presentes en sala.' }}
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div v-if="newTenantForm.capacityType === 'fixed'">
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Cupos Máximos por Franja Horaria</label>
                <input 
                  v-model.number="newTenantForm.capacity" 
                  type="number" 
                  min="1" 
                  max="100" 
                  class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-4 py-2.5 text-xs text-white outline-none"
                  required
                >
              </div>
              <div v-else class="flex flex-col justify-center bg-[#1A1A1A] border border-[#2A2A2A] rounded-xl px-4 py-2">
                <span class="text-[10px] font-bold text-emerald-400 uppercase">Sin Límite de Cupos</span>
                <span class="text-xs text-gray-300">Entrada libre con control de sala en vivo</span>
              </div>

              <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Plan KineticOS</label>
                <select 
                  v-model="newTenantForm.plan" 
                  class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-amber-400 rounded-xl px-4 py-2.5 text-xs text-white outline-none cursor-pointer"
                >
                  <option value="Starter">Starter (Hasta 50 socios)</option>
                  <option value="Pro Multi-Tenant">Pro Multi-Tenant (Ilimitado)</option>
                  <option value="Enterprise">Enterprise Club Deportivo</option>
                </select>
              </div>
            </div>
          </div>

          <div class="pt-4 flex items-center justify-end gap-3 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isNewTenantModalOpen = false" 
              class="px-4 py-2.5 rounded-xl bg-[#222] hover:bg-[#333] text-gray-400 text-xs font-bold transition"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-black font-extrabold text-xs transition shadow-lg flex items-center gap-2"
            >
              <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/><circle cx="12" cy="14" r="2"/><polyline points="14 4 14 8 8 8 8 4"/></svg> Dar de Alta Gimnasio
            </button>
          </div>
        </form>
      </div>
    </div>

    
            <!-- ================= MODAL: BIBLIOTECA DE RUTINAS PREESTABLECIDAS (MATÍAS QUIROGA) ================= -->
    <div 
      v-if="isPresetLibraryModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isPresetLibraryModalOpen = false"
    >
      <div class="bg-[#181818] border border-purple-500/50 w-full max-w-3xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[92vh]">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#FF6B00]/15 border-[#FF6B00]/30 border flex items-center justify-center text-[#FF6B00] shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 3l0 7l6 0l-8 11l0 -7l-6 0z"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Biblioteca de Rutinas <span class="text-purple-400">Preestablecidas</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Metodología Matías Quiroga • Plantillas Maestras Inmutables</span>
            </div>
          </div>
          <button @click="isPresetLibraryModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer">
            ✕
          </button>
        </div>

        <div class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <div class="bg-purple-500/10 p-3.5 rounded-2xl border border-purple-500/30 text-xs text-purple-200 flex items-center gap-3">
            <span class="text-xl">ℹ️</span>
            <span>
              Al asignar una plantilla a <strong class="text-white">{{ selectedAthleteName || 'un alumno' }}</strong>, se realiza una <strong>copia independiente</strong>. Las modificaciones de semanas o ejercicios que realices no alteran la plantilla base de la biblioteca.
            </span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div 
              v-for="tpl in routineTemplates" 
              :key="tpl.id"
              class="bg-[#1A1A1A] p-5 rounded-2xl border border-[#2B2B2B] hover:border-purple-500/60 transition flex flex-col justify-between space-y-3 shadow-lg group"
            >
              <div>
                <div class="flex items-center justify-between gap-2">
                  <span class="px-2.5 py-0.5 rounded-full bg-purple-500/20 text-purple-300 font-bold text-[10px] font-mono">
                    {{ tpl.totalWeeks }} Semanas • {{ tpl.activeDays.length }} Días
                  </span>
                  <span class="text-[10px] text-gray-500">{{ tpl.author }}</span>
                </div>
                <h4 class="text-sm font-bold text-white mt-2 group-hover:text-purple-400 transition">{{ tpl.name }}</h4>
                <p class="text-xs text-gray-400 mt-1 leading-relaxed">{{ tpl.description }}</p>
              </div>

              <div class="pt-3 border-t border-[#252525] flex items-center justify-between">
                <span class="text-[11px] text-gray-500 font-mono">Días: {{ tpl.activeDays.join(', ') }}</span>
                <button 
                  @click="assignPresetTemplateToAthlete(tpl)" 
                  class="px-3.5 py-1.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shadow-md shadow-purple-600/30"
                >
                  <span>⚡</span>
                  <span>{{ selectedAthleteId ? ('Asignar a ' + (selectedAthleteName.split(' ')[0])) : 'Asignar a Alumno' }}</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-black/95 px-6 py-3 border-t border-[#2A2A2A] flex justify-end">
          <button 
            type="button" 
            @click="isPresetLibraryModalOpen = false" 
            class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold transition cursor-pointer"
          >
            Cerrar Biblioteca
          </button>
        </div>
      </div>
    </div>

<!-- ================= MODAL COMPLETO: REGISTRAR NUEVO SOCIO (MÓDULO SOCIOS) ================= -->
    <div 
      v-if="isNewSocioModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isNewSocioModalOpen = false"
    >
      <div class="bg-[#181818] border border-blue-500/50 w-full max-w-2xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[92vh]">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-500/15 border-blue-500/30 border flex items-center justify-center text-blue-400 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Registrar Nuevo <span class="text-blue-400">Socio / Alumno</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Padrón Oficial • Ficha Administrativa & Biomecánica</span>
            </div>
          </div>
          <button @click="isNewSocioModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition">
            ✕
          </button>
        </div>

        <form @submit.prevent="handleAdminCreateSocio" class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <!-- Datos Personales Principales -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nombre Completo *</label>
              <input 
                v-model="newSocioForm.name" 
                type="text" 
                required 
                placeholder="Ej: Santiago Rossi"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400 font-medium"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Apodo (Opcional)</label>
              <input 
                v-model="newSocioForm.nickname" 
                type="text" 
                placeholder="Santi"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
          </div>

          <!-- DNI, Email y Teléfono (DNI y Email únicos) -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">DNI (Login Único) *</label>
              <input 
                v-model="newSocioForm.dni" 
                type="text" 
                required 
                placeholder="Ej: 40112233"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400 font-mono font-bold"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Correo Electrónico *</label>
              <input 
                v-model="newSocioForm.email" 
                type="email" 
                required 
                placeholder="santi@email.com"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Teléfono / WhatsApp *</label>
              <input 
                v-model="newSocioForm.phone" 
                type="tel" 
                required 
                placeholder="+54 9 3546 112233"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
          </div>

          <!-- Fecha de Nacimiento y Contacto de Emergencia -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Fecha de Nacimiento (Opcional)</label>
              <input 
                v-model="newSocioForm.birthDate" 
                type="date" 
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Contacto de Emergencia (Nombre) *</label>
              <input 
                v-model="newSocioForm.emergencyContactName" 
                type="text" 
                required 
                placeholder="Ej: Mamá / Hermano"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Teléfono de Emergencia *</label>
              <input 
                v-model="newSocioForm.emergencyContactPhone" 
                type="tel" 
                required 
                placeholder="3546 998877"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
          </div>

          <!-- Plan y Arancel Acordado -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-[#181818] p-4 rounded-2xl border border-[#252525]">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Plan de Entrenamiento *</label>
              <select 
                v-model="newSocioForm.plan" 
                @change="handlePlanChangeInModal($event.target.value)"
                required
                class="w-full bg-[#121212] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400 font-bold cursor-pointer"
              >
                <option value="3 Días / Semana">3 Días / Semana ($35.000)</option>
                <option value="2 Días / Semana">2 Días / Semana ($29.000)</option>
                <option value="Pase Libre">Pase Libre ($50.000)</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Precio Acordado ($ ARS) *</label>
              <input 
                v-model.number="newSocioForm.customPrice" 
                type="number" 
                min="0" 
                required 
                class="w-full bg-[#121212] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400 font-mono font-bold text-emerald-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Motivo de Excepción (Opcional)</label>
              <input 
                v-model="newSocioForm.exceptionReason" 
                type="text" 
                placeholder="Ej: Descuento familiar"
                class="w-full bg-[#121212] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
          </div>

          <!-- Lesiones / Patologías Activas (Motor Preventivo) -->
          <div class="bg-[#151515] p-3.5 rounded-xl border border-[#2A2A2A] space-y-2">
            <label class="block text-xs font-bold text-rose-400 uppercase">Lesiones o Patologías Activas (Alerta Automática en Rutinas)</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
              <label v-for="inj in injuryCatalog" :key="inj.key" class="flex items-center gap-2 p-2 rounded-lg bg-[#1C1C1C] border border-[#2E2E2E] cursor-pointer hover:border-rose-500/40">
                <input type="checkbox" :value="inj.key" v-model="newSocioForm.injuries" class="accent-rose-500 rounded cursor-pointer">
                <span class="text-gray-200 text-[11px] font-semibold">{{ inj.label }}</span>
              </label>
            </div>
          </div>

          <!-- Antecedentes Médicos / Biomecánicos -->
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Ficha Clínica / Lesiones / Observaciones de Sala</label>
            <textarea 
              v-model="newSocioForm.medicalNotes" 
              rows="2" 
              placeholder="Ej: Operación de menisco derecho hace 2 años, sin dolor. Apto médico presentado y vigente."
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl p-3 text-xs text-white focus:outline-none focus:border-blue-400 leading-relaxed"
            ></textarea>
          </div>

          <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isNewSocioModalOpen = false" 
              class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold transition"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition shadow-lg shadow-blue-600/30"
            >
              Dar de Alta en el Padrón
            </button>
          </div>
        </form>
      </div>
    </div>

<!-- ================= MODAL 1: REGISTRAR COBRO (MÓDULO 4) ================= -->
    <div 
      v-if="isRecordPaymentModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isRecordPaymentModalOpen = false"
    >
      <div class="bg-[#181818] border border-emerald-500/50 w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border-emerald-500/30 border flex items-center justify-center text-emerald-400 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="7" y1="15" x2="7.01" y2="15"/><line x1="11" y1="15" x2="13" y2="15"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Registrar Cobro de <span class="text-emerald-400">Cuota / Membresía</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Tesorería KineticOS • EN.MOVIMIENTO</span>
            </div>
          </div>
          <button @click="isRecordPaymentModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition">
            ✕
          </button>
        </div>

        <form @submit.prevent="handleRecordPayment" class="p-6 space-y-4 bg-[#141414]">
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Socio / Alumno *</label>
            <select 
              v-model="newPaymentForm.userId" 
              required
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500"
            >
              <option value="" disabled>Seleccionar socio...</option>
              <option v-for="socio in systemSociosList" :key="socio.id" :value="socio.id">
                {{ socio.name }} — {{ socio.plan }} (${{ (socio.custom_price || socio.base_price)?.toLocaleString('es-AR') }})
              </option>
            </select>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Monto a Cobrar ($ ARS) *</label>
              <input 
                v-model.number="newPaymentForm.amount" 
                type="number" 
                required 
                min="0"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500 font-mono font-bold"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Medio de Pago *</label>
              <select 
                v-model="newPaymentForm.paymentMethod" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500"
              >
                <option value="Efectivo">Efectivo</option>
                <option value="Transferencia">Transferencia Bancaria</option>
                <option value="Mercado Pago">Mercado Pago</option>
                <option value="Débito">Tarjeta de Débito</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Período Cubierto *</label>
              <input 
                v-model="newPaymentForm.periodCovered" 
                type="text" 
                required
                placeholder="Ej: Noviembre 2026"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Fecha de Cobro *</label>
              <input 
                v-model="newPaymentForm.paymentDate" 
                type="date" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500"
              >
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Notas / Observaciones de Cobro</label>
            <input 
              v-model="newPaymentForm.notes" 
              type="text" 
              placeholder="Ej: Cobrado en mano en sala turno mañana"
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-emerald-500"
            >
          </div>

          <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isRecordPaymentModalOpen = false" 
              class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold transition"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-lg shadow-emerald-600/30"
            >
              Confirmar & Asentar Pago
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= MODAL 2: MODIFICAR TARIFA & EXCEPCIÓN DE SOCIO (MÓDULO 4) ================= -->
    <div 
      v-if="isPricingModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isPricingModalOpen = false"
    >
      <div class="bg-[#181818] border border-amber-500/50 w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-500/15 border-purple-500/30 border flex items-center justify-center text-purple-400 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18"/><path d="M6 8l6 -2l6 2"/><path d="M6 8l-3 7a3 3 0 0 0 6 0l-3 -7"/><path d="M18 8l-3 7a3 3 0 0 0 6 0l-3 -7"/><path d="M4 21h16"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Tarifa Personalizada & <span class="text-amber-400">Excepción Administrativa</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Alumno: {{ selectedMemberPricing.name }} (DNI: {{ selectedMemberPricing.dni }})</span>
            </div>
          </div>
          <button @click="isPricingModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition">
            ✕
          </button>
        </div>

        <form @submit.prevent="handleSaveMemberPricing" class="p-6 space-y-4 bg-[#141414]">
          <div class="bg-[#1F1F1F] p-3 rounded-xl border border-[#2B2B2B] text-xs text-gray-300 space-y-1">
            <div class="flex justify-between">
              <span class="text-gray-400">Plan Asignado:</span>
              <span class="font-bold text-white">{{ selectedMemberPricing.plan }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-400">Arancel Regular de Lista:</span>
              <span class="font-mono text-gray-300">${{ selectedMemberPricing.base_price?.toLocaleString('es-AR') }}</span>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Precio Mensual Acordado ($ ARS) *</label>
            <input 
              v-model.number="selectedMemberPricing.custom_price" 
              type="number" 
              required 
              min="0"
              placeholder="Ej: 30000"
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400 font-mono font-bold text-amber-400 text-base"
            >
            <span class="text-[10px] text-gray-500 mt-1 block">Define el monto real que el sistema cobrará mensualmente a este alumno.</span>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Motivo de la Excepción / Convenio</label>
            <input 
              v-model="selectedMemberPricing.exception_reason" 
              type="text" 
              placeholder="Ej: Convenio atleta federado atletismo / Descuento familiar"
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400"
            >
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Día de Cobro / Vencimiento (1 al 31)</label>
            <input 
              v-model.number="selectedMemberPricing.due_day" 
              type="number" 
              min="1" 
              max="31"
              placeholder="10"
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400"
            >
          </div>

          <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isPricingModalOpen = false" 
              class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold transition"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-black text-xs font-bold transition shadow-lg shadow-amber-500/20"
            >
              Guardar Tarifa Especial
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= MODAL 3: CATÁLOGO & BUSCADOR DE EJERCICIOS BIOMECÁNICOS (MÓDULO 5) ================= -->
    <div 
      v-if="isAddExerciseModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isAddExerciseModalOpen = false"
    >
      <div class="bg-[#181818] border border-[#FF6B00]/50 w-full max-w-2xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[90vh]">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#FF6B00]/15 border-[#FF6B00]/30 border flex items-center justify-center text-[#FF6B00] shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h1"/><path d="M6 8h-2a1 1 0 0 0 -1 1v6a1 1 0 0 0 1 1h2"/><path d="M6 7v10"/><path d="M9 9v6"/><path d="M6 12h12"/><path d="M15 9v6"/><path d="M18 7v10"/><path d="M18 8h2a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-2"/><path d="M22 12h-1"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Catálogo Biomecánico & <span class="text-[#FF6B00]">Asignación de Ejercicio</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Agregando a Día {{ currentBlockToAddExercise.day }} • Bloque {{ currentBlockToAddExercise.blockNum }}</span>
            </div>
          </div>
          <button @click="isAddExerciseModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition">
            ✕
          </button>
        </div>

        <div class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <!-- Filtros de Grupo Muscular -->
          <div class="flex flex-wrap gap-1.5">
            <button 
              v-for="muscle in ['Todos', 'Pecho', 'Espalda', 'Cuádriceps', 'Isquios / Glúteos', 'Hombros', 'Brazos', 'Core', 'Trineo / Turf']" 
              :key="muscle"
              type="button"
              @click="exerciseFilterMuscle = muscle"
              :class="exerciseFilterMuscle === muscle ? 'bg-[#FF6B00] text-white font-bold' : 'bg-[#222] text-gray-400 hover:text-white'"
              class="px-2.5 py-1 rounded-lg text-[10px] transition"
            >
              {{ muscle }}
            </button>
          </div>

          <!-- Buscador en Vivo -->
          <div class="relative">
            <input 
              v-model="exerciseSearchQuery" 
              type="text" 
              placeholder="Buscar ejercicio por nombre (ej. Sentadilla, Press, Trineo, Jalón...)" 
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-4 py-2 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-[#FF6B00]"
            >
          </div>

          <!-- Lista de Ejercicios Disponibles -->
          <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
            <div 
              v-for="ex in filteredExerciseCatalog" 
              :key="ex.id"
              @click="selectExerciseForRoutine(ex)"
              :class="newExerciseInRoutine.name === ex.name ? 'border-[#FF6B00] bg-[#FF6B00]/10' : 'border-[#252525] bg-[#1A1A1A] hover:border-gray-600'"
              class="p-3 rounded-xl border cursor-pointer transition flex items-center justify-between"
            >
              <div>
                <div class="text-xs font-bold text-white">{{ ex.name }}</div>
                <div class="text-[10px] text-gray-400">{{ ex.muscleGroup }} • {{ ex.description }}</div>
              </div>
              <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-black/60 text-[#FF6B00]">
                {{ newExerciseInRoutine.name === ex.name ? '✓ Seleccionado' : 'Elegir' }}
              </span>
            </div>
          </div>

          <!-- Formulario de Dosificación del Ejercicio Seleccionado -->
          <div v-if="newExerciseInRoutine.name" class="p-4 rounded-2xl bg-[#1A1A1A] border border-[#2E2E2E] space-y-3">
            <div class="text-xs font-bold text-white flex items-center gap-2">
              <span class="text-[#FF6B00]">⚡</span>
              <span>Dosificación para: <span class="text-[#FF6B00]">{{ newExerciseInRoutine.name }}</span></span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
              <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Series</label>
                <input 
                  v-model.number="newExerciseInRoutine.setsCount" 
                  type="number" 
                  min="1" 
                  max="8" 
                  class="w-full bg-[#121212] border border-[#333] rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-[#FF6B00] font-mono"
                >
              </div>
              <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Reps</label>
                <input 
                  v-model="newExerciseInRoutine.reps" 
                  type="text" 
                  placeholder="8-12" 
                  class="w-full bg-[#121212] border border-[#333] rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-[#FF6B00] font-mono"
                >
              </div>
              <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">RIR (0 a 4)</label>
                <input 
                  v-model="newExerciseInRoutine.rir" 
                  type="text" 
                  placeholder="2" 
                  class="w-full bg-[#121212] border border-[#333] rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-[#FF6B00] font-mono"
                >
              </div>
              <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Kilos Sugeridos</label>
                <input 
                  v-model="newExerciseInRoutine.kilos" 
                  type="text" 
                  placeholder="60" 
                  class="w-full bg-[#121212] border border-[#333] rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-[#FF6B00] font-mono text-emerald-400 font-bold"
                >
              </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Descanso</label>
                <input 
                  v-model="newExerciseInRoutine.rest" 
                  type="text" 
                  placeholder="90s" 
                  class="w-full bg-[#121212] border border-[#333] rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-[#FF6B00]"
                >
              </div>
              <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Indicaciones Biomecánicas</label>
                <input 
                  v-model="newExerciseInRoutine.notes" 
                  type="text" 
                  placeholder="Pausa isométrica de 1s en máxima flexión" 
                  class="w-full bg-[#121212] border border-[#333] rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-[#FF6B00]"
                >
              </div>
            </div>
          </div>

          <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isAddExerciseModalOpen = false" 
              class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold transition"
            >
              Cancelar
            </button>
            <button 
              type="button" 
              :disabled="!newExerciseInRoutine.name"
              @click="confirmAddExerciseToRoutine()"
              :class="newExerciseInRoutine.name ? 'bg-[#FF6B00] hover:bg-[#e05e00] text-white shadow-lg shadow-[#FF6B00]/30 cursor-pointer' : 'bg-gray-800 text-gray-500 cursor-not-allowed'"
              class="px-5 py-2 rounded-xl text-xs font-bold transition"
            >
              Insertar en la Rutina
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= MODAL 4: REGISTRAR PROFESOR / STAFF (MÓDULO 6) ================= -->
    <div 
      v-if="isNewStaffModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isNewStaffModalOpen = false"
    >
      <div class="bg-[#181818] border border-purple-500/50 w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-500/15 border-purple-500/30 border flex items-center justify-center text-purple-400 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 11l2 2l4 -4"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Registrar Nuevo <span class="text-purple-400">Profesor / Staff</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Credenciales de Acceso a Sala • EN.MOVIMIENTO</span>
            </div>
          </div>
          <button @click="isNewStaffModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition">
            ✕
          </button>
        </div>

        <form @submit.prevent="handleCreateStaff" class="p-6 space-y-4 bg-[#141414]">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nombre Completo *</label>
              <input 
                v-model="newStaffForm.name" 
                type="text" 
                required 
                placeholder="Ej: Prof. Nicolás Benítez"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Apodo (Opcional)</label>
              <input 
                v-model="newStaffForm.nickname" 
                type="text" 
                placeholder="Ej: Nico"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400"
              >
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">DNI (Login único) *</label>
              <input 
                v-model="newStaffForm.dni" 
                type="text" 
                required 
                placeholder="Ej: 36778899"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400 font-mono font-bold"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Email *</label>
              <input 
                v-model="newStaffForm.email" 
                type="email" 
                required 
                placeholder="nico@enmovimiento.com"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400"
              >
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Rol en el Gimnasio *</label>
              <select 
                v-model="newStaffForm.role" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400"
              >
                <option value="staff">Staff Profesor / Instructor</option>
                <option value="admin">Administrador / Head Coach</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Turno Habitual *</label>
              <select 
                v-model="newStaffForm.shift" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400"
              >
                <option value="Turno Mañana (07:00 a 12:00)">Turno Mañana (07:00 a 12:00)</option>
                <option value="Turno Tarde (15:00 a 22:00)">Turno Tarde (15:00 a 22:00)</option>
                <option value="Rotativo / Ambos Turnos">Rotativo / Ambos Turnos</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Contraseña Inicial *</label>
            <input 
              v-model="newStaffForm.password" 
              type="password" 
              required 
              placeholder="Mínimo 4 caracteres (ej. staff123)"
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400 font-mono"
            >
          </div>

          <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isNewStaffModalOpen = false" 
              class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold transition"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-5 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white text-xs font-bold transition shadow-lg shadow-purple-600/30"
            >
              Registrar Profesor
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= MODAL 5: PUBLICAR RECONOCIMIENTO DE ATLETA (MÓDULO 7) ================= -->
    <div 
      v-if="isNewRecognitionModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isNewRecognitionModalOpen = false"
    >
      <div class="bg-[#181818] border border-amber-500/50 w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-500/15 border-amber-500/30 border flex items-center justify-center text-amber-400 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21l8 0"/><path d="M12 17l0 4"/><path d="M7 4l10 0"/><path d="M17 4v8a5 5 0 0 1 -10 0v-8"/><path d="M5 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M19 9m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Publicar Reconocimiento a <span class="text-amber-400">Atleta / Alumno</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Muro de Logros • Visible en Landing Pública</span>
            </div>
          </div>
          <button @click="isNewRecognitionModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition">
            ✕
          </button>
        </div>

        <form @submit.prevent="handleCreateRecognition" class="p-6 space-y-4 bg-[#141414]">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nombre del Atleta *</label>
              <input 
                v-model="newRecognitionForm.athleteName" 
                type="text" 
                required 
                placeholder="Ej: Felipe Rossi"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Insignia / Badge *</label>
              <input 
                v-model="newRecognitionForm.badgeLabel" 
                type="text" 
                required 
                placeholder="Ej: 1° Puesto 21K Trail"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400 text-amber-400 font-bold"
              >
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Título del Logro *</label>
              <input 
                v-model="newRecognitionForm.achievementTitle" 
                type="text" 
                required 
                placeholder="Ej: Podio y Clasificación Nacional"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Categoría *</label>
              <select 
                v-model="newRecognitionForm.category" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400"
              >
                <option value="Carrera & Trail">Carrera & Trail</option>
                <option value="Fuerza & Powerlifting">Fuerza & Powerlifting</option>
                <option value="Readaptación Kinesiología">Readaptación Kinesiología</option>
                <option value="Constancia & Salud">Constancia & Salud</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Fecha del Logro *</label>
              <input 
                v-model="newRecognitionForm.achievementDate" 
                type="date" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Foto / Imagen del Atleta *</label>
              <div class="flex items-center gap-3">
                <label class="flex-1 cursor-pointer bg-[#1A1A1A] hover:bg-[#222] border-2 border-dashed border-[#333] hover:border-amber-400/60 rounded-xl p-3 text-center transition group">
                  <input type="file" accept="image/*" @change="handleRecognitionImageUpload" class="hidden">
                  <div class="flex items-center justify-center gap-2 text-xs text-gray-400 group-hover:text-amber-400">
                    <span>📷</span>
                    <span>{{ newRecognitionForm.imageUrl ? 'Cambiar foto seleccionada' : 'Click para subir foto desde tu dispositivo' }}</span>
                  </div>
                </label>
                <div v-if="newRecognitionForm.imageUrl" class="w-14 h-14 rounded-xl border border-amber-500/50 overflow-hidden shrink-0 bg-black">
                  <img :src="newRecognitionForm.imageUrl" class="w-full h-full object-cover">
                </div>
              </div>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Reseña Técnica de Matías Quiroga *</label>
            <textarea 
              v-model="newRecognitionForm.technicalDescription" 
              required
              rows="3" 
              placeholder="Ej: Trabajo sostenido de sobrecarga y potencia aeróbica en la pista de trineo. Superó su récord por más de 12 minutos."
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-400 leading-relaxed"
            ></textarea>
          </div>

          <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isNewRecognitionModalOpen = false" 
              class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold transition"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-black text-xs font-bold transition shadow-lg shadow-amber-500/20"
            >
              Publicar en el Muro
            </button>
          </div>
        </form>
      </div>
    </div>
<!-- ================= MODAL UNIFICADO DE AUTENTICACIÓN ================= -->
    <div 
      v-if="isAuthModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isAuthModalOpen = false"
    >
      <div class="bg-[#181818] border border-[#FF6B00]/40 w-full max-w-md rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[95vh]">
        
        <!-- Header Modal con Logo V2 Oficial -->
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full border border-[#FF6B00] overflow-hidden bg-black p-0.5 shadow-md logo-animate">
              <img src="/images/logoEnMovimientoV2.png" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div>
              <h3 class="text-sm font-black text-white leading-tight">
                EN.<span class="text-[#FF6B00]">MOVIMIENTO</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">KineticOS Engine</span>
            </div>
          </div>
          <button @click="isAuthModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition">
            ✕
          </button>
        </div>

        <!-- Selector de Pestañas -->
        <div class="flex border-b border-[#2A2A2A] bg-[#141414] text-xs font-bold shrink-0">
          <button 
            @click="authModalTab = 'login'"
            :class="['flex-1 py-3 text-center transition border-b-2', authModalTab === 'login' ? 'border-[#FF6B00] text-[#FF6B00] bg-[#1A1A1A]' : 'border-transparent text-gray-400 hover:text-gray-200']"
          >
            🔐 Iniciar Sesión
          </button>
          <button 
            @click="authModalTab = 'register'"
            :class="['flex-1 py-3 text-center transition border-b-2', authModalTab === 'register' ? 'border-[#FF6B00] text-[#FF6B00] bg-[#1A1A1A]' : 'border-transparent text-gray-400 hover:text-gray-200']"
          >
            ✨ Crear Cuenta
          </button>
          <button 
            @click="authModalTab = 'recovery'"
            :class="['flex-1 py-3 text-center transition border-b-2', authModalTab === 'recovery' ? 'border-[#FF6B00] text-[#FF6B00] bg-[#1A1A1A]' : 'border-transparent text-gray-400 hover:text-gray-200']"
          >
            🔑 Recuperar
          </button>
        </div>

        <!-- 1. PESTAÑA: INICIAR SESIÓN -->
        <div v-if="authModalTab === 'login'" class="p-6 space-y-5 bg-[#141414] overflow-y-auto">
          <div class="text-center">
            <h4 class="text-lg font-bold text-white">Bienvenido</h4>
            <p class="text-xs text-gray-400 mt-0.5">Ingresá con tu DNI para ver tus turnos, documentos y entrenamientos.</p>
          </div>

          <!-- ACCESOS RÁPIDOS PARA PRUEBAS (1 CLIC) -->
          <div class="bg-[#181818] p-3 rounded-2xl border border-[#2A2A2A] space-y-2">
            <span class="text-[10px] uppercase font-bold text-gray-400 block tracking-wider">Acceso Rápido de Prueba (1 Clic):</span>
            <div class="grid grid-cols-3 gap-2">
              <button type="button" @click="quickLogin('usr_admin')" class="px-2 py-1.5 rounded-xl bg-blue-600/20 hover:bg-blue-600/40 text-blue-300 text-xs font-bold border border-blue-500/30 transition text-center cursor-pointer flex items-center justify-center gap-1">
                <svg class="w-3.5 h-3.5 inline-block shrink-0 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/><path d="M9 12l2 2l4 -4"/></svg> <span>Admin (Matías)</span>
              </button>
              <button type="button" @click="quickLogin('usr_staff')" class="px-2 py-1.5 rounded-xl bg-emerald-600/20 hover:bg-emerald-600/40 text-emerald-300 text-xs font-bold border border-emerald-500/30 transition text-center cursor-pointer flex items-center justify-center gap-1">
                <svg class="w-3.5 h-3.5 inline-block shrink-0 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 11l2 2l4 -4"/></svg> <span>Profe (Ariadna)</span>
              </button>
              <button type="button" @click="quickLogin('usr_lucas')" class="px-2 py-1.5 rounded-xl bg-[#FF6B00]/20 hover:bg-[#FF6B00]/40 text-[#FF6B00] text-xs font-bold border border-[#FF6B00]/30 transition text-center cursor-pointer flex items-center justify-center gap-1">
                <svg class="w-3.5 h-3.5 inline-block shrink-0 text-[#FF6B00]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h1"/><path d="M6 8h-2a1 1 0 0 0 -1 1v6a1 1 0 0 0 1 1h2"/><path d="M6 7v10"/><path d="M9 9v6"/><path d="M6 12h12"/><path d="M15 9v6"/><path d="M18 7v10"/><path d="M18 8h2a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-2"/><path d="M22 12h-1"/></svg> <span>Socio (Lucas)</span>
              </button>
            </div>
          </div>

          <form @submit.prevent="handleLogin" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">DNI o Correo Electrónico</label>
              <input 
                v-model="loginInput.identifier" 
                type="text" 
                placeholder="Ingresa tu DNI" autocomplete="off" 
                class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 outline-none transition"
                required
              >
            </div>

            <div>
              <div class="flex items-center justify-between mb-1">
                <label class="text-xs font-bold text-gray-300 uppercase">Contraseña / PIN</label>
                <button type="button" @click="authModalTab = 'recovery'" class="text-[11px] text-[#FF6B00] hover:underline font-semibold">
                  ¿Olvidaste tu contraseña?
                </button>
              </div>
              <input 
                v-model="loginInput.password" 
                type="password" 
                placeholder="••••••••" autocomplete="off" 
                class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600 outline-none transition"
                required
              >
            </div>

            <label class="flex items-center gap-2.5 text-xs text-gray-300 cursor-pointer select-none py-1">
              <input v-model="rememberMe" type="checkbox" class="w-4 h-4 rounded accent-[#FF6B00] cursor-pointer">
              <span>Recuérdame en este dispositivo <span class="text-gray-500">(7 días)</span></span>
            </label>

            <button 
              type="submit" 
              class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#FF6B00] to-[#E65100] hover:from-[#FF8833] hover:to-[#FF6B00] text-white font-extrabold text-sm neon-glow shadow-lg transition hover:scale-[1.01]"
            >
              Iniciar Sesión →
            </button>
          </form>

          <div class="text-center text-xs text-gray-400 pt-3 border-t border-[#222]">
            ¿Todavía no tenés cuenta? 
            <button @click="authModalTab = 'register'" class="text-[#FF6B00] font-bold hover:underline ml-1">
              Creá tu cuenta acá
            </button>
          </div>
        </div>

        <!-- 2. PESTAÑA: CREAR CUENTA -->
        <div v-else-if="authModalTab === 'register'" class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <div class="text-center">
            <h4 class="text-lg font-bold text-white">Creá tu Cuenta en EN.MOVIMIENTO</h4>
            <p class="text-xs text-gray-400 mt-0.5">Completá tus datos para empezar a reservar tus turnos.</p>
          </div>

          <form @submit.prevent="handleRegister" class="space-y-3.5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Nombre Completo *</label>
                <input v-model="registerForm.fullName" type="text" placeholder="Ej: Santiago Rossi" required class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-3 py-2.5 text-xs text-white outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Apodo (Opcional)</label>
                <input v-model="registerForm.nickname" type="text" placeholder="Ej: Santi" class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-3 py-2.5 text-xs text-white outline-none">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">DNI (Obligatorio y Único) *</label>
                <input v-model="registerForm.dni" type="text" placeholder="Número de documento" required class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-3 py-2.5 text-xs text-white outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Correo Electrónico (Único) *</label>
                <input v-model="registerForm.email" type="email" placeholder="correo@ejemplo.com" required class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-3 py-2.5 text-xs text-white outline-none">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Teléfono / WhatsApp</label>
                <input v-model="registerForm.phone" type="text" placeholder="+54 9 3546..." class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-3 py-2.5 text-xs text-white outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Fecha de Nacimiento (Opcional)</label>
                <input v-model="registerForm.birthDate" type="date" class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-3 py-2.5 text-xs text-white outline-none">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Contraseña *</label>
                <input v-model="registerForm.password" type="password" placeholder="••••••••" autocomplete="off" required class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-3 py-2.5 text-xs text-white outline-none">
              </div>
              <div>
                <label class="block text-[11px] font-bold text-gray-300 uppercase mb-1">Confirmar Contraseña *</label>
                <input v-model="registerForm.passwordConfirmation" type="password" placeholder="••••••••" autocomplete="off" required class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-3 py-2.5 text-xs text-white outline-none">
              </div>
            </div>

            <div class="p-3 rounded-xl bg-[#1A1A1A] border border-[#252525]">
              <label class="flex items-start gap-2.5 text-xs text-gray-300 cursor-pointer select-none">
                <input v-model="registerForm.termsAccepted" type="checkbox" class="w-4 h-4 mt-0.5 rounded accent-[#FF6B00] shrink-0 cursor-pointer" required>
                <span>Acepto los <button type="button" @click="showLegalTermsModal" class="text-[#FF6B00] underline font-bold">Términos, Condiciones y Deslinde Médico</button> de EN.MOVIMIENTO (registro legal en base de datos).</span>
              </label>
            </div>

            <button 
              type="submit" 
              class="w-full py-3.5 rounded-xl bg-[#FF6B00] hover:bg-[#FF8833] text-white font-extrabold text-sm neon-glow shadow-lg transition hover:scale-[1.01] mt-2"
            >
              Crear Cuenta e Iniciar Sesión →
            </button>
          </form>

          <div class="text-center text-xs text-gray-400 pt-2 border-t border-[#222]">
            ¿Ya tenés una cuenta? 
            <button @click="authModalTab = 'login'" class="text-[#FF6B00] font-bold hover:underline ml-1">
              Iniciá sesión acá
            </button>
          </div>
        </div>

        <!-- 3. PESTAÑA: RECUPERAR CONTRASEÑA -->
        <div v-else class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <div class="text-center">
            <h4 class="text-lg font-bold text-white">Recuperar Contraseña</h4>
            <p class="text-xs text-gray-400 mt-0.5">Ingresá tu DNI o Correo Electrónico registrado para restablecer tu PIN de acceso.</p>
          </div>

          <form @submit.prevent="handleRecovery" class="space-y-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">DNI o Correo</label>
              <input 
                v-model="recoveryInput" 
                type="text" 
                placeholder="Ingresá tu DNI o Correo" 
                class="w-full bg-[#1A1A1A] border border-[#2A2A2A] focus:border-[#FF6B00] rounded-xl px-4 py-3 text-sm text-white outline-none"
                required
              >
            </div>

            <button 
              type="submit" 
              class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#FF6B00] to-[#E65100] text-white font-extrabold text-xs shadow-lg transition hover:scale-[1.01]"
            >
              Enviar Instrucciones de Recuperación →
            </button>

            <div class="text-center pt-2">
              <button type="button" @click="authModalTab = 'login'" class="text-xs text-gray-400 hover:text-white font-medium">
                ← Volver al Inicio de Sesión
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>

    

    <!-- Modal para ver foto de Instalaciones -->
    <div 
      v-if="selectedPhoto" 
      @click.self="selectedPhoto = null" 
      class="fixed inset-0 z-50 bg-black/95 backdrop-blur-md flex items-center justify-center p-4 animate-fadeIn"
    >
      <div class="bg-[#1C1C1C] border border-[#2A2A2A] rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl">
        <div class="p-4 border-b border-[#2A2A2A] flex items-center justify-between">
          <h4 class="text-sm font-bold text-white">{{ selectedPhoto.title }}</h4>
          <button @click="selectedPhoto = null" class="text-gray-400 hover:text-white text-lg">✕</button>
        </div>
        <img :src="selectedPhoto.image" :alt="selectedPhoto.title" class="w-full max-h-[70vh] object-contain bg-black">
        <div class="p-4 text-xs text-gray-300">{{ selectedPhoto.description }}</div>
      </div>
    </div>

  
    
    
    
    
    <!-- ================= MODAL: CALENDARIO BIMESTRAL (MES EN CURSO + MES SIGUIENTE) ================= -->
    <div 
      v-if="isMonthCalendarModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isMonthCalendarModalOpen = false"
    >
      <div class="bg-[#181818] border border-[#FF6B00]/40 w-full max-w-4xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[95vh]">
        
        <!-- Header del Modal -->
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-[#FF6B00]/20 border border-[#FF6B00]/40 text-[#FF6B00] flex items-center justify-center text-lg">
              <svg class="w-5 h-5 text-[#FF6B00]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <rect x="3" y="4" width="18" height="18" rx="2" stroke-width="2"/>
                <line x1="16" y1="2" x2="16" y2="6" stroke-width="2"/>
                <line x1="8" y1="2" x2="8" y2="6" stroke-width="2"/>
                <line x1="3" y1="10" x2="21" y2="10" stroke-width="2"/>
              </svg>
            </div>
            <div>
              <h3 class="text-sm font-black text-white leading-tight">
                Calendario Bimestral de Sala
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Mes en curso y mes siguiente • Hacé clic en cualquier día para consultar turnos</span>
            </div>
          </div>

          <div class="flex items-center gap-2">
            <button 
              @click="navigateCalendarMonths(-1)" 
              class="px-2.5 py-1.5 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-bold transition cursor-pointer"
              title="Mes anterior"
            >
              ← Anterior
            </button>
            <button 
              @click="navigateCalendarMonths(1)" 
              class="px-2.5 py-1.5 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-bold transition cursor-pointer"
              title="Mes siguiente"
            >
              Siguiente →
            </button>
            <button @click="isMonthCalendarModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer ml-1">
              ✕
            </button>
          </div>
        </div>

        <!-- Cuerpo del Modal: 2 Grillas de Meses Lado a Lado -->
        <div class="p-6 bg-[#141414] overflow-y-auto space-y-6 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-6">
          <div 
            v-for="(monthData, mIdx) in calendarTwoMonths" 
            :key="mIdx"
            class="bg-[#1A1A1A] p-4 sm:p-5 rounded-2xl border border-[#2E2E2E] shadow-lg flex flex-col justify-between"
          >
            <div>
              <!-- Título del Mes -->
              <div class="flex items-center justify-between pb-3 border-b border-[#2A2A2A] mb-3">
                <span class="text-xs font-black uppercase tracking-wider" :class="mIdx === 0 ? 'text-[#FF6B00]' : 'text-gray-300'">
                  {{ monthData.monthTitle }}
                </span>
                <span v-if="mIdx === 0" class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#FF6B00]/20 text-[#FF6B00]">
                  Mes en Curso
                </span>
                <span v-else class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500/20 text-blue-400">
                  Próximo Mes
                </span>
              </div>

              <!-- Días de la Semana -->
              <div class="grid grid-cols-7 gap-1 text-center mb-2">
                <span v-for="wDay in ['LUN', 'MAR', 'MIÉ', 'JUE', 'VIE', 'SÁB', 'DOM']" :key="wDay" class="text-[10px] font-black text-gray-500 py-1">
                  {{ wDay }}
                </span>
              </div>

              <!-- Celdas del Calendario -->
              <div class="grid grid-cols-7 gap-1.5">
                <!-- Espacios vacíos antes del primer día del mes -->
                <div v-for="blank in monthData.firstDayIndex" :key="'blank-' + blank" class="h-9 rounded-xl opacity-0"></div>

                <!-- Días del Mes -->
                <button 
                  v-for="dayObj in monthData.days" 
                  :key="dayObj.iso"
                  @click="selectMonthCalendarDay(dayObj)"
                  :class="[
                    'h-9 rounded-xl text-xs font-mono transition cursor-pointer flex flex-col items-center justify-center relative border',
                    dayObj.isSelected 
                      ? 'bg-[#FF6B00] text-white border-[#FF6B00] shadow-lg shadow-[#FF6B00]/40 font-black scale-105 z-10' 
                      : (dayObj.isToday 
                          ? 'bg-[#252525] text-[#FF6B00] border-[#FF6B00]/50 font-bold hover:bg-[#333]' 
                          : 'bg-[#141414] text-gray-300 border-[#262626] hover:bg-[#252525] hover:text-white hover:border-gray-600')
                  ]"
                >
                  <span>{{ dayObj.day }}</span>
                  <span v-if="dayObj.isToday && !dayObj.isSelected" class="w-1 h-1 rounded-full bg-[#FF6B00] absolute bottom-1"></span>
                </button>
              </div>
            </div>

            <div class="pt-3 border-t border-[#252525] mt-4 flex items-center justify-between text-[11px] text-gray-500">
              <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-[#FF6B00]"></span> Hoy
              </span>
              <span>Cupos: 12 atletas/turno</span>
            </div>
          </div>
        </div>

        <!-- Footer del Modal -->
        <div class="p-4 bg-black/95 border-t border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="text-xs text-gray-400">
            Día actualmente seleccionado: <strong class="text-white font-mono">{{ formattedSalaScheduleDate }}</strong>
          </div>
          <button 
            @click="isMonthCalendarModalOpen = false" 
            class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold cursor-pointer transition"
          >
            Cerrar
          </button>
        </div>
      </div>
    </div>

    <!-- ================= MODAL: CREAR NUEVO GRUPO MUSCULAR / PATRÓN ================= -->
    <div 
      v-if="isNewGroupModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isNewGroupModalOpen = false"
    >
      <div class="bg-[#181818] border border-amber-500/40 w-full max-w-md rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-amber-500/20 border border-amber-500/40 text-amber-400 flex items-center justify-center text-lg">
              🏷️
            </div>
            <div>
              <h3 class="text-sm font-black text-white leading-tight">
                Crear Nuevo <span class="text-amber-400">Grupo Muscular / Patrón</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Categorías biomecánicas de EN.MOVIMIENTO</span>
            </div>
          </div>
          <button @click="isNewGroupModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer">
            ✕
          </button>
        </div>

        <form @submit.prevent="handleCreateMuscleGroup" class="p-6 space-y-4 bg-[#141414]">
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nombre del Nuevo Grupo o Patrón *</label>
            <input 
              v-model="newGroupNameInput" 
              type="text" 
              required 
              placeholder="Ej: Gemelos / Sóleo, Movilidad & Flexibilidad, etc."
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-amber-400"
            >
            <span class="text-[10px] text-gray-500 block mt-1">Este grupo aparecerá en los filtros, el catálogo y el prescriptor de rutinas.</span>
          </div>

          <div class="space-y-1.5 pt-2 border-t border-[#252525]">
            <label class="block text-[11px] font-bold text-gray-400 uppercase">Grupos Existentes ({{ muscleGroupsList.length }}):</label>
            <div class="flex flex-wrap gap-1.5 max-h-32 overflow-y-auto pr-1">
              <span v-for="grp in muscleGroupsList" :key="grp" class="px-2 py-1 rounded-lg bg-[#222] text-[10px] text-gray-300 border border-gray-700 font-mono">
                {{ grp }}
              </span>
            </div>
          </div>

          <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isNewGroupModalOpen = false" 
              class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#2C2C2C] text-gray-300 text-xs font-semibold transition cursor-pointer"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-black text-xs font-extrabold transition shadow-lg shadow-amber-500/20 cursor-pointer"
            >
              <svg class="w-3.5 h-3.5 inline-block shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.5 7.5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/><path d="M3 6v5.172a2 2 0 0 0 .586 1.414l10 10a2 2 0 0 0 2.828 0l6 -6a2 2 0 0 0 0 -2.828l-10 -10a2 2 0 0 0 -1.414 -.586h-5.172a2 2 0 0 0 -2 2z"/></svg> Guardar Grupo
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= MODAL: ABM DE EJERCICIO BIOMECÁNICO ================= -->
    <div 
      v-if="isExerciseModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isExerciseModalOpen = false"
    >
      <div class="bg-[#181818] border border-[#FF6B00]/40 w-full max-w-xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[92vh]">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-[#FF6B00]/20 border border-[#FF6B00]/40 text-[#FF6B00] flex items-center justify-center text-lg">
              💪
            </div>
            <div>
              <h3 class="text-sm font-black text-white leading-tight">
                {{ exerciseForm.isEditing ? 'Modificar Ejercicio' : 'Registrar Nuevo Ejercicio Propio' }}
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Banco Biomecánico de EN.MOVIMIENTO</span>
            </div>
          </div>
          <button @click="isExerciseModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer">
            ✕
          </button>
        </div>

        <form @submit.prevent="handleSaveExerciseForm" class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nombre del Ejercicio *</label>
            <input 
              v-model="exerciseForm.name" 
              type="text" 
              required 
              placeholder="Ej: Empuje de Trineo Pesado en Pista de Césped / Remo con Mancuerna Unilateral"
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-[#FF6B00]"
            >
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <div class="flex items-center justify-between mb-1">
                <label class="text-xs font-bold text-gray-300 uppercase">Grupo Muscular Principal *</label>
                <button type="button" @click="openNewGroupModal" class="text-[10px] text-[#FF6B00] hover:underline font-bold">
                  + Crear Nuevo Grupo
                </button>
              </div>
              <select 
                v-model="exerciseForm.muscleGroup" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-[#FF6B00] cursor-pointer"
              >
                <option v-for="grp in muscleGroupsList" :key="grp" :value="grp">{{ grp }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Implemento / Equipamiento *</label>
              <select 
                v-model="exerciseForm.equipment" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-[#FF6B00] cursor-pointer"
              >
                <option value="Barra Olímpica">Barra Olímpica</option>
                <option value="Mancuernas">Mancuernas</option>
                <option value="Polea / Cable">Polea / Cable</option>
                <option value="Peso Corporal / Calistenia">Peso Corporal / Calistenia</option>
                <option value="Máquina Selectorizada">Máquina Selectorizada</option>
                <option value="Pista de Trineo / Turf">Pista de Trineo / Turf</option>
                <option value="Kettlebell">Kettlebell</option>
                <option value="Bandas Elásticas">Bandas Elásticas</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Patrón Biomecánico *</label>
              <select 
                v-model="exerciseForm.pattern" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-[#FF6B00] cursor-pointer"
              >
                <option value="Dominante de Rodilla">Dominante de Rodilla (Sentadillas/Zancadas)</option>
                <option value="Dominante de Cadera">Dominante de Cadera (Bisagras/Puentes)</option>
                <option value="Empuje Horizontal">Empuje Horizontal (Bancos/Flexiones)</option>
                <option value="Tracción Horizontal">Tracción Horizontal (Remos)</option>
                <option value="Empuje Vertical">Empuje Vertical (Militares)</option>
                <option value="Tracción Vertical">Tracción Vertical (Dominadas/Jalones)</option>
                <option value="Anti-Extensión / Anti-Rotación">Anti-Extensión / Anti-Rotación (Core)</option>
                <option value="Locomoción & Potencia">Locomoción & Potencia (Trineo/Aceleración)</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nivel de Dificultad *</label>
              <select 
                v-model="exerciseForm.difficulty" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-[#FF6B00] cursor-pointer"
              >
                <option value="Principiante">Principiante (Adaptación anatómica)</option>
                <option value="Intermedio">Intermedio (Sobrecarga progresiva)</option>
                <option value="Avanzado">Avanzado (Complejidad motriz / Alta carga)</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Pautas Técnicas & Cues Biomecánicos *</label>
            <textarea 
              v-model="exerciseForm.description" 
              rows="3" 
              required
              placeholder="Ej: Posición inicial a 45°, brazos trabados al empujar, activación de cuádriceps y control de respiración en cada metro..."
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl p-3 text-xs text-white focus:outline-none focus:border-[#FF6B00]"
            ></textarea>
          </div>

          <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isExerciseModalOpen = false" 
              class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#2C2C2C] text-gray-300 text-xs font-semibold transition cursor-pointer"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#FF6B00] to-[#E65100] hover:from-[#FF8833] hover:to-[#FF6B00] text-white text-xs font-bold transition shadow-lg shadow-[#FF6B00]/30 cursor-pointer"
            >
              {{ exerciseForm.isEditing ? '💾 Guardar Cambios' : '➕ Agregar al Catálogo' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= MODAL: EDITAR FICHA DE SOCIO / ALUMNO ================= -->
    <div 
      v-if="isEditSocioModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isEditSocioModalOpen = false"
    >
      <div class="bg-[#181818] border border-blue-500/40 w-full max-w-xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[92vh]">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-2xl bg-blue-600/20 border border-blue-500/40 text-blue-400 flex items-center justify-center text-lg">
              ✏️
            </div>
            <div>
              <h3 class="text-sm font-black text-white leading-tight">
                Modificar Ficha de <span class="text-blue-400">Socio / Alumno</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Actualización de contacto, ficha médica y condiciones de entrenamiento</span>
            </div>
          </div>
          <button @click="isEditSocioModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer">
            ✕
          </button>
        </div>

        <form @submit.prevent="handleSaveEditSocio" class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nombre Completo *</label>
              <input 
                v-model="editSocioForm.name" 
                type="text" 
                required 
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Apodo (Opcional)</label>
              <input 
                v-model="editSocioForm.nickname" 
                type="text" 
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">DNI (Identificador Único)</label>
              <input 
                v-model="editSocioForm.dni" 
                type="text" 
                disabled
                class="w-full bg-[#111] border border-[#252525] rounded-xl px-3 py-2 text-xs text-gray-500 font-mono cursor-not-allowed"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Teléfono / WhatsApp *</label>
              <input 
                v-model="editSocioForm.phone" 
                type="text" 
                required
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Contacto de Emergencia *</label>
              <input 
                v-model="editSocioForm.emergencyContactName" 
                type="text" 
                required
                placeholder="Nombre de familiar o médico"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Teléfono de Emergencia *</label>
              <input 
                v-model="editSocioForm.emergencyContactPhone" 
                type="text" 
                required
                placeholder="Teléfono para urgencias"
                class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
              >
            </div>
          </div>

          <!-- SECCIÓN PLAN Y ARANCELES: DIFERENCIADO POR ROL (ADMIN vs PROFE) -->
          <div class="pt-2 border-t border-[#252525]">
            <!-- CASO 1: ADMIN O SUPERADMIN PUEDEN MODIFICAR EL PLAN Y CONDICIONES ECONÓMICAS -->
            <div v-if="currentUser.role !== 'staff'" class="space-y-4">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Plan de Entrenamiento *</label>
                  <select 
                    v-model="editSocioForm.plan" 
                    @change="handleEditPlanChange($event.target.value)"
                    class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400 cursor-pointer"
                  >
                    <option value="2 Días / Semana">2 Días / Semana ($29.000)</option>
                    <option value="3 Días / Semana">3 Días / Semana ($35.000)</option>
                    <option value="Pase Libre">Pase Libre ($50.000)</option>
                  </select>
                </div>
                <div>
                  <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Precio Acordado ($ ARS) *</label>
                  <input 
                    v-model.number="editSocioForm.customPrice" 
                    type="number" 
                    required 
                    min="0"
                    class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white font-mono focus:outline-none focus:border-blue-400"
                  >
                </div>
              </div>
              <div>
                <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Motivo de Excepción Arancelaria (Opcional)</label>
                <input 
                  v-model="editSocioForm.exceptionReason" 
                  type="text" 
                  placeholder="Ej: Convenio especial, descuento familiar, etc."
                  class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-blue-400"
                >
              </div>
            </div>

            <!-- CASO 2: PROFESOR SOLO PUEDE VER EL PLAN, NO MODIFICARLO NI VER CUOTAS -->
            <div v-else class="space-y-2">
              <label class="block text-xs font-bold text-gray-400 uppercase">Plan de Entrenamiento Actual</label>
              <div class="bg-[#161616] border border-[#2A2A2A] rounded-xl px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="text-sm">🏋️</span>
                  <span class="text-white font-bold text-xs">{{ editSocioForm.plan }}</span>
                </div>
                <span class="text-[10px] text-amber-400 font-bold bg-amber-400/10 px-2.5 py-1 rounded-lg border border-amber-400/20">
                  🔒 Plan y arancel gestionado exclusivamente por Administración
                </span>
              </div>
            </div>
          </div>

          <!-- FICHA CLÍNICA & OBSERVACIONES (EDITABLE POR ADMIN Y PROFES) -->
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Ficha Clínica / Lesiones / Observaciones de Sala</label>
            <textarea 
              v-model="editSocioForm.clinicalNotes" 
              rows="3"
              placeholder="Ej: Molestia en rodilla derecha en sentadilla profunda. Adaptación técnica en prensa 45°. Apto médico presentado y vigente."
              class="w-full bg-[#1A1A1A] border border-[#2E2E2E] rounded-xl p-3 text-xs text-white focus:outline-none focus:border-blue-400"
            ></textarea>
          </div>

          <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#252525]">
            <button 
              type="button" 
              @click="isEditSocioModalOpen = false" 
              class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#2C2C2C] text-gray-300 text-xs font-semibold transition cursor-pointer"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition shadow-lg shadow-blue-600/30 cursor-pointer"
            >
              <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/><circle cx="12" cy="14" r="2"/><polyline points="14 4 14 8 8 8 8 4"/></svg> Guardar Cambios en Ficha
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= MODAL: HISTORIAL DE FASES GUARDADAS DEL ALUMNO ================= -->
    <div 
      v-if="isRoutineHistoryModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isRoutineHistoryModalOpen = false"
    >
      <div class="bg-[#181818] border border-amber-500/50 w-full max-w-4xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[92vh]">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#FF6B00]/15 border-[#FF6B00]/30 border flex items-center justify-center text-[#FF6B00] shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8l0 4l2 2"/><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Historial de Fases de <span class="text-amber-400">{{ selectedAthleteName }}</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Rotación y reutilización de planificaciones anteriores</span>
            </div>
          </div>
          <button @click="isRoutineHistoryModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer">
            ✕
          </button>
        </div>

        <div class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <div v-if="currentAthleteHistory && currentAthleteHistory.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            <div 
              v-for="(hist, hIdx) in currentAthleteHistory" 
              :key="hIdx"
              class="bg-[#181818] p-4 rounded-2xl border border-[#2B2B2B] hover:border-amber-500/60 transition space-y-3 flex flex-col justify-between shadow-lg"
            >
              <div class="space-y-2">
                <div class="flex items-center justify-between text-[10px] font-mono text-gray-400">
                  <span class="px-2 py-0.5 rounded bg-[#222] text-amber-300 font-bold border border-amber-500/30">
                    {{ hist.totalWeeks }} SEM • {{ hist.days ? hist.days.length : 3 }} DÍAS
                  </span>
                  <span>{{ hist.savedAt || 'Fase Previa' }}</span>
                </div>
                <h4 class="text-sm font-bold text-white leading-snug">{{ hist.name }}</h4>
                <p class="text-[11px] text-gray-400 italic">Plan guardado en el archivo del socio.</p>
              </div>

              <button 
                @click="reactivateRoutineFromHistory(hist)"
                class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-md shadow-blue-600/20 cursor-pointer"
              >
                <span>🔄</span>
                <span>Reactivar esta Rutina</span>
              </button>
            </div>
          </div>

          <div v-else class="p-8 text-center text-gray-500 text-xs">
            No hay rutinas archivadas aún para este alumno.
          </div>
        </div>

        <div class="bg-black/95 px-6 py-3 border-t border-[#2A2A2A] flex justify-end shrink-0">
          <button @click="isRoutineHistoryModalOpen = false" class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold cursor-pointer">
            Cerrar
          </button>
        </div>
      </div>
    </div>

    <!-- ================= MODAL: EDITAR / CREAR PLANTILLA MAESTRA DE BIBLIOTECA (ABM) ================= -->
    <div 
      v-if="isEditingTemplateModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isEditingTemplateModalOpen = false"
    >
      <div class="bg-[#181818] border border-purple-500/50 w-full max-w-2xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[92vh]">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <span class="text-2xl">✏️</span>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                {{ editingTemplateForm.id ? 'Modificar Plantilla Maestra' : 'Nueva Plantilla Maestra' }}
              </h3>
              <span class="text-[10px] text-purple-400 font-medium">ABM Biblioteca • Metodología Matías Quiroga</span>
            </div>
          </div>
          <button @click="isEditingTemplateModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer">
            ✕
          </button>
        </div>

        <form @submit.prevent="saveEditingTemplate" class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nombre de la Plantilla *</label>
            <input 
              v-model="editingTemplateForm.name" 
              type="text" 
              required
              placeholder="Ej: Fase 3: Potencia Neuromuscular"
              class="w-full bg-[#181818] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400 font-bold"
            >
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Duración (Semanas) *</label>
              <input 
                v-model.number="editingTemplateForm.totalWeeks" 
                type="number" 
                min="1" 
                max="24"
                required
                class="w-full bg-[#181818] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400 font-mono"
              >
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Días por Semana *</label>
              <input 
                v-model.number="editingTemplateForm.daysCount" 
                type="number" 
                min="1" 
                max="5"
                required
                class="w-full bg-[#181818] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400 font-mono"
              >
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Descripción Metodológica</label>
            <textarea 
              v-model="editingTemplateForm.description" 
              rows="3" 
              placeholder="Foco en sobrecarga progresiva, estabilizadores y aceleración atlética."
              class="w-full bg-[#181818] border border-[#2E2E2E] rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-purple-400"
            ></textarea>
          </div>

          <div class="flex justify-end gap-3 pt-3 border-t border-[#252525]">
            <button type="button" @click="isEditingTemplateModalOpen = false" class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold cursor-pointer">
              Cancelar
            </button>
            <button type="submit" class="px-5 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white text-xs font-bold transition shadow-lg shadow-purple-600/30 cursor-pointer">
              <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/><circle cx="12" cy="14" r="2"/><polyline points="14 4 14 8 8 8 8 4"/></svg> Guardar Plantilla
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= MODAL: DETALLE Y GESTIÓN DE TURNO HORARIO (ADMIN SALA) ================= -->
    <div 
      v-if="isSlotDetailModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isSlotDetailModalOpen = false"
    >
      <div class="bg-[#181818] border border-[#FF6B00]/50 w-full max-w-xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[92vh]">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-500/15 border-amber-500/30 border flex items-center justify-center text-amber-400 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Turno <span class="text-[#FF6B00]">{{ selectedSlotDetail.time }}</span> • {{ formattedSalaScheduleDate }}
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Control de inscriptos y reasignación horaria con notificación al socio</span>
            </div>
          </div>
          <button @click="isSlotDetailModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer">
            ✕
          </button>
        </div>

        <div class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <!-- Ocupación del Turno -->
          <div class="flex items-center justify-between bg-[#1A1A1A] p-3.5 rounded-2xl border border-[#2A2A2A]">
            <span class="text-xs text-gray-300 font-bold">Ocupación Actual:</span>
            <span :class="['text-xs font-black font-mono px-2.5 py-1 rounded-full', selectedSlotDetail.athletes.length >= 12 ? 'bg-rose-500/20 text-rose-400' : 'bg-emerald-500/20 text-emerald-400']">
              {{ selectedSlotDetail.athletes.length }} / 12 Cupos
            </span>
          </div>

          <!-- Lista de Alumnos Anotados -->
          <div class="space-y-2">
            <span class="text-xs font-bold text-gray-300 uppercase">Alumnos Registrados en este Turno:</span>
            <div v-if="selectedSlotDetail.athletes.length > 0" class="space-y-2">
              <div 
                v-for="(ath, idx) in selectedSlotDetail.athletes" 
                :key="idx"
                class="bg-[#181818] p-3 rounded-xl border border-[#282828] flex items-center justify-between"
              >
                <div class="flex items-center gap-2.5">
                  <span class="text-base">👤</span>
                  <span class="text-xs font-bold text-white">{{ ath }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <button 
                    @click="openReassignModal(ath)"
                    class="px-2.5 py-1 rounded-lg bg-blue-600/20 hover:bg-blue-600 text-blue-300 hover:text-white text-[10px] font-bold transition cursor-pointer"
                  >
                    <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -5v5h5"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 5v-5h-5"/></svg> Reasignar
                  </button>
                  <button 
                    @click="confirmCancelSlot(ath)"
                    class="px-2.5 py-1 rounded-lg bg-rose-600/20 hover:bg-rose-600 text-rose-300 hover:text-white text-[10px] font-bold transition cursor-pointer"
                  >
                    ✕ Cancelar
                  </button>
                </div>
              </div>
            </div>
            <div v-else class="p-6 text-center text-xs text-gray-500 bg-[#181818] rounded-xl border border-[#252525]">
              No hay alumnos reservados en este horario.
            </div>
          </div>
        </div>

        <div class="bg-black/95 px-6 py-3 border-t border-[#2A2A2A] flex justify-end shrink-0">
          <button @click="isSlotDetailModalOpen = false" class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold cursor-pointer">
            Cerrar
          </button>
        </div>
      </div>
    </div>

    <!-- ================= MODAL: INGRESO MANUAL DE ATLETA A SALA ================= -->
    <div 
      v-if="isManualCheckInModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isManualCheckInModalOpen = false"
    >
      <div class="bg-[#181818] border border-emerald-500/50 w-full max-w-md rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <span class="text-2xl">📍</span>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Registrar Ingreso Manual a Sala
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Añadir alumno al aforo en vivo actual</span>
            </div>
          </div>
          <button @click="isManualCheckInModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer">
            ✕
          </button>
        </div>

        <form @submit.prevent="confirmManualCheckIn" class="p-6 space-y-4 bg-[#141414]">
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Seleccionar Alumno del Padrón *</label>
            <select 
              v-model="manualCheckInAthleteId" 
              required
              class="w-full bg-[#181818] border border-[#2E2E2E] rounded-xl px-3 py-2.5 text-xs text-white focus:outline-none focus:border-emerald-400 cursor-pointer font-medium"
            >
              <option value="" disabled>-- Seleccionar Alumno --</option>
              <option v-for="s in systemSociosList" :key="s.id" :value="s.id">
                {{ s.name }} (DNI: {{ s.dni }})
              </option>
            </select>
          </div>

          <div class="flex justify-end gap-3 pt-3 border-t border-[#252525]">
            <button type="button" @click="isManualCheckInModalOpen = false" class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold cursor-pointer">
              Cancelar
            </button>
            <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-lg shadow-emerald-600/30 cursor-pointer">
              ✓ Confirmar Ingreso
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= MODAL: CONFIGURAR MÓDULOS DE TENANT (SUPERADMIN ROOT) ================= -->
    <div 
      v-if="isTenantModulesModalOpen"
      class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-3 sm:p-4 animate-fadeIn overflow-y-auto"
      @click.self="isTenantModulesModalOpen = false"
    >
      <div class="bg-[#181818] border border-amber-500/50 w-full max-w-xl rounded-3xl overflow-hidden shadow-2xl flex flex-col my-auto max-h-[92vh]">
        <div class="bg-black/95 px-6 py-4 border-b border-[#2A2A2A] flex items-center justify-between shrink-0">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gray-800 border-gray-700 border flex items-center justify-center text-gray-300 shadow-md shrink-0"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8l0 4l2 2"/><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5"/></svg></div>
            <div>
              <h3 class="text-base font-black text-white leading-tight">
                Módulos Habilitados: <span class="text-amber-400">{{ selectedTenantForModules.name }}</span>
              </h3>
              <span class="text-[10px] text-gray-400 font-medium">Configuración de suscripción y alcance funcional KineticOS</span>
            </div>
          </div>
          <button @click="isTenantModulesModalOpen = false" class="w-8 h-8 rounded-full bg-[#222] hover:bg-[#333] text-gray-400 hover:text-white flex items-center justify-center transition cursor-pointer">
            ✕
          </button>
        </div>

        <div class="p-6 space-y-4 bg-[#141414] overflow-y-auto">
          <p class="text-xs text-gray-400">
            Activá o desactivá los módulos que este gimnasio puede utilizar. Desactivar el aforo permite operar como un gimnasio común sin restricción de 12 cupos.
          </p>

          <div class="space-y-3">
            <label class="flex items-center justify-between p-3.5 rounded-xl bg-[#181818] border border-[#282828] cursor-pointer hover:border-amber-500/40 transition">
              <div>
                <strong class="block text-xs font-bold text-white">Sala en Vivo & Control de 12 Cupos</strong>
                <span class="text-[10px] text-gray-400">Gestión de aforo estricto para centros de biomecánica.</span>
              </div>
              <input type="checkbox" v-model="selectedTenantForModules.modules.aforo" class="w-4 h-4 accent-amber-500 cursor-pointer">
            </label>

            <label class="flex items-center justify-between p-3.5 rounded-xl bg-[#181818] border border-[#282828] cursor-pointer hover:border-amber-500/40 transition">
              <div>
                <strong class="block text-xs font-bold text-white">Prescripción y Creador de Rutinas</strong>
                <span class="text-[10px] text-gray-400">Planilla metodológica en 3 bloques y biblioteca de templates.</span>
              </div>
              <input type="checkbox" v-model="selectedTenantForModules.modules.rutinas" class="w-4 h-4 accent-amber-500 cursor-pointer">
            </label>

            <label class="flex items-center justify-between p-3.5 rounded-xl bg-[#181818] border border-[#282828] cursor-pointer hover:border-amber-500/40 transition">
              <div>
                <strong class="block text-xs font-bold text-white">Padrón de Socios & Fichas Clínicas</strong>
                <span class="text-[10px] text-gray-400">ABM de alumnos, historial médico y leads web.</span>
              </div>
              <input type="checkbox" v-model="selectedTenantForModules.modules.socios" class="w-4 h-4 accent-amber-500 cursor-pointer">
            </label>

            <label class="flex items-center justify-between p-3.5 rounded-xl bg-[#181818] border border-[#282828] cursor-pointer hover:border-amber-500/40 transition">
              <div>
                <strong class="block text-xs font-bold text-white">Membresías & Pagos con Excepciones</strong>
                <span class="text-[10px] text-gray-400">Control de cuotas mensuales y aranceles a medida.</span>
              </div>
              <input type="checkbox" v-model="selectedTenantForModules.modules.pagos" class="w-4 h-4 accent-amber-500 cursor-pointer">
            </label>

            <label class="flex items-center justify-between p-3.5 rounded-xl bg-[#181818] border border-[#282828] cursor-pointer hover:border-amber-500/40 transition">
              <div>
                <strong class="block text-xs font-bold text-white">Staff de Profesores (ABM)</strong>
                <span class="text-[10px] text-gray-400">Gestión de entrenadores y asignación de turnos.</span>
              </div>
              <input type="checkbox" v-model="selectedTenantForModules.modules.staff" class="w-4 h-4 accent-amber-500 cursor-pointer">
            </label>

            <label class="flex items-center justify-between p-3.5 rounded-xl bg-[#181818] border border-[#282828] cursor-pointer hover:border-amber-500/40 transition">
              <div>
                <strong class="block text-xs font-bold text-white">Muro Público de Reconocimientos</strong>
                <span class="text-[10px] text-gray-400">Publicación de logros deportivos de socios en la landing.</span>
              </div>
              <input type="checkbox" v-model="selectedTenantForModules.modules.reconocimientos" class="w-4 h-4 accent-amber-500 cursor-pointer">
            </label>
          </div>
        </div>

        <div class="bg-black/95 px-6 py-3 border-t border-[#2A2A2A] flex justify-end gap-3 shrink-0">
          <button @click="isTenantModulesModalOpen = false" class="px-4 py-2 rounded-xl bg-[#222] hover:bg-[#333] text-gray-300 text-xs font-semibold cursor-pointer">
            Cancelar
          </button>
          <button @click="saveTenantModules" class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-black text-xs font-black uppercase transition cursor-pointer">
            <svg class="w-3.5 h-3.5 inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/><circle cx="12" cy="14" r="2"/><polyline points="14 4 14 8 8 8 8 4"/></svg> Guardar Configuración
          </button>
        </div>
      </div>
    </div>


    <!-- ================= MODAL ANATOMÍA MUSCULAR & TÉCNICA VISUAL ================= -->
    <div v-if="anatomyModalExercise" @click.self="anatomyModalExercise = null" class="fixed inset-0 bg-black/85 backdrop-blur-sm z-[70] flex items-center justify-center p-4 overflow-y-auto">
      <div class="bg-[#141414] border border-[#2E2E2E] rounded-3xl max-w-2xl w-full p-5 sm:p-6 space-y-5 shadow-2xl animate-fadeIn my-auto">
        <div class="flex items-start justify-between gap-3 border-b border-[#252525] pb-3">
          <div>
            <span class="text-[10px] font-black uppercase tracking-widest text-[#FF6B00]">Guía Visual & Anatomía Muscular</span>
            <h3 class="text-lg sm:text-xl font-black text-white mt-0.5">{{ anatomyModalExercise.name }}</h3>
          </div>
          <button @click="anatomyModalExercise = null" class="w-8 h-8 rounded-xl bg-[#222] text-gray-400 hover:text-white font-bold">✕</button>
        </div>

        <!-- Ilustración Anatómica / Fotos de Ejecución -->
        <div v-if="anatomyModalExercise.images && anatomyModalExercise.images.length === 1" class="relative rounded-2xl overflow-hidden border border-[#FF6B00]/40 bg-[#121212] flex items-center justify-center">
          <img :src="anatomyModalExercise.images[0]" class="w-full max-h-64 object-contain" :alt="anatomyModalExercise.name">
          <span class="absolute bottom-2 left-2 px-2.5 py-0.5 rounded-lg bg-black/85 text-[10px] font-bold text-[#FF6B00] border border-[#FF6B00]/40">Lámina Anatómica de Ejecución</span>
        </div>
        <div v-else-if="anatomyModalExercise.images && anatomyModalExercise.images.length" class="grid grid-cols-2 gap-3">
          <div class="relative rounded-2xl overflow-hidden border border-[#2E2E2E] bg-black">
            <img :src="anatomyModalExercise.images[0]" class="w-full h-40 sm:h-48 object-cover" alt="Inicio">
            <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-lg bg-black/85 text-[10px] font-bold text-white border border-white/10">1. Posición Inicial</span>
          </div>
          <div v-if="anatomyModalExercise.images[1]" class="relative rounded-2xl overflow-hidden border border-[#2E2E2E] bg-black">
            <img :src="anatomyModalExercise.images[1]" class="w-full h-40 sm:h-48 object-cover" alt="Ejecución">
            <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-lg bg-black/85 text-[10px] font-bold text-[#FF6B00] border border-[#FF6B00]/40">2. Ejecución</span>
          </div>
        </div>

        <!-- Mapa Anatómico SVG Dinámico (Frontal & Posterior) + Lista de Músculos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#101010] p-4 rounded-2xl border border-[#242424] items-center">
          <div class="flex items-center justify-center gap-4">
            <!-- Vista Frontal -->
            <div class="text-center space-y-1">
              <svg viewBox="0 0 120 220" class="w-24 h-44 mx-auto">
                <!-- Cabeza y cuello -->
                <circle cx="60" cy="20" r="13" fill="#262626" stroke="#444" stroke-width="1.5"/>
                <rect x="54" y="33" width="12" height="8" rx="3" :fill="getMuscleFill(['neck'])"/>
                <!-- Hombros (Deltoides) -->
                <ellipse cx="32" cy="52" rx="11" ry="9" :fill="getMuscleFill(['shoulders'])"/>
                <ellipse cx="88" cy="52" rx="11" ry="9" :fill="getMuscleFill(['shoulders'])"/>
                <!-- Pectorales -->
                <path d="M40 45 Q60 52 80 45 L78 66 Q60 70 42 66 Z" :fill="getMuscleFill(['chest'])"/>
                <!-- Bíceps -->
                <rect x="22" y="62" width="10" height="26" rx="5" :fill="getMuscleFill(['biceps'])"/>
                <rect x="88" y="62" width="10" height="26" rx="5" :fill="getMuscleFill(['biceps'])"/>
                <!-- Antebrazos -->
                <rect x="20" y="90" width="9" height="26" rx="4" :fill="getMuscleFill(['forearms'])"/>
                <rect x="91" y="90" width="9" height="26" rx="4" :fill="getMuscleFill(['forearms'])"/>
                <!-- Abdominales / Core -->
                <rect x="46" y="70" width="28" height="42" rx="6" :fill="getMuscleFill(['abdominals'])"/>
                <!-- Abductores / Aductores -->
                <rect x="40" y="114" width="16" height="14" rx="4" :fill="getMuscleFill(['abductors', 'adductors'])"/>
                <rect x="64" y="114" width="16" height="14" rx="4" :fill="getMuscleFill(['abductors', 'adductors'])"/>
                <!-- Cuádriceps -->
                <rect x="40" y="128" width="17" height="44" rx="7" :fill="getMuscleFill(['quadriceps'])"/>
                <rect x="63" y="128" width="17" height="44" rx="7" :fill="getMuscleFill(['quadriceps'])"/>
                <!-- Pierna inferior -->
                <rect x="42" y="175" width="13" height="36" rx="5" fill="#262626"/>
                <rect x="65" y="175" width="13" height="36" rx="5" fill="#262626"/>
              </svg>
              <span class="text-[9px] uppercase tracking-wider text-gray-500 font-bold block">Vista Frontal</span>
            </div>

            <!-- Vista Posterior -->
            <div class="text-center space-y-1">
              <svg viewBox="0 0 120 220" class="w-24 h-44 mx-auto">
                <circle cx="60" cy="20" r="13" fill="#262626" stroke="#444" stroke-width="1.5"/>
                <!-- Trapecios -->
                <path d="M44 36 L60 32 L76 36 L70 54 L50 54 Z" :fill="getMuscleFill(['traps'])"/>
                <!-- Deltoides posterior -->
                <ellipse cx="32" cy="52" rx="10" ry="8" :fill="getMuscleFill(['shoulders'])"/>
                <ellipse cx="88" cy="52" rx="10" ry="8" :fill="getMuscleFill(['shoulders'])"/>
                <!-- Dorsales & Espalda Media -->
                <path d="M40 50 L80 50 L74 84 L46 84 Z" :fill="getMuscleFill(['lats', 'middle back'])"/>
                <!-- Lumbar -->
                <rect x="48" y="86" width="24" height="22" rx="5" :fill="getMuscleFill(['lower back'])"/>
                <!-- Tríceps -->
                <rect x="22" y="62" width="10" height="26" rx="5" :fill="getMuscleFill(['triceps'])"/>
                <rect x="88" y="62" width="10" height="26" rx="5" :fill="getMuscleFill(['triceps'])"/>
                <!-- Antebrazos -->
                <rect x="20" y="90" width="9" height="26" rx="4" :fill="getMuscleFill(['forearms'])"/>
                <rect x="91" y="90" width="9" height="26" rx="4" :fill="getMuscleFill(['forearms'])"/>
                <!-- Glúteos -->
                <ellipse cx="50" cy="118" rx="12" ry="11" :fill="getMuscleFill(['glutes'])"/>
                <ellipse cx="70" cy="118" rx="12" ry="11" :fill="getMuscleFill(['glutes'])"/>
                <!-- Isquiotibiales -->
                <rect x="40" y="132" width="17" height="38" rx="7" :fill="getMuscleFill(['hamstrings'])"/>
                <rect x="63" y="132" width="17" height="38" rx="7" :fill="getMuscleFill(['hamstrings'])"/>
                <!-- Gemelos -->
                <ellipse cx="48" cy="188" rx="7" ry="16" :fill="getMuscleFill(['calves'])"/>
                <ellipse cx="72" cy="188" rx="7" ry="16" :fill="getMuscleFill(['calves'])"/>
              </svg>
              <span class="text-[9px] uppercase tracking-wider text-gray-500 font-bold block">Vista Posterior</span>
            </div>
          </div>

          <div class="space-y-3 text-xs">
            <div>
              <span class="text-[10px] font-black uppercase tracking-wider text-[#FF6B00] block mb-1">🔥 Músculos Principales</span>
              <div class="flex flex-wrap gap-1.5">
                <span v-for="m in (anatomyModalExercise.primaryMuscles || [])" :key="m" class="px-2.5 py-1 rounded-lg bg-[#FF6B00]/20 border border-[#FF6B00] text-[#FF6B00] font-bold text-[11px]">{{ m }}</span>
              </div>
            </div>
            <div v-if="anatomyModalExercise.secondaryMuscles && anatomyModalExercise.secondaryMuscles.length">
              <span class="text-[10px] font-black uppercase tracking-wider text-amber-400 block mb-1">⚡ Músculos Secundarios</span>
              <div class="flex flex-wrap gap-1.5">
                <span v-for="m in anatomyModalExercise.secondaryMuscles" :key="m" class="px-2 py-0.5 rounded-lg bg-amber-500/15 border border-amber-500/40 text-amber-300 font-semibold text-[11px]">{{ m }}</span>
              </div>
            </div>
            <div v-if="anatomyModalExercise.description" class="text-[11px] text-gray-300 leading-relaxed bg-[#161616] p-2.5 rounded-xl border border-[#262626]">
              {{ anatomyModalExercise.description }}
            </div>
            <div v-if="anatomyModalExercise.contraindications && anatomyModalExercise.contraindications.length" class="p-2.5 rounded-xl bg-rose-950/30 border border-rose-500/40 text-[11px] text-rose-200">
              <strong class="text-rose-300 block">⚠️ Contraindicaciones Clínicas:</strong>
              <span>Evitar si hay lesión en: {{ anatomyModalExercise.contraindications.map(c => getInjuryLabel(c)).join(', ') }}.</span>
              <span v-if="anatomyModalExercise.safeAlternative" class="block text-emerald-300 mt-0.5 font-semibold">Alternativa segura: {{ anatomyModalExercise.safeAlternative }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>


  </div>
</template>

<style scoped>
/* CURSORES Y CTAS VISIBLES */
button, a, select, input[type="file"], input[type="checkbox"], [role="button"], .cursor-pointer {
  cursor: pointer !important;
}

.neon-glow {
  box-shadow: 0 0 25px rgba(255, 107, 0, 0.45);
}
.text-glow {
  text-shadow: 0 0 15px rgba(255, 107, 0, 0.5);
}
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(6px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
  animation: fadeIn 0.22s ease-out forwards;
}
@keyframes logoPulseGlow {
  0%, 100% {
    transform: translateY(0px) scale(1);
    filter: drop-shadow(0 0 15px rgba(255, 107, 0, 0.45));
  }
  50% {
    transform: translateY(-5px) scale(1.03);
    filter: drop-shadow(0 0 25px rgba(255, 107, 0, 0.75));
  }
}
.animate-logoGlow {
  animation: logoPulseGlow 4s ease-in-out infinite;
}

    /* Estilo botón activo en drawer: fondo oscuro, borde naranja neón y sombra interior que pulsa como el logo */
    @keyframes drawerGlowPulse {
      0%, 100% {
        box-shadow: inset 0 0 10px rgba(255, 107, 0, 0.3), 0 0 8px rgba(255, 107, 0, 0.15);
      }
      50% {
        box-shadow: inset 0 0 20px rgba(255, 107, 0, 0.6), 0 0 14px rgba(255, 107, 0, 0.25);
      }
    }
    .drawer-item-active {
      background-color: #161616 !important;
      color: #ffffff !important;
      font-weight: 700 !important;
      border: 2px solid #FF6B00 !important;
      animation: drawerGlowPulse 3s ease-in-out infinite !important;
    }
    .drawer-item-inactive {
      color: #d1d5db !important;
      border: 2px solid transparent !important;
    }
    .drawer-item-inactive:hover {
      color: #ffffff !important;
      background-color: #1e1e1e !important;
    }

</style>
