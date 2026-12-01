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
    pattern: 'Piernas · Fuerza Base',
    name: 'Sentadilla Trasera con Barra Olímpica',
    series: '4',
    reps: '6 a 8',
    rest: '90 seg',
    kilos: 60,
    cue: 'Bajá despacio contando 3 segundos como si te sentaras en una silla. Mantené la espalda recta y las rodillas apuntando en la misma dirección que tus pies.'
  },
  {
    pattern: 'Piernas · Parte Posterior y Glúteos',
    name: 'Peso Muerto Rumano con Mancuernas de Uretano',
    series: '4',
    reps: '8 a 10',
    rest: '75 seg',
    kilos: 40,
    cue: 'Llevá la cadera hacia atrás (como cerrando una puerta con los glúteos) dejando que las mancuernas bajen pegadas a tus piernas, sin encorvar la espalda.'
  },
  {
    pattern: 'Espalda · Tracción Vertical',
    name: 'Dominadas Asistidas con Banda o Jalón al Pecho en Polea',
    series: '3',
    reps: '10',
    rest: '60 seg',
    kilos: 35,
    cue: 'Antes de tirar, bajá los hombros lejos de las orejas y llevá los codos hacia tus costillas trayendo la barra hacia la parte alta del pecho.'
  },
  {
    pattern: 'Pecho · Empuje Horizontal',
    name: 'Press de Pecho con Mancuernas en Banco Plano',
    series: '3',
    reps: '10 a 12',
    rest: '60 seg',
    kilos: 24,
    cue: 'Apoyá bien la espalda en el banco, bajá las mancuernas controladas con los codos un poco cerrados (no en línea recta con los hombros) y empujá hacia arriba.'
  },
  {
    pattern: 'Zona Media (Core) · Estabilidad',
    name: 'Press Pallof Isométrico en Polea',
    series: '3',
    reps: '30 seg / lado',
    rest: '45 seg',
    kilos: 12,
    cue: 'Parate de costado a la polea, apretá abdomen y glúteos, y estirá los brazos al frente evitando que el peso te gire el torso.'
  }
];
