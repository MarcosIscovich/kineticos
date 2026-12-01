<script setup>
import { ref, computed, onMounted, watch, provide } from 'vue';
import PwaLoginScreen from './components/layout/PwaLoginScreen.vue';
import SidebarDrawer from './components/layout/SidebarDrawer.vue';
import PublicLandingViews from './components/public/PublicLandingViews.vue';
import AdminPanelViews from './components/admin/AdminPanelViews.vue';
import SocioPortalViews from './components/socio/SocioPortalViews.vue';
import AppModals from './components/modals/AppModals.vue';
import { INITIAL_EXERCISES_CATALOGUE } from './data/exercisesCatalogue';
import { INITIAL_MEMBER_REVIEWS } from './data/reviews';
import { INJURY_CATALOG, DEFAULT_WORKOUT_EXERCISES } from './data/workoutDefaults';
import { useNotifications } from './composables/useNotifications';
import AnatomyModal from './components/modals/AnatomyModal.vue';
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

        const exerciseCatalogue = ref(INITIAL_EXERCISES_CATALOGUE);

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

        const handleCreateStaff = async () => {
          const staffPassword = (newStaffForm.value.password || '').trim() || 'Staff2026!';
          if (staffPassword.length < 8) {
            showSweetAlert('Contraseña corta', 'La contraseña del profesor debe tener al menos 8 caracteres.', 'error');
            return;
          }

          if (apiToken.value) {
            try {
              const resp = await fetch(apiUrl('/api/v1/admin/staff'), {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'Authorization': 'Bearer ' + apiToken.value
                },
                body: JSON.stringify({
                  name: newStaffForm.value.name,
                  dni: newStaffForm.value.dni,
                  email: newStaffForm.value.email.toLowerCase(),
                  phone: newStaffForm.value.phone || '',
                  role: newStaffForm.value.role,
                  password: staffPassword,
                })
              });
              const data = await resp.json().catch(() => ({}));
              if (!resp.ok) {
                const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : null;
                showSweetAlert('Error al registrar', firstErr || data.message || 'No se pudo registrar el profesor.', 'error');
                return;
              }
              if (data.staff) {
                const saved = upsertSystemUser(data.staff);
                staffList.value.push(saved);
                isNewStaffModalOpen.value = false;
                showSweetAlert('¡Profesor Registrado!', `Se dio de alta a ${saved.name} en la base de datos (DNI ${saved.dni}).`, 'success');
                return;
              }
            } catch (e) {
              // Offline fallback below
            }
          }

          // Validar DNI y correo únicos (modo offline)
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
            password: staffPassword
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
        const { showSweetAlert, notifySuccess, notifyError, notifyInfo, notifyToast } = useNotifications();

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
          if (apiToken.value) {
            fetch(apiUrl('/api/v1/auth/logout'), { method: 'POST', headers: { 'Authorization': 'Bearer ' + apiToken.value, 'Accept': 'application/json' } }).catch(() => {});
          }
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
        const injuryCatalog = INJURY_CATALOG;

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

        const apiBaseUrl = (import.meta.env.VITE_API_BASE_URL || '').replace(/\/+$/, '');
        const apiUrl = (path) => `${apiBaseUrl}${path}`;
        const apiToken = ref(localStorage.getItem('kinetic_sanctum_token') || '');

        const upsertSystemUser = (serverUser) => {
          if (!serverUser) return null;
          const normalized = {
            ...serverUser,
            id: serverUser.id,
            plan: serverUser.membership?.plan_name || serverUser.plan || '3 Días / Semana',
            base_price: Number(serverUser.membership?.price || serverUser.base_price || 35000),
            custom_price: Number(serverUser.membership?.custom_price || serverUser.membership?.price || serverUser.custom_price || 35000),
            payment_status: serverUser.membership?.payment_status || serverUser.payment_status || 'al_dia',
          };
          const idx = systemUsers.value.findIndex(u => String(u.id) === String(normalized.id) || (u.dni && normalized.dni && u.dni === normalized.dni));
          if (idx >= 0) {
            systemUsers.value[idx] = { ...systemUsers.value[idx], ...normalized };
            return systemUsers.value[idx];
          }
          systemUsers.value.push(normalized);
          return normalized;
        };

        const syncAdminMembersFromApi = async () => {
          if (!apiToken.value) return;
          try {
            const resp = await fetch(apiUrl('/api/v1/admin/members'), {
              headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + apiToken.value }
            });
            if (resp.ok) {
              const data = await resp.json();
              if (Array.isArray(data.members)) {
                data.members.forEach(m => upsertSystemUser(m));
              }
            }
          } catch (e) {
            // Static offline fallback
          }
        };

        const syncSanctumTokenInBackground = async (identifier, password) => {
          try {
            const resp = await fetch(apiUrl('/api/v1/auth/login'), {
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

            const resp = await fetch(apiUrl('/api/v1/rutinas/evaluar-adaptacion'), {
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
            const resp = await fetch(apiUrl('/api/v1/kinesiologia/aprobar-sustitucion'), {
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

        const handleLogin = async () => {
          const id = loginInput.value.identifier.trim().toLowerCase();
          const pass = loginInput.value.password.trim();

          let user = null;
          let backendResponded = false;

          try {
            const resp = await fetch(apiUrl('/api/v1/auth/login'), {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
              body: JSON.stringify({ identifier: id, password: pass })
            });

            if (resp.ok) {
              backendResponded = true;
              const data = await resp.json();
              if (data.token) {
                apiToken.value = data.token;
                localStorage.setItem('kinetic_sanctum_token', data.token);
              }
              if (data.user) {
                user = upsertSystemUser(data.user);
              }
            } else if (resp.status === 401 || resp.status === 422) {
              backendResponded = true;
            }
          } catch (e) {
            // Static offline fallback when backend is unreachable
          }

          if (!backendResponded && !user) {
            user = systemUsers.value.find(u =>
              (u.dni === id || u.email.toLowerCase() === id) && u.password === pass
            );
          }

          if (!user) {
            notifyError('Credenciales Incorrectas', 'Verificá tu DNI o Correo y Contraseña.');
            return;
          }

          currentUser.value = user;
          isAuthModalOpen.value = false;
          isBrowsingPublic.value = false;
          initProfileForm();
          persistUserSession(user);

          if (user.role === 'superadmin') {
            appCurrentModule.value = 'superadmin_tenants';
            syncAdminMembersFromApi();
          } else if (user.role === 'admin' || user.role === 'staff') {
            appCurrentModule.value = 'admin_sala';
            syncAdminMembersFromApi();
          } else {
            appCurrentModule.value = (isPwaMode.value || isMobileViewport.value) ? 'socio_entrenamiento' : 'socio_turnos';
            restoreWorkoutProgress();
          }

          notifySuccess('¡Bienvenido, ' + greetingName.value + '!', 'Sesión iniciada correctamente.');
        };

        const escapeHtml = (str) => String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');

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

        const handleRegister = async () => {
          if (!registerForm.value.termsAccepted) {
            notifyError('Marco Legal Obligatorio', 'Debés aceptar los Términos, Condiciones y Deslinde Médico para continuar.');
            return;
          }
          if (registerForm.value.password.length < 8) {
            notifyError('Contraseña muy corta', 'Por seguridad (OWASP), la contraseña debe tener al menos 8 caracteres.');
            return;
          }
          if (registerForm.value.password !== registerForm.value.passwordConfirmation) {
            notifyError('Contraseñas no coinciden', 'Verificá que ambas contraseñas sean idénticas.');
            return;
          }

          let newUser = null;
          let syncedToServer = false;

          try {
            const resp = await fetch(apiUrl('/api/v1/auth/register'), {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
              body: JSON.stringify({
                name: registerForm.value.fullName.trim(),
                nickname: registerForm.value.nickname ? registerForm.value.nickname.trim() : '',
                dni: registerForm.value.dni.trim(),
                email: registerForm.value.email.trim(),
                phone: registerForm.value.phone || '',
                password: registerForm.value.password,
                terms_accepted: true,
                terms_version: 'v1.0-2026',
              })
            });

            const data = await resp.json().catch(() => ({}));
            if (resp.ok && data.user) {
              syncedToServer = true;
              if (data.token) {
                apiToken.value = data.token;
                localStorage.setItem('kinetic_sanctum_token', data.token);
              }
              newUser = upsertSystemUser(data.user);
            } else {
              const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : null;
              notifyError('No se pudo registrar', firstErr || data.message || 'Verificá los datos ingresados (DNI o correo ya registrados).');
              return;
            }
          } catch (e) {
            // Static offline fallback when backend is unreachable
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
            newUser = {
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
          }

          currentUser.value = newUser;
          isAuthModalOpen.value = false;
          isBrowsingPublic.value = false;
          initProfileForm();
          persistUserSession(newUser);
          appCurrentModule.value = 'socio_turnos';

          notifySuccess(
            '¡Cuenta Creada!',
            syncedToServer
              ? 'Tu cuenta fue guardada en la base de datos. Ya podés reservar tus turnos.'
              : 'Cuenta creada en modo offline local (sin conexión al servidor).'
          );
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
        const memberReviews = ref(INITIAL_MEMBER_REVIEWS);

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
        const workoutExercises = ref(DEFAULT_WORKOUT_EXERCISES);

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
            defaultWeightKg: ex.kilos ?? 0,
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
          const defW = currentWorkoutStep.value?.defaultWeightKg ?? 0;
          return exerciseLogs.value[currentExerciseIndex.value] || { weightKg: defW, rpe: 7 };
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
          const defW = currentWorkoutStep.value?.defaultWeightKg ?? 0;
          const prev = exerciseLogs.value[currentExerciseIndex.value] || { weightKg: defW, rpe: 7 };
          exerciseLogs.value = { ...exerciseLogs.value, [currentExerciseIndex.value]: { ...prev, weightKg: num } };
          saveWorkoutProgress();
        };

        const adjustCurrentWeight = (delta) => {
          const curr = Number(currentExerciseLog.value.weightKg) || 0;
          updateCurrentExerciseWeight(Math.max(0, curr + delta));
        };

        const setCurrentExerciseRpe = (rpeVal) => {
          const defW = currentWorkoutStep.value?.defaultWeightKg ?? 0;
          const prev = exerciseLogs.value[currentExerciseIndex.value] || { weightKg: defW, rpe: 7 };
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

        provide('appCtx', {
          currentModule,
          isMobileDrawerOpen,
          selectedPhoto,
          isBrowsingPublic,
          activeReviewIndex,
          showAllReviews,
          isAuthModalOpen,
          authModalTab,
          recoveryInput,
          loginInput,
          registerForm,
          profileForm,
          newAdminForm,
          isNewSocioModalOpen,
          newSocioForm,
          openNewSocioModal,
          newNoticeForm,
          showUploadDocModal,
          systemTenants,
          isNewTenantModalOpen,
          newTenantForm,
          openNewTenantModal,
          handleCreateTenant,
          systemUsers,
          currentUser,
          appCurrentModule,
          systemAdminsList,
          systemSociosList,
          greetingName,
          greetingMessage,
          userInitials,
          roleLabel,
          appModuleTitle,
          paymentFilterSearch,
          isRecordPaymentModalOpen,
          newPaymentForm,
          isPricingModalOpen,
          selectedMemberPricing,
          paymentHistory,
          filteredPaymentHistory,
          openRecordPaymentModal,
          handleRecordPayment,
          openPricingModal,
          handleSaveMemberPricing,
          exerciseFilterMuscle,
          exerciseSearchQuery,
          isAddExerciseModalOpen,
          currentBlockToAddExercise,
          newExerciseInRoutine,
          exerciseCatalogue,
          filteredExerciseCatalog,
          selectedAthleteId,
          weeksToExtend,
          isPresetLibraryModalOpen,
          routineTemplates,
          athleteRoutines,
          currentAthlete,
          selectedAthleteName,
          currentAthleteData,
          currentAthleteRoutine,
          currentAthleteHistory,
          isCurrentRoutineCompleted,
          deepClone,
          assignPresetTemplateToAthlete,
          reactivateRoutineFromHistory,
          saveCurrentRoutineAsPresetTemplate,
          createNewRoutineForAthlete,
          confirmResetRoutine,
          addDayToRoutine,
          removeCurrentDay,
          extendRoutineWeeks,
          restartRoutineCycle,
          sociosAlDiaCount,
          sociosPendientesCount,
          sociosConExcepcionCount,
          totalMonthlyRevenue,
          activeSessionBlocks,
          openAddExerciseModal,
          selectExerciseForRoutine,
          confirmAddExerciseToRoutine,
          removeExerciseFromBlock,
          handleSaveRoutine,
          isNewStaffModalOpen,
          newStaffForm,
          staffList,
          openNewStaffModal,
          handleCreateStaff,
          toggleStaffStatus,
          isNewRecognitionModalOpen,
          newRecognitionForm,
          athleteRecognitions,
          openNewRecognitionModal,
          handleRecognitionImageUpload,
          handleCreateRecognition,
          removeRecognition,
          isBirthdayToday,
          navigateToApp,
          appNavClass,
          publicNavClass,
          openLoginModal,
          inspectProfile,
          restoreSuperAdmin,
          initProfileForm,
          SESSION_STORAGE_KEY,
          SESSION_TTL_MS,
          detectPwaMode,
          isPwaMode,
          isMobileViewport,
          rememberMe,
          persistUserSession,
          clearUserSession,
          checkAndRestoreSession,
          quickTestLogin,
          handleAppTouchStart,
          handleAppTouchEnd,
          injuryCatalog,
          getInjuryLabel,
          anatomyModalExercise,
          openAnatomyModal,
          getMuscleFill,
          getExerciseMeta,
          getExerciseInjuryWarning,
          currentAthleteInjuries,
          toggleSelectedAthleteInjury,
          replaceRoutineExerciseWithSafe,
          apiToken,
          syncSanctumTokenInBackground,
          hitlAuditResult,
          isAuditingHitl,
          cancelHitlAudit,
          runHitlClinicalAudit,
          approveHitlClinicalSubstitution,
          handleLogin,
          showLegalTermsModal,
          handleRegister,
          handleRecovery,
          logout,
          saveUserProfile,
          handleCreateAdmin,
          handleAdminCreateSocio,
          handleCreateNotice,
          incrementOccupancy,
          decrementOccupancy,
          gymInfo,
          memberReviews,
          visibleReviews,
          nextReview,
          prevReview,
          communityPhotos,
          athletePosts,
          gymFacilities,
          newsItems,
          selectedBookingDay,
          bookAsRecurring,
          weekDays,
          morningSlots,
          afternoonSlots,
          userReservations,
          monthDaysAttendance,
          isSlotBookedByUser,
          bookSlot,
          cancelReservationById,
          cancelReservationBySlot,
          workoutExercises,
          isWorkoutActive,
          isWorkoutCompleted,
          currentExerciseIndex,
          completedExercises,
          completedSeries,
          exerciseLogs,
          workoutElapsedSeconds,
          restTimerSeconds,
          restTimerRunning,
          parseRestSeconds,
          parseSeriesCount,
          allWorkoutSteps,
          currentWorkoutStep,
          currentStepSeriesCount,
          completedCount,
          workoutProgressPercent,
          formattedWorkoutTime,
          startWorkoutClock,
          stopWorkoutClock,
          startRestTimer,
          startWorkoutSession,
          startWorkoutAtStep,
          pauseWorkoutToSummary,
          toggleSeriesCheck,
          completeAndNextExercise,
          prevWorkoutStep,
          nextWorkoutStep,
          goToWorkoutStep,
          currentExerciseLog,
          loggedExercisesSummary,
          getWorkoutStorageKey,
          saveWorkoutProgress,
          restoreWorkoutProgress,
          updateCurrentExerciseWeight,
          adjustCurrentWeight,
          setCurrentExerciseRpe,
          resetWorkoutSession,
          userDocuments,
          deferredPrompt,
          triggerPwaInstall,
          interactiveTestStep,
          testAnswers,
          leadFormName,
          leadFormPhone,
          adminSociosTab,
          leadSearch,
          leadFilterStatus,
          initialLeads,
          leadsList,
          testResult,
          selectTestAnswer,
          nextTestStep,
          prevTestStep,
          restartInteractiveTest,
          submitLead,
          updateLeadStatus,
          filteredLeads,
          convertLeadToSocio,
          handlePlanChangeInModal,
          goToAthleteRoutine,
          openAthleteRoutineFromPadron,
          cleanRoleLabel,
          todayIsoStr,
          liveAthletes,
          saveLiveAthletes,
          isCurrentUserInRoom,
          checkInCurrentUser,
          checkOutCurrentUser,
          checkOutAthlete,
          isManualCheckInModalOpen,
          manualCheckInAthleteId,
          openManualCheckInModal,
          confirmManualCheckIn,
          isRoutineHistoryModalOpen,
          isEditingTemplateModalOpen,
          editingTemplateForm,
          openEditTemplate,
          openCreateTemplate,
          saveEditingTemplate,
          deletePresetTemplate,
          selectedScheduleDateObj,
          formattedSalaScheduleDate,
          navigateScheduleDay,
          resetScheduleToToday,
          morningScheduleSlots,
          afternoonScheduleSlots,
          isSlotDetailModalOpen,
          selectedSlotDetail,
          openSlotDetailModal,
          openReassignModal,
          confirmCancelSlot,
          isTenantModulesModalOpen,
          selectedTenantForModules,
          openTenantModulesModal,
          saveTenantModules,
          getTenantModulesSummary,
          socioPage,
          socioPerPage,
          socioTotalPages,
          paginatedSocios,
          leadPage,
          leadPerPage,
          leadTotalPages,
          paginatedLeads,
          paymentPage,
          paymentPerPage,
          paymentTotalPages,
          paginatedPayments,
          isMonthCalendarModalOpen,
          calendarBaseMonthOffset,
          calendarTwoMonths,
          openMonthCalendarModal,
          navigateCalendarMonths,
          selectMonthCalendarDay,
          selectedScheduleDateIso,
          onScheduleDateIsoChange,
          scheduleDatePills,
          selectSchedulePill,
          isEditSocioModalOpen,
          editSocioForm,
          openEditSocioModal,
          handleEditPlanChange,
          handleSaveEditSocio,
          quickLogin,
          initialGroups,
          muscleGroupsList,
          isNewGroupModalOpen,
          newGroupNameInput,
          openNewGroupModal,
          handleCreateMuscleGroup,
          exerciseAbmSearch,
          exerciseAbmMuscleFilter,
          exerciseAbmOriginFilter,
          exerciseAbmPage,
          exerciseAbmPerPage,
          isExerciseModalOpen,
          exerciseForm,
          customGymExercisesCount,
          getMuscleBadgeColor,
          filteredAbmExercises,
          exerciseAbmTotalPages,
          paginatedAbmExercises,
          openCreateExerciseModal,
          openEditExerciseModal,
          handleSaveExerciseForm,
          deleteExerciseFromCatalogue,
          showSweetAlert,
          notifySuccess,
          notifyError,
          notifyInfo,
          notifyToast
        });
</script>

<template>
<div id="app" @touchstart.passive="handleAppTouchStart" @touchend.passive="handleAppTouchEnd" class="min-h-screen flex flex-col lg:flex-row relative overflow-x-hidden">

        <PwaLoginScreen />

    <!-- CONTENIDO NORMAL (WEB O PWA LOGUEADO) -->
    <template v-if="!(isPwaMode && !currentUser)">

          <SidebarDrawer />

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

            <PublicLandingViews v-if="!currentUser || isBrowsingPublic" />

      <!-- ================= CONTENIDO PRINCIPAL: MÓDULOS DE LA APLICACIÓN (LOGUEADO) ================= -->
      <div v-else class="flex-1 p-4 sm:p-6 lg:p-8 animate-fadeIn max-w-7xl mx-auto w-full flex flex-col">

                <AdminPanelViews />
        <SocioPortalViews />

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

    
        <AppModals />

    <AnatomyModal :exercise="anatomyModalExercise" :get-injury-label="getInjuryLabel" @close="anatomyModalExercise = null" />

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
