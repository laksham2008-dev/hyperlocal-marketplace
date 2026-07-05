<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
include("config/db.php");

$message = "";

if (isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    $password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,password,role)
            VALUES('$name','$email','$password','$role')";
if (mysqli_query($conn, $sql)) {

    header("Location: login.php");
    exit();

} else {

    echo "Error: " . mysqli_error($conn);

}
}
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Register | F-connect</title>
	<style>
		*{
			margin:0;
			padding:0;
			box-sizing:border-box;
			font-family:Arial,sans-serif;
		}

        
		body{
	background:url("../images/farm.jpg") no-repeat center center fixed;
	background-size:cover;
}

		.overlay{
			width:100%;
			min-height:100vh;
			background:rgba(0,0,0,.4);
			display:flex;
			justify-content:center;
			align-items:center;
			padding:30px;
		}

		.register-box{
			width:550px;
			background:rgba(255,255,255,.20);
			backdrop-filter:blur(15px);
			border-radius:20px;
			padding:35px;
			color:white;
			box-shadow:0 10px 30px rgba(0,0,0,.5);
		}

		.register-box h1{
			text-align:center;
			font-size:40px;
		}

		.register-box h2{
			text-align:center;
			margin:10px 0 25px;
		}
		.register-box input,
	.register-box select{
	width:100%;
	padding:14px;
	margin:10px 0;
	border:none;
	border-radius:8px;
	background:#ffffff;
	color:#000000;
	font-size:16px;
}

.register-box input::placeholder{
	color:#666;
}

        


		.register-box label{
			display:block;
			margin-top:10px;
			margin-bottom:5px;
		}
.register-box button{
	width:100%;
	padding:15px;
	background:linear-gradient(90deg,#ff9800,#ff5722);
	color:white;
	border:none;
	border-radius:30px;
	font-size:18px;
	font-weight:bold;
	cursor:pointer;
	transition:0.3s;
}

.register-box button:hover{
	transform:scale(1.03);
}
        

		.register-box p{
			text-align:center;
			margin-top:20px;
		}

		.register-box a{
			color:#ffd54f;
			text-decoration:none;
			font-weight:bold;
		}

		.register-box .message{
			text-align:center;
			margin-bottom:15px;
			padding:10px 14px;
			background:rgba(255,255,255,0.18);
			border:1px solid rgba(255,255,255,0.35);
			border-radius:8px;
		}
	</style>
</head>
<body>
	<div class="overlay">
		<div class="register-box">
			<h1>Create Account</h1>
			<h2>Join F-connect</h2>
			<?php if ($message): ?>
				<p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
			<?php endif; ?>
			<form method="POST">
				<label for="name">Full Name</label>
				<input type="text" id="name" name="name" placeholder="Enter your name" value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

				<label for="email">Email Address</label>
				<input type="email" id="email" name="email" placeholder="Enter your email" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

				<label for="password">Password</label>
				<input type="password" id="password" name="password" placeholder="Enter your password" required>

				<label for="role">Account Type</label>
				<select id="role" name="role" required>
					<option value="" disabled <?= empty($_POST['role']) ? 'selected' : '' ?>>Select account type</option>
					<option value="farmer" <?= ($_POST['role'] ?? '') === 'farmer' ? 'selected' : '' ?>>Farmer</option>
					<option value="buyer" <?= ($_POST['role'] ?? '') === 'buyer' ? 'selected' : '' ?>>Buyer</option>
				</select>

				<button type="submit" 
                name="register">Register</button>
			</form>
			<p>Already have an account? <a href="login.php">Sign in</a></p>
		</div>
	</div>
</body>
</html>