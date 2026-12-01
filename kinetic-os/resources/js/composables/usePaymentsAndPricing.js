import { ref, computed } from 'vue';
import { INITIAL_PAYMENTS } from '../data/initialPayments';

export function usePaymentsAndPricing({ systemUsers, currentUser, showSweetAlert }) {
  const paymentFilterSearch = ref('');
  const isRecordPaymentModalOpen = ref(false);
  const newPaymentForm = ref({
    userId: 'usr_luisa',
    amount: 30000,
    paymentMethod: 'Efectivo',
    periodCovered: 'Noviembre 2026',
    paymentDate: new Date().toISOString().split('T')[0],
    notes: ''
  });

  const isPricingModalOpen = ref(false);
  const selectedMemberPricing = ref({
    id: '',
    name: '',
    dni: '',
    plan: '',
    base_price: 50000,
    custom_price: 30000,
    exception_reason: '',
    due_day: 10
  });

  const paymentHistory = ref(INITIAL_PAYMENTS);

  const filteredPaymentHistory = computed(() => {
    if (!paymentFilterSearch.value || paymentFilterSearch.value.trim() === '') {
      return paymentHistory.value;
    }
    const q = paymentFilterSearch.value.toLowerCase().trim();
    return paymentHistory.value.filter(p =>
      p.user_name.toLowerCase().includes(q) ||
      p.receipt_number.toLowerCase().includes(q) ||
      p.payment_method.toLowerCase().includes(q)
    );
  });

  const openRecordPaymentModal = (member = null) => {
    if (member) {
      newPaymentForm.value.userId = member.id;
      newPaymentForm.value.amount = member.custom_price || member.base_price || 50000;
    } else {
      const firstSocio = systemUsers.value.find(u => u.role === 'socio');
      if (firstSocio) {
        newPaymentForm.value.userId = firstSocio.id;
        newPaymentForm.value.amount = firstSocio.custom_price || firstSocio.base_price || 50000;
      }
    }
    newPaymentForm.value.paymentDate = new Date().toISOString().split('T')[0];
    newPaymentForm.value.periodCovered = 'Noviembre 2026';
    newPaymentForm.value.notes = '';
    isRecordPaymentModalOpen.value = true;
  };

  const handleRecordPayment = () => {
    const socio = systemUsers.value.find(u => u.id === newPaymentForm.value.userId);
    const socioName = socio ? socio.name : 'Socio';
    const recNum = 'REC-' + Math.floor(1000 + Math.random() * 9000);

    paymentHistory.value.unshift({
      id: 'pay-' + Date.now(),
      receipt_number: recNum,
      payment_date: newPaymentForm.value.paymentDate,
      user_name: socioName,
      dni: socio ? socio.dni : '',
      period_covered: newPaymentForm.value.periodCovered,
      payment_method: newPaymentForm.value.paymentMethod,
      amount: Number(newPaymentForm.value.amount),
      received_by: currentUser.value ? currentUser.value.name : 'Administración'
    });

    if (socio) {
      socio.payment_status = 'al_dia';
    }

    isRecordPaymentModalOpen.value = false;
    showSweetAlert('¡Pago Asentado!', `Se registró el cobro de $${Number(newPaymentForm.value.amount).toLocaleString('es-AR')} para ${socioName} (${recNum}).`, 'success');
  };

  const openPricingModal = (socio) => {
    selectedMemberPricing.value = {
      id: socio.id,
      name: socio.name,
      dni: socio.dni,
      plan: socio.plan,
      base_price: socio.base_price || 50000,
      custom_price: socio.custom_price || socio.base_price || 50000,
      exception_reason: socio.exception_reason || '',
      due_day: socio.due_day || 10
    };
    isPricingModalOpen.value = true;
  };

  const handleSaveMemberPricing = () => {
    const socio = systemUsers.value.find(u => u.id === selectedMemberPricing.value.id);
    if (socio) {
      socio.custom_price = Number(selectedMemberPricing.value.custom_price);
      socio.exception_reason = selectedMemberPricing.value.exception_reason || null;
      socio.due_day = Number(selectedMemberPricing.value.due_day) || 10;
    }
    isPricingModalOpen.value = false;
    showSweetAlert('¡Tarifa Actualizada!', `Se guardó la tarifa acordada de $${Number(selectedMemberPricing.value.custom_price).toLocaleString('es-AR')} para ${selectedMemberPricing.value.name}.`, 'success');
  };

  return {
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
    handleSaveMemberPricing
  };
}
