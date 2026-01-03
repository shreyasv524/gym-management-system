<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainers - FitFlow Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href=<?= base_url('admin_styles/style.css')?>>
</head>

<body>
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-dumbbell"></i> FitFlow</div>
        <ul class="nav-links">
            <li class="nav-item"><a href=<?= base_url('/admin_dashboard')?> class="nav-link"><i class="fa-solid fa-grid-2"></i> Dashboard</a>
            </li>
            <li class="nav-item"><a href="<?= base_url("/trainer")?>" class="nav-link active"><i class="fa-solid fa-user-ninja"></i>
                    Trainers</a></li>
            <li class="nav-item"><a href=<?= base_url('/member')?> class="nav-link"><i class="fa-solid fa-users"></i> Members</a>
            </li>
            <li class="nav-item"><a href=<?=base_url('/trainer_attendence')?> class="nav-link"><i class="fa-solid fa-calendar-check"></i>
                    Attendance</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <h1 class="page-title">Trainers Management</h1>
            <div class="user-profile">
                <div class="avatar">A</div><span><?= esc($adminName) ?></span>
            </div>
        </header>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">All Trainers</h2>
                <button onclick="document.getElementById('addTrainerForm').style.display='block'"
                    style="background:var(--primary-color); color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">
                    <i class="fa-solid fa-plus"></i> Add Trainer
                </button>
            </div>

            <!-- Add Trainer Form (Hidden by default) -->
            <div id="addTrainerForm" style="display:none; padding: 20px; border-bottom: 1px solid #eee;">
                <form action="<?= base_url('/add_trainer') ?>" method="post" style="display:grid; gap:15px; grid-template-columns: 1fr 1fr; max-width: 800px;">
                    <input type="text" name="full_name" placeholder="Full Name" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="email" name="email" placeholder="Email" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="text" name="specialization" placeholder="Specialization" style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="text" name="phone" placeholder="Phone Number" style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="number" name="experience_years" placeholder="Experience (Years)" style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="password" name="password" placeholder="Password" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <div style="grid-column: span 2;">
                        <button type="submit" style="background:#10b981; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer;">Save Trainer</button>
                        <button type="button" onclick="document.getElementById('addTrainerForm').style.display='none'" style="background:#ef4444; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer; margin-left:10px;">Cancel</button>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Experience</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($trainers)): ?>
                            <?php foreach($trainers as $trainer): ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <div class="avatar" style="width:32px; height:32px; font-size:12px; background:#e0e7ff; color:#4f46e5;">
                                            <?= substr($trainer['full_name'], 0, 2) ?>
                                        </div> 
                                        <?= esc($trainer['full_name']) ?>
                                    </div>
                                </td>
                                <td><?= esc($trainer['specialization']) ?></td>
                                <td><?= esc($trainer['experience_years']) ?> Years</td>
                                <td>
                                    <a href="<?= base_url('/delete_trainer/'.$trainer['trainer_id']) ?>" onclick="return confirm('Are you sure?')"
                                        style="background:none; border:none; color:var(--danger-color); cursor:pointer; margin-left:8px;">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align:center;">No trainers found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>

</html>