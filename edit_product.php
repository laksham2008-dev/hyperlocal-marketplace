<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("Product ID not found.");
}

$id = $_GET['id'];

// Only allow the owner to edit
$result = mysqli_query($conn,
"SELECT * FROM products
 WHERE id='$id'
 AND farmer_id='$user_id'");

$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("You are not authorized to edit this product.");
}

if (isset($_POST['update'])) {

    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "UPDATE products SET
            product_name='$product_name',
            category='$category',
            price='$price',
            quantity='$quantity',
            description='$description'
            WHERE id='$id'
            AND farmer_id='$user_id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: product.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f4f4f4;
    margin:0;
    padding:20px;
}

.box{
    width:500px;
    max-width:90%;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

input,
textarea{
    width:100%;
    padding:10px;
    margin:10px 0;
    box-sizing:border-box;
}

button{
    background:#2e7d32;
    color:#fff;
    border:none;
    padding:12px 20px;
    cursor:pointer;
    border-radius:5px;
}

button:hover{
    background:#1b5e20;
}

@media(max-width:768px){
    .box{
        width:95%;
        padding:20px;
    }
}
</style>

</head>

<body>

<div class="box">

<h2>Edit Product</h2>

<form method="POST">

<input type="text" name="product_name"
value="<?php echo htmlspecialchars($product['product_name']); ?>" required>

<input type="text" name="category"
value="<?php echo htmlspecialchars($product['category']); ?>" required>

<input type="number" step="0.01" name="price"
value="<?php echo $product['price']; ?>" required>

<input type="number" name="quantity"
value="<?php echo $product['quantity']; ?>" required>

<textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>

<button type="submit" name="update">Update Product</button>

</form>

</div>

</body>
</html>