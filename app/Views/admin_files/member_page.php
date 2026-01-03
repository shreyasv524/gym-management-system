<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members - FitFlow Admin</title>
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
            <li class="nav-item"><a href=<?= base_url('/trainer')?> class="nav-link"><i class="fa-solid fa-user-ninja"></i>
                    Trainers</a></li>
            <li class="nav-item"><a href=<?= base_url('/member')?> class="nav-link active"><i class="fa-solid fa-users"></i>
                    Members</a></li>
            <li class="nav-item"><a href=<?=base_url('/trainer_attendence')?> class="nav-link"><i class="fa-solid fa-calendar-check"></i>
                    Attendance</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <h1 class="page-title">Member Management</h1>
            <div class="user-profile">
                <div class="avatar">A</div><span><?= esc($adminName) ?></span>
            </div>
        </header>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">All Members</h2>
                <div style="display:flex; gap:10px;">
                    <button onclick="document.getElementById('addMemberForm').style.display='block'"
                        style="background:var(--primary-color); color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:600;">
                        <i class="fa-solid fa-plus"></i> Add Member
                    </button>
                </div>
            </div>

            <!-- Add Member Form (Hidden by default) -->
            <div id="addMemberForm" style="display:none; padding: 20px; border-bottom: 1px solid #eee;">
                <form action="<?= base_url('/add_member') ?>" method="post" style="display:grid; gap:15px; grid-template-columns: 1fr 1fr; max-width: 800px;">
                    <input type="text" name="full_name" placeholder="Full Name" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="email" name="email" placeholder="Email" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="text" name="fitness_goal" placeholder="Fitness Goal" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="number" name="age" placeholder="Age" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="number" name="weight_kg" placeholder="Weight (kg)" step="0.1" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="number" name="height_cm" placeholder="Height (cm)" step="0.1" style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <input type="text" name="address" placeholder="Address" style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    
                    <select name="assigned_trainer_id" style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                        <option value="">-- Assign Trainer (Optional) --</option>
                        <?php if(!empty($trainers)): ?>
                            <?php foreach($trainers as $trainer): ?>
                                <option value="<?= $trainer['trainer_id'] ?>"><?= esc($trainer['full_name']) ?> (<?= esc($trainer['specialization']) ?>)</option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>

                    <select name="gym_package" id="gym_package" style="padding:10px; border:1px solid #ddd; border-radius:6px;" onchange="calculateAmount()">
                        <option value="">-- Select Package --</option>
                        <option value="1 Month">1 Month</option>
                        <option value="3 Months">3 Months</option>
                        <option value="6 Months">6 Months</option>
                        <option value="1 Year">1 Year</option>
                    </select>
                    
                    <input type="number" name="amount" id="amount" placeholder="Amount" readonly style="padding:10px; border:1px solid #ddd; border-radius:6px; background-color: #f9f9f9;">

                    <script>
                        function calculateAmount() {
                            const package = document.getElementById('gym_package').value;
                            const amountField = document.getElementById('amount');
                            let amount = 0;

                            switch(package) {
                                case '1 Month':
                                    amount = 1200;
                                    break;
                                case '3 Months':
                                    amount = 3000;
                                    break;
                                case '6 Months':
                                    amount = 5500;
                                    break;
                                case '1 Year':
                                    amount = 10000;
                                    break;
                                default:
                                    amount = '';
                            }
                            amountField.value = amount;
                        }
                    </script>

                    <input type="password" name="password" placeholder="Password" required style="padding:10px; border:1px solid #ddd; border-radius:6px;">
                    <div style="grid-column: span 2;">
                        <button type="submit" style="background:#10b981; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer;">Save Member</button>
                        <button type="button" onclick="document.getElementById('addMemberForm').style.display='none'" style="background:#ef4444; color:white; border:none; padding:10px 20px; border-radius:6px; cursor:pointer; margin-left:10px;">Cancel</button>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Member Name</th>
                            <th>Fitness Goal</th>
                            <th>Join Date</th>
                            <th>Status.</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($members)): ?>
                            <?php foreach($members as $member): 
                                // Calculate Expiry and Status
                                $joinDate = strtotime($member['join_date']);
                                $package = $member['gym_package'];
                                $duration = 0;
                                
                                if (strpos($package, '1 Month') !== false) $duration = 1;
                                elseif (strpos($package, '3 Months') !== false) $duration = 3;
                                elseif (strpos($package, '6 Months') !== false) $duration = 6;
                                elseif (strpos($package, '1 Year') !== false) $duration = 12;
                                
                                $expiryDate = strtotime("+$duration months", $joinDate);
                                $isExpired = time() > $expiryDate;
                                $daysRemaining = ceil(($expiryDate - time()) / (60 * 60 * 24));
                            ?>
                            <tr>
                                <td><?= esc($member['full_name']) ?></td>
                                <td><?= esc($member['fitness_goal']) ?></td>
                                <td>
                                    <?= esc($member['join_date']) ?>
                                    <div style="font-size: 0.8em; color: #666;">
                                        Pkg: <?= esc($member['gym_package'] ?: 'N/A') ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($member['gym_package']): ?>
                                        <?php if (!$isExpired): ?>
                                            <span class="status-badge status-active">Active</span>
                                            <div style="font-size: 0.8em; color: green; margin-top: 4px;">
                                                Exp: <?= date('Y-m-d', $expiryDate) ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="status-badge status-inactive" style="background:#fee2e2; color:#ef4444;">Expired</span>
                                            <div style="font-size: 0.8em; color: #ef4444; margin-top: 4px;">
                                                Exp: <?= date('Y-m-d', $expiryDate) ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="status-badge status-active">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('/delete_member/'.$member['member_id']) ?>" onclick="return confirm('Are you sure?')"
                                        style="background:none; border:none; color:var(--danger-color); cursor:pointer;">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align:center;">No members found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>

</html>