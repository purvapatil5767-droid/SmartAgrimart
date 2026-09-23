<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'farmer')
{
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

$farmer_id = $_SESSION['user_id'];

/* Total Products */

$product_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total_products
     FROM products
     WHERE farmer_id='$farmer_id'"
);

$product_data = mysqli_fetch_assoc($product_query);
$total_products = $product_data['total_products'];

/* Total Orders */

$order_query = mysqli_query(
    $conn,
    "SELECT COUNT(DISTINCT orders.id) AS total_orders
     FROM orders
     JOIN order_items
     ON orders.id = order_items.order_id
     JOIN products
     ON products.id = order_items.product_id
     WHERE products.farmer_id='$farmer_id'"
);

$order_data = mysqli_fetch_assoc($order_query);
$total_orders = $order_data['total_orders'];

/* Total Revenue */

$revenue_query = mysqli_query(
    $conn,
    "SELECT SUM(order_items.subtotal) AS revenue
     FROM order_items
     JOIN products
     ON products.id = order_items.product_id
     WHERE products.farmer_id='$farmer_id'"
);

$revenue_data = mysqli_fetch_assoc($revenue_query);

$total_revenue = $revenue_data['revenue'];

if($total_revenue == NULL)
{
    $total_revenue = 0;
}

/* Revenue Chart */

$chart_query = mysqli_query(
    $conn,
    "SELECT MONTH(orders.order_date) AS month,
            SUM(order_items.subtotal) AS revenue
     FROM order_items
     JOIN orders
     ON orders.id = order_items.order_id
     JOIN products
     ON products.id = order_items.product_id
     WHERE products.farmer_id='$farmer_id'
     GROUP BY MONTH(orders.order_date)
     ORDER BY MONTH(orders.order_date)"
);

$months = [];
$revenues = [];

$month_names = [
    1=>"Jan",2=>"Feb",3=>"Mar",4=>"Apr",
    5=>"May",6=>"Jun",7=>"Jul",8=>"Aug",
    9=>"Sep",10=>"Oct",11=>"Nov",12=>"Dec"
];

while($row = mysqli_fetch_assoc($chart_query))
{
    $months[] = $month_names[$row['month']];
    $revenues[] = $row['revenue'];
}

/* Top Selling Products */

$top_products = mysqli_query(
    $conn,
    "SELECT products.product_name,
            SUM(order_items.quantity) AS sold
     FROM order_items
     JOIN products
     ON products.id = order_items.product_id
     WHERE products.farmer_id='$farmer_id'
     GROUP BY products.id
     ORDER BY sold DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Farmer Dashboard</title>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        body{
            background:#f4f6f9;
            font-family:'Segoe UI',sans-serif;
        }

        .navbar{
            position:sticky;
            top:0;
            z-index:1000;
        }

        .dashboard-card{
            border:none;
            border-radius:20px;
            transition:0.3s;
            color:white;
        }

        .dashboard-card:hover{
            transform:translateY(-8px);
        }

        .card-green{
            background:linear-gradient(135deg,#28a745,#20c997);
        }

        .card-blue{
            background:linear-gradient(135deg,#0d6efd,#6610f2);
        }

        .card-orange{
            background:linear-gradient(135deg,#fd7e14,#ffc107);
        }

        .action-card{
            border:none;
            border-radius:20px;
            transition:0.3s;
        }

        .action-card:hover{
            transform:scale(1.03);
            box-shadow:0 10px 20px rgba(0,0,0,0.15);
        }

        .card-header{
            font-weight:bold;
        }

        .btn{
            border-radius:10px;
        }

        footer{
            margin-top:50px;
        }

        #revenueChart{
            max-height:400px;
        }

    </style>

</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="#">
🌱 Smart AgriMart
</a>

<div class="ms-auto text-white">

<i class="bi bi-person-circle"></i>

<?php echo $_SESSION['fullname']; ?>

</div>

</div>

</nav>

<div class="container mt-5">

    <h2 class="mb-4">
        📊 Farmer Dashboard
    </h2>

    <!-- Analytics Cards -->
<div class="row g-4 mb-4">

<div class="col-md-4">

<div class="card dashboard-card card-green shadow">

<div class="card-body text-center">

<h5>
<i class="bi bi-box-seam"></i>
Total Products
</h5>

<h1>
<?php echo $total_products; ?>
</h1>

</div>
</div>
</div>

<div class="col-md-4">

<div class="card dashboard-card card-blue shadow">

<div class="card-body text-center">

<h5>
<i class="bi bi-cart-check"></i>
Total Orders
</h5>

<h1>
<?php echo $total_orders; ?>
</h1>

</div>
</div>
</div>

<div class="col-md-4">

<div class="card dashboard-card card-orange shadow">

<div class="card-body text-center">

<h5>
<i class="bi bi-currency-rupee"></i>
Revenue
</h5>

<h1>
₹<?php echo $total_revenue; ?>
</h1>

</div>
</div>
</div>

</div>
    <!-- Menu Cards -->

   <div class="row g-4">

<div class="col-md-4">

<div class="card action-card shadow">

<div class="card-body text-center">

<h2>➕</h2>

<h4>Add Product</h4>

<p>Add new vegetables and fruits.</p>

<a href="add_product.php"
class="btn btn-success w-100">
Open
</a>

</div>
</div>
</div>

<div class="col-md-4">

<div class="card action-card shadow">

<div class="card-body text-center">

<h2>📦</h2>

<h4>Manage Products</h4>

<p>Edit and remove products.</p>

<a href="manage_products.php"
class="btn btn-primary w-100">
Open
</a>

</div>
</div>
</div>

<div class="col-md-4">

<div class="card action-card shadow">

<div class="card-body text-center">

<h2>🛒</h2>

<h4>Orders</h4>

<p>Track customer orders.</p>

<a href="orders.php"
class="btn btn-warning w-100">
Open
</a>

</div>
</div>
</div>

</div>

    <!-- Revenue Chart -->

    <div class="card shadow mt-4">

        <div class="card-header bg-success text-white">

            Monthly Revenue Analytics

        </div>

        <div style="height:400px;">

            <canvas id="revenueChart"></canvas>
        </div>

    </div>

    <!-- Top Products -->

    <div class="card shadow mt-4">

        <div class="card-header bg-success text-white">

            🏆 Top Selling Products

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-success">

                <tr>

                    <th>Product Name</th>
                    <th>Units Sold</th>

                </tr>

                </thead>

                <tbody>

                <?php
                if(mysqli_num_rows($top_products) > 0)
                {
                    while($row = mysqli_fetch_assoc($top_products))
                    {
                ?>

                <tr>

                    <td><?php echo $row['product_name']; ?></td>

                    <td><?php echo $row['sold']; ?></td>

                </tr>

                <?php
                    }
                }
                else
                {
                ?>

                <tr>

                    <td colspan="2" class="text-center">

                        No sales yet

                    </td>

                </tr>

                <?php
                }
                ?>

                </tbody>

            </table>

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

    Connecting Farmers Directly with Consumers

</footer>

<script>

const ctx = document.getElementById('revenueChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: <?php echo json_encode($months); ?>,

        datasets: [{

            label: 'Revenue (₹)',

            data: <?php echo json_encode($revenues); ?>,

            borderWidth: 2

        }]
    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {
                display: true
            }

        },

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});

</script>
</body>
</html>