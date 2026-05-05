<?php include("db.php"); ?>

<?php

if(isset($_POST['submit'])){

$name=$_POST['name'];
$price=$_POST['price'];
$description=$_POST['description'];

$conn->query(
"INSERT INTO products(name,price,description)
VALUES('$name','$price','$description')"
);

header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add Product</h1>

<form method="POST">

<input type="text" 
name="name" 
placeholder="Product Name" 
required>

<input type="number" 
name="price" 
placeholder="Product Price" 
required>

<textarea 
name="description" 
placeholder="Description"
required></textarea>

<button type="submit" name="submit">
Add Product
</button>

</form>

</body>
</html>