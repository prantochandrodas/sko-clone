document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-icon-picker]').forEach(picker => {
        const search = picker.querySelector('.icon-picker-filter');
        const options = [...picker.querySelectorAll('.icon-picker-option')];
        const empty = picker.querySelector('[data-icon-empty]');
        const preview = picker.querySelector('[data-current-icon]');
        let selectedStyle = 'all';
        const filter = () => {
            const term = search.value.trim().toLocaleLowerCase();
            let visible = 0;
            options.forEach(option => {
                option.hidden = !option.dataset.iconSearch.includes(term) || (selectedStyle !== 'all' && option.dataset.iconStyle !== selectedStyle);
                if (!option.hidden) { visible++; }
            });
            empty.hidden = visible !== 0;
            picker.querySelector('.icon-picker-grid').scrollTop = 0;
        };
        search.addEventListener('input', filter);
        picker.querySelectorAll('[data-icon-style-filter]').forEach(button => {
            button.addEventListener('click', () => {
                selectedStyle = button.dataset.iconStyleFilter;
                picker.querySelectorAll('[data-icon-style-filter]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
                filter();
            });
        });
        search.addEventListener('keydown', event => {
            if (event.key === 'Enter') { event.preventDefault(); }
        });
        picker.addEventListener('change', event => {
            if (!event.target.matches('input[name="icon"]')) { return; }
            preview.className = event.target.dataset.iconFamily + ' ' + event.target.dataset.iconName;
            picker.querySelector('[data-current-label]').textContent = event.target.dataset.iconLabel;
        });
    });
});
