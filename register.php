<?php
include('db.php');

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<div class='container'><p>✅ Registration successful! <a href='login.php'>Login here</a></p></div>";
    } else {
        echo "<div class='container'><p>Error: " . mysqli_error($conn) . "</p></div>";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
  <h2>Register</h2>
  <form method="POST">
    <input type="text" name="username" placeholder="Enter Username" required><br>
    <input type="password" name="password" placeholder="Enter Password" required><br>
    <button type="submit" name="register">Register</button>
  </form>
  <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

