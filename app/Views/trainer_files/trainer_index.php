<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer Dashboard - FitFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href=<?=base_url('trainer_styles\style.css')?>>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-dumbbell"></i> FitFlow <span
                style="font-size:12px; margin-left:5px; color:#6b7280;">Trainer</span></div>
        <ul class="nav-links">
            <li class="nav-item"><a href=<?=base_url('/trainer_dashboard')?> class="nav-link active"><i class="fa-solid fa-grid-2"></i>
                    Dashboard</a></li>
            <li class="nav-item"><a href=<?=base_url('/trainer_member')?> class="nav-link"><i class="fa-solid fa-users"></i> My
                    Members</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_progress')?> class="nav-link"><i class="fa-solid fa-chart-line"></i> Member
                    Progress</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_task')?> class="nav-link"><i class="fa-solid fa-list-check"></i> Add
                    Tasks</a></li>
            <li class="nav-item" style="margin-top: auto; border-top: 1px solid #374151;"><a href=<?= base_url('/trainer_logout') ?> class="nav-link" style="color: #ef4444;"><i class="fa-solid fa-right-from-bracket"></i>
                    Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <h1 class="page-title">Welcome back, Coach!</h1>
            <div class="user-profile">
                <div class="avatar">T</div><span><?= esc($trainerName) ?></span>
            </div>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <div class="stat-info">
                    <h3>Assigned Members</h3>
                    <div class="value"><?= $memberCount ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#dcfce7; color:#10b981;"><i
                        class="fa-solid fa-check-double"></i></div>
                <div class="stat-info">
                    <h3>Today's Progress</h3>
                    <div class="value"><?= $taskProgress ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#e0e7ff; color:#6366f1;"><i class="fa-solid fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>Pending Tasks</h3>
                    <div class="value"><?= $pendingCount ?></div>
                </div>
            </div>
        </section>

        <!-- Member Report Graph -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Member Progress Report</h2>
            </div>
            <div style="padding: 20px; height: 400px;">
                <canvas id="memberReportChart"></canvas>
            </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('memberReportChart').getContext('2d');
            
            // Prepare Data from PHP
            const members = <?= json_encode(array_column($memberStats, 'full_name')) ?>;
            const completed = <?= json_encode(array_column($memberStats, 'completed')) ?>;
            const pending = <?= json_encode(array_column($memberStats, 'pending')) ?>;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: members,
                    datasets: [
                        {
                            label: 'Completed Tasks',
                            data: completed,
                            backgroundColor: '#10b981',
                            borderRadius: 6,
                        },
                        {
                            label: 'Pending Tasks',
                            data: pending,
                            backgroundColor: '#fbbf24',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>

</html>