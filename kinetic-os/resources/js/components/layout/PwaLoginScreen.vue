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
</template>
