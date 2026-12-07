export function useNotifications() {
  const showSweetAlert = (title, message = '', icon = 'success') => {
    if (typeof Swal !== 'undefined') {
      if (Swal.isVisible()) {
        Swal.close();
      }
      return Swal.fire({
        title,
        text: message,
        icon,
        background: '#161616',
        color: '#ffffff',
        confirmButtonColor: '#FF6B00',
        confirmButtonText: 'Entendido',
        showClass: { popup: '' },
        hideClass: { popup: '' },
        customClass: {
          popup: 'rounded-2xl border border-[#2E2E2E] shadow-2xl'
        }
      });
    }
    return Promise.resolve();
  };

  const notifySuccess = (title, message = '') => showSweetAlert(title, message, 'success');
  const notifyError = (title, message = '') => showSweetAlert(title, message, 'error');
  const notifyInfo = (title, message = '') => showSweetAlert(title, message, 'info');

  const notifyToast = (title, icon = 'success') => {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon,
        title,
        showConfirmButton: false,
        timer: 2600,
        timerProgressBar: true,
        background: '#181818',
        color: '#ffffff'
      });
    }
  };

  const confirmAction = async (title, text, confirmText = 'Sí, continuar', icon = 'warning') => {
    if (typeof Swal !== 'undefined') {
      const res = await Swal.fire({
        title,
        text,
        icon,
        showCancelButton: true,
        confirmButtonColor: '#FF6B00',
        cancelButtonColor: '#2A2A2A',
        confirmButtonText: confirmText,
        cancelButtonText: 'Cancelar',
        background: '#161616',
        color: '#ffffff'
      });
      return !!res.isConfirmed;
    }
    return true;
  };

  return {
    showSweetAlert,
    notifySuccess,
    notifyError,
    notifyInfo,
    notifyToast,
    confirmAction
  };
}
