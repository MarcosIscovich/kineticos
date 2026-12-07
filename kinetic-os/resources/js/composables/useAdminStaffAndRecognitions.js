import { ref } from 'vue';

export function useAdminStaffAndRecognitions({
  apiUrl,
  getApiToken,
  systemUsers,
  upsertSystemUser,
  showSweetAlert,
  getAthletePosts
}) {
  // =========================================================================
  // MÓDULO 6: PADRÓN DE STAFF & PROFESORES (ABM)
  // =========================================================================
  const isNewStaffModalOpen = ref(false);
  const isSubmittingStaff = ref(false);
  const newStaffForm = ref({
    name: '',
    nickname: '',
    dni: '',
    email: '',
    phone: '',
    role: 'staff',
    shift: 'Turno Mañana (07:00 a 12:00)',
    password: ''
  });

  const staffList = ref([
    {
      id: 'usr_admin',
      name: 'Lic. Matías Quiroga',
      nickname: 'Mati',
      dni: '32100456',
      email: 'matias@enmovimiento.com',
      phone: '+54 9 3546 513159',
      role: 'admin',
      shift: 'Rotativo / Ambos Turnos',
      status: 'active'
    },
    {
      id: 'usr_staff',
      name: 'Prof. Ariadna Gómez',
      nickname: 'Ari',
      dni: '35112233',
      email: 'ariadna@enmovimiento.com',
      phone: '+54 9 3546 778899',
      role: 'staff',
      shift: 'Turno Tarde (15:00 a 22:00)',
      status: 'active'
    }
  ]);

  const openNewStaffModal = () => {
    newStaffForm.value = {
      name: '',
      nickname: '',
      dni: '',
      email: '',
      phone: '',
      role: 'staff',
      shift: 'Turno Mañana (07:00 a 12:00)',
      password: ''
    };
    isNewStaffModalOpen.value = true;
  };

  const handleCreateStaff = async () => {
    if (isSubmittingStaff.value) return;

    const staffPassword = (newStaffForm.value.password || '').trim() || 'Staff2026!';
    if (staffPassword.length < 8) {
      showSweetAlert('Contraseña corta', 'La contraseña del profesor debe tener al menos 8 caracteres.', 'error');
      return;
    }

    isSubmittingStaff.value = true;
    const token = getApiToken ? getApiToken() : '';
    try {
      if (token) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({ title: 'Guardando Profesor...', text: 'Registrando en base de datos...', allowOutsideClick: false, showClass: { popup: '' }, hideClass: { popup: '' }, background: '#181818', color: '#fff', didOpen: () => Swal.showLoading() });
        }
        try {
          const resp = await fetch(apiUrl('/api/v1/admin/staff'), {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify({
              name: newStaffForm.value.name,
              dni: newStaffForm.value.dni,
              email: newStaffForm.value.email.toLowerCase(),
              phone: newStaffForm.value.phone || '',
              role: newStaffForm.value.role,
              password: staffPassword
            })
          });
          const data = await resp.json().catch(() => ({}));
          if (!resp.ok) {
            const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : null;
            showSweetAlert('Error al registrar', firstErr || data.message || 'No se pudo registrar el profesor.', 'error');
            return;
          }
          if (data.staff) {
            const saved = upsertSystemUser(data.staff);
            staffList.value.push(saved);
            isNewStaffModalOpen.value = false;
            showSweetAlert('¡Profesor Registrado!', `Se dio de alta a ${saved.name} en la base de datos (DNI ${saved.dni}).`, 'success');
            return;
          }
        } catch (e) {
          if (typeof Swal !== 'undefined' && Swal.isVisible()) Swal.close();
          // Offline fallback below
        }
      }

      const exists = systemUsers.value.some(
        u => u.dni === newStaffForm.value.dni || u.email.toLowerCase() === newStaffForm.value.email.toLowerCase()
      );
      if (exists) {
        showSweetAlert('Datos Duplicados', 'Ya existe un usuario registrado con ese DNI o correo electrónico.', 'error');
        return;
      }

      const newStaffMember = {
        id: 'usr_' + Date.now(),
        name: newStaffForm.value.name,
        nickname: newStaffForm.value.nickname || newStaffForm.value.name.split(' ')[0],
        role: newStaffForm.value.role,
        dni: newStaffForm.value.dni,
        email: newStaffForm.value.email.toLowerCase(),
        phone: newStaffForm.value.phone || '',
        shift: newStaffForm.value.shift,
        status: 'active',
        password: staffPassword
      };

      systemUsers.value.push(newStaffMember);
      staffList.value.push(newStaffMember);

      isNewStaffModalOpen.value = false;
      showSweetAlert('¡Profesor Registrado (Solo Local)!', `Sin conexión activa al servidor: ${newStaffMember.name} quedó guardado solo en memoria local.`, 'warning');
    } finally {
      isSubmittingStaff.value = false;
    }
  };

  const toggleStaffStatus = (staff) => {
    staff.status = staff.status === 'active' ? 'suspended' : 'active';
    showSweetAlert('Estado Actualizado', `El estado de ${staff.name} ahora es: ${staff.status === 'active' ? 'Activo' : 'Suspendido'}.`, 'info');
  };

  // =========================================================================
  // MÓDULO 7: RECONOCIMIENTOS A ATLETAS (MURO PÚBLICO & ADMIN)
  // =========================================================================
  const isNewRecognitionModalOpen = ref(false);
  const newRecognitionForm = ref({
    athleteName: '',
    achievementTitle: '',
    category: 'Carrera & Trail',
    badgeLabel: '1° Puesto 21K Trail',
    achievementDate: new Date().toISOString().split('T')[0],
    imageUrl: '/images/review-felipe.jpg',
    technicalDescription: ''
  });

  const athleteRecognitions = ref([
    {
      id: 'rec-1',
      athlete_name: 'Felipe Rossi',
      achievement_title: '1° Puesto Categoría - Carrera 21K Champaquí',
      category: 'Carrera & Trail',
      badge_label: '1° Puesto 21K',
      achievement_date: '2026-11-10',
      image_url: '/images/review-felipe.jpg',
      technicalDescription: 'Gran superación en senderos de montaña gracias al bloque de fuerza de cadera y potencia en trineo.'
    },
    {
      id: 'rec-2',
      athlete_name: 'Cintia Gómez',
      achievement_title: 'Alta Médica & Retorno al Deporte tras LCA',
      category: 'Readaptación Kinesiología',
      badge_label: 'Alta Biomecánica',
      achievement_date: '2026-11-05',
      image_url: '/images/review-cintia.jpg',
      technicalDescription: '9 meses de readaptación neuromuscular progresiva sin recurrencia de dolor o inestabilidad.'
    },
    {
      id: 'rec-3',
      athlete_name: 'Ana Suárez',
      achievement_title: 'Récord Personal en Sentadilla Trasera (110 Kg)',
      category: 'Fuerza & Powerlifting',
      badge_label: 'Récord 110 Kg',
      achievement_date: '2026-10-28',
      image_url: '/images/buzo-logo.jpg',
      technicalDescription: 'Mejora de técnica en paralelismo y control excéntrico de 3 segundos.'
    }
  ]);

  const openNewRecognitionModal = () => {
    newRecognitionForm.value = {
      athleteName: '',
      achievementTitle: '',
      category: 'Carrera & Trail',
      badgeLabel: 'Podio Regional',
      achievementDate: new Date().toISOString().split('T')[0],
      imageUrl: '/images/review-felipe.jpg',
      technicalDescription: ''
    };
    isNewRecognitionModalOpen.value = true;
  };

  const handleRecognitionImageUpload = (event) => {
    const file = event.target.files && event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = (e) => {
        newRecognitionForm.value.imageUrl = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  };

  const handleCreateRecognition = () => {
    const newRec = {
      id: 'rec-' + Date.now(),
      athlete_name: newRecognitionForm.value.athleteName,
      achievement_title: newRecognitionForm.value.achievementTitle,
      category: newRecognitionForm.value.category,
      badge_label: newRecognitionForm.value.badgeLabel,
      achievement_date: newRecognitionForm.value.achievementDate,
      image_url: newRecognitionForm.value.imageUrl,
      technicalDescription: newRecognitionForm.value.technicalDescription
    };

    athleteRecognitions.value.unshift(newRec);

    const posts = getAthletePosts ? getAthletePosts() : null;
    if (posts) {
      posts.unshift({
        id: newRec.id,
        athleteName: newRec.athlete_name,
        category: newRec.category,
        achievement: newRec.achievement_title,
        date: newRec.achievement_date,
        story: newRec.technicalDescription,
        image: newRec.image_url
      });
    }

    isNewRecognitionModalOpen.value = false;
    showSweetAlert('¡Reconocimiento Publicado!', `Se publicó el logro de ${newRec.athlete_name} en el muro de atletas.`, 'success');
  };

  const removeRecognition = (id) => {
    athleteRecognitions.value = athleteRecognitions.value.filter(r => r.id !== id);
    const posts = getAthletePosts ? getAthletePosts() : null;
    if (posts) {
      const idx = posts.findIndex(p => p.id === id);
      if (idx !== -1) posts.splice(idx, 1);
    }
    showSweetAlert('Logro Eliminado', 'Se quitó el reconocimiento del panel y del muro.', 'info');
  };

  return {
    isNewStaffModalOpen,
    isSubmittingStaff,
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
    removeRecognition
  };
}
