<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'farmer')
{
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

$farmer_id = $_SESSION['user_id'];

$sql = "
SELECT
    orders.id AS order_id,
    products.product_name,
    order_items.quantity,
    orders.status,
    orders.order_date
FROM order_items
JOIN products
ON order_items.product_id = products.id
JOIN orders
ON order_items.order_id = orders.id
WHERE products.farmer_id='$farmer_id'
ORDER BY orders.order_date DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Farmer Orders</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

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
            Farmer: <?php echo $_SESSION['fullname']; ?>
        </span>

    </div>

</nav>

<div class="container mt-5">

    <div class="card shadow-lg">

        <div class="card-header bg-success text-white">

            <h3 class="mb-0">
                🛒 Received Orders
            </h3>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-success">

                    <tr>

                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    <?php
                    if(mysqli_num_rows($result) > 0)
                    {
                        while($row = mysqli_fetch_assoc($result))
                        {
                    ?>

                    <tr>

                        <td>
                            #<?php echo $row['order_id']; ?>
                        </td>

                        <td>
                            <?php echo $row['product_name']; ?>
                        </td>

                        <td>
                            <?php echo $row['quantity']; ?>
                        </td>

                        <td>

                        <?php
                        if($row['status']=="Pending")
                        {
                            echo "<span class='badge bg-warning text-dark'>Pending</span>";
                        }
                        elseif($row['status']=="Confirmed")
                        {
                            echo "<span class='badge bg-primary'>Confirmed</span>";
                        }
                        elseif($row['status']=="Packed")
                        {
                            echo "<span class='badge bg-info text-dark'>Packed</span>";
                        }
                        else
                        {
                            echo "<span class='badge bg-success'>Delivered</span>";
                        }
                        ?>

                        </td>

                        <td>
                            <?php echo $row['order_date']; ?>
                        </td>

                        <td>

                        <?php if($row['status']=="Pending"){ ?>

                            <a href="update_status.php?order_id=<?php echo $row['order_id']; ?>"
                               class="btn btn-warning btn-sm">
                               ⏳ Confirm Order
                            </a>

                        <?php } elseif($row['status']=="Confirmed"){ ?>

                            <a href="update_status.php?order_id=<?php echo $row['order_id']; ?>"
                               class="btn btn-info btn-sm">
                               📦 Pack Order
                            </a>

                        <?php } elseif($row['status']=="Packed"){ ?>

                            <a href="update_status.php?order_id=<?php echo $row['order_id']; ?>"
                               class="btn btn-success btn-sm">
                               🚚 Deliver Order
                            </a>

                        <?php } else { ?>

                            <span class="badge bg-success">
                                ✅ Delivered
                            </span>

                        <?php } ?>

                        </td>

                    </tr>

                    <?php
                        }
                    }
                    else
                    {
                    ?>

                    <tr>

                        <td colspan="6" class="text-center">

                            No Orders Received Yet

                        </td>

                    </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <div class="text-center mt-3">

                <a href="dashboard.php"
                   class="btn btn-secondary">

                    ← Back to Dashboard

                </a>

            </div>

        </div>

    </div>

</div>

<footer class="bg-dark text-white text-center p-3 mt-5">

    © 2026 Smart AgriMart

</footer>

</body>
</html>