<?php include("db.php"); ?>

<?php

if(isset($_POST['submit'])){

$email=$_POST['email'];
$password=$_POST['password'];

$result=$conn->query(
"SELECT * FROM users
WHERE email='$email'
AND password='$password'"
);

if($result->num_rows>0){

$user=$result->fetch_assoc();

$_SESSION['username']=$user['username'];

setcookie(
"user",
$user['username'],
time()+3600
);

header("Location: dashboard.php");

}else{

echo "<script>alert('Invalid Login');</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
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

<h1>User Login</h1>

<form method="POST">

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit" name="submit">
Login
</button>

</form>

</body>
</html>