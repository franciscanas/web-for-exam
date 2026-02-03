<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form class="form" method="POST" action="php/login_process.php">
    <h2>Welcome Back!</h2>

    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button class="btn">Login</button>
    <p>Don’t have an account? <a href="signup.php">Sign Up</a></p>
    <p>Login as Admin <a href="adminlogin.php">admin</a></p>
</form>

</body>
</html>
