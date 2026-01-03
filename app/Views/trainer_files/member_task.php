<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks - Trainer Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href=<?=base_url('trainer_styles\style.css')?>>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const checks = document.querySelectorAll('.task-check');
            checks.forEach(check => {
                check.addEventListener('change', (e) => {
                    const text = e.target.nextElementSibling;
                    if (e.target.checked) {
                        text.classList.add('task-done');
                    } else {
                        text.classList.remove('task-done');
                    }
                });
            });
        });
    </script>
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
            <li class="nav-item"><a href=<?=base_url('/member_progress')?> class="nav-link"><i class="fa-solid fa-chart-line"></i> Member
                    Progress</a></li>
            <li class="nav-item"><a href=<?=base_url('/member_task')?> class="nav-link active"><i class="fa-solid fa-list-check"></i> Add
                    Tasks</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <h1 class="page-title">Task Management</h1>
            <div class="user-profile">
                <div class="avatar">T</div><span><?= esc($trainerName) ?></span>
            </div>
        </header>

        <!-- Member Selector -->
        <div style="margin-bottom:24px;">
            <select onchange="if(this.value) window.location.href='<?= base_url('/member_task') ?>?id='+this.value" 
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

        <div class="card">
            <?php if ($selectedMember): ?>
                <div class="card-header">
                    <h2 class="card-title">Tasks for: <?= esc($selectedMember['full_name']) ?></h2>
                    
                    <!-- Add Task Toggle/Form -->
                    <button onclick="document.getElementById('addTaskForm').style.display = document.getElementById('addTaskForm').style.display === 'none' ? 'block' : 'none'"
                        style="background:var(--primary-color); color:white; border:none; padding:8px 16px; border-radius:6px; cursor:pointer;">
                        <i class="fa-solid fa-plus"></i> Add Task
                    </button>
                </div>
                
                <!-- Add Task Form (Hidden by default) -->
                <div id="addTaskForm" style="display:none; margin-bottom:20px; padding:15px; border:1px solid #e5e7eb; border-radius:8px; background:#f9fafb;">
                    <form action="<?= base_url('/add_task') ?>" method="post">
                        <input type="hidden" name="member_id" value="<?= esc($selectedMember['member_id']) ?>">
                        
                        <div style="margin-bottom:10px;">
                            <label style="display:block; font-size:12px; color:gray; margin-bottom:4px;">Task Description</label>
                            <input type="text" name="description" placeholder="e.g. 50 Pushups" required
                                style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
                        </div>
                        
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-bottom:10px;">
                            <div>
                                <label style="display:block; font-size:12px; color:gray; margin-bottom:4px;">Date</label>
                                <input type="date" name="date" value="<?= date('Y-m-d') ?>" required
                                    style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
                            </div>
                            <div>
                                <label style="display:block; font-size:12px; color:gray; margin-bottom:4px;">Type</label>
                                <select name="type" style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
                                    <option value="Workout">Workout</option>
                                    <option value="Diet">Diet</option>
                                    <option value="Hydration">Hydration</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" 
                            style="width:100%; padding:8px; background:var(--primary-color); color:white; border:none; border-radius:6px; font-weight:600; cursor:pointer;">
                            Assign Task
                        </button>
                    </form>
                </div>

                <div class="task-list">
                    <?php if (!empty($tasks)): ?>
                        <?php foreach($tasks as $task): ?>
                        <div class="task-item">
                            <input type="checkbox" class="task-check" <?= $task['is_completed'] ? 'checked' : '' ?> disabled>
                            <div>
                                <span class="task-text <?= $task['is_completed'] ? 'task-done' : '' ?>"><?= esc($task['description']) ?></span>
                                <div style="font-size:11px; color:gray;">
                                    <?= date('M d', strtotime($task['task_date'])) ?> • <?= esc($task['task_type']) ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="padding:20px; text-align:center; color:gray;">No tasks assigned for this member.</div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                 <div style="padding:40px; text-align:center; color:gray;">
                    <i class="fa-solid fa-user-check" style="font-size:32px; margin-bottom:10px;"></i><br>
                    Please select a member to view or assign tasks.
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>