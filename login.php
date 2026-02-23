<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Student Login</h2>
    <form method="POST" onsubmit="return validateForm();">
        <label>Email:</label>
        <input type="email" name="email" required placeholder="Email">
        <label>Password:</label>
        <input type="password" name="password" required placeholder="Password">
        <input type="submit" name="login" value="Login">
    </form>
</div>

<script src="js/script.js"></script>
</body>
</html>