<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
session_start();
include("config/db.php");

$message = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FarmConnect</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="overlay">

    <div class="login-box">

        <h1>🌾 FarmConnect</h1>

        <h2>Welcome Back!</h2>

        <p>Buy fresh vegetables, fruits and grains directly from farmers.</p>

        <?php
        if($message!=""){
            echo "<p class='message'>$message</p>";
        }
        ?>

        <form method="POST">

            <input
                type="email"
                name="email"
                placeholder="Enter your Email"
                required>

            <div class="password-box">

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your Password"
                    required>

                <span class="eye" onclick="togglePassword()">👁</span>

            </div>

            <button type="submit" name="login">Login</button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

        <p>
            <a href="#">Forgot Password?</a>
        </p>

    </div>

</div>

<script>
function togglePassword() {

    var password = document.getElementById("password");

    if(password.type === "password"){
        password.type = "text";
    }else{
        password.type = "password";
    }

}
</script>

</body>
</html>