<?php
session_start();
include("config/db.php");

if (!isset($_GET['id'])) {
    die("Product not found.");
}

$product_id = (int)$_GET['id'];

$sql = "SELECT p.*, u.name AS farmer_name, u.address, u.district
        FROM products p
        JOIN users u ON p.farmer_id = u.id
        WHERE p.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Details</title>

<style>
body{
    margin:0;
    padding:15px;
    font-family:Arial,sans-serif;
    background:#f4f4f4;
}

.container{
    width:100%;
    max-width:700px;
    margin:20px auto;
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
}

img{
    width:100%;
    height:280px;
    object-fit:cover;
    border-radius:10px;
}

.info p{
    font-size:18px;
    margin:10px 0;
    line-height:1.5;
}

.buy-btn{
    display:block;
    width:100%;
    padding:15px;
    margin-top:20px;
    background:#2E7D32;
    color:white;
    text-align:center;
    text-decoration:none;
    border:none;
    border-radius:8px;
    font-size:18px;
    cursor:pointer;
}

.buy-btn:hover{
    background:#1b5e20;
}

.out{
    background:#d32f2f;
    color:white;
    padding:15px;
    border-radius:8px;
    text-align:center;
    font-weight:bold;
    margin-top:20px;
}

@media(max-width:768px){

.container{
    width:95%;
    padding:15px;
}

img{
    height:220px;
}

h2{
    font-size:26px;
}

.info p{
    font-size:16px;
}

.buy-btn{
    font-size:16px;
    padding:13px;
}

}

@media(max-width:480px){

body{
    padding:8px;
}

.container{
    width:100%;
    padding:12px;
}

img{
    height:280px;
}

h2{
    font-size:22px;
}

.info p{
    font-size:15px;
}

.buy-btn{
    font-size:15px;
    padding:12px;
}

}


</style>

</head>

<body>

<div class="container">

<img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Product">

<h2><?php echo htmlspecialchars($product['product_name']); ?></h2>

<div class="info">

<p><strong> Price:</strong> ₹<?php echo $product['price']; ?>/kg</p>

<p><strong> Farmer:</strong> <?php echo htmlspecialchars($product['farmer_name']); ?></p>

<p><strong> Address:</strong> <?php echo htmlspecialchars($product['address']); ?></p>

<p><strong> District:</strong> <?php echo htmlspecialchars($product['district']); ?></p>

<p><strong> Available Stock:</strong> <?php echo $product['quantity']; ?> kg</p>

<p><strong> Rating:</strong>
<?php
if($product['rating']==0){
    echo "0.0 (No Ratings Yet)";
}else{
    echo $product['rating'];
}
?>
</p>

<p><strong> Description:</strong><br>
<?php echo nl2br(htmlspecialchars($product['description'])); ?>
</p>


</html>
<?php
if($product['quantity'] > 0){
    echo "<p style='color:green;font-weight:bold;'>🟢 In Stock</p>";
}else{
    echo "<div class='out'>🔴 Out of Stock</div>";
}
?>

<hr>

<h3>Select Quantity</h3>

<form action="buy_product.php" method="GET">

    <input type="hidden" name="id"
    value="<?php echo $product['id']; ?>">

    <label><b>Choose Quantity</b></label><br><br>

    <select name="quantity" style="width:100%;padding:12px;border-radius:6px;">
        <option value="0.25">250 g</option>
        <option value="0.5">500 g</option>
        <option value="1" selected>1 kg</option>
        <option value="2">2 kg</option>
        <option value="5">5 kg</option>
        <option value="10">10 kg</option>
    </select>

    <br><br>

    <label><b>Or Enter Quantity (kg)</b></label>

    <input
        type="number"
        name="custom_quantity"
        min="0.25"
        max="<?php echo $product['quantity']; ?>"
        step="0.25"
        placeholder="Example: 3.5"
        style="width:100%;padding:12px;">

    <br><br>

    <?php if($product['quantity'] > 0){ ?>

        <button type="submit" class="buy-btn">
            🛒 Buy Now
        </button>

    <?php } else { ?>

        <button class="buy-btn" disabled
        style="background:gray;cursor:not-allowed;">
            Out of Stock
        </button>

    <?php } ?>

</form>

<br>

<a href="dashboard.php" class="buy-btn"
style="background:#555;">
    ⬅ Back to Dashboard
</a>

</div>
</div>

</div>

</body>

</body>
</html>
