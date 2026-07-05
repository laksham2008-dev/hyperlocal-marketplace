<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != "buyer") {
    die("Only buyers can place orders.");
}

$buyer_id = $_SESSION['user_id'];

$buyer_result = mysqli_query($conn,"SELECT * FROM users WHERE id='$buyer_id'");
$buyer = mysqli_fetch_assoc($buyer_result);

if (!isset($_GET['id'])) {
    die("Product not found.");
}

$product_id = (int)$_GET['id'];

$sql = "SELECT p.*,
u.name AS farmer_name,
u.address,
u.phone_number,
u.latitude,
u.longitude
FROM products p
JOIN users u ON p.farmer_id=u.id
WHERE p.id='$product_id'";

$result = mysqli_query($conn,$sql);
$product = mysqli_fetch_assoc($result);

if(!$product){
    die("Product not found.");
}

if(isset($_POST['buy'])){

    $quantity = (float)$_POST['quantity'];

    if($quantity > $product['quantity']){
        die("Requested quantity is not available.");
    }

    $delivery_type = $_POST['delivery_type'];

    $farmer_id = $product['farmer_id'];

    $total = $quantity * $product['price'];

    $distance = 0;
    $delivery_charge = 0;

    if($delivery_type=="delivery"){

        $buyer_lat = $buyer['latitude'];
        $buyer_lon = $buyer['longitude'];

        $farmer_lat = $product['latitude'];
        $farmer_lon = $product['longitude'];

        $distance = sqrt(
            pow(($buyer_lat-$farmer_lat),2)+
            pow(($buyer_lon-$farmer_lon),2)
        ) * 111;

        if($distance<=2){
            $delivery_charge=25;
        }elseif($distance<=5){
            $delivery_charge=40;
        }elseif($distance<=8){
            $delivery_charge=55;
        }elseif($distance<=10){
            $delivery_charge=70;
        }elseif($distance<=15){
            $delivery_charge=100;
        }else{
            $delivery_charge=150;
        }

    }

    $final_amount = $total + $delivery_charge;

    mysqli_query($conn,"INSERT INTO orders
    (product_id,farmer_id,buyer_id,quantity,total_price,delivery_type,distance,delivery_charge,final_amount,status)
    VALUES
    ('$product_id','$farmer_id','$buyer_id','$quantity','$total','$delivery_type','$distance','$delivery_charge','$final_amount','Pending')");

    $new_qty = $product['quantity'] - $quantity;

    mysqli_query($conn,"UPDATE products
    SET quantity='$new_qty'
    WHERE id='$product_id'");

    echo "<script>
    alert('Order Placed Successfully');
    window.location='orders.php';
    </script>";

    exit();
}
?>



<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Buy Product</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f4f4;
    margin:0;
}

.box{
    max-width:500px;
    margin:20px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

img{
    width:100%;
    height:250px;
    object-fit:cover;
    border-radius:10px;
}

input,
select,
textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

#pickupBox{
    background:#eef8ee;
    padding:15px;
    margin-top:15px;
    border-radius:8px;
}

#deliveryBox{
    display:none;
    background:#fff5e6;
    padding:15px;
    margin-top:15px;
    border-radius:8px;
}

#deliveryDetails{
    display:none;
    background:#f8f8f8;
    padding:10px;
    border-radius:8px;
    margin-top:10px;
}

</style>

</head>

<body>

<div class="box">

<img src="uploads/<?php echo $product['image']; ?>" alt="Product">

<h2><?php echo $product['product_name']; ?></h2>

<p><b>Farmer :</b> <?php echo $product['farmer_name']; ?></p>

<p><b>Price :</b> ₹<?php echo $product['price']; ?>/kg</p>

<p><b>Available :</b> <?php echo $product['quantity']; ?> kg</p>

<p><b>Address :</b> <?php echo $product['address']; ?></p>

<form method="POST">

<label><b>Quantity (kg)</b></label>

<input
type="number"
name="quantity"
id="qty"
step="0.25"
min="0.25"
max="<?php echo $product['quantity']; ?>"
value="1"
oninput="calculate()">

<p>
<b>Product Total :</b>
₹<span id="total"><?php echo $product['price']; ?></span>
</p>

<div id="deliveryDetails">

<p>
<b>Estimated Distance :</b>
<span id="distanceText">0</span> km
</p>

<p>
<b>Delivery Charge :</b>
₹<span id="deliveryCharge">0</span>
</p>

<p>
<b>Final Amount :</b>
₹<span id="finalAmount"><?php echo $product['price']; ?></span>
</p>

</div>
<h3>Delivery Type</h3>

<label>
    <input type="radio"
           name="delivery_type"
           value="pickup"
           checked
           onclick="showPickup()">
    Self Pickup
</label>

<br><br>

<label>
    <input type="radio"
           name="delivery_type"
           value="delivery"
           onclick="showDelivery()">
    Home Delivery
</label>

<!-- Pickup Box -->
<div id="pickupBox">

    <p><b>Delivery Charge :</b> ₹0</p>

    <label><b>Pickup Date</b></label>
    <input type="date"
           name="pickup_date"
           min="<?php echo date('Y-m-d');?>"
           max="<?php echo date('Y-m-d',strtotime('+2 days'));?>">

    <label><b>Pickup Time</b></label>
    <input type="time"
           name="pickup_time">

    <p><b>Farmer Address :</b><br>
        <?php echo $product['address']; ?>
    </p>

    <p><b>Phone :</b>
        <?php echo $product['phone_number']; ?>
    </p>

</div>

<!-- Home Delivery Box -->
<div id="deliveryBox" style="display:none;">

    <h3>Home Delivery</h3>

    <label><b>Delivery Address</b></label>

    <textarea name="delivery_address"
              rows="4"
              style="width:100%;padding:10px;"><?php
echo $buyer['address'].", ".$buyer['district'].", ".$buyer['state']." - ".$buyer['pincode'];
?></textarea>

    <br><br>

    <p>
        <b>Estimated Distance :</b>
        <span id="distanceText"><?php echo round($distance,2); ?></span> km
    </p>

    <p>
        <b>Delivery Charge :</b>
        ₹<span id="deliveryCharge"><?php echo $delivery_charge; ?></span>
    </p>

    <p>
        <b>Final Amount :</b>
        ₹<span id="finalAmount"><?php echo $product['price']+$delivery_charge; ?></span>
    </p>

    <hr>

    <p>
        <b>Farmer Address :</b><br>
        <?php echo $product['address']; ?>
    </p>

    <p>
        <b>Farmer Phone :</b>
        <?php echo $product['phone_number']; ?>
    </p>

    <a href="https://www.google.com/maps?q=<?php echo $product['latitude']; ?>,<?php echo $product['longitude']; ?>" target="_blank">
        <button type="button">Open Google Maps</button>
    </a>

</div>

<button type="submit" name="buy">
Confirm Order
</button>

</form>

<script>

let price = <?php echo $product['price']; ?>;
let distance = <?php echo round($distance,2); ?>;
let charge = <?php echo $delivery_charge; ?>;

function calculate(){

    let qty = parseFloat(document.getElementById("qty").value) || 1;

    let total = qty * price;

    document.getElementById("total").innerHTML = total.toFixed(2);

    let type = document.querySelector('input[name="delivery_type"]:checked').value;

    if(type=="pickup"){

        document.getElementById("pickupBox").style.display="block";
        document.getElementById("deliveryBox").style.display="none";

    }else{

        document.getElementById("pickupBox").style.display="none";
        document.getElementById("deliveryBox").style.display="block";

        document.getElementById("distanceText").innerHTML = distance.toFixed(2);
        document.getElementById("deliveryCharge").innerHTML = charge.toFixed(2);
        document.getElementById("finalAmount").innerHTML = (total + charge).toFixed(2);

    }
}

function showPickup(){
    calculate();
}

function showDelivery(){
    calculate();
}

window.onload = calculate;

</script>
</body>

</html>