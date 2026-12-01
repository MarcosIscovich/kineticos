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
  <div v-if="currentUser && currentUser.role === 'socio'" class="flex-1 flex flex-col">
    <template v-if="currentUser && currentUser.role === 'socio'">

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
                      <div v-if="getExerciseMeta(currentWorkoutStep.name).images?.length" @click="openAnatomyModal(getExerciseMeta(currentWorkoutStep.name))" class="relative rounded-2xl overflow-hidden border border-[#FF6B00]/30 bg-[#121212] flex items-center justify-center cursor-pointer group">
                        <img :src="getExerciseMeta(currentWorkoutStep.name).images[getExerciseMeta(currentWorkoutStep.name).images.length - 1]" class="w-full max-h-56 object-contain transition group-hover:scale-[1.02]" :alt="currentWorkoutStep.name">
                        <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-lg bg-black/85 text-[10px] font-bold text-[#FF6B00] border border-[#FF6B00]/30">
                          {{ getExerciseMeta(currentWorkoutStep.name).images.length > 1 ? '🔍 Tocar para Secuencia (' + getExerciseMeta(currentWorkoutStep.name).images.length + ' Fases)' : 'Guía Anatómica' }}
                        </span>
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
  </div>
</template>
