<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$farmer_id = $_SESSION['user_id'];
$message = "";

if (isset($_POST['add_product'])) {

    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp, "uploads/" . $image);

    $sql = "INSERT INTO products
    (farmer_id, product_name, category, price, quantity, description, image)
    VALUES
    ('$farmer_id','$product_name','$category','$price','$quantity','$description','$image')";

    if (mysqli_query($conn, $sql)) {
        $message = "Product Added Successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f2f2f2;
    margin:0;
    padding:20px;
}

.container{
    width:500px;
    max-width:95%;
    margin:30px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

input,
select,
textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:green;
    color:white;
    border:none;
    font-size:18px;
    cursor:pointer;
    border-radius:5px;
}

button:hover{
    background:#1b5e20;
}

.message{
    color:green;
    text-align:center;
    font-weight:bold;
}

@media(max-width:768px){
    .container{
        width:95%;
        padding:20px;
    }
}
</style>

</head>

<body>

<div class="container">

<h2>Add Product</h2>

<?php
if($message!=""){
    echo "<p class='message'>$message</p>";
}
?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="product_name" placeholder="Product Name" required>

<select name="category" required>
<option value="">Select Category</option>
<option>Vegetables</option>
<option>Fruits</option>
<option>Grains</option>
<option>Dairy</option>
</select>

<input type="number" step="0.01" name="price" placeholder="Price" required>

<input type="number" name="quantity" placeholder="Quantity" required>

<textarea name="description" placeholder="Description"></textarea>

<input type="file" name="image" required>

<button type="submit" name="add_product">Add Product</button>

</form>

<button>
    <a href="dashboard.php" class="back"> Back to home</a>
</button>

</div>

</div>

</body>
</html>