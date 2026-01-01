
<style>
    body {
        background-color: white;
        background-image: url('../images/login_bg.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 100vh;
        width: 100%;
    }
</style>
<link rel="stylesheet" type="text/css" href="../auth/css/login.css" />

<?php if (isset($error)): ?>
    <div style="font-size: 20px; text-align: center; background-color: white; color: red;">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="login-box">
    <img src="../images/logo/or2s_black.png" class="avatar">
    <h1>Login Here</h1>
    <form action="" method="post">
        <p>Email</p>
        <input type="text" name="email" placeholder="Enter Email" required>
        <p>Password</p>
        <input type="password" name="password" placeholder="Enter Password" required>
        <input type="submit" name="submit" value="Login">
        <a href="register.php">Don't have an account? Sign Up</a>
    </form>
</div>
