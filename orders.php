<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if($role=="buyer"){
    $sql="SELECT orders.*, products.product_name, products.image
          FROM orders
          JOIN products ON orders.product_id=products.id
          WHERE orders.buyer_id='$user_id'
          ORDER BY orders.id DESC";
}
else if($role=="farmer"){
    $sql="SELECT orders.*, products.product_name, products.image
          FROM orders
          JOIN products ON orders.product_id=products.id
          WHERE orders.farmer_id='$user_id'
          ORDER BY orders.id DESC";
}
else{
    die("Access Denied");
}

$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Orders</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f4f4;
    margin:0;
    padding:20px;
}

h1{
    text-align:center;
    color:green;
}

.center{
    text-align:center;
    margin-bottom:20px;
}

.card{
    width:380px;
    max-width:95%;
    margin:20px auto;
    background:white;
    border-radius:10px;
    padding:15px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:10px;
}

.btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 18px;
    background:green;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.reject{
    background:red;
}

.accepted{
    color:green;
    font-weight:bold;
}

.pending{
    color:orange;
    font-weight:bold;
}

.rejected{
    color:red;
    font-weight:bold;
}

.completed{
    color:blue;
    font-weight:bold;
}

</style>

</head>

<body>

<h1>📦 My Orders</h1>

<div class="center">
<a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>
</div>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="card">

<img src="uploads/<?php echo $row['image']; ?>">

<h2><?php echo htmlspecialchars($row['product_name']); ?></h2>

<p><b>Quantity :</b> <?php echo $row['quantity']; ?></p>

<p><b>Total Price :</b> ₹<?php echo $row['total_price']; ?></p>

<p><b>Delivery Type :</b>

<?php

if($row['delivery_type']=="pickup"){
    echo "🏪 Self Pickup";
}else{
    echo "🚚 Home Delivery";
}

?>

</p>

<?php if($row['delivery_type']=="pickup"){ ?>

<p><b>Pickup Date :</b> <?php echo $row['pickup_date']; ?></p>

<p><b>Pickup Time :</b> <?php echo $row['pickup_time']; ?></p>

<?php } ?>

<p><b>Status :</b> <?php echo $row['status']; ?></p>
<?php if($role=="buyer" && $row['status']=="Pending"){ ?>

<a href="cancel_order.php?id=<?php echo $row['id']; ?>"
class="btn reject"
onclick="return confirm('Are you sure you want to cancel this order?');">
❌ Cancel Order
</a>

<?php } ?>

<?php

if($row['status']=="Pending"){
    echo "<p class='pending'>⏳ Waiting for farmer approval.</p>";
}

elseif($row['status']=="Accepted"){
    echo "<p class='accepted'>✅ Farmer accepted your order.</p>";
}

elseif($row['status']=="Rejected"){
    echo "<p class='rejected'>❌ Farmer rejected your order.</p>";
}

elseif($row['status']=="Completed"){
    echo "<p class='completed'>🎉 Order Completed.</p>";
}

?>

<?php if($role=="farmer" && $row['status']=="Pending"){ ?>

<a href="accept_order.php?id=<?php echo $row['id']; ?>" class="btn">
✅ Accept
</a>

<a href="reject_order.php?id=<?php echo $row['id']; ?>" class="btn reject">
❌ Reject
</a>

<?php } ?>

</div>

<?php

}

}
else{

echo "<h3 style='text-align:center;color:red;'>No Orders Found</h3>";

}

?>

</body>
</html>