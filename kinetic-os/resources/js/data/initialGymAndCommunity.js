export const INITIAL_GYM_INFO = {
  address: 'Mariano Moreno 26',
  hoursMorning: '07:00 a 12:00 hs',
  hoursAfternoon: '15:00 a 22:00 hs',
  capacityMax: 12
};

export const INITIAL_COMMUNITY_PHOTOS = [
  {
    id: 1,
    title: 'Turno Mañana — Fuerza & Movilidad',
    tag: 'Grupo Matutino',
    description: 'Entrenando desde temprano con enfoque en fuerza básica y movilidad articular.',
    horario: 'Lunes a Viernes • 07:00 a 12:00 hs',
    icon: '🌅'
  },
  {
    id: 2,
    title: 'Readaptación Funcional & Salud',
    tag: 'Rehabilitación',
    description: 'Socios recuperando patrones motores sin dolor en columna, rodilla y hombros.',
    horario: 'Atención personalizada',
    icon: '🩺'
  },
  {
    id: 3,
    title: 'Turno Tarde — Sobrecarga Progresiva',
    tag: 'Grupo Tarde / Noche',
    description: 'Microciclos de fuerza con barras olímpicas, racks y trineo de potencia.',
    horario: 'Lunes a Viernes • 15:00 a 22:00 hs',
    icon: '⚡'
  },
  {
    id: 4,
    title: 'Atletas de Running & Ciclismo',
    tag: 'Preparación Física',
    description: 'Ejercicios específicos de potencia, estabilidad unipodal y prevención de lesiones.',
    horario: 'Entrenamiento complementario',
    icon: '🏃'
  },
  {
    id: 5,
    title: 'Fuerza Femenina & Salud Articular',
    tag: 'Comunidad Femenina',
    description: 'Entrenamientos adaptados para todas las edades, ganando tono y seguridad en la vida diaria.',
    horario: 'Grupos reducidos de 10 a 12',
    icon: '💪'
  },
  {
    id: 6,
    title: 'Equipo & Staff — Matías y Profes',
    tag: 'Dirección Técnica',
    description: 'Supervisión cercana y constante, corrección en cada serie y asesoramiento integral.',
    horario: 'Lic. Matías Quiroga & Equipo',
    icon: '📋'
  }
];

export const INITIAL_ATHLETE_POSTS = [
  {
    id: 1,
    athleteName: 'Felipe Rossi',
    date: 'Octubre 2026',
    badge: '1° Puesto Podio',
    title: 'Campeón 21K Calamuchita Ultra Trail',
    description: 'Trabajamos 6 meses la potencia concéntrica en cuádriceps para trepadas y la estabilidad de tobillo en bajadas técnicas. Gran disciplina y constancia en cada turno de sala.',
    image: ''
  },
  {
    id: 2,
    athleteName: 'Ani Salvay',
    date: 'Septiembre 2026',
    badge: '100% Recuperada',
    title: 'Alta Médica y Regreso al Deporte',
    description: 'Llegó con limitación motriz severa tras intervención quirúrgica. Con progresión biomecánica neuromuscular recuperó su rango completo, fuerza y autonomía para moverse sin dolor.',
    image: ''
  },
  {
    id: 3,
    athleteName: 'Lucas Martínez',
    date: 'Noviembre 2026',
    badge: 'Récord Personal',
    title: '150 kg Sentadilla Libre (Técnica Impecable)',
    description: 'Constancia absoluta de 3 días semanales. Logró romper su marca con profundidad reglamentaria, control excéntrico y sin ninguna molestia lumbar.',
    image: ''
  },
  {
    id: 4,
    athleteName: 'Cintia Suarez',
    date: 'Noviembre 2026',
    badge: 'Consistencia +1 Año',
    title: 'Hábito Saludable Consolidado',
    description: 'Inició buscando recuperar vitalidad diaria. Hoy tiene una técnica de empuje y tracción intachable y es un ejemplo de energía positiva y compromiso en la sala.',
    image: ''
  },
  {
    id: 5,
    athleteName: 'Dr. Martín Gómez',
    date: 'Octubre 2026',
    badge: 'Finisher Destacado',
    title: 'Top 10 Categoría Master en Río Pinto (MTB)',
    description: 'Enfocamos la preparación en resistencia del core anteroposterior y compensación de cadena posterior para tolerar horas sobre la bicicleta sin sobrecargas.',
    image: ''
  },
  {
    id: 6,
    athleteName: 'Mariana Bellocq',
    date: 'Noviembre 2026',
    badge: 'Cero Dolor Lumbar',
    title: '18 Meses Libres de Crisis de Columna',
    description: 'El fortalecimiento glúteo y la reeducación del patrón de bisagra de cadera reemplazaron años de dolores posturales sedentarios.',
    image: ''
  }
];

export const INITIAL_GYM_FACILITIES = [
  {
    id: 1,
    title: 'Sala de Biomecánica & Fuerza Guiada',
    tag: 'Fuerza & Postura',
    image: '/images/gym-racks.jpg',
    description: 'Racks de sentadilla, barras olímpicas y mancuernas sobre piso amortiguado. Supervisión técnica continua y cupos reducidos para control postural estricto.',
    highlights: ['Supervisión 1:1 en sala', 'Cupos controlados (máx 12)', 'Sobrecarga progresiva']
  },
  {
    id: 2,
    title: 'Pista de Césped Sintético & Acondicionamiento',
    tag: 'Potencia & Acondicionamiento',
    image: '/images/gym-turf.jpg',
    description: 'Pista de césped de alta densidad equipada para empujes y arrastres de trineo de potencia, aceleración, trabajo metabólico y pliometría.',
    highlights: ['Trineo de potencia', 'Aceleración y agilidad', 'Transferencia deportiva']
  },
  {
    id: 3,
    title: 'Área de Entrenamiento Funcional & Movilidad',
    tag: 'Agilidad & Coordinación',
    image: '/images/gym-funcional.jpg',
    description: 'Circuitos funcionales dinámicos, pesas rusas (kettlebells), control motor y estabilidad de core para moverse con libertad y sin dolor.',
    highlights: ['Entrenamiento dinámico', 'Estabilidad del core', 'Circuitos adaptables']
  },
  {
    id: 4,
    title: 'Sector de Kinesiología & Readaptación Funcional',
    tag: 'Recuperación & Prevención',
    image: '/images/gym-rehab.jpg',
    description: 'Espacio adaptado para evaluación del movimiento, recuperación de lesiones y reentrenamiento neuromuscular asistido por el equipo profesional.',
    highlights: ['Evaluación articular', 'Prevención de lesiones', 'Readaptación progresiva']
  },
  {
    id: 5,
    title: 'Estaciones de Poleas & Biomecánica Guiada',
    tag: 'Precisión Articular',
    image: '/images/gym-poleas.jpg',
    description: 'Poleas regulables para vectores de resistencia precisos, seguros y adaptados a las palancas articulares individuales de cada alumno.',
    highlights: ['Vectores ajustables', 'Tensión constante', 'Cuidado articular']
  }
];

export const INITIAL_NEWS_ITEMS = [
  {
    title: 'Nuevos Horarios de Sala',
    date: '10 Nov 2026',
    tag: 'Permanente',
    durationBadge: 'Permanente',
    body: 'La sala de entrenamiento funciona de Lunes a Viernes en dos bloques: Turno Mañana de 07:00 a 12:00 hs y Turno Tarde de 15:00 a 22:00 hs.'
  },
  {
    title: 'Taller de Biomecánica: Sentadilla Profunda',
    date: '09 Nov 2026',
    tag: 'Aviso 48 Horas',
    durationBadge: 'Vigente por 48 horas',
    body: 'Este sábado analizaremos técnica de sentadilla profunda y movilidad de tobillo con el Lic. Matías Quiroga. Cupos limitados a 12 atletas.'
  },
  {
    title: 'Incorporación de Mancuernas de Uretano',
    date: '08 Nov 2026',
    tag: 'Aviso 7 Días',
    durationBadge: 'Vigente por 7 días',
    body: 'Sumamos nuevo set de mancuernas calibradas para el bloque de fuerza y sobrecarga progresiva.'
  }
];

export const INITIAL_WEEK_DAYS = [
  { id: 'mon', label: 'Lunes', dateNumber: '10', month: 'Nov' },
  { id: 'tue', label: 'Martes', dateNumber: '11', month: 'Nov' },
  { id: 'wed', label: 'Miércoles', dateNumber: '12', month: 'Nov' },
  { id: 'thu', label: 'Jueves', dateNumber: '13', month: 'Nov' },
  { id: 'fri', label: 'Viernes', dateNumber: '14', month: 'Nov' }
];

export const INITIAL_MORNING_SLOTS = [
  { time: '07:00 - 08:00', occupied: 6 },
  { time: '08:00 - 09:00', occupied: 9 },
  { time: '09:00 - 10:00', occupied: 11 },
  { time: '10:00 - 11:00', occupied: 8 },
  { time: '11:00 - 12:00', occupied: 7 }
];

export const INITIAL_AFTERNOON_SLOTS = [
  { time: '15:00 - 16:00', occupied: 7 },
  { time: '16:00 - 17:00', occupied: 9 },
  { time: '17:00 - 18:00', occupied: 12 },
  { time: '18:00 - 19:00', occupied: 11 },
  { time: '19:00 - 20:00', occupied: 10 },
  { time: '20:00 - 21:00', occupied: 8 },
  { time: '21:00 - 22:00', occupied: 5 }
];

export const INITIAL_USER_RESERVATIONS = [
  { id: 1, day: 'Lunes 10 Nov', dayId: 'mon', time: '10:00 - 11:00', isRecurring: false },
  { id: 2, day: 'Miércoles 12 Nov', dayId: 'wed', time: '18:00 - 19:00', isRecurring: true }
];
