<?php

include('includes/config.php');

// Sign Up Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    $username = $_POST['username']; // Get username from form input
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role']; // Include role selection in sign-up form

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = "Username, email, password, and confirm password are required!";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } else {
        $hashed_password = md5($password);

        // Check if email already exists
        $check_email_sql = "SELECT * FROM users WHERE email = '$email'";
        $check_email_result = $conn->query($check_email_sql);

        if ($check_email_result->num_rows > 0) {
            $error_message = "Email already exists!";
        } else {
            // Check if username already exists
            $check_username_sql = "SELECT * FROM users WHERE username = '$username'";
            $check_username_result = $conn->query($check_username_sql);

            if ($check_username_result->num_rows > 0) {
                $error_message = "Username already exists!";
            } else {
                $insert_sql = "INSERT INTO users (name, email, password, user_type) VALUES ('$name', '$email', '$hashed_password', '$role')";
                if ($conn->query($insert_sql) === TRUE) {
                    $success_message = "User registered successfully!";
                    // JavaScript to delay redirect
                    echo "<script>
                            setTimeout(function() {
                                window.location.href = 'index.php';
                            }, 1500); // 1500 milliseconds = 1.5 seconds
                         </script>";
                } else {
                    $error_message = "Error: " . $conn->error;
                }
            }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ATS Membership Management SYSTEM - Sign Up</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <link rel="icon" href="./dist/img/ATS-PUPMB-LOGO.png" type="image/gif" />
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: none; /* Remove the background image */
        }

        .login-box {
            width: 100%;
            max-width: 400px; /* Adjust as needed */
            text-align: center;
        }

        .login-logo a {
            color: black;
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-weight: 500;
        }


              .btn:hover {
    opacity: 0.8;
  }

        .login-box .login-logo {
            margin-bottom: 30px; /* Adjust as needed */
        }
    </style>
</head>

<body>
    <div class="login-box">
        <div class="login-logo">
            <a href=""><b>Membership Management</b> System</a>
        </div>
        <!-- /.login-logo -->
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Register Here!</p>

                <?php
                if (isset($error_message)) {
                    echo '<div class="alert alert-danger">' . $error_message . '</div>';
                } elseif (isset($success_message)) {
                    echo '<div class="alert alert-success">' . $success_message . '</div>';
                }
                ?>

                <!-- Sign Up Form -->
                <form action="" method="POST">
    <div class="input-group mb-3">
        <input type="email" class="form-control" name="email" placeholder="Email">
        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-envelope"></span>
            </div>
        </div>
    </div>
    <div class="input-group mb-3">
        <input type="text" class="form-control" name="username" placeholder="Username">
        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-user"></span> <!-- Change icon to user icon -->
            </div>
        </div>
    </div>
    <div class="input-group mb-3">
        <input type="password" class="form-control" name="password" id="password" placeholder="Password">
        <div class="input-group-append">
            <div class="input-group-text show-password-icon" onclick="togglePasswordVisibility('password')">
                <span class="fas fa-eye"></span>
            </div>
        </div>
    </div>
    <div class="input-group mb-3">
        <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
        <div class="input-group-append">
            <div class="input-group-text show-password-icon" onclick="togglePasswordVisibility('confirm_password')">
                <span class="fas fa-eye"></span>
            </div>
        </div>
    </div>
    <div class="input-group mb-3">
        <select name="role" class="form-control">
            <option value="user">User</option>
            <option value="admin">Admin</option>
            <!-- Add more roles as needed -->
        </select>
    </div>
    <div class="row">
        <div class="col-12">
            <button style="background-color: rgb(185, 0, 46); border: none; transition: 0.2s; " type="submit" name="signup" class="btn btn-primary btn-block">Register</button>
        </div>
        <!-- /.col -->
    </div>
    <!-- Sign Up Form -->
    <p class="mt-3">Already Registered? <a href="index.php">Login Here!</a></p>
</form>

            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>
    <script>
        function togglePasswordVisibility(inputId) {
            var passwordInput = document.getElementById(inputId);
            var passwordIcon = passwordInput.nextElementSibling;

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                passwordIcon.innerHTML = '<span class="fas fa-eye-slash"></span>';
            } else {
                passwordInput.type = "password";
                passwordIcon.innerHTML = '<span class="fas fa-eye"></span>';
            }
        }
    </script>
</body>
</html>
