<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'farmer')
{
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

$farmer_id = $_SESSION['user_id'];

$sql = "SELECT * FROM products WHERE farmer_id='$farmer_id'";
$result = mysqli_query($conn, $sql);

$total_products = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Manage Products</title>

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

    <h2 class="mb-4">
        📦 Manage Products
    </h2>

    <!-- Product Count Card -->

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h5>Total Products</h5>

                    <h2>
                        <?php echo $total_products; ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Product Table -->

    <div class="card shadow-lg border-0">

        <div class="card-header bg-success text-white">

            <h4 class="mb-0">
                My Product List
            </h4>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-success">

                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price (₹)</th>
                        <th>Quantity (Kg)</th>
                        <th>Description</th>
                        <th>Actions</th>
                        <th>Image</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php while($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['product_name']; ?></td>

                        <td><?php echo $row['price']; ?></td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td><?php echo $row['description']; ?></td>

                        <td>

                            <a href="edit_product.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-primary btn-sm">

                                Edit

                            </a>

                            <a href="delete_product.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this product?');">

                                Delete

                            </a>

                        </td>

                        <td>
                            <img src="../uploads/<?php echo $row['image']; ?>"
                            width="80"
                            height="80"
                            style="object-fit:cover;">
                        </td>

                    </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="mt-4">

        <a href="add_product.php"
           class="btn btn-success">

            ➕ Add New Product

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