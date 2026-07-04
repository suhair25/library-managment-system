/**
 * Dashboard Chart.js initialization
 */
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined' || !window.dashboardData) return;

    const data = window.dashboardData;

    // Monthly borrowing activity - bar chart
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx) {
        const labels = data.monthly.map(function (m) { return m.month; });
        const counts = data.monthly.map(function (m) { return parseInt(m.count, 10); });

        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Borrowings',
                    data: counts,
                    backgroundColor: 'rgba(78, 115, 223, 0.8)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    }

    // Inventory status - doughnut chart
    const inventoryCtx = document.getElementById('inventoryChart');
    if (inventoryCtx && data.inventory) {
        new Chart(inventoryCtx, {
            type: 'doughnut',
            data: {
                labels: ['Available', 'Borrowed', 'Reserved'],
                datasets: [{
                    data: [
                        parseInt(data.inventory.available, 10) || 0,
                        parseInt(data.inventory.borrowed, 10) || 0,
                        parseInt(data.inventory.reserved, 10) || 0
                    ],
                    backgroundColor: ['#1cc88a', '#4e73df', '#f6c23e']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    // Most borrowed books - horizontal bar chart
    const mostCtx = document.getElementById('mostBorrowedChart');
    if (mostCtx && data.mostBorrowed.length) {
        new Chart(mostCtx, {
            type: 'bar',
            data: {
                labels: data.mostBorrowed.map(function (b) {
                    return b.title.length > 25 ? b.title.substring(0, 25) + '...' : b.title;
                }),
                datasets: [{
                    label: 'Times Borrowed',
                    data: data.mostBorrowed.map(function (b) { return parseInt(b.borrow_count, 10); }),
                    backgroundColor: 'rgba(28, 200, 138, 0.8)',
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }
});
