<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f5f7f4;
}

.container{
max-width:550px;
margin:30px auto;
background:#fff;
border-radius:18px;
overflow:hidden;
box-shadow:0 5px 20px rgba(0,0,0,.12);
}

.header{
background:#2E7D32;
padding:35px 20px;
text-align:center;
color:white;
}

.profile-photo{
width:120px;
height:120px;
border-radius:50%;
background:white;
margin:auto;
display:flex;
align-items:center;
justify-content:center;
font-size:55px;
color:#2E7D32;
border:4px solid white;
cursor:pointer;
overflow:hidden;
}

.profile-photo img{
width:100%;
height:100%;
object-fit:cover;
}

.change-photo{
margin-top:10px;
font-size:14px;
}

.name{
margin-top:15px;
font-size:26px;
font-weight:bold;
}

.email{
font-size:15px;
opacity:.9;
margin-top:5px;
}

.details{
padding:25px;
}

.row{
margin-bottom:18px;
padding-bottom:12px;
border-bottom:1px solid #eee;
}

.label{
font-weight:600;
color:#2E7D32;
margin-bottom:6px;
}

.value{
color:#444;
font-size:16px;
}

.btn{
display:block;
width:90%;
margin:20px auto;
padding:13px;
background:#2E7D32;
color:white;
text-align:center;
text-decoration:none;
border-radius:8px;
font-weight:bold;
}

.back{
background:#555;
}

</style>

</head>

<body>

<div class="container">

<div class="header">

<div class="profile-photo">

<?php if(!empty($user['profile_pic'])){ ?>

<img src="uploads/<?php echo $user['profile_pic']; ?>">

<?php }else{ ?>

<i class="fas fa-user"></i>

<?php } ?>

</div>

<div class="change-photo">

    <div class="name">
      <?php echo htmlspecialchars($user['name']); ?>
    </div>

    <div class="email">
       <?php echo htmlspecialchars($user['email']); ?>
    </div>
</div>
</div>

<div class="details">

    <div class="row">
        <div class="label"> Name</div>
        <div class="value"><?php echo htmlspecialchars($user['name']); ?></div>
    </div>

    <div class="row">
        <div class="label"> Email</div>
        <div class="value"><?php echo htmlspecialchars($user['email']); ?></div>
    </div>

    <div class="row">
        <div class="label"> Phone Number</div>
        <div class="value"><?php echo htmlspecialchars($user['phone_number']); ?></div>
    </div>

    <div class="row">
        <div class="label"> Role</div>
        <div class="value"><?php echo ucfirst(htmlspecialchars($user['role'])); ?></div>
    </div>

    <div class="row">
        <div class="label"> Address</div>
        <div class="value"><?php echo htmlspecialchars($user['address']); ?></div>
    </div>

    <div class="row">
        <div class="label"> District</div>
        <div class="value"><?php echo htmlspecialchars($user['district']); ?></div>
    </div>

    <div class="row">
        <div class="label"> State</div>
        <div class="value"><?php echo htmlspecialchars($user['state']); ?></div>
    </div>

    <div class="row">
        <div class="label"> City</div>
        <div class="value"><?php echo htmlspecialchars($user['city']); ?></div>
    </div>

    <div class="row">
        <div class="label"> Pincode</div>
        <div class="value"><?php echo htmlspecialchars($user['pincode']); ?></div>
    </div>

    <div class="row">
        <div class="label">📍 Preferred Location</div>
        <div class="value"><?php echo htmlspecialchars($user['preferred_location']); ?></div>
    </div>

    <div class="row">
        <div class="label">Latitude</div>
        <div class="value"><?php echo htmlspecialchars($user['latitude']); ?></div>
    </div>

    <div class="row">
        <div class="label"> Longitude</div>
        <div class="value"><?php echo htmlspecialchars($user['longitude']); ?></div>
    </div>

</div>
<a href="edit_profile.php" class="btn">
    <i class="fas fa-user-edit"></i> Edit Profile
</a>

<a href="dashboard.php" class="btn back">
    <i class="fas fa-arrow-left"></i> Back to Dashboard
</a>




</body>
</html>