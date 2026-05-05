<?php
$conn = new mysqli("localhost","root","","shopsphere_db");

if($conn->connect_error){
    die("Connection Failed");
}

session_start();
?>