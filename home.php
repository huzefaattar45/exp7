<?php
session_start();

// 🔐 Session check
if(!isset($_SESSION['user'])){
    header("location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Home</title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#f4f4f4;
}

/* Navbar */
.navbar{
    background:#333;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-left:15px;
}

/* Products */
.container{
    padding:20px;
}

.products{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.card{
    background:white;
    padding:15px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.card img{
    width:100%;
    height:200px;
    object-fit:contain;
    border-radius:10px;
}

button{
    margin-top:10px;
    padding:10px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}

</style>

</head>

<body>

<div class="navbar">
    <div>My Shop</div>
    <div>
        Welcome <?php echo $_SESSION['user']; ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

<h2>Products</h2>

<div class="products">

<div class="card">
<img src="https://wizsports.com.au/cdn/shop/products/mrf-genius-grand-limited-edition-english-willow-cricket-bat-2024-cricket-bats-969943_1024x1024.jpg?v=1705414470">
<h3>MRF Cricket Bat</h3>
<p>₹2499</p>
<button>Buy Now</button>
</div>

<div class="card">
<img src="https://montrealcricketstore.com/images/thumbs/0006813_sg-bat-thunder-strike-lb-sh.jpeg">
<h3>SG English Willow Bat</h3>
<p>₹3999</p>
<button>Buy Now</button>
</div>

<div class="card">
<img src="https://cricketwarehouse.com.au/cdn/shop/files/kookaburra-aura-pro-20-senior-bat-141255.jpg?v=1720450628&width=740">
<h3>Kookaburra Bat</h3>
<p>₹4599</p>
<button>Buy Now</button>
</div>


</div>

</div>

</body>
</html>