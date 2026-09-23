<?php
session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'farmer')
{
    header("Location: ../login.php");
    exit();
}

$message = "";

if(isset($_POST['add_product']))
{
    $farmer_id = $_SESSION['user_id'];

    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];

    $image_name = "";

    // Debug Upload
    if(isset($_FILES['image']))
    {
        
    }

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0)
    {
        $image_name = time() . "_" . basename($_FILES['image']['name']);

        $target_path = "../uploads/" . $image_name;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $target_path))
        {
            $message = "Image uploaded successfully.";
        }
        else
        {
            $message = "Image upload failed.";
        }
    }

    $sql = "INSERT INTO products
            (farmer_id, product_name, price, quantity, description, image)
            VALUES
            (
                '$farmer_id',
                '$product_name',
                '$price',
                '$quantity',
                '$description',
                '$image_name'
            )";

    if(mysqli_query($conn, $sql))
    {
        $message .= "<br>Product added successfully.";
    }
    else
    {
        $message .= "<br>Database Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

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

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow-lg">

                <div class="card-header bg-success text-white">
                    <h2>➕ Add Vegetable</h2>
                </div>

                <div class="card-body">

                    <?php
                    if($message != "")
                    {
                        echo "<div class='alert alert-info'>$message</div>";
                    }
                    ?>

                    <form action="add_product.php" method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label>Vegetable Name</label>
                            <input type="text"
                                   name="product_name"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label>Price (₹)</label>
                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label>Quantity (Kg)</label>
                            <input type="number"
                                   name="quantity"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description"
                                      rows="4"
                                      class="form-control"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>Product Image</label>
                            <input type="file"
                                   name="image"
                                   class="form-control"
                                   accept="image/*">
                        </div>

                        <button type="submit"
                                name="add_product"
                                class="btn btn-success w-100">
                            Add Product
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <a href="dashboard.php"
                           class="btn btn-secondary">
                            Back to Dashboard
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>