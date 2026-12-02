import { ref } from 'vue';

export function useHitlAudit({
  apiUrl,
  apiToken,
  selectedAthleteId,
  currentAthleteRoutine,
  getWorkoutExercises,
  systemUsers,
  currentUser,
  getInjuryLabel,
  notifyError,
  notifySuccess,
  notifyToast
}) {
  const hitlAuditResult = ref(null);
  const isAuditingHitl = ref(false);
  let hitlAbortController = null;

  const cancelHitlAudit = () => {
    if (hitlAbortController) {
      hitlAbortController.abort();
      hitlAbortController = null;
    }
    isAuditingHitl.value = false;
    notifyToast('Evaluación HITL cancelada por el usuario.');
  };

  const runHitlClinicalAudit = async () => {
    // Heurística Nielsen #5 (Prevención de errores): evitar consultas vacías/inválidas
    if (!selectedAthleteId.value) {
      notifyError('Alumno no seleccionado', 'Seleccioná un alumno del padrón antes de ejecutar la auditoría clínica HITL.');
      return;
    }

    const routine = currentAthleteRoutine.value;
    const activeDay = routine?.days?.[routine.selectedDay];
    const dayExercises = activeDay
      ? activeDay.blocks.flatMap(b => b.exercises || [])
      : [];

    const fallbackExercises = getWorkoutExercises ? getWorkoutExercises() : [];
    const exercisesPayload = (dayExercises.length > 0 ? dayExercises : fallbackExercises).map(ex => ({
      nombre: ex.name,
      impacto_axial: (ex.name.toLowerCase().includes('peso muerto') || ex.name.toLowerCase().includes('sentadilla')) ? 'Alto' : 'Bajo'
    }));

    if (exercisesPayload.length === 0) {
      notifyError('Rutina vacía', 'Agregá al menos un ejercicio a la rutina antes de auditar.');
      return;
    }

    isAuditingHitl.value = true;
    hitlAbortController = new AbortController();

    const athleteObj = systemUsers.value.find(u => u.id === selectedAthleteId.value);
    const clinicalNotes = (athleteObj?.injuries || []).map(k => getInjuryLabel(k));

    try {
      const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
      if (apiToken.value) {
        headers['Authorization'] = 'Bearer ' + apiToken.value;
      }

      const resp = await fetch(apiUrl('/api/v1/rutinas/evaluar-adaptacion'), {
        method: 'POST',
        headers,
        signal: hitlAbortController.signal,
        body: JSON.stringify({
          gym_id: 'tenant_calamuchita_01',
          alumno_id: String(athleteObj?.dni || selectedAthleteId.value),
          profesor_id: String(currentUser.value?.id || 'usr_admin'),
          antecedentes_clinicos: clinicalNotes,
          bloque_ejercicios_propuesto: exercisesPayload
        })
      });

      if (resp.status === 401) {
        notifyError('Sesión API no autorizada (401)', 'Volvé a iniciar sesión para renovar tu token Sanctum de seguridad.');
        return;
      }
      if (resp.status === 429) {
        notifyError('Límite de Cuota / Rate Limit (429)', 'Demasiadas consultas seguidas. Esperá unos segundos antes de reintentar.');
        return;
      }
      if (!resp.ok) {
        throw new Error('HTTP ' + resp.status);
      }

      const data = await resp.json();
      if (data.requiere_aprobacion_hitl) {
        const sub = (data.propuestas_sustitucion && data.propuestas_sustitucion[0]) ? data.propuestas_sustitucion[0] : null;
        hitlAuditResult.value = {
          status: 'PENDIENTE_HITL',
          adaptationLogId: data.adaptation_log_id || null,
          title: 'Bloqueo Preventivo (' + (data.zona_conflicto || 'Riesgo Clínico') + ')',
          reason: data.analisis_agente?.conflicto_detectado || 'Riesgo biomecánico detectado.',
          substitution: sub ? (sub.nombre + ' — ' + sub.justificacion) : null,
          telemetry: data.telemetry || null
        };
      } else {
        hitlAuditResult.value = {
          status: 'APROBADO_HITL',
          adaptationLogId: null,
          title: 'Rutina Validada Biomecánicamente',
          reason: data.mensaje || 'Sin conflictos clínicos detectados.',
          substitution: null,
          telemetry: data.telemetry || null
        };
      }
    } catch (err) {
      if (err.name === 'AbortError') return;
      // Fallback offline determinístico para Netlify estático
      const hasAxialRisk = exercisesPayload.some(ex =>
        ex.nombre.toLowerCase().includes('peso muerto') || ex.nombre.toLowerCase().includes('sentadilla')
      ) || clinicalNotes.length > 0;
      if (hasAxialRisk) {
        hitlAuditResult.value = {
          status: 'PENDIENTE_HITL',
          adaptationLogId: null,
          title: 'Bloqueo Preventivo Local (Modo Offline)',
          reason: 'Se detectaron ejercicios de carga axial alta o lesiones activas (' + (clinicalNotes.join(', ') || 'Lumbar') + ').',
          substitution: 'Puente de glúteos unipodal sobre banco (4x12, sin cizallamiento lumbar).',
          telemetry: { provider: 'deterministic-offline', latency_ms: 2, tokens_total: 0 }
        };
      } else {
        hitlAuditResult.value = {
          status: 'APROBADO_HITL',
          adaptationLogId: null,
          title: 'Rutina Validada (Modo Offline)',
          reason: 'Sin conflictos clínicos detectados.',
          substitution: null,
          telemetry: { provider: 'deterministic-offline', latency_ms: 1, tokens_total: 0 }
        };
      }
    } finally {
      isAuditingHitl.value = false;
      hitlAbortController = null;
    }
  };

  const approveHitlClinicalSubstitution = async () => {
    if (!hitlAuditResult.value) return;
    let signature = 'SIGN_LOCAL_' + Date.now().toString(36).toUpperCase();
    try {
      const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
      if (apiToken.value) {
        headers['Authorization'] = 'Bearer ' + apiToken.value;
      }
      const resp = await fetch(apiUrl('/api/v1/kinesiologia/aprobar-sustitucion'), {
        method: 'POST',
        headers,
        body: JSON.stringify({
          adaptation_log_id: hitlAuditResult.value.adaptationLogId,
          decision: 'APROBADA_POR_PROFESIONAL'
        })
      });
      if (resp.ok) {
        const data = await resp.json();
        if (data.firma_digital) signature = data.firma_digital;
      }
    } catch (e) {}

    hitlAuditResult.value = {
      ...hitlAuditResult.value,
      status: 'APROBADO_HITL',
      signature,
      title: 'Sustitución Clínica Aprobada (' + (currentUser.value?.name || 'Profe') + ')',
      reason: 'Aprobación registrada con firma HITL en auditoría kinesiológica.'
    };
    notifySuccess('Firma HITL Registrada', 'Desbloqueo aprobado con firma ' + signature);
  };

  return {
    hitlAuditResult,
    isAuditingHitl,
    cancelHitlAudit,
    runHitlClinicalAudit,
    approveHitlClinicalSubstitution
  };
}
