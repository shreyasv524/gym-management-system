// Chart Configuration
const ctx = document.getElementById('revenueChart').getContext('2d');

// Use dynamic data if available, else default
const chartData = window.chartData || [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];

const revenueChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'New Members',
            data: chartData,
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#ffffff',
            pointBorderColor: '#6366f1',
            pointBorderWidth: 2,
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    borderDash: [5, 5],
                    color: '#e5e7eb'
                },
                ticks: {
                    color: '#6b7280'
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#6b7280'
                }
            }
        }
    }
});

// Mobile Menu Toggle (Basic implementation)
const menuToggle = document.getElementById('menu-toggle');
const sidebar = document.getElementById('sidebar');

if (window.innerWidth <= 768) {
    menuToggle.style.display = 'block';
}

menuToggle.addEventListener('click', () => {
    sidebar.classList.toggle('active');
});

// Window resize handler to reset sidebar state if returning to desktop
window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        menuToggle.style.display = 'none';
        sidebar.classList.remove('active');
    } else {
        menuToggle.style.display = 'block';
    }
});
