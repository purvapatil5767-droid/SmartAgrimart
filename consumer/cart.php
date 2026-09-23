<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'consumer')
{
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>

    <title>My Cart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">

    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            🌱 Smart AgriMart
        </a>

        <span class="text-white">
            Consumer: <?php echo $_SESSION['fullname']; ?>
        </span>

    </div>

</nav>

<div class="container mt-5">

    <h2 class="mb-4">
        🛒 Shopping Cart
    </h2>

    <?php
    $total = 0;
    $item_count = 0;

    if(isset($_SESSION['cart']))
    {
        $item_count = count($_SESSION['cart']);
    }
    ?>

    <!-- Cart Summary Card -->

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h5>Total Items</h5>

                    <h2><?php echo $item_count; ?></h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Cart Table -->

    <div class="card shadow-lg border-0">

        <div class="card-header bg-success text-white">

            <h4 class="mb-0">
                Cart Items
            </h4>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-success">

                    <tr>
                        <th>Product</th>
                        <th>Price (₹)</th>
                        <th>Quantity</th>
                        <th>Subtotal (₹)</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php

                    if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0)
                    {
                        foreach($_SESSION['cart'] as $product_id => $quantity)
                        {
                            $sql = "SELECT * FROM products WHERE id='$product_id'";
                            $result = mysqli_query($conn,$sql);

                            $product = mysqli_fetch_assoc($result);

                            $subtotal = $product['price'] * $quantity;
                            $total += $subtotal;
                    ?>

                    <tr>

                        <td><?php echo $product['product_name']; ?></td>

                        <td>₹<?php echo $product['price']; ?></td>

                        <td><?php echo $quantity; ?></td>

                        <td>₹<?php echo $subtotal; ?></td>

                        <td>
                            <img src="../uploads/<?php echo $product['image']; ?>"
                            width="80"
                            height="80"style="object-fit:cover;border-radius:10px;">
                        </td>

                    </tr>

                    <?php
                        }
                    }
                    else
                    {
                        echo "
                        <tr>
                            <td colspan='4' class='text-center'>
                                Your cart is empty.
                            </td>
                        </tr>";
                    }
                    ?>

                    </tbody>

                    <tfoot>

                    <tr class="table-secondary">

                        <th colspan="3">
                            Total Amount
                        </th>

                        <th>
                            ₹<?php echo $total; ?>
                        </th>

                    </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>

    <!-- Action Buttons -->

    <div class="mt-4">

        <a href="checkout.php"
           class="btn btn-success">

            Proceed to Checkout

        </a>

        <a href="browse_products.php"
           class="btn btn-primary">

            Continue Shopping

        </a>

        <a href="dashboard.php"
           class="btn btn-secondary">

            Back to Dashboard

        </a>

    </div>

</div>

<footer class="bg-dark text-white text-center p-3 mt-5">

    © 2026 Smart AgriMart

    <br>

    Connecting Farmers Directly with Consumers

</footer>

</body>
</html>