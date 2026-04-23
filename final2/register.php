<?php
include("db.php");
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if user exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Username already taken!";
    } else {
        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php?msg=registered");
            exit();
        } else {
            $message = "Registration failed: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>ABC Hospital - Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width:400px; margin: 100px auto;">
        <h2>Patient Registration</h2>
        <?php if($message) echo "<p style='color:red'>$message</p>"; ?>
        <form method="POST">
            Username: <input type="text" name="username" required><br><br>
            Password: <input type="password" name="password" required><br><br>
            <button type="submit" name="register">Sign Up</button>
        </form>
        <br>
        <p>Already have an account? <a href="index.php">Login here</a></p>
    </div>
</body>
</html>