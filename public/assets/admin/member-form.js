jQuery(function ($) {
    const form = $('.md-person-form');
    const parents = { district: 'division', metropolitan: 'division', upazila: 'district' };
    const prefixes = ['', 'permanent-'];
    const options = {};
    const defaults = {};
    const rows = form.find('[data-membership-rows]');
    const originalRows = rows.html();
    const template = document.getElementById('member-membership-template');
    let nextIndex = rows.find('[data-membership-row]').toArray().reduce((maximum, row) => {
        const index = Number(row.querySelector('select')?.name.match(/memberships\[(\d+)\]/)?.[1] ?? 0);
        return Math.max(maximum, index + 1);
    }, 0);
    function initializeSelects(root) {
        root.find('select').select2({ width: '100%', language: document.documentElement.lang === 'bn' ? 'bn' : 'en' });
    }
    function addMembership() {
        if (!template) { return; }
        const row = $(template.innerHTML.replaceAll('__INDEX__', String(nextIndex++)));
        rows.append(row);
        initializeSelects(row);
    }
    initializeSelects(form);
    form.on('click', '[data-add-membership]', addMembership);
    form.on('click', '[data-remove-membership]', function () {
        const row = $(this).closest('[data-membership-row]');
        row.find('select').select2('destroy');
        row.remove();
        if (!rows.children().length) { addMembership(); }
    });
    form.on('click', 'label.md-field', function (event) {
        if ($(this).find('select').length) { event.preventDefault(); }
    });
    function refresh(prefix, type, value) {
        const select = form.find('#member-' + prefix + type);
        if (!select.length) { return; }
        const parent = form.find('#member-' + prefix + parents[type]).val();
        const selected = value === undefined ? select.val() : value;
        select.empty().append(options[prefix + type].filter(function () {
            return !this.value || (parent && String(this.dataset.parentId) === String(parent));
        }).clone());
        select.val(select.find('option').toArray().some(option => option.value === selected) ? selected : '');
        select.prop('disabled', !parent).trigger('change.select2');
    }

    function refreshDivision(prefix) {
        refresh(prefix, 'district');
        refresh(prefix, 'metropolitan');
        refresh(prefix, 'upazila');
    }

    prefixes.forEach((prefix) => {
        Object.keys(parents).forEach((type) => {
            const select = form.find('#member-' + prefix + type);
            options[prefix + type] = select.find('option').clone();
            defaults[prefix + type] = select.val();
        });
        form.find('#member-' + prefix + 'division').on('change', () => refreshDivision(prefix));
        form.find('#member-' + prefix + 'district').on('change', () => refresh(prefix, 'upazila'));
        refreshDivision(prefix);
    });

    const sameAsCurrent = form.find('#member-same-as-current');
    function copyCurrentToPermanent() {
        form.find('[name="permanent_village"]').val(form.find('[name="present_village"]').val());
        form.find('[name="permanent_post_office"]').val(form.find('[name="present_post_office"]').val());
        form.find('[name="permanent_address"]').val(form.find('[name="address"]').val());
        const division = form.find('#member-division').val();
        const district = form.find('#member-district').val();
        const metropolitan = form.find('#member-metropolitan').val();
        const upazila = form.find('#member-upazila').val();
        form.find('#member-permanent-division').val(division).trigger('change.select2');
        refresh('permanent-', 'district', district);
        refresh('permanent-', 'metropolitan', metropolitan);
        refresh('permanent-', 'upazila', upazila);
    }
    sameAsCurrent.on('change', function () {
        if (this.checked) { copyCurrentToPermanent(); }
    });

    form.on('reset', function () {
        setTimeout(function () {
            if (template) {
                rows.find('select').select2('destroy');
                rows.html(originalRows);
                initializeSelects(rows);
            }
            prefixes.forEach((prefix) => {
                refresh(prefix, 'district', defaults[prefix + 'district']);
                refresh(prefix, 'metropolitan', defaults[prefix + 'metropolitan']);
                refresh(prefix, 'upazila', defaults[prefix + 'upazila']);
            });
            form.find('select').trigger('change.select2');
        }, 0);
    });
});
