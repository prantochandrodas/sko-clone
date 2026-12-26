(() => {
    const form = document.getElementById('createUserForm');
    if (!form) { return; }
    const pickers = [...form.querySelectorAll('[data-picker]')];
    const rows = picker => [...picker.querySelectorAll('[data-item]')];
    const inputs = picker => rows(picker).map(row => row.querySelector('input'));
    // Several committee boxes share one field
    const selected = () => pickers.reduce((data, picker) => {
        const field = picker.dataset.field;
        data[field] = [...(data[field] ?? []), ...inputs(picker).filter(input => input.checked).map(input => input.value)];
        return data;
    }, {});
    // Checked rows move to the top; the rest keep their original order
    const sortRows = picker => {
        const list = rows(picker);
        list.forEach((row, index) => { row.dataset.order ??= index; });
        const focused = document.activeElement;
        const box = picker.querySelector('[data-options]');
        [...list]
            .sort((a, b) => b.querySelector('input').checked - a.querySelector('input').checked || a.dataset.order - b.dataset.order)
            .forEach(row => box.append(row));
        if (focused !== document.activeElement) { focused.focus({ preventScroll: true }); }
    };
    const refresh = picker => {
        const search = picker.querySelector('[data-picker-search]').value.trim().toLocaleLowerCase();
        const organizations = [...form.querySelectorAll('[data-picker=organizations] [data-item] input:checked')].map(input => input.value);
        rows(picker).forEach(row => {
            const organization = row.dataset.organizationId;
            const outside = Boolean(organization) && organizations.length > 0 && !organizations.includes(organization);
            if (outside) { row.querySelector('input').checked = false; }
            row.hidden = outside || !row.textContent.toLocaleLowerCase().includes(search);
        });
        sortRows(picker);
        picker.querySelector('[data-selection-count]').textContent = inputs(picker).filter(input => input.checked).length;
        const shown = rows(picker).filter(row => !row.hidden).map(row => row.querySelector('input'));
        const count = shown.filter(input => input.checked).length;
        const all = picker.querySelector('[data-select-all]');
        all.checked = shown.length > 0 && count === shown.length;
        all.indeterminate = count > 0 && count < shown.length;
        all.disabled = shown.length === 0 || form.querySelector('[name=access_scope]:checked')?.value === 'all';
    };
    const scope = () => {
        const superadmin = !!form.querySelector('[data-role][value=superadmin]:checked');
        const notice = document.getElementById('superadminAccessNotice');
        if (notice) { notice.hidden = !superadmin; }
        const limited = form.querySelector('[name=access_scope][value=selected]');
        if (limited) { limited.disabled = superadmin; }
        if (superadmin) { form.querySelector('[name=access_scope][value=all]').checked = true; }
        const assignments = document.getElementById('scopeAssignments');
        if (!assignments) { return; }
        const all = form.querySelector('[name=access_scope]:checked').value === 'all';
        assignments.hidden = all;
        assignments.querySelectorAll('input,select,button').forEach(input => { input.disabled = all; });
        pickers.forEach(refresh);
    };
    // Choosing a committee also chooses its organization and the committees below it
    const cascade = chosen => chosen.forEach(row => {
        const picker = row.closest('[data-picker]');
        if (!picker.dataset.levelId) { return; }
        const organization = row.dataset.organizationId;
        const owner = form.querySelector(`[data-picker=organizations] [data-item] input[value="${organization}"]`);
        if (owner) { owner.checked = true; }
        const area = row.dataset.area;
        // Unknown area below the top level: selecting would grant other areas too
        if (!area && picker.dataset.top !== '1') { return; }
        const below = picker.dataset.subordinates.split(',');
        pickers.filter(other => below.includes(other.dataset.levelId)).forEach(other => rows(other).forEach(child => {
            if (child.dataset.organizationId === organization && (!area || child.dataset.areas.split(' ').includes(area))) {
                child.querySelector('input').checked = true;
            }
        }));
    });
    let pending;
    const loadUnits = async () => {
        const picker = form.querySelector('[data-picker=units]');
        if (!picker || form.querySelector('[name=access_scope]:checked')?.value === 'all') { return; }
        pending?.abort();
        const request = pending = new AbortController();
        picker.setAttribute('aria-busy', 'true'); document.getElementById('saveUser').disabled = true;
        try {
            const response = await fetch(form.dataset.unitUrl, {method:'POST', signal:request.signal, headers:{'Content-Type':'application/json', Accept:'application/json', 'X-CSRF-TOKEN':form.elements._token.value}, body:JSON.stringify(selected())});
            if (!response.ok) {
                const error = await response.json().catch(() => ({}));
                throw new Error(Object.values(error.errors ?? {}).flat()[0] || window.ui('Unable to load units'));
            }
            picker.querySelector('[data-options]').innerHTML = await response.text(); refresh(picker);
        } catch (error) {
            if (error.name !== 'AbortError') { window.appNotify.error(error.message); }
        } finally {
            if (!request.signal.aborted) { picker.removeAttribute('aria-busy'); document.getElementById('saveUser').disabled = false; }
        }
    };
    form.addEventListener('input', event => { if (event.target.matches('[data-picker-search]')) { refresh(event.target.closest('[data-picker]')); } });
    form.addEventListener('click', event => { if (event.target.closest('[data-load-units]')) { loadUnits(); } });
    form.addEventListener('change', event => {
        if (event.target.matches('[name=access_scope],[data-role]')) { scope(); return; }
        const picker = event.target.closest('[data-picker]');
        if (!picker) { return; }
        if (!event.target.matches('[data-select-all],[data-selection-mode]') && !event.target.closest('[data-item]')) { return; }
        const mode = picker.querySelector('[data-selection-mode]');
        if (event.target.matches('[data-select-all]')) {
            if (mode) { mode.value = 'multiple'; } rows(picker).filter(row => !row.hidden).forEach(row => { row.querySelector('input').checked = event.target.checked; });
        } else if (mode?.value === 'single') {
            const keep = event.target.closest('[data-item]') ? event.target : inputs(picker).find(input => input.checked);
            inputs(picker).forEach(input => { if (input !== keep) { input.checked = false; } });
        }
        if (event.target.checked) {
            if (event.target.matches('[data-select-all]')) { cascade(rows(picker).filter(row => !row.hidden)); }
            else if (event.target.closest('[data-item]')) { cascade([event.target.closest('[data-item]')]); }
        }
        pickers.forEach(refresh);
        if (picker.dataset.picker !== 'units') { loadUnits(); }
    });
    form.addEventListener('submit', () => {
        form.querySelectorAll('[data-assignment-payload]').forEach(input => input.remove());
        for (const [field, identifiers] of Object.entries(selected())) {
            const input = document.createElement('input'); input.type = 'hidden'; input.name = field; input.value = JSON.stringify(identifiers); input.setAttribute('data-assignment-payload', ''); form.append(input);
        }
        pickers.forEach(picker => inputs(picker).forEach(input => { input.disabled = true; }));
    });
    let photoUrl;
    form.elements.photo.addEventListener('change', event => {
        if (!event.target.files[0]) { return; }
        if (photoUrl) { URL.revokeObjectURL(photoUrl); }
        const image = document.getElementById('photoPreview'); image.src = photoUrl = URL.createObjectURL(event.target.files[0]); image.hidden = false;
    });
    scope();
})();
