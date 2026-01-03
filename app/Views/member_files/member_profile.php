<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - FitFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href=<?=base_url('member_styles\style.css')?>>
</head>

<body>
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-heart-pulse"></i> FitFlow</div>
        <ul class="nav-links">
            <li class="nav-item"><a href=<?=base_url('/member_dashboard')?> class="nav-link"><i class="fa-solid fa-list-check"></i> Daily
                    Tasks</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_profile')?> class="nav-link active"><i class="fa-solid fa-user-gear"></i> My
                    Profile</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_logout')?> class="nav-link" style="color:#ef4444;"><i
                        class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <button id="menu-toggle"
                style="background:none; border:none; font-size:24px; color:var(--text-primary); cursor:pointer; margin-right:12px;">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="page-title">Profile Settings</h1>
            <div class="user-profile">
                <div class="avatar"><?= strtoupper(substr($member['full_name'] ?? 'M', 0, 1)) ?></div><span><?= esc($member['full_name'] ?? 'Member') ?></span>
            </div>
        </header>

        <div class="card" style="max-width:800px;">
            <?php if(session()->getFlashdata('success')): ?>
                <div style="background:#f0fdf4; color:#15803d; padding:10px; border-radius:8px; margin-bottom:15px; font-size:14px;">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/update_profile') ?>" method="post">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px;">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-input" value="<?= esc($member['full_name']) ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-input" value="<?= esc($member['email']) ?>" readonly
                            style="background:#f8fafc;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone_number" class="form-input" value="<?= esc($member['phone_number']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-input" value="<?= esc($member['age']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Current Weight (kg)</label>
                        <input type="number" name="weight_kg" class="form-input" value="<?= esc($member['weight_kg']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <input type="text" class="form-input" value="<?= esc($member['status'] ?? 'Active') ?>" readonly>
                    </div>
                </div>

                <div class="form-group" style="margin-top:20px;">
                    <label class="form-label">Fitness Goal</label>
                    <input type="text" name="fitness_goal" class="form-input" value="<?= esc($member['fitness_goal'] ?? 'General Fitness') ?>">
                </div>

                <div style="margin-top:32px; display:flex; gap:16px;">
                    <button type="submit" class="btn-primary"
                        style="width:auto; padding-left:32px; padding-right:32px;">Save Changes</button>
                    <button type="button"
                        style="padding:12px 24px; border:1px solid #e2e8f0; background:white; border-radius:8px; cursor:pointer; font-weight:600;">Cancel</button>
                </div>
            </form>
        </div>
    </main>
    <script>
        // Toggle Sidebar
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.querySelector('.sidebar');

        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }
    </script>
</body>

</html>