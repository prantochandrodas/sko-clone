document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart === 'undefined') {
        return;
    }

    const growth = document.getElementById('designGrowth');
    if (growth) {
        const labels = JSON.parse(growth.dataset.labels || '[]');
        const values = JSON.parse(growth.dataset.values || '[]');
        new Chart(growth, {
            type: 'line',
            data: {
                labels: labels.map((date) => new Intl.DateTimeFormat(window.appLocale === 'bn' ? 'bn-BD' : 'en-US', { month: 'short', year: '2-digit', timeZone: 'UTC' }).format(new Date(`${date}T00:00:00Z`))),
                datasets: [{ data: values, fill: true, backgroundColor: '#48d58b38', borderColor: '#0064ff', tension: .3, pointBackgroundColor: '#fff' }],
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
        });
    }

    const status = document.getElementById('designStatus');
    if (status) {
        new Chart(status, {
            type: 'doughnut',
            data: { labels: JSON.parse(status.dataset.labels || '[]'), datasets: [{ data: JSON.parse(status.dataset.values || '[]'), backgroundColor: ['#009e16', '#0065ff', '#ff9a00', '#f52c45'] }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false } } },
        });
    }
});