<?php

session_start();
include '../includes/db.php';

$id = $_GET['id'];

$sql = "DELETE FROM products WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: manage_products.php");
exit();

?>