<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Members - Trainer Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href=<?=base_url('trainer_styles\style.css')?>>
</head>

<body>
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-dumbbell"></i> FitFlow <span
                style="font-size:12px; margin-left:5px; color:#6b7280;">Trainer</span></div>
        <ul class="nav-links">
            <li class="nav-item"><a href=<?=base_url('/trainer_dashboard')?> class="nav-link"><i class="fa-solid fa-grid-2"></i> Dashboard</a>
            </li>
            <li class="nav-item"><a href=<?=base_url('/trainer_member')?> class="nav-link active"><i class="fa-solid fa-users"></i> My
                    Members</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_progress')?> class="nav-link"><i class="fa-solid fa-chart-line"></i> Member
                    Progress</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_task')?> class="nav-link"><i class="fa-solid fa-list-check"></i> Add
                    Tasks</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <h1 class="page-title">My Assigned Members</h1>
            <div class="user-profile">
                <div class="avatar">T</div><span><?= esc($trainerName) ?></span>
            </div>
        </header>

        <div class="card">
            <div class="status-grid"
                style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; margin-bottom:24px;">
                <!-- Can add filters here -->
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Member Name</th>
                        <th>Join Date</th>
                        <th>Goal</th>
                        <th>Progress</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($members)): ?>
                        <?php foreach($members as $member): ?>
                        <tr>
                            <td>
                                <strong><?= esc($member['full_name']) ?></strong><br>
                                <span style="font-size:12px; color:gray;">Age: <?= esc($member['age']) ?></span>
                            </td>
                            <td>
                                <span style="font-size:12px; color:gray;">Joined: <?= esc($member['join_date']) ?></span>
                            </td>
                            <td>
                                <?= esc($member['fitness_goal']) ?>
                            </td>
                            <td>
                                <div style="font-size:12px; margin-bottom:4px;">Current Wt: <?= esc($member['weight_kg']) ?>kg</div>
                                <!-- 
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width:0%;"></div>
                                </div>
                                -->
                            </td>
                            <td>
                                <a href=<?=base_url('/member_progress?id='.$member['member_id'])?>
                                    style="text-decoration:none; color:var(--primary-color); font-weight:500;">View
                                    Progress</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">No members assigned to you yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>