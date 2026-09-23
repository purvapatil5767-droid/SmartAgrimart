<?php
session_start();
include '../includes/db.php';

$order_id = $_GET['order_id'];

if(isset($_POST['update']))
{
    $status = $_POST['status'];

    $sql = "UPDATE orders
            SET status='$status'
            WHERE id='$order_id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location: orders.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Order Status</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Update Order Status</h2>

<form method="POST">

    <select name="status" required>
        <option value="Pending">Pending</option>
        <option value="Confirmed">Confirmed</option>
        <option value="Packed">Packed</option>
        <option value="Delivered">Delivered</option>
    </select>

    <br><br>

    <button type="submit" name="update">
        Update Status
    </button>

</form>

</body>
</html>