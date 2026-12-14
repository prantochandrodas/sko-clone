'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('roleForm');
    if (!form) {
        return;
    }

    const permissions = [...form.querySelectorAll('[data-role-permission]')];
    const groups = [...form.querySelectorAll('[data-role-group]')];
    const search = document.getElementById('rolePermissionSearch');
    const name = document.getElementById('roleName');
    const preview = document.getElementById('roleNamePreview');

    function updateCounts() {
        const selected = permissions.filter((permission) => permission.checked).length;
        document.getElementById('roleSelectedCount').textContent = String(selected);
        document.getElementById('rolePermissionProgress').value = selected;

        groups.forEach((group) => {
            const items = [...group.querySelectorAll('[data-role-permission]')];
            const count = items.filter((permission) => permission.checked).length;
            const toggle = group.querySelector('[data-group-toggle]');
            group.querySelector('[data-group-count]').textContent = count + ' / ' + items.length;
            toggle.checked = count === items.length && items.length > 0;
            toggle.indeterminate = count > 0 && count < items.length;
        });
        document.getElementById('clearAllPermissions').disabled = selected === 0;
        document.getElementById('selectAllPermissions').disabled = selected === permissions.length;
    }

    form.querySelectorAll('[data-role-tools]').forEach((element) => { element.hidden = false; });

    document.getElementById('selectAllPermissions').addEventListener('click', () => {
        permissions.forEach((permission) => { permission.checked = true; });
        updateCounts();
    });
    document.getElementById('clearAllPermissions').addEventListener('click', () => {
        permissions.forEach((permission) => { permission.checked = false; });
        updateCounts();
    });
    groups.forEach((group) => {
        group.querySelector('[data-group-toggle]').addEventListener('change', (event) => {
            group.querySelectorAll('[data-role-permission]').forEach((permission) => {
                permission.checked = event.target.checked;
            });
            updateCounts();
        });
    });
    permissions.forEach((permission) => permission.addEventListener('change', updateCounts));
    search.addEventListener('input', () => {
        const query = search.value.trim().toLocaleLowerCase();
        let visible = 0;
        groups.forEach((group) => {
            let groupVisible = 0;
            const groupName = group.dataset.groupName.toLocaleLowerCase();
            group.querySelectorAll('.role-permission-option').forEach((option) => {
                const matches = groupName.includes(query) || option.textContent.toLocaleLowerCase().includes(query) || option.dataset.permissionKey.toLocaleLowerCase().includes(query);
                option.hidden = !matches;
                if (matches) {
                    groupVisible++;
                }
            });
            group.hidden = groupVisible === 0;
            visible += groupVisible;
        });
        document.getElementById('rolePermissionEmpty').hidden = visible > 0 || permissions.length === 0;
    });
    name.addEventListener('input', () => {
        preview.textContent = name.value.trim() || 'ভূমিকার নাম';
    });
    updateCounts();
});

