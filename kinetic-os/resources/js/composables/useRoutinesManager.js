import { ref, computed } from 'vue';
import { INITIAL_EXERCISES_CATALOGUE } from '../data/exercisesCatalogue';
import { INITIAL_ROUTINE_TEMPLATES, INITIAL_ATHLETE_ROUTINES } from '../data/initialRoutines';

export function useRoutinesManager({ systemUsers, currentUser, showSweetAlert }) {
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

  const selectedAthleteId = ref('');
  const weeksToExtend = ref(2);
  const isPresetLibraryModalOpen = ref(false);

  const routineTemplates = ref(INITIAL_ROUTINE_TEMPLATES);
  const athleteRoutines = ref(INITIAL_ATHLETE_ROUTINES);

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

  const deepClone = (obj) => JSON.parse(JSON.stringify(obj));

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

    if (athleteEntry.hasRoutine && athleteEntry.activeRoutine) {
      athleteEntry.routineHistory.unshift({
        ...deepClone(athleteEntry.activeRoutine),
        archivedDate: new Date().toISOString().split('T')[0]
      });
    }

    athleteEntry.activeRoutine = {
      id: 'rt_' + Date.now(),
      name: template.name,
      totalWeeks: template.totalWeeks,
      currentWeek: 1,
      startDate: new Date().toISOString().split('T')[0],
      selectedDay: template.activeDays[0] || '1',
      activeDays: [...template.activeDays],
      templateId: template.id,
      sessions: deepClone(template.sessions)
    };
    athleteEntry.hasRoutine = true;

    isPresetLibraryModalOpen.value = false;
    showSweetAlert('¡Plantilla Asignada!', `Se asignó "${template.name}" a ${selectedAthleteName.value}. Las modificaciones que hagas solo afectarán a este alumno.`, 'success');
  };

  const reactivateRoutineFromHistory = (histIdx) => {
    const athleteEntry = athleteRoutines.value[selectedAthleteId.value];
    if (!athleteEntry || !athleteEntry.routineHistory[histIdx]) return;

    const chosenHist = athleteEntry.routineHistory[histIdx];

    if (athleteEntry.activeRoutine) {
      athleteEntry.routineHistory.push({
        ...deepClone(athleteEntry.activeRoutine),
        archivedDate: new Date().toISOString().split('T')[0]
      });
    }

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
    if (r && r.currentWeek < r.totalWeeks && typeof Swal !== 'undefined') {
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

  const extendRoutineWeeks = (extraWeeks) => {
    const r = currentAthleteRoutine.value;
    if (!r) return;
    const n = Number(extraWeeks) || 1;
    r.totalWeeks += n;
    showSweetAlert('Ciclo Ampliado', `Se extendió la rutina en +${n} semanas únicamente para ${selectedAthleteName.value}. Duración total: ${r.totalWeeks} semanas.`, 'success');
  };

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

    const now = new Date();
    const dStr = now.toLocaleDateString('es-AR', { day: '2-digit', month: '2-digit', year: 'numeric' });
    const tStr = now.toLocaleTimeString('es-AR', { hour: '2-digit', minute: '2-digit' });
    const modName = currentUser.value ? currentUser.value.name : 'Administración';
    const modRole = currentUser.value ? (currentUser.value.role === 'staff' ? 'Profesor' : (currentUser.value.role === 'admin' ? 'Admin' : 'SuperAdmin')) : 'Admin';

    r.lastModifiedBy = modName;
    r.lastModifiedRole = modRole;
    r.lastModifiedAt = `${dStr} a las ${tStr} hs`;

    showSweetAlert('¡Rutina Guardada!', `La planificación "${r.name}" (${r.activeDays.length} días) quedó guardada y activa para ${athName}.`, 'success');
    selectedAthleteId.value = '';
  };

  return {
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
    activeSessionBlocks,
    openAddExerciseModal,
    selectExerciseForRoutine,
    confirmAddExerciseToRoutine,
    removeExerciseFromBlock,
    handleSaveRoutine
  };
}
