<script setup>
import { inject } from 'vue';
const {
  currentModule,
  isMobileDrawerOpen,
  selectedPhoto,
  isBrowsingPublic,
  showKineticOsLanding,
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
              <button type="button" @click="showKineticOsLanding = true" class="hover:underline cursor-pointer">Powered by <strong class="text-[#FF6B00]">KineticOS</strong></button>
              <span>•</span>
              <span>© 2026. Todos los derechos reservados.</span>
            </div>
          </div>
        </footer>

      </template>
</template>
