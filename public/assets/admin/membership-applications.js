document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-application-print]').forEach(function (button) {
        button.addEventListener('click', function () { window.print(); });
    });
    const rows = Array.from(document.querySelectorAll('[data-application-row]'));
    const selectors = document.querySelectorAll('[data-select-applications]');
    function updateSelection() {
        const count = rows.filter(function (row) { return row.checked; }).length;
        document.querySelectorAll('[data-application-count]').forEach(function (element) { element.textContent = new Intl.NumberFormat(document.documentElement.lang).format(count); });
        document.querySelectorAll('[data-bulk-action]').forEach(function (button) { button.disabled = count === 0; });
        selectors.forEach(function (checkbox) { checkbox.checked = rows.length > 0 && count === rows.length; checkbox.indeterminate = count > 0 && count < rows.length; });
    }
    selectors.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () { rows.forEach(function (row) { row.checked = checkbox.checked; }); updateSelection(); });
    });
    rows.forEach(function (row) { row.addEventListener('change', updateSelection); });
    updateSelection();
});
