<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['id'])){

    $order_id = $_GET['id'];

    $check = mysqli_query($conn,"SELECT * FROM orders
    WHERE id='$order_id'
    AND buyer_id='$user_id'
    AND status='Pending'");

    if(mysqli_num_rows($check)>0){

        mysqli_query($conn,"UPDATE orders
        SET status='Cancelled'
        WHERE id='$order_id'");

        echo "<script>
        alert('Order Cancelled Successfully');
        window.location='orders.php';
        </script>";

    }else{

        echo "<script>
        alert('This order cannot be cancelled.');
        window.location='orders.php';
        </script>";

    }

}
?>