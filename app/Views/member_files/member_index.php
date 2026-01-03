<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - FitFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href=<?=base_url('member_styles\style.css')?>>
</head>

<body>
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-heart-pulse"></i> FitFlow</div>
        <ul class="nav-links">
            <li class="nav-item"><a href=<?=base_url('/member_dashboard')?> class="nav-link active"><i class="fa-solid fa-list-check"></i>
                    Daily Tasks</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_profile')?> class="nav-link"><i class="fa-solid fa-user-gear"></i> My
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
            <h1 class="page-title">Today's Goals</h1>
            <div class="user-profile">
                <div class="avatar"><?= strtoupper(substr($memberName ?? 'M', 0, 1)) ?></div><span><?= esc($memberName ?? 'Member') ?></span>
            </div>
        </header>

        <div class="card">
            <h2 style="font-size:18px; font-weight:600; margin-bottom:20px;">Your Fitness Checklist for Today</h2>

            <?php if(!empty($todaysTasks)): ?>
                <?php foreach($todaysTasks as $task): ?>
                <div class="task-item <?= $task['is_completed'] ? 'task-completed' : '' ?>">
                    <input type="checkbox" class="task-checkbox" data-id="<?= $task['task_id'] ?>" <?= $task['is_completed'] ? 'checked' : '' ?>>
                    <div class="task-content" style="margin-left:16px;">
                        <label class="task-title" style="font-weight:600; display:block;"><?= esc($task['description']) ?></label>
                        <p style="font-size:13px; color:var(--text-secondary);"><?= esc($task['task_type']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align:center; padding:30px; color:#666;">
                    <p>No tasks assigned for today. Enjoy your rest day!</p>
                </div>
            <?php endif; ?>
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

        // AJAX for Task Completion
        const checkboxes = document.querySelectorAll('.task-checkbox');
        checkboxes.forEach(box => {
            box.addEventListener('change', async (e) => {
                const taskId = e.target.getAttribute('data-id');
                const isCompleted = e.target.checked ? 1 : 0;
                const parent = e.target.closest('.task-item');

                try {
                    const response = await fetch('<?= base_url('/update_task_status') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            taskId: taskId,
                            isCompleted: isCompleted
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        if (isCompleted) {
                            parent.classList.add('task-completed');
                        } else {
                            parent.classList.remove('task-completed');
                        }
                    } else {
                        alert('Failed to update task: ' + (data.message || 'Unknown error'));
                        e.target.checked = !isCompleted; // Revert checkbox
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred while updating the task.');
                    e.target.checked = !isCompleted; // Revert checkbox
                }
            });
        });
    </script>
</body>

</html>