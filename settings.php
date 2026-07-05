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

<title>Settings</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f5f5f5;
}

.container{
    width:90%;
    max-width:600px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.2);
}

h2{
    color:#2E7D32;
}

.setting{
    padding:15px;
    border-bottom:1px solid #ddd;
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

<h2>⚙ Settings</h2>

<div class="setting">🌙 Dark Mode (Coming Soon)</div>

<div class="setting">🔔 Notifications (Coming Soon)</div>

<div class="setting">🌐 Language (Coming Soon)</div>

<div class="setting">🔒 Privacy (Coming Soon)</div>

<div class="setting">📞 Contact Support</div>

<a href="dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>