<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'consumer')
{
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

$consumer_id = $_SESSION['user_id'];

/* Total Orders */

$order_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_orders
     FROM orders
     WHERE consumer_id='$consumer_id'"
);

$order_data = mysqli_fetch_assoc($order_query);

$total_orders = $order_data['total_orders'];

/* Total Spending */

$spending_query = mysqli_query(
    $conn,
    "SELECT SUM(total_amount) AS total_spending
     FROM orders
     WHERE consumer_id='$consumer_id'"
);

$spending_data = mysqli_fetch_assoc($spending_query);

$total_spending = $spending_data['total_spending'];

if($total_spending == NULL)
{
    $total_spending = 0;
}

/* Cart Items */

$cart_items = 0;

if(isset($_SESSION['cart']))
{
    $cart_items = count($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Consumer Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">

    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            🌱 Smart AgriMart
        </a>

        <span class="text-white">
            Consumer: <?php echo $_SESSION['fullname']; ?>
        </span>

    </div>

</nav>

<!-- Main Container -->

<div class="container mt-5">

    <h2 class="mb-4">
        Consumer Dashboard
    </h2>

    <!-- Analytics Cards -->

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h5>📦 Total Orders</h5>

                    <h2>
                        <?php echo $total_orders; ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h5>💰 Total Spending</h5>

                    <h2>
                        ₹<?php echo $total_spending; ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h5>🛒 Cart Items</h5>

                    <h2>
                        <?php echo $cart_items; ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Dashboard Options -->

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h4>🥬 Browse Products</h4>

                    <p>
                        View fresh vegetables from farmers.
                    </p>

                    <a href="browse_products.php"
                       class="btn btn-success">

                        Open

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h4>🛒 My Cart</h4>

                    <p>
                        View products added to cart.
                    </p>

                    <a href="cart.php"
                       class="btn btn-primary">

                        Open

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h4>📦 My Orders</h4>

                    <p>
                        Track your order status.
                    </p>

                    <a href="my_orders.php"
                       class="btn btn-warning">

                        Open

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- Logout -->

    <div class="text-center mt-4">

        <a href="../logout.php"
           class="btn btn-danger">

            Logout

        </a>

    </div>

</div>

<!-- Footer -->

<footer class="bg-dark text-white text-center p-3 mt-5">

    © 2026 Smart AgriMart

    <br>

    Fresh Vegetables Direct From Farmers

</footer>

</body>
</html>