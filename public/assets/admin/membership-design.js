document.addEventListener('click', event => {
    if (event.target.closest('[data-design-print]')) { window.print(); }
});
