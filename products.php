<?php include("db.php"); ?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="products.php">Products</a>
    <a href="contact.php">Contact</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
</nav>
<div style="text-align:center; margin-top:20px;">

<input
type="text"
id="search"
placeholder="Search products..."
onkeyup="searchProducts()"
style="width:300px;">

</div>

<script src="script.js"></script>
<h1>Our Products</h1>

<?php

$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()){

echo "<div class='card'>";

echo "<h3>".$row['name']."</h3>";

echo "<p>₹".$row['price']."</p>";

echo "<p>".$row['description']."</p>";

echo "<a href='edit_product.php?id=".$row['id']."'>Edit</a><br><br>";

echo "<a href='delete_product.php?id=".$row['id']."'>Delete</a>";

echo "</div>";
}
?>

</body>
</html>