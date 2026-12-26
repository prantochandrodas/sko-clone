document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('member-bulk-status');
    if (!form) return;

    const all = document.getElementById('member-select-all');
    const boxes = [...document.querySelectorAll('.member-select')];
    const button = form.querySelector('button[type=submit]');

    const refresh = () => {
        const count = boxes.filter(box => box.checked).length;
        document.getElementById('member-selected-count').textContent = count;
        button.disabled = count === 0;
        all.checked = count > 0 && count === boxes.length;
        all.indeterminate = count > 0 && count < boxes.length;
    };

    all.addEventListener('change', () => {
        boxes.forEach(box => { box.checked = all.checked; });
        refresh();
    });
    boxes.forEach(box => box.addEventListener('change', refresh));

    form.addEventListener('submit', event => {
        const count = boxes.filter(box => box.checked).length;
        if (!confirm(`${count} জন সদস্যের অবস্থা পরিবর্তন করতে চান?`)) event.preventDefault();
    });

    // One member: save as soon as a new status is picked
    document.querySelectorAll('.js-member-status').forEach(select => {
        const previous = select.value;
        select.addEventListener('change', () => {
            if (confirm('এই সদস্যের অবস্থা পরিবর্তন করতে চান?')) select.form.submit();
            else select.value = previous;
        });
    });

    refresh();
});
