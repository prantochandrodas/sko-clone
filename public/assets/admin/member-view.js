document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('memberViewModal');
    if (!modal || !window.bootstrap?.Modal) { return; }
    window.bootstrap.Modal.getOrCreateInstance(modal).show();
    modal.addEventListener('hidden.bs.modal', () => {
        window.history.replaceState(null, '', modal.dataset.closeUrl);
    });
});
