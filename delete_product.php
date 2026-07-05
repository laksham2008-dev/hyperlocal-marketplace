<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM products
            WHERE id='$id'
            AND farmer_id='$user_id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: product.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }

} else {
    echo "Invalid Product ID.";
}
?>