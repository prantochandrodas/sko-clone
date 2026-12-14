document.addEventListener("DOMContentLoaded", () => {

    // Add a simple row highlight transition on hover for the table
    const tableRows = document.querySelectorAll('.nt-table tbody tr');

    tableRows.forEach(row => {
        row.addEventListener('mouseenter', () => {
            row.style.transition = 'background-color 0.2s ease';
        });
    });

});
