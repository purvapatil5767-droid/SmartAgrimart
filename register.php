<?php

include 'includes/db.php';

if(isset($_POST['register']))
{
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$check);

    if(mysqli_num_rows($result) > 0)
    {
        $error = "Email already registered!";
    }
    else
    {
        $sql = "INSERT INTO users
                (fullname,email,password,role)
                VALUES
                ('$fullname','$email','$password','$role')";

        if(mysqli_query($conn,$sql))
        {
            $success = "Registration Successful!";
        }
        else
        {
            $error = "Registration Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Register - Smart AgriMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-success text-white text-center">
                    <h3>🌱 Smart AgriMart Registration</h3>
                </div>

                <div class="card-body">

                    <?php
                    if(isset($success))
                    {
                        echo "<div class='alert alert-success'>$success</div>";
                    }

                    if(isset($error))
                    {
                        echo "<div class='alert alert-danger'>$error</div>";
                    }
                    ?>

                    <form method="POST">

                        <label>Full Name</label>

                        <input
                            type="text"
                            name="fullname"
                            class="form-control mb-3"
                            placeholder="Enter Full Name"
                            required>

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

                        <label>Select Role</label>

                        <select
                            name="role"
                            class="form-select mb-3"
                            required>

                            <option value="">Choose Role</option>

                            <option value="farmer">
                                Farmer
                            </option>

                            <option value="consumer">
                                Consumer
                            </option>

                        </select>

                        <button
                            type="submit"
                            name="register"
                            class="btn btn-success w-100">

                            Register

                        </button>

                    </form>

                    <hr>

                    <p class="text-center">
                        Already have an account?
                        <a href="login.php">
                            Login Here
                        </a>
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>