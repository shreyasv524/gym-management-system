<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Progress - Trainer Panel</title>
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
            <li class="nav-item"><a href=<?=base_url('/trainer_dashboard')?> class="nav-link"><i class="fa-solid fa-grid-2"></i> Dashboard</a>
            </li>
            <li class="nav-item"><a href=<?=base_url('/trainer_member')?> class="nav-link"><i class="fa-solid fa-users"></i> My
                    Members</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_progress')?> class="nav-link active"><i class="fa-solid fa-chart-line"></i>
                    Member Progress</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_task')?> class="nav-link"><i class="fa-solid fa-list-check"></i> Add
                    Tasks</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <h1 class="page-title">Monitor Progress</h1>
            <div class="user-profile">
                <div class="avatar">T</div><span><?= esc($trainerName) ?></span>
            </div>
        </header>

        <!-- Member Selector -->
        <div style="margin-bottom:24px;">
            <select onchange="if(this.value) window.location.href='<?= base_url('/member_progress') ?>?id='+this.value" 
                    style="padding:10px; border-radius:8px; border:1px solid #e5e7eb; width:200px; font-size:16px;">
                <option value="">Select Member</option>
                <?php if(!empty($allMembers)): ?>
                    <?php foreach($allMembers as $m): ?>
                        <option value="<?= $m['member_id'] ?>" <?= (isset($selectedMember) && $selectedMember['member_id'] == $m['member_id']) ? 'selected' : '' ?>>
                            <?= esc($m['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="dashboard-grid" style="display:grid; grid-template-columns: 2fr 1fr; gap:24px;">
            <!-- Weight Chart -->
            <!-- Task Bar Graph -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Task Progress</h2>
                </div>
                <div style="height:300px;">
                    <canvas id="taskChart"></canvas>
                </div>
            </div>

            <!-- Stats -->
            <div class="card">
                <?php if($selectedMember): ?>
                    <h2 class="card-title" style="margin-bottom:20px;">Current Stats: <?= esc($selectedMember['full_name']) ?></h2>
                    <div style="margin-bottom:16px;">
                        <div style="font-size:14px; color:gray;">Current Weight</div>
                        <div style="font-size:24px; font-weight:700;"><?= esc($selectedMember['weight_kg']) ?> kg</div>
                    </div>
                    <div style="margin-bottom:16px;">
                        <div style="font-size:14px; color:gray;">BMI</div>
                        <div style="font-size:24px; font-weight:700;"><?= esc($bmi) ?></div>
                    </div>
                    <div style="margin-bottom:16px;">
                        <div style="font-size:14px; color:gray;">Fitness Goal</div>
                        <div style="font-size:24px; font-weight:700; font-size:18px;"><?= esc($selectedMember['fitness_goal']) ?></div>
                    </div>
                <?php else: ?>
                    <div style="padding:20px; text-align:center; color:gray;">Please select a member to view stats.</div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        const ctx = document.getElementById('taskChart').getContext('2d');
        const completed = <?= $selectedMember ? $completedTasks : 0 ?>;
        const pending = <?= $selectedMember ? $pendingTasks : 0 ?>;

        const taskChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Completed', 'Pending'],
                datasets: [{
                    label: 'Tasks',
                    data: [completed, pending],
                    backgroundColor: ['#10b981', '#fbbf24'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>

</html>