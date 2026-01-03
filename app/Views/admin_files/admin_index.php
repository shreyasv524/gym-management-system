<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FitFlow Gym</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href=<?=base_url('admin_styles/style.css')?>>
    
    <!-- Pass PHP data to JS -->
    <script>
        window.chartData = <?= json_encode($monthlyCounts) ?>;
    </script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <i class="fa-solid fa-dumbbell"></i> FitFlow
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href=<?= base_url('/admin_dashboard')?> class="nav-link active">
                    <i class="fa-solid fa-grid-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href=<?= base_url('/trainer')?>  class="nav-link">
                    <i class="fa-solid fa-user-ninja"></i> Trainers
                </a>
            </li>
            <li class="nav-item">
                <a href=<?= base_url('/member')?> class="nav-link">
                    <i class="fa-solid fa-users"></i> Members
                </a>
            </li>
            <li class="nav-item">
                <a href=<?=base_url('/trainer_attendence')?> class="nav-link">
                    <i class="fa-solid fa-calendar-check"></i> Attendance
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <header class="top-bar">
            <!-- Mobile Toggle -->
            <button id="menu-toggle" style="background:none; border:none; font-size:24px; cursor:pointer; display:none;">
                <i class="fa-solid fa-bars"></i>
            </button>
            
            <h1 class="page-title">Dashboard</h1>
            
            <div class="user-profile">
                <div class="avatar"><?= substr(esc($adminName ?? 'A'), 0, 1) ?></div>
                <div style="display:flex; flex-direction:column; align-items:flex-end;">
                    <span><?= esc($adminName ?? 'Admin') ?></span>
                    <a href="<?= base_url('/logout') ?>" style="font-size:12px; color:#ef4444; text-decoration:none;">Logout</a>
                </div>
            </div>
        </header>

        <!-- Stats Grid -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon members">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Members</h3>
                    <div class="value"><?= $memberCount ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon trainers">
                    <i class="fa-solid fa-user-ninja"></i>
                </div>
                <div class="stat-info">
                    <h3>Active Trainers</h3>
                    <div class="value"><?= $trainerCount ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon attendance">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Daily Check-ins</h3>
                    <div class="value"><?= $attendanceCount ?></div>
                </div>
            </div>
        </section>

        <!-- Dashboard Grid (Charts & Recent) -->
        <section class="dashboard-grid">
            <!-- Main Chart -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Member Growth (New Joins)</h2>
                </div>
                <canvas id="revenueChart"></canvas>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Members</h2>
                </div>
                <div class="activity-list">
                    <?php if(!empty($recentActivity)): ?>
                        <?php foreach($recentActivity as $member): ?>
                        <div style="display:flex; gap:12px; margin-bottom:16px; align-items:center;">
                            <div style="width:32px; height:32px; background:#e0e7ff; color:var(--primary-color); border-radius:50%; display:flex; align-items:center; justify-content:center;">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                            <div>
                                <div style="font-weight:600; font-size:14px;"><?= esc($member['full_name']) ?></div>
                                <div style="font-size:12px; color:gray;">Joined: <?= esc($member['join_date']) ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="color:gray;">No recent activity</div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <script src=<?=base_url('admin_styles/script.js')?>></script>
</body>
</html>
