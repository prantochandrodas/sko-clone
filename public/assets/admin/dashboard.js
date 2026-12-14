document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart === 'undefined') {
        return;
    }

    Chart.defaults.font.family = 'Hind Siliguri';
    Chart.defaults.color = '#242b3e';

    const locale = window.appLocale === 'en' ? 'en-US' : 'bn-BD';
    const growth = document.getElementById('growthChart');

    if (growth) {
        const context = growth.getContext('2d');
        const fill = context.createLinearGradient(0, 0, 0, 180);
        fill.addColorStop(0, 'rgba(0,178,89,.34)');
        fill.addColorStop(1, 'rgba(0,178,89,.03)');

        new Chart(context, {
            type: 'line',
            data: {
                labels: JSON.parse(growth.dataset.labels || '[]').map((date) => new Intl.DateTimeFormat(locale, { month: 'short', year: '2-digit', timeZone: 'UTC' }).format(new Date(`${date}T00:00:00Z`))),
                datasets: [{
                    data: JSON.parse(growth.dataset.values || '[]'),
                    borderColor: '#0051e8',
                    backgroundColor: fill,
                    fill: true,
                    tension: .28,
                    pointRadius: 3.7,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#0051e8',
                    pointBorderWidth: 2.6,
                    borderWidth: 3,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11, weight: 'bold' } } },
                    y: { beginAtZero: true, ticks: { precision: 0, callback: (value) => Number(value).toLocaleString(locale) }, grid: { color: '#d6dbe5', borderDash: [3, 3] } },
                },
            },
        });
    }

    const status = document.getElementById('statusChart');

    if (status) {
        new Chart(status, {
            type: 'doughnut',
            data: {
                labels: JSON.parse(status.dataset.labels || '[]'),
                datasets: [{
                    data: JSON.parse(status.dataset.values || '[]'),
                    backgroundColor: ['#009c12', '#0067f6', '#ff8500', '#ff222b'],
                    borderColor: '#fff',
                    borderWidth: 2,
                    hoverOffset: 5,
                }],
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false } } },
        });
    }
});