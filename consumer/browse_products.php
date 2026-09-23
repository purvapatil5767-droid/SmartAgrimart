<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'consumer')
{
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql = "SELECT * FROM products
            WHERE product_name LIKE '%$search%'";
}
else
{
    $sql = "SELECT * FROM products";
}

$result = mysqli_query($conn,$sql);

$product_count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Browse Products</title>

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
        🥬 Available Vegetables
    </h2>

    <!-- Product Count -->

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card shadow-lg border-0">

                <div class="card-body text-center">

                    <h5>Total Products</h5>

                    <h2><?php echo $product_count; ?></h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Search Form -->

    <div class="card shadow-lg border-0 mb-4">

        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <div class="col-md-10">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search vegetables...">

                    </div>

                    <div class="col-md-2">

                        <button type="submit"
                                class="btn btn-success w-100">

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- Products Table -->

    <div class="card shadow-lg border-0">

        <div class="card-header bg-success text-white">

            <h4 class="mb-0">
                Product List
            </h4>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-success">

                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php while($row=mysqli_fetch_assoc($result)){ ?>

                    <tr>

                        <td><?php echo $row['product_name']; ?></td>

                        <td>₹<?php echo $row['price']; ?></td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td><?php echo $row['description']; ?></td>

                        <td>

                            <a href="add_to_cart.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-success btn-sm">

                                Add to Cart

                            </a>

                        </td>
                        <td>
                            <img src="../uploads/<?php echo $row['image']; ?>"
                            width="100"
                            height="100"
                            style="object-fit:cover;">
                        </td>

                        <td>
                            <?php if(!empty($row['image'])) { ?>
                            <img src="../uploads/<?php echo $row['image']; ?>"
                            width="100"
                            height="100"
                            style="object-fit:cover;border-radius:10px;">
                            <?php } else { ?>
                            No Image
                            <?php } ?>
                        </td>

                    </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="mt-4">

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