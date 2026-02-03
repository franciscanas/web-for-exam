<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<form class="form" method="POST" action="php/signup_process.php" onsubmit="return validatePassword()">
    <h2>Join Our Pastry Family</h2>

    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" id="pass" name="password" placeholder="Password" required>
    <input type="password" id="cpass" placeholder="Confirm Password" required>

    <button class="btn">Sign Up</button>
    <p>Already have an account? <a href="login.php">Login</a></p>
</form>

</body>
</html>
