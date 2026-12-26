<script setup>
import { inject } from 'vue';
import AdminBrandingModule from './AdminBrandingModule.vue';
const {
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
} = inject('appCtx');
</script>

<template>
  <div v-if="currentUser && currentUser.role !== 'socio'" class="flex-1 flex flex-col">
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

          <AdminBrandingModule v-if="appCurrentModule === 'admin_branding'" />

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

          <AdminBrandingModule v-if="appCurrentModule === 'admin_branding'" />

        </template>

        <!-- 3. MÓDULOS SOCIO (LUCAS MARTÍNEZ / ALUMNOS) -->
  </div>
</template>
