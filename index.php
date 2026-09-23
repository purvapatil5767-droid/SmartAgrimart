<!DOCTYPE html>
<html>
<head>
    <title>Smart AgriMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .hero{
            background: linear-gradient(to right,#198754,#20c997);
            color:white;
            padding:100px 0;
        }

        .feature-card{
            transition:0.3s;
        }

        .feature-card:hover{
            transform:translateY(-10px);
        }
    </style>
</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            🌱 Smart AgriMart
        </a>

        <div>

            <a href="login.php" class="btn btn-light me-2">
                Login
            </a>

            <a href="register.php" class="btn btn-warning">
                Register
            </a>

        </div>

    </div>
</nav>

<!-- Hero Section -->

<section class="hero text-center">

    <div class="container">

        <h1 class="display-3 fw-bold">
            Smart AgriMart
        </h1>

        <p class="lead mt-3">
            Connecting Farmers Directly with Consumers
        </p>

        <p>
            Buy fresh vegetables directly from local farmers
            without middlemen.
        </p>

        <a href="register.php"
           class="btn btn-light btn-lg me-3">
            Get Started
        </a>

        <a href="login.php"
           class="btn btn-outline-light btn-lg">
            Login
        </a>

    </div>

</section>

<!-- Features -->

<div class="container mt-5">

    <h2 class="text-center mb-5">
        Why Choose Smart AgriMart?
    </h2>

    <div class="row">

        <div class="col-md-3 mb-4">

            <div class="card shadow feature-card">

                <div class="card-body text-center">

                    <h1>🥬</h1>

                    <h4>Fresh Vegetables</h4>

                    <p>
                        Get farm-fresh vegetables directly
                        from farmers.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card shadow feature-card">

                <div class="card-body text-center">

                    <h1>🚜</h1>

                    <h4>Direct Farmers</h4>

                    <p>
                        Connect directly with local farmers.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card shadow feature-card">

                <div class="card-body text-center">

                    <h1>💰</h1>

                    <h4>Fair Pricing</h4>

                    <p>
                        Eliminate middlemen and reduce costs.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card shadow feature-card">

                <div class="card-body text-center">

                    <h1>📦</h1>

                    <h4>Easy Ordering</h4>

                    <p>
                        Browse, cart and order in minutes.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- About Section -->

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h3>About Smart AgriMart</h3>

            <p>
                Smart AgriMart is a web-based platform that
                connects farmers directly with consumers.
                Farmers can list their products, manage orders,
                and sell vegetables online while consumers can
                browse products, place orders, and track their
                purchases.
            </p>

        </div>

    </div>

</div>

<!-- Footer -->

<footer class="bg-dark text-white text-center p-4 mt-5">

    © 2026 Smart AgriMart

    <br>

    Developed using HTML, CSS, JavaScript, PHP and MySQL

</footer>

</body>
</html>