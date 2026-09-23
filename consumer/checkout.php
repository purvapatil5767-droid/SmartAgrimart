<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

if(!isset($_SESSION['cart']) || empty($_SESSION['cart']))
{
    echo "Cart is empty";
    exit();
}

$consumer_id = $_SESSION['user_id'];

$total = 0;

foreach($_SESSION['cart'] as $product_id => $quantity)
{
    $result = mysqli_query(
        $conn,
        "SELECT * FROM products WHERE id='$product_id'"
    );

    $product = mysqli_fetch_assoc($result);

    $total += $product['price'] * $quantity;
}

mysqli_query(
    $conn,
    "INSERT INTO orders
    (consumer_id,total_amount,status)
    VALUES
    ('$consumer_id','$total','Pending')"
);

$order_id = mysqli_insert_id($conn);

foreach($_SESSION['cart'] as $product_id => $quantity)
{
    $result = mysqli_query(
        $conn,
        "SELECT * FROM products WHERE id='$product_id'"
    );

    $product = mysqli_fetch_assoc($result);

    $subtotal = $product['price'] * $quantity;

    mysqli_query(
        $conn,
        "INSERT INTO order_items
        (order_id,product_id,quantity,subtotal)
        VALUES
        ('$order_id','$product_id','$quantity','$subtotal')"
    );
}

unset($_SESSION['cart']);

echo "<h2>Order Placed Successfully!</h2>";
echo "<a href='dashboard.php'>Back to Dashboard</a>";
?>
<!DOCTYPE html>
<html>
<head>

    <title>Order Successful</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-lg border-0 text-center">

                <div class="card-body p-5">

                    <h1 class="text-success">
                        ✅ Order Placed Successfully!
                    </h1>

                    <hr>

                    <h4>
                        Thank you for shopping with Smart AgriMart
                    </h4>

                    <p class="mt-3">
                        Your order has been received and is currently
                        <strong>Pending</strong>.
                    </p>

                    <p>
                        Order ID:
                        <strong>#<?php echo $order_id; ?></strong>
                    </p>

                    <p>
                        Total Amount:
                        <strong>₹<?php echo $total; ?></strong>
                    </p>

                    <div class="mt-4">

                        <a href="dashboard.php"
                           class="btn btn-success">

                            Back to Dashboard

                        </a>

                        <a href="my_orders.php"
                           class="btn btn-primary">

                            View My Orders

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>