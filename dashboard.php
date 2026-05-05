<?php include("db.php"); ?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>
Welcome <?php echo $_SESSION['username']; ?>
</h1>

<a href="index.php">Home</a><br><br>

<a href="products.php">View Products</a><br><br>

<a href="add_product.php">Add Product</a><br><br>

<a href="contact.php">Contact Messages</a><br><br>

<a href="logout.php">Logout</a>

</body>
</html>