import { ref, computed } from 'vue';

export function useExerciseAbm({ exerciseCatalogue, currentUser, showSweetAlert }) {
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
  } catch (e) {}

  const muscleGroupsList = ref(loadedGroups);
  const isNewGroupModalOpen = ref(false);
  const newGroupNameInput = ref('');

  const openNewGroupModal = () => {
    newGroupNameInput.value = '';
    isNewGroupModalOpen.value = true;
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
    } catch (e) {}

    if (exerciseForm.value) {
      exerciseForm.value.muscleGroup = val;
    }

    showSweetAlert('Grupo Creado', `El grupo muscular "${val}" ha sido agregado al sistema.`, 'success');
    isNewGroupModalOpen.value = false;
  };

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

  const persistCustomExercises = () => {
    try {
      const customOnes = exerciseCatalogue.value.filter(e => e.customGym);
      localStorage.setItem('enmovimiento_custom_exercises', JSON.stringify(customOnes));
    } catch (e) {}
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
      const newEx = {
        id: Date.now(),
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

    persistCustomExercises();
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
        persistCustomExercises();
        showSweetAlert('Eliminado', 'El ejercicio ha sido retirado del catálogo.', 'info');
      }
    );
  };

  return {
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
    deleteExerciseFromCatalogue
  };
}
