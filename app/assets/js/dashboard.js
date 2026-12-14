/**
 * Graphiques du tableau de bord (Chart.js).
 * Les données sont chargées depuis /admin/api/stats.php
 */
document.addEventListener('DOMContentLoaded', async () => {
    if (typeof Chart === 'undefined') {
        document.querySelectorAll('.chart-box').forEach(box => {
            box.innerHTML = '<div class="empty">Graphique indisponible (connexion internet requise pour Chart.js).</div>';
        });
        return;
    }

    const COLORS = {
        en_attente: '#f0a92e',
        acceptee: '#0f9d6b',
        refusee: '#d23b3b',
        primary: '#2445d6',
    };

    Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
    Chart.defaults.color = '#6b7280';

    let data;
    try {
        const response = await fetch('/admin/api/stats.php', { credentials: 'same-origin' });
        if (!response.ok) throw new Error(response.statusText);
        data = await response.json();
    } catch (error) {
        console.error('Statistiques indisponibles', error);
        return;
    }

    // Demandes par type, empilées par statut
    new Chart(document.getElementById('chart-types'), {
        type: 'bar',
        data: {
            labels: data.types.map(t => t.label),
            datasets: [
                { label: 'En attente', data: data.types.map(t => t.en_attente), backgroundColor: COLORS.en_attente, borderRadius: 6 },
                { label: 'Acceptées', data: data.types.map(t => t.acceptee), backgroundColor: COLORS.acceptee, borderRadius: 6 },
                { label: 'Refusées', data: data.types.map(t => t.refusee), backgroundColor: COLORS.refusee, borderRadius: 6 },
            ],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                x: { stacked: true, grid: { display: false } },
                y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } },
            },
            plugins: { legend: { position: 'bottom' } },
        },
    });
});
