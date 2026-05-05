<?php include("db.php"); ?>

<?php

$id=$_GET['id'];

if(isset($_POST['update'])){

$name=$_POST['name'];
$price=$_POST['price'];
$description=$_POST['description'];

$conn->query(
"UPDATE products 
SET name='$name',
price='$price',
description='$description'
WHERE id=$id"
);

header("Location: products.php");
}

$product = $conn->query(
"SELECT * FROM products WHERE id=$id"
)->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Product</h1>

<form method="POST">

<input type="text"
name="name"
value="<?php echo $product['name']; ?>"
required>

<input type="number"
name="price"
value="<?php echo $product['price']; ?>"
required>

<textarea
name="description"
required><?php echo $product['description']; ?></textarea>

<button type="submit" name="update">
Update Product
</button>

</form>

</body>
</html>