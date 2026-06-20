<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Inventory Management System</h2>

<?php if($this->session->flashdata('error')): ?>
<p><?php echo $this->session->flashdata('error'); ?></p>
<?php endif; ?>

<form method="post" action="<?php echo site_url('auth/login'); ?>">

    <input type="text"
           name="username"
           placeholder="Username"
           required>

    <br><br>

    <input type="password"
           name="password"
           placeholder="Password"
           required>

    <br><br>

    <button type="submit">Login</button>

</form>

</body>
</html>