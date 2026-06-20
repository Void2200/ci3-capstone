<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/login.css'); ?>">
</head>

<body>

<div class="background">
    <canvas id="particles"></canvas>
</div>

<div class="login-container">
    <div class="login-box">
        <h2>Welcome Back</h2>
        <p>Sign in to continue</p>

        <form method="post" action="<?= site_url('auth/login'); ?>">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">LOGIN</button>
        </form>
    </div>
</div>

<script src="<?= base_url('assets/js/login.js'); ?>"></script>

</body>
</html>