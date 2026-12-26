<script setup>
import { inject } from 'vue';
const {
  currentModule,
  isMobileDrawerOpen,
  selectedPhoto,
  isBrowsingPublic,
  activeReviewIndex,
  showAllReviews,
  isAuthModalOpen,
  isForcePasswordChangeModalOpen,
  isChangingPassword,
  forcePasswordForm,
  handleForcePasswordChange,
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
  isSubmittingStaff,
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
  isSubmittingSocio,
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
  <div>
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
              :disabled="isSubmittingSocio"
              class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 disabled:opacity-50 disabled:cursor-not-allowed text-white text-xs font-bold transition shadow-lg shadow-blue-600/30"
            >
              {{ isSubmittingSocio ? 'Guardando...' : 'Dar de Alta en el Padrón' }}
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
              :disabled="isSubmittingStaff"
              class="px-5 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 disabled:opacity-50 disabled:cursor-not-allowed text-white text-xs font-bold transition shadow-lg shadow-purple-600/30"
            >
              {{ isSubmittingStaff ? 'Guardando...' : 'Registrar Profesor' }}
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
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Indicaciones Amigables para el Alumno (Guía simple) *</label>
            <p class="text-[10px] text-gray-400 mb-1.5">Escribilo en lenguaje claro y cotidiano para que cualquier alumno sin experiencia lo entienda desde su celular.</p>
            <textarea 
              v-model="exerciseForm.description" 
              rows="3" 
              required
              placeholder="Ej: Bajá despacio como si te sentaras en una silla, mantené la espalda recta y las rodillas alineadas con tus pies..."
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

    <!-- MODAL OBLIGATORIO: CAMBIO DE CONTRASEÑA EN PRIMER INGRESO -->
    <div v-if="isForcePasswordChangeModalOpen" class="fixed inset-0 z-[70] bg-black/95 backdrop-blur-md flex items-center justify-center p-4">
      <div class="bg-[#161616] border border-[#FF6B00]/60 w-full max-w-md rounded-3xl p-6 space-y-4 shadow-2xl">
        <div>
          <span class="text-[10px] font-mono uppercase tracking-wider text-[#FF6B00]">Primer Ingreso Seguro</span>
          <h3 class="text-lg font-black text-white mt-0.5">Cambiá tu contraseña inicial</h3>
          <p class="text-xs text-gray-400 mt-1">Por seguridad, definí tu contraseña personal antes de ingresar al panel de tu gimnasio.</p>
        </div>
        <form @submit.prevent="handleForcePasswordChange" class="space-y-3">
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Nueva Contraseña (mínimo 8 caracteres)</label>
            <input v-model="forcePasswordForm.password" type="password" minlength="8" required class="w-full bg-[#1C1C1C] border border-[#2E2E2E] rounded-xl px-3 py-2.5 text-sm text-white">
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-300 uppercase mb-1">Repetir Nueva Contraseña</label>
            <input v-model="forcePasswordForm.passwordConfirmation" type="password" minlength="8" required class="w-full bg-[#1C1C1C] border border-[#2E2E2E] rounded-xl px-3 py-2.5 text-sm text-white">
          </div>
          <button type="submit" :disabled="isChangingPassword" class="w-full py-3 rounded-xl bg-[#FF6B00] hover:bg-orange-500 disabled:opacity-50 text-black font-black text-sm transition cursor-pointer">
            {{ isChangingPassword ? 'Actualizando...' : 'Guardar y Entrar al Gimnasio' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>
