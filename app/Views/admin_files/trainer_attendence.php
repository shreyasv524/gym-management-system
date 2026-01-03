<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - FitFlow Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href=<?= base_url('admin_styles/style.css')?>>
</head>

<body>
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-dumbbell"></i> FitFlow</div>
        <ul class="nav-links">
            <li class="nav-item"><a href=<?=base_url('/admin_dashboard')?> class="nav-link"><i class="fa-solid fa-grid-2"></i> Dashboard</a>
            </li>
            <li class="nav-item"><a href=<?=base_url('/trainer')?> class="nav-link"><i class="fa-solid fa-user-ninja"></i>
                    Trainers</a></li>
            <li class="nav-item"><a href=<?=base_url('/member')?> class="nav-link"><i class="fa-solid fa-users"></i> Members</a>
            </li>
            <li class="nav-item"><a href=<?=base_url('/trainer_attendence')?> class="nav-link active"><i
                        class="fa-solid fa-calendar-check"></i> Attendance</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <h1 class="page-title">Trainer Attendance</h1>
            <div class="user-profile">
                <div class="avatar">A</div><span><?= esc($adminName) ?></span>
            </div>
        </header>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Attendance Log</h2>
                <button onclick="document.getElementById('markAttendanceForm').style.display='block'"
                    style="background:var(--primary-color); color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">
                    <i class="fa-solid fa-plus"></i> Mark Attendance
                </button>
            </div>

            <!-- Mark Attendance Form (Hidden by default) -->
            <div id="markAttendanceForm" style="display:none; padding: 20px; border-bottom: 1px solid #eee;">
                <form action="<?= base_url('/mark_attendance') ?>" method="post" style="display:grid; gap:15px; grid-template-columns: 1fr 1fr; max-width: 800px;">
                    <select name="trainer_id" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                        <option value="">Select Trainer</option>
                        <?php foreach($trainers as $trainer): ?>
                            <option value="<?= $trainer['trainer_id'] ?>"><?= esc($trainer['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="date" name="date" value="<?= date('Y-m-d') ?>" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <select name="status" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                        <option value="Leave">Leave</option>
                    </select>
                    <input type="time" name="check_in_time" placeholder="Check In Time" style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="time" name="check_out_time" placeholder="Check Out Time" style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    
                    <div style="grid-column: span 2;">
                        <button type="submit" style="background:#10b981; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer;">Save Attendance</button>
                        <button type="button" onclick="document.getElementById('markAttendanceForm').style.display='none'" style="background:#ef4444; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer; margin-left:10px;">Cancel</button>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Trainer Name</th>
                            <th>Date</th>
                            <th>Check-in Time</th>
                            <th>Check-out Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($attendance)): ?>
                            <?php foreach($attendance as $record): ?>
                            <tr>
                                <td><?= esc($record['full_name']) ?></td>
                                <td><?= esc($record['date']) ?></td>
                                <td><?= esc($record['check_in_time']) ?></td>
                                <td><?= esc($record['check_out_time']) ?: '--' ?></td>
                                <td>
                                    <?php 
                                        $statusClass = 'status-active'; // Default
                                        if($record['status'] == 'Absent') $statusClass = 'status-inactive';
                                        if($record['status'] == 'Leave') $statusClass = 'status-warning'; // Assuming CSS exists or default to something
                                    ?>
                                    <span class="status-badge <?= $statusClass ?>"><?= esc($record['status']) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align:center;">No attendance records found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>

</html>