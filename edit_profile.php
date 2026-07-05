<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Save Profile
if(isset($_POST['update'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $state = mysqli_real_escape_string($conn,$_POST['state']);
    $district = mysqli_real_escape_string($conn,$_POST['district']);
    $city = mysqli_real_escape_string($conn,$_POST['city']);
    $pincode = mysqli_real_escape_string($conn,$_POST['pincode']);
    $preferred_location = mysqli_real_escape_string($conn,$_POST['preferred_location']);
    $latitude = mysqli_real_escape_string($conn,$_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn,$_POST['longitude']);

    $sql="UPDATE users SET
        name='$name',
        address='$address',
        state='$state',
        district='$district',
        city='$city',
        pincode='$pincode',
        preferred_location='$preferred_location',
        latitude='$latitude',
        longitude='$longitude'
        WHERE id='$user_id'";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Profile Updated Successfully');</script>";
    }else{
        echo mysqli_error($conn);
    }
}

// Fetch User Details
$result=mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user=mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f4f4;
}

.container{
    width:500px;
    max-width:95%;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

h2{
    text-align:center;
    color:green;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#0b6b0b;
}

.location-btn{
    background:#007bff;
    margin-bottom:15px;
}

.location-btn:hover{
    background:#0056b3;
}

.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:green;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>👤 update Profile</h2>

<form method="POST">

<input type="text" name="name"
value="<?php echo htmlspecialchars($user['name']); ?>"
placeholder="Name" required>

<input type="text" name="address"
value="<?php echo htmlspecialchars($user['address']); ?>"
placeholder="Full Address">

<input type="text" name="state"
value="<?php echo htmlspecialchars($user['state']); ?>"
placeholder="State">

<input type="text" name="district"
value="<?php echo htmlspecialchars($user['district']); ?>"
placeholder="District">

<input type="text" name="city"
value="<?php echo htmlspecialchars($user['city']); ?>"
placeholder="City">

<input type="text" name="pincode"
value="<?php echo htmlspecialchars($user['pincode']); ?>"
placeholder="Pincode">

<input type="text" name="preferred_location"
value="<?php echo htmlspecialchars($user['preferred_location']); ?>"
placeholder="Preferred Location">

<button type="button" class="location-btn" onclick="getLocation()">
📍 Use My Current Location
</button>

<input type="text" id="latitude" name="latitude"
value="<?php echo $user['latitude']; ?>"
placeholder="Latitude" readonly>

<input type="text" id="longitude" name="longitude"
value="<?php echo $user['longitude']; ?>"
placeholder="Longitude" readonly>

<button type="submit" name="update">
 Update Profile
</button>

</form>

<a href="profile.php" class="back">⬅ Back to profile</a>

</div>

<script>
    function getLocation() {

    if (navigator.geolocation) {

        navigator.geolocation.getCurrentPosition(
            function(position) {

                document.getElementById("latitude").value =
                    position.coords.latitude.toFixed(6);

                document.getElementById("longitude").value =
                    position.coords.longitude.toFixed(6);

                console.log(position.coords.latitude);
                console.log(position.coords.longitude);

                alert("Location captured successfully.");
            },

            function(error) {
                alert("Unable to get location.");
            },

            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );

    } else {
        alert("Geolocation is not supported.");
    }
}


</script>

</body>
</html>