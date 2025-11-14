<?php
include('db.php');
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        header("Location: welcome.php");
    } else {
        echo "<div class='container'><p>❌ Invalid username or password!</p></div>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Login</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Enter Username" required><br>
    <input type="password" name="password" placeholder="Enter Password" required><br>
    <button type="submit" name="login">Login</button>
  </form>
  <p>Don’t have an account? <a href="register.php">Register here</a></p>
</div>
