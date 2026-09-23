<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'consumer')
{
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

$consumer_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders
        WHERE consumer_id='$consumer_id'
        ORDER BY order_date DESC";

$result = mysqli_query($conn, $sql);

$order_count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>

<head>

    <title>My Orders</title>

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

<!-- Main Container -->

<div class="container mt-5">

    <h2 class="mb-4">
        📦 My Orders
    </h2>

    <!-- Order Summary Card -->

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h5>Total Orders</h5>

                    <h2>
                        <?php echo $order_count; ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Orders Table -->

    <div class="card shadow-lg border-0">

        <div class="card-header bg-success text-white">

            <h4 class="mb-0">
                Order History
            </h4>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-success">

                    <tr>
                        <th>Order ID</th>
                        <th>Total Amount (₹)</th>
                        <th>Status</th>
                        <th>Order Date</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php
                    if($order_count > 0)
                    {
                        while($row = mysqli_fetch_assoc($result))
                        {
                    ?>

                    <tr>

                        <td>
                            #<?php echo $row['id']; ?>
                        </td>

                        <td>
                            ₹<?php echo $row['total_amount']; ?>
                        </td>

                        <td>

                            <?php
                            if($row['status'] == "Pending")
                            {
                                echo "<span class='badge bg-warning'>Pending</span>";
                            }
                            elseif($row['status'] == "Confirmed")
                            {
                                echo "<span class='badge bg-primary'>Confirmed</span>";
                            }
                            elseif($row['status'] == "Packed")
                            {
                                echo "<span class='badge bg-info'>Packed</span>";
                            }
                            elseif($row['status'] == "Delivered")
                            {
                                echo "<span class='badge bg-success'>Delivered</span>";
                            }
                            else
                            {
                                echo "<span class='badge bg-secondary'>".$row['status']."</span>";
                            }
                            ?>

                        </td>

                        <td>
                            <?php echo $row['order_date']; ?>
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
                                No orders found.
                            </td>
                        </tr>";
                    }
                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Buttons -->

    <div class="mt-4">

        <a href="browse_products.php"
           class="btn btn-success">

            Continue Shopping

        </a>

        <a href="dashboard.php"
           class="btn btn-secondary">

            Back to Dashboard

        </a>

    </div>

</div>

<!-- Footer -->

<footer class="bg-dark text-white text-center p-3 mt-5">

    © 2026 Smart AgriMart

    <br>

    Connecting Farmers Directly with Consumers

</footer>

</body>
</html>