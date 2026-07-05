<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit();
}

$name=$_SESSION['name'];
$role=$_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FarmConnect Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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

/* Header */

.header{
height:70px;
background:#ffffff;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 20px;
box-shadow:0 2px 10px rgba(0,0,0,.08);
position:sticky;
top:0;
z-index:1000;
}

.left{
display:flex;
align-items:center;
gap:15px;
}

.menu{
font-size:25px;
cursor:pointer;
}

.logo{
font-size:28px;
font-weight:700;
}

.logo .farm{
color:#2E7D32;
}

.logo .connect{
color:#ff9800;
}

.right{
display:flex;
align-items:center;
gap:18px;
}

.add{
font-size:28px;
color:#2E7D32;
text-decoration:none;
}

.profile{
width:42px;
height:42px;
background:#000;
border-radius:50%;
display:flex;
justify-content:center;
align-items:center;
text-decoration:none;
}

.profile i{
color:#fff;
font-size:18px;
}

/* Sidebar */

.sidebar{
position:fixed;
left:-250px;
top:70px;
width:240px;
height:100%;
background:#fff;
box-shadow:2px 0 10px rgba(0,0,0,.15);
transition:.3s;
z-index:999;
overflow:auto;
}

.sidebar a{
display:block;
padding:15px 20px;
text-decoration:none;
color:#444;
font-size:16px;
}

.sidebar a:hover{
background:#E8F5E9;
color:#2E7D32;
}

/* Welcome */

.banner{
padding:25px;
text-align:center;
}

.banner h2{
color:#2E7D32;
margin-bottom:8px;
}

.banner p{
color:#666;
}

/* Search */

.search{
width:92%;
margin:auto;
}

.search input{
width:100%;
padding:14px 18px;
border-radius:30px;
border:1px solid #ddd;
font-size:16px;
outline:none;
}

/* Categories */

.categories{
display:flex;
gap:10px;
padding:20px;
overflow:auto;
}

.categories button{
border:none;
background:#E8F5E9;
color:#2E7D32;
padding:10px 18px;
border-radius:20px;
cursor:pointer;
font-weight:600;
white-space:nowrap;
}

.categories button:hover{
background:#2E7D32;
color:#fff;
}

/* Products */

.products{
width:95%;
margin:20px auto;
}

.products h2{
margin-bottom:20px;
color:#2E7D32;
}

.grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
gap:18px;
}

.card{
background:#fff;
border-radius:12px;
overflow:hidden;
box-shadow:0 2px 8px rgba(0,0,0,.12);
transition:.3s;
}

.card:hover{
transform:translateY(-5px);
}

.card img{
width:100%;
height:150px;
object-fit:cover;
}

.info{
padding:12px;
}

.info h3{
font-size:18px;
margin-bottom:8px;
color:#222;
}

.price{
font-size:20px;
font-weight:bold;
color:#2E7D32;
margin-bottom:8px;
}

.info p{
font-size:13px;
margin:5px 0;
color:#666;
}

.btn{
display:block;
width:100%;
padding:10px;
margin-top:10px;
background:#2E7D32;
color:#fff;
text-decoration:none;
text-align:center;
border-radius:6px;
font-size:14px;
font-weight:600;
}

.btn:hover{
background:#1B5E20;
}

.footer{
margin-top:40px;
padding:20px;
text-align:center;
background:#fff;
color:#777;
}

@media(max-width:768px){

.grid{
grid-template-columns:repeat(2,1fr);
}

.logo{
font-size:22px;
}

}

@media(max-width:500px){

.grid{
grid-template-columns:1fr;
}

}

</style>

</head>
<body>

<!-- Header -->

<div class="header">

    <div class="left">

        <div class="menu" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>

        <div class="logo">
            <span class="farm">🌾 Farm</span><span class="connect">Connect</span>
        </div>

    </div>

    <div class="right">

        <?php if($role=="farmer"){ ?>

        <a href="add_product.php" class="add">
            <i class="fas fa-plus"></i>
        </a>

        <?php } ?>

        <a href="profile.php" class="profile">
            <i class="fas fa-user"></i>
        </a>

    </div>

</div>

<!-- Sidebar -->

<div class="sidebar" id="sidebar">

    <a href="dashboard.php">
        <i class="fas fa-home"></i> Home
    </a>

    <a href="orders.php">
        <i class="fas fa-box"></i> My Orders
    </a>

    <a href="profile.php">
        <i class="fas fa-user"></i> My Profile
    </a>

    <a href="about.php">
        <i class="fas fa-circle-info"></i> About
    </a>

    <a href="settings.php">
        <i class="fas fa-gear"></i> Settings
    </a>

    <a href="logout.php">
        <i class="fas fa-right-from-bracket"></i> Logout
    </a>

</div>

<!-- Welcome -->

<div class="banner">

    <h2>
        Welcome,
        <?php echo htmlspecialchars($name); ?> 👋
    </h2>

    <p>
        Fresh farm products directly from nearby farmers.
    </p>

</div>

<!-- Search -->

<div class="search">

<input
type="text"
id="searchInput"
placeholder="🔍 Search vegetables, fruits, grains..."
onkeyup="searchProducts()">

</div>

<!-- Categories -->

<div class="categories">

<button onclick="filterCategory('Vegetable')"> Vegetables</button>

<button onclick="filterCategory('Fruit')"> Fruits</button>

<button onclick="filterCategory('Grain')"> Grains</button>

<button onclick="filterCategory('Flower')"> Flowers</button>

<button onclick="filterCategory('')">All</button>

</div>

<!-- Products -->

<div class="products">

<h2>Available Products</h2>

<div class="grid">

<?php

$sql=mysqli_query($conn,"
SELECT p.*,u.name AS farmer_name
FROM products p
LEFT JOIN users u
ON p.farmer_id=u.id
ORDER BY p.id DESC
");

while($product=mysqli_fetch_assoc($sql))
{

?>

<div class="card">

<img src="uploads/<?php echo $product['image']; ?>" alt="Product">

<div class="info">

<h3 class="product-name">
<?php echo htmlspecialchars($product['product_name']); ?>
</h3>

<p class="price">
₹<?php echo $product['price']; ?>/kg
</p>

<p>

<?php echo htmlspecialchars($product['farmer_name']); ?>
</p>

<p>
📍 Nearby Farmer
</p>

<p>
⭐ <?php echo $product['rating']; ?>
</p>

<a
href="product_details.php?id=<?php echo $product['id']; ?>"
class="btn">
View Product
</a>

</div>

</div>

<?php
}
?>

</div>

</div>
<!-- Footer -->

<div class="footer">
© 2026 FarmConnect. All Rights Reserved.
</div>

<script>

function toggleMenu(){

    var sidebar=document.getElementById("sidebar");

    if(sidebar.style.left=="0px"){
        sidebar.style.left="-250px";
    }else{
        sidebar.style.left="0px";
    }

}

// Close sidebar when clicking outside

document.addEventListener("click",function(e){

    var sidebar=document.getElementById("sidebar");
    var menu=document.querySelector(".menu");

    if(
        sidebar.style.left=="0px" &&
        !sidebar.contains(e.target) &&
        !menu.contains(e.target)
    ){
        sidebar.style.left="-250px";
    }

});

// Search Products

function searchProducts(){

    var input=document.getElementById("searchInput").value.toUpperCase();

    var cards=document.getElementsByClassName("card");

    for(var i=0;i<cards.length;i++){

        var title=cards[i].getElementsByClassName("product-name")[0];

        if(title){

            var txt=title.textContent || title.innerText;

            if(txt.toUpperCase().indexOf(input)>-1){

                cards[i].style.display="block";

            }else{

                cards[i].style.display="none";

            }

        }

    }

}

// Category Filter

function filterCategory(category){

    document.getElementById("searchInput").value=category;

    searchProducts();

}

</script>
</body>

</html>

<?php

$sql = mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
if(mysqli_num_rows($sql)>0){

while($product = mysqli_fetch_assoc($sql)){

?>



<div class="grid">

<?php
    }
}else{
?>

<p style="text-align:center;color:#666;font-size:18px;">
    No products available.
</p>

<?php
}
?>



<script>

function toggleMenu(){

    var sidebar=document.getElementById("sidebar");

    if(sidebar.style.left=="0px"){
        sidebar.style.left="-250px";
    }else{
        sidebar.style.left="0px";
    }

}

document.addEventListener("click",function(e){

    var sidebar=document.getElementById("sidebar");
    var menu=document.querySelector(".menu");

    if(
        sidebar.style.left=="0px" &&
        !sidebar.contains(e.target) &&
        !menu.contains(e.target)
    ){
        sidebar.style.left="-250px";
    }

});

function searchProducts(){

    let input=document.getElementById("searchInput").value.toUpperCase();

    let cards=document.querySelectorAll(".card");

    cards.forEach(function(card){

        let name=card.querySelector(".product-name").textContent.toUpperCase();

        if(name.indexOf(input)>-1){
            card.style.display="";
        }else{
            card.style.display="none";
        }

    });

}

function filterCategory(text){

    document.getElementById("searchInput").value=text;

    searchProducts();

}

</script>

</body>
</html>