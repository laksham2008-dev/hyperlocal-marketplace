<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About FarmConnect</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f5f5f5;
}

.container{
    width:90%;
    max-width:600px;
    margin:40px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.2);
}

h2{
    color:#2E7D32;
}

a{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:white;
    background:#2E7D32;
    padding:10px 20px;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="container">

<h2>🌾 About FarmConnect</h2>

<p>
FarmConnect connects farmers directly with buyers.
Buyers can order fresh products from nearby farmers,
and farmers can sell without middlemen.
</p>

<p><strong>Version:</strong> 1.0</p>

<a href="dashboard.php">⬅ Back to home</a>

</div>

</body>
</html>