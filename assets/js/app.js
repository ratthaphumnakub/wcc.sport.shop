document.addEventListener('DOMContentLoaded', () => {
  const toastEl = document.getElementById('wccToast');
  if (toastEl) new bootstrap.Toast(toastEl).show();
});