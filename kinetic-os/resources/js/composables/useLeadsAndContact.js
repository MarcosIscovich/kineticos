import { ref, computed } from 'vue';

const INITIAL_LEADS = [
  {
    id: 1,
    name: 'Martina Morales',
    phone: '3546 401122',
    recommendedDiscipline: 'Sala de Biomecánica & Fuerza Guiada',
    goal: 'Ganar fuerza real, masa muscular y mejorar postura',
    date: '14/11/2026',
    status: 'Pendiente',
    notes: 'Interesada en turno mañana (08:00 hs).'
  },
  {
    id: 2,
    name: 'Esteban Gómez',
    phone: '3546 554433',
    recommendedDiscipline: 'Entrenamiento Funcional & Acondicionamiento',
    goal: 'Moverse sin dolor, agilidad y salud integral',
    date: '13/11/2026',
    status: 'Contactado',
    notes: 'Coordinando clase de prueba para el martes.'
  },
  {
    id: 3,
    name: 'Federico Baldi',
    phone: '3546 498877',
    recommendedDiscipline: 'Funcional Cross & Potencia',
    goal: 'Desafiarme con alta intensidad, potencia y WODs',
    date: '12/11/2026',
    status: 'Convertido',
    notes: 'Inscripto en Plan 3 Días / Semana.'
  }
];

export function useLeadsAndContact({ openNewSocioModal, getNewSocioData, escapeHtml }) {
  const interactiveTestStep = ref(1);
  const testAnswers = ref({ q1: null, q2: null, q3: null });
  const leadFormName = ref('');
  const leadFormPhone = ref('');
  const adminSociosTab = ref('padron');
  const leadSearch = ref('');
  const leadFilterStatus = ref('all');

  let savedLeads = null;
  try {
    const raw = localStorage.getItem('enmovimiento_leads');
    if (raw) savedLeads = JSON.parse(raw);
  } catch (e) {}
  const leadsList = ref(savedLeads || INITIAL_LEADS);

  const persistLeads = () => {
    try {
      localStorage.setItem('enmovimiento_leads', JSON.stringify(leadsList.value));
    } catch (e) {}
  };

  const testResult = computed(() => {
    const counts = { A: 0, B: 0, C: 0 };
    if (testAnswers.value.q1) counts[testAnswers.value.q1]++;
    if (testAnswers.value.q2) counts[testAnswers.value.q2]++;
    if (testAnswers.value.q3) counts[testAnswers.value.q3]++;

    let maxKey = 'A';
    if (counts.B > counts[maxKey]) maxKey = 'B';
    if (counts.C > counts[maxKey]) maxKey = 'C';

    if (maxKey === 'A') {
      return {
        type: 'A',
        title: 'Sala de Biomecánica & Fuerza Guiada',
        badge: 'Enfoque Técnico 1:1',
        icon: '🏋️',
        goal: 'Fuerza, masa muscular y salud postural',
        summary: 'Tu perfil encaja a la perfección con nuestro trabajo de Fuerza y Biomecánica. Con cupos de 12 personas y la supervisión del Lic. Matías Quiroga, vas a progresar semana a semana con una técnica segura, sobrecarga progresiva y cero improvisación.',
        features: ['Supervisión técnica permanente', 'Racks, barras olímpicas y mancuernas', 'Planificación adaptada a tus palancas']
      };
    }
    if (maxKey === 'B') {
      return {
        type: 'B',
        title: 'Funcional Cross & Potencia',
        badge: 'Alta Exigencia & Desafío',
        icon: '⚡',
        goal: 'Potencia, intensidad y superación física',
        summary: 'Buscás superación, intensidad y dinamismo. Nuestro bloque de potencia combina levantamientos con barra, pesas rusas (kettlebells) y pista de trineo para llevar tu rendimiento al siguiente nivel sin descuidar la técnica.',
        features: ['Circuitos de alta intensidad', 'Empujes y arrastres de trineo en césped', 'Entorno dinámico y desafante']
      };
    }
    return {
      type: 'C',
      title: 'Entrenamiento Funcional & Acondicionamiento',
      badge: 'Salud Integral & Agilidad',
      icon: '🏃‍♂️',
      goal: 'Movilidad, agilidad y vitalidad diaria',
      summary: 'Tu prioridad es moverte con libertad, ganar energía y entrenar sin dolores articulares. Nuestros circuitos de movilidad, agilidad en pista y estabilidad de core son el camino ideal para una vida activa y saludable.',
      features: ['Movilidad articular y core', 'Circuitos ágiles sin impacto lesivo', 'Acondicionamiento metabólico continuo']
    };
  });

  const selectTestAnswer = (qKey, optKey) => {
    testAnswers.value[qKey] = optKey;
  };

  const nextTestStep = () => {
    if (interactiveTestStep.value === 1 && !testAnswers.value.q1) return;
    if (interactiveTestStep.value === 2 && !testAnswers.value.q2) return;
    if (interactiveTestStep.value < 4) interactiveTestStep.value++;
  };

  const prevTestStep = () => {
    if (interactiveTestStep.value > 1) interactiveTestStep.value--;
  };

  const restartInteractiveTest = () => {
    testAnswers.value = { q1: null, q2: null, q3: null };
    interactiveTestStep.value = 1;
  };

  const submitLead = () => {
    if (!leadFormName.value.trim() || !leadFormPhone.value.trim()) {
      Swal.fire({
        icon: 'warning',
        title: 'Datos Incompletos',
        text: 'Por favor completá tu nombre y número de WhatsApp para reservar tu clase de prueba.',
        background: '#1A1A1A',
        color: '#fff',
        confirmButtonColor: '#FF6B00'
      });
      return;
    }

    const newLead = {
      id: Date.now(),
      name: leadFormName.value.trim(),
      phone: leadFormPhone.value.trim(),
      recommendedDiscipline: testResult.value.title,
      goal: testResult.value.goal,
      date: new Date().toLocaleDateString('es-AR'),
      status: 'Pendiente',
      notes: 'Interesado capturado desde el test interactivo de la web.'
    };

    leadsList.value.unshift(newLead);
    persistLeads();

    const waMsg = encodeURIComponent(
      'Hola Matías! Hice el test en la web de EN.MOVIMIENTO y mi perfil recomendado es ' +
      testResult.value.title + '. Mi nombre es ' + newLead.name + '. Me gustaría coordinar mi clase de prueba!'
    );
    const waUrl = 'https://wa.me/5493546513159?text=' + waMsg;

    const safeName = escapeHtml ? escapeHtml(newLead.name) : newLead.name;
    const safeTitle = escapeHtml ? escapeHtml(testResult.value.title) : testResult.value.title;

    Swal.fire({
      icon: 'success',
      title: '¡Clase de Prueba Solicitada!',
      html: `
        <p style="font-size: 14px; color: #ddd; margin-bottom: 12px;">
          Excelente <strong>${safeName}</strong>. Guardamos tu solicitud para <strong>${safeTitle}</strong>.
        </p>
        <p style="font-size: 13px; color: #aaa; margin-bottom: 16px;">
          El Lic. Matías Quiroga se comunicará a la brevedad, o podés enviarle un WhatsApp directo ahora mismo:
        </p>
        <a href="${waUrl}" target="_blank" style="display: inline-block; padding: 10px 18px; border-radius: 10px; background: #FF6B00; color: #fff; font-weight: bold; font-size: 13px; text-decoration: none;">
          Abrir WhatsApp con Matías
        </a>
      `,
      background: '#181818',
      color: '#fff',
      showConfirmButton: true,
      confirmButtonText: 'Entendido',
      confirmButtonColor: '#333'
    });

    leadFormName.value = '';
    leadFormPhone.value = '';
  };

  const updateLeadStatus = (lead, newStatus) => {
    lead.status = newStatus;
    persistLeads();
  };

  const filteredLeads = computed(() => {
    return leadsList.value.filter(l => {
      const matchesSearch = !leadSearch.value || l.name.toLowerCase().includes(leadSearch.value.toLowerCase()) || l.phone.includes(leadSearch.value);
      const matchesStatus = leadFilterStatus.value === 'all' || l.status === leadFilterStatus.value;
      return matchesSearch && matchesStatus;
    });
  });

  const convertLeadToSocio = (lead) => {
    adminSociosTab.value = 'padron';
    openNewSocioModal();
    const socioData = getNewSocioData ? getNewSocioData() : null;
    if (socioData) {
      socioData.name = lead.name;
      socioData.phone = lead.phone;
      socioData.notes = 'Prospecto del test web. Disciplina sugerida: ' + lead.recommendedDiscipline;
    }
    lead.status = 'Convertido';
    persistLeads();
  };

  return {
    initialLeads: INITIAL_LEADS,
    interactiveTestStep,
    testAnswers,
    leadFormName,
    leadFormPhone,
    adminSociosTab,
    leadSearch,
    leadFilterStatus,
    leadsList,
    testResult,
    selectTestAnswer,
    nextTestStep,
    prevTestStep,
    restartInteractiveTest,
    submitLead,
    updateLeadStatus,
    filteredLeads,
    convertLeadToSocio
  };
}
