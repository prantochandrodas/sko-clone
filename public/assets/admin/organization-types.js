document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('organizationTypeModal');
    if (!modal || !window.bootstrap?.Modal) {
        return;
    }
    const form = document.getElementById('organizationTypeForm');
    const title = document.getElementById('organizationTypeModalTitle');
    modal.addEventListener('show.bs.modal', event => {
        const trigger = event.relatedTarget;
        if (!trigger) {
            return;
        }
        const editing = trigger.hasAttribute('data-type-record');
        const record = editing ? JSON.parse(trigger.dataset.typeRecord) : {};
        form.action = editing ? trigger.dataset.typeUpdateUrl : modal.dataset.createUrl;
        form.elements.namedItem('_method').value = editing ? 'PUT' : 'POST';
        title.textContent = editing ? modal.dataset.editTitle : modal.dataset.createTitle;
        ['name_bn', 'name_en', 'code', 'description_bn', 'description_en'].forEach(field => {
            const input = form.elements.namedItem(field);
            input.value = record[field] ?? '';
            input.removeAttribute('aria-invalid');
        });
        modal.querySelector('[data-type-errors]')?.setAttribute('hidden', '');
    });
    modal.addEventListener('shown.bs.modal', () => {
        (form.querySelector('[aria-invalid="true"]') ?? form.querySelector('input[name="name_bn"]'))?.focus();
    });
    if (modal.dataset.autoOpen === 'true') {
        window.bootstrap.Modal.getOrCreateInstance(modal).show();
    }
});
