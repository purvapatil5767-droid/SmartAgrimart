<?php
session_start();
include '../includes/db.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM products WHERE id='$id'"
);

$product = mysqli_fetch_assoc($result);

if(isset($_POST['update_product']))
{
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];

    $sql = "UPDATE products SET
            product_name='$product_name',
            price='$price',
            quantity='$quantity',
            description='$description'
            WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        header("Location: manage_products.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Edit Product</h2>

<form method="POST">

    <input type="text"
           name="product_name"
           value="<?php echo $product['product_name']; ?>"
           required><br><br>

    <input type="number"
           name="price"
           value="<?php echo $product['price']; ?>"
           required><br><br>

    <input type="number"
           name="quantity"
           value="<?php echo $product['quantity']; ?>"
           required><br><br>

    <textarea name="description"><?php echo $product['description']; ?></textarea>

    <br><br>

    <button type="submit" name="update_product">
        Update Product
    </button>

</form>

</body>
</html>