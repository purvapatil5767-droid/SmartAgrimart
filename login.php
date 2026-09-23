<?php

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}
include 'includes/db.php';

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password,$user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'farmer')
            {
                header("Location: farmer/dashboard.php");
            }
            elseif($user['role'] == 'consumer')
            {
                header("Location: consumer/dashboard.php");
            }
            else
            {
                header("Location: admin/dashboard.php");
            }

            exit();
        }
        else
        {
            $error = "Invalid Password!";
        }
    }
    else
    {
        $error = "User Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Login - Smart AgriMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-success text-white text-center">
                    <h3>🌱 Smart AgriMart Login</h3>
                </div>

                <div class="card-body">

                    <?php
                    if(isset($error))
                    {
                        echo "<div class='alert alert-danger'>$error</div>";
                    }
                    ?>

                    <form method="POST">

                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control mb-3"
                            placeholder="Enter Email"
                            required>

                        <label>Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control mb-3"
                            placeholder="Enter Password"
                            required>

                        <button
                            type="submit"
                            name="login"
                            class="btn btn-success w-100">

                            Login

                        </button>

                    </form>

                    <hr>

                    <p class="text-center">
                        Don't have an account?
                        <a href="register.php">
                            Register Here
                        </a>
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>