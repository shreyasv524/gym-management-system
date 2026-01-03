<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - FitFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px; }
        .brand { text-align: center; margin-bottom: 2rem; color: #4f46e5; font-size: 1.5rem; font-weight: 700; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; color: #374151; font-weight: 500; }
        input { width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; background-color: #4f46e5; color: white; padding: 0.75rem; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
        button:hover { background-color: #4338ca; }
        .footer { text-align: center; margin-top: 1rem; font-size: 0.875rem; color: #6b7280; }
        .alert { padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; color: white; text-align: center; }
        .alert-error { background-color: #ef4444; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">FitFlow Admin</div>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('/auth_login') ?>" method="post">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Log In</button>
        </form>
        <div class="footer">
            Don't have an account? <a href="<?= base_url('/register') ?>" style="color: #4f46e5; text-decoration: none;">Register</a>
        </div>
    </div>
</body>
</html>
