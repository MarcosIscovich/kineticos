export const INITIAL_ROUTINE_TEMPLATES = [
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
];

export const INITIAL_ATHLETE_ROUTINES = {
  'usr_lucas': {
    hasRoutine: true,
    activeRoutine: {
      id: 'rt_lucas_active',
      name: 'Fase 2: Fuerza Máxima & Intensidad Mecánica',
      totalWeeks: 3,
      currentWeek: 3,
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
};
