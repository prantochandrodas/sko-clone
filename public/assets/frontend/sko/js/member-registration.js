document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('registrationForm');
    if (!form || !window.jQuery) { return; }
    const $ = window.jQuery;
    function refreshPreview() {
        const mappings = { name_bn: 'pvName', father_name: 'pvFather', institution: 'pvInstitute', index_number: 'pvIndex', current_organizational_post: 'pvOrgPost', designation_id: 'pvDesignation' };
        Object.entries(mappings).forEach(function ([name, id]) {
            const input = form.elements.namedItem(name);
            const output = document.getElementById(id);
            if (!input || !output) { return; }
            const value = input.tagName === 'SELECT' ? (input.value ? input.selectedOptions[0].text : '') : input.value.trim();
            output.textContent = value || output.dataset.default;
            output.classList.toggle('is-live', Boolean(value));
        });
        const required = Array.from(form.querySelectorAll('[required]')).filter(function (input) { return !input.disabled; });
        const complete = required.filter(function (input) { return input.type === 'checkbox' ? input.checked : Boolean(input.value); }).length;
        const percent = required.length ? Math.round(complete / required.length * 100) : 0;
        document.getElementById('regProgressText').textContent = new Intl.NumberFormat(document.documentElement.lang).format(percent) + '%';
        document.getElementById('regProgressBar').style.width = percent + '%';
    }
    form.addEventListener('input', refreshPreview);
    form.addEventListener('change', refreshPreview);
    refreshPreview();
    form.querySelectorAll('[data-file-input]').forEach(function (input) {
        input.addEventListener('change', function () {
            const label = document.getElementById(input.dataset.fileInput);
            label.textContent = input.files[0]?.name || label.dataset.empty;
        });
    });
    if (typeof window.qrcode === 'function') {
        const previewQr = window.qrcode(0, 'M');
        previewQr.addData('SKO membership registration preview');
        previewQr.make();
        document.getElementById('pvQr').innerHTML = previewQr.createSvgTag({ cellSize: 4, margin: 0, scalable: true });
    }
    const photoInput = document.getElementById('photoInput');
    let photoUrl;
    function refreshPhoto() {
        if (photoUrl) { URL.revokeObjectURL(photoUrl); }
        const photo = photoInput.files[0];
        photoUrl = photo && ['image/jpeg', 'image/png', 'image/webp'].includes(photo.type) ? URL.createObjectURL(photo) : '';
        const existingPhoto = document.getElementById('photoPreview').dataset.existing || '';
        const previewUrl = photoUrl || existingPhoto;
        document.getElementById('photoDrop').classList.toggle('has-photo', Boolean(previewUrl));
        const photoPreview = document.getElementById('photoPreview');
        if (previewUrl) { photoPreview.src = previewUrl; } else { photoPreview.removeAttribute('src'); }
        const cardPhoto = document.getElementById('pvPhoto');
        if (!cardPhoto.dataset.defaultSrc) { cardPhoto.dataset.defaultSrc = cardPhoto.src; }
        cardPhoto.src = photoUrl || cardPhoto.dataset.defaultSrc;
    }
    photoInput.addEventListener('change', refreshPhoto);
    document.getElementById('photoRemove').addEventListener('click', function () { photoInput.value = ''; refreshPhoto(); refreshPreview(); });
    document.querySelectorAll('.widget-steps .step-item').forEach(function (step) {
        step.addEventListener('click', function () {
            document.querySelectorAll('.widget-steps .step-item').forEach(function (item) { item.classList.toggle('active', item === step); });
        });
    });
    const geographyRefreshers = {};
    ['', 'permanent_'].forEach(function (prefix) {
        const fields = {};
        const options = {};
        ['division', 'district', 'metropolitan', 'upazila'].forEach(function (type) {
            fields[type] = $(form).find('[data-geography="' + type + '"][data-prefix="' + prefix + '"]');
            options[type] = fields[type].find('option').clone();
        });
        function refresh(type, parent) {
            const selected = fields[type].val();
            const parentId = fields[parent].val();
            fields[type].empty().append(options[type].filter(function () {
                return !this.value || (parentId && String(this.dataset.parentId) === String(parentId));
            }).clone());
            const available = fields[type].find('option').toArray().some(function (option) { return option.value === selected; });
            fields[type].val(available ? selected : '').prop('disabled', !parentId).trigger('change.select2');
        }
        function refreshDivision() {
            refresh('district', 'division');
            refresh('metropolitan', 'division');
            refresh('upazila', 'district');
        }
        fields.division.on('change.registration', refreshDivision);
        fields.district.on('change.registration', function () { refresh('upazila', 'district'); });
        geographyRefreshers[prefix] = refreshDivision;
        refreshDivision();
    });
    const sameAddress = document.getElementById('sameAsCurrent');
    const addressPairs = { present_village: 'permanent_village', present_post_office: 'permanent_post_office', address: 'permanent_address', division_id: 'permanent_division_id', district_id: 'permanent_district_id', metropolitan_id: 'permanent_metropolitan_id', upazila_id: 'permanent_upazila_id' };
    function syncAddress() {
        if (sameAddress.checked) {
            Object.entries(addressPairs).forEach(function ([source, destination]) {
                const target = form.elements.namedItem(destination);
                $(target).val(form.elements.namedItem(source).value).trigger(target.tagName === 'SELECT' ? 'change' : 'change.select2');
            });
        } else {
            $(form.elements.namedItem('permanent_division_id')).prop('disabled', false).trigger('change.select2');
            geographyRefreshers.permanent_();
        }
        Object.values(addressPairs).forEach(function (name) {
            const field = form.elements.namedItem(name);
            if (field.tagName === 'SELECT') {
                if (sameAddress.checked) { $(field).prop('disabled', true).trigger('change.select2'); }
            } else { field.readOnly = sameAddress.checked; }
        });
    }
    sameAddress.addEventListener('change', syncAddress);
    ['input', 'change'].forEach(function (eventName) {
        form.addEventListener(eventName, function (event) {
            if (sameAddress.checked && Object.hasOwn(addressPairs, event.target.name)) { syncAddress(); }
        });
    });
    syncAddress();
    const rows = form.querySelector('[data-membership-rows]');
    const template = document.getElementById('registration-membership-template');
    if (!rows || !template) { return; }
    let nextIndex = rows.children.length;
    form.querySelector('[data-add-membership]').addEventListener('click', function () {
        if (rows.children.length >= 50) { return; }
        const wrapper = document.createElement('div');
        wrapper.innerHTML = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        const row = wrapper.firstElementChild;
        rows.appendChild(row);
        $(row).find('select').select2({ width: '100%', language: window.skoSelect2Language });
    });
    rows.addEventListener('click', function (event) {
        const button = event.target.closest('[data-remove-membership]');
        if (!button) { return; }
        const row = button.closest('[data-membership-row]');
        $(row).find('select').select2('destroy');
        row.remove();
    });
});
