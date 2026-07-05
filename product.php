<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Search
$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $result = mysqli_query($conn,"
        SELECT * FROM products
        WHERE product_name LIKE '%$search%'
        OR category LIKE '%$search%'
        ORDER BY id DESC
    ");
}else{

    $result = mysqli_query($conn,"
        SELECT * FROM products
        ORDER BY id DESC
    ");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products</title>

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

.search-box{
    display:flex;
    justify-content:center;
    margin:20px 0;
}

.search-box input{
    width:420px;
    max-width:90%;
    padding:14px 20px;
    border:1px solid #ccc;
    border-radius:30px;
    outline:none;
    font-size:16px;
    box-shadow:0 2px 8px rgba(0,0,0,.15);
}

.search-box input:focus{
    border:2px solid green;
}

.top-buttons{
    text-align:center;
    margin:20px;
}

.btn{
    display:inline-block;
    background:green;
    color:white;
    text-decoration:none;
    padding:10px 18px;
    border-radius:6px;
    margin:5px;
}

.buy-btn{
    display:inline-block;
    background:#0d6efd;
    color:white;
    text-decoration:none;
    padding:10px 18px;
    border-radius:25px;
    margin-top:10px;
    font-weight:bold;
}

.buy-btn:hover{
    background:#084298;
}

.container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:20px;
}

.card{
    width:300px;
    background:white;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
    padding:15px;
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:10px;
}

.card h2{
    color:green;
}

.card p{
    margin:6px 0;
}

</style>

</head>

<body>

<h1>Available Products</h1>

<form method="GET" class="search-box">
<input
type="text"
name="search"
placeholder="🔍 Search products..."
value="<?php echo htmlspecialchars($search); ?>">
</form>

<div class="top-buttons">

<?php if($_SESSION['role']=="farmer"){ ?>
<a href="add_product.php" class="btn">+ Add Product</a>
<?php } ?>

<a href="dashboard.php" class="btn">Back to Dashboard</a>

</div>

<div class="container">

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="card">

<img src="uploads/<?php echo $row['image']; ?>">

<h2><?php echo htmlspecialchars($row['product_name']); ?></h2>

<p><b>Category:</b> <?php echo htmlspecialchars($row['category']); ?></p>

<p><b>Price:</b> ₹<?php echo $row['price']; ?></p>

<p><b>Quantity:</b> <?php echo $row['quantity']; ?></p>

<p><?php echo htmlspecialchars($row['description']); ?></p>

<?php if($_SESSION['role']=="buyer"){ ?>

<a href="product_details.php?id=<?php echo $row['id']; ?>" class="btn">
 view product
</a>

<?php } ?>

<?php
if(
$_SESSION['role']=="farmer" &&
$row['farmer_id']==$_SESSION['user_id']
){
?>

<br>

<a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn">
Edit
</a>

<a href="delete_product.php?id=<?php echo $row['id']; ?>"
class="btn"
onclick="return confirm('Are you sure you want to delete this product?');">
Delete
</a>

<?php } ?>

</div>

<?php

}

}else{

echo "<h3 style='text-align:center;'>No Products Available</h3>";

}

?>

</div>

</body>
</html>