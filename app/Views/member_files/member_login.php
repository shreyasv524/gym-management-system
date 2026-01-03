<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FitFlow Member</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href=<?=base_url('member_styles\style.css')?>>
</head>

<body>
    <div class="auth-container">
        <div class="auth-box">
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Enter your details to access your account</p>

            <?php if(session()->getFlashdata('error')): ?>
                <div style="background:#fef2f2; color:#b91c1c; padding:10px; border-radius:8px; margin-bottom:15px; font-size:14px;">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action=<?=base_url('/member_auth')?> method="post">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-input" placeholder="john@example.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-primary">Sign In</button>
            </form>

            <p style="text-align:center; margin-top:20px; font-size:14px; color:#64748b;">
                Don't have an account? <a href=<?=base_url('/member_register')?>
                    style="color:var(--primary-color); text-decoration:none; font-weight:600;">Register</a>
            </p>
        </div>
    </div>
</body>

</html>