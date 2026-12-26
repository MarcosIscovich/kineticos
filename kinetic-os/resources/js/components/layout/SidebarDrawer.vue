<script setup>
import { inject } from 'vue';
const {
  currentModule,
  activeTenant,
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
  <div>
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
            <button @click="navigateToApp('admin_branding')" :class="appNavClass('admin_branding')">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 border shadow-sm transition-transform group-hover:scale-105 bg-cyan-500/15 text-cyan-400 border-cyan-500/30 group-hover:bg-cyan-500 group-hover:text-black"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6v6h-6z"/><path d="M14 4h6v6h-6z"/><path d="M4 14h6v6h-6z"/><path d="M14 14h3v3h-3z"/><path d="M20 14v6h-6"/></svg></div>
              <span class="text-xs font-semibold">Identidad Visual &amp; QR</span>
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
        <a
          v-if="activeTenant?.website_url"
          :href="activeTenant.website_url"
          target="_blank"
          rel="noopener"
          class="w-full py-2.5 px-3 rounded-xl bg-[#1A1A1A] hover:bg-[#242424] text-gray-200 border border-[#2E2E2E] text-xs font-bold flex items-center justify-center gap-2 transition"
        >
          <span>🌐 Ver Página Web</span>
        </a>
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
  </div>
</template>
