export const INJURY_CATALOG = [
  { key: 'lumbar', label: 'Lumbar / Hernia L5-S1' },
  { key: 'rodilla', label: 'Rodilla / Menisco / Tendón' },
  { key: 'hombro', label: 'Hombro / Manguito Rotador' },
  { key: 'cervical', label: 'Cervical / Cuello' },
  { key: 'muneca_codo', label: 'Muñeca / Codo' },
  { key: 'tobillo', label: 'Tobillo / Aquiles' }
];

export const DEFAULT_WORKOUT_EXERCISES = [
  {
    pattern: 'Patrón: Dominante de Rodilla (Fuerza Base)',
    name: 'Sentadilla Trasera con Barra Olímpica',
    series: '4',
    reps: '6 a 8',
    rest: '90 seg',
    cue: 'Control excéntrico en 3 segundos, apertura de rodillas en línea con los pies y torso neutro.'
  },
  {
    pattern: 'Patrón: Bisagra de Cadera (Cadena Posterior)',
    name: 'Peso Muerto Rumano con Mancuernas de Uretano',
    series: '4',
    reps: '8 a 10',
    rest: '75 seg',
    cue: 'Empuje de cadera hacia atrás manteniendo tensión constante en isquiotibiales y columna lumbar protegida.'
  },
  {
    pattern: 'Patrón: Tracción Vertical',
    name: 'Dominadas Asistidas con Banda o Jalón al Pecho en Polea',
    series: '3',
    reps: '10',
    rest: '60 seg',
    cue: 'Retracción escapular previa, codos hacia las costillas sin compensación cervical.'
  },
  {
    pattern: 'Patrón: Empuje Horizontal Unilateral',
    name: 'Press de Pecho con Mancuernas en Banco Plano',
    series: '3',
    reps: '10 a 12',
    rest: '60 seg',
    cue: 'Estabilidad de escápulas apoyadas, rango controlado a 45 grados de apertura humeral.'
  },
  {
    pattern: 'Patrón: Anti-Rotación & Estabilidad de Core',
    name: 'Press Pallof Isométrico en Polea',
    series: '3',
    reps: '30 seg / lado',
    rest: '45 seg',
    cue: 'Cadera fija mirando al frente, glúteos y transverso abdominal activos contra el torque de la polea.'
  }
];
