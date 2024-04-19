<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit();
}

$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <!-- Include your CSS stylesheets here -->
</head>
<body>

    <h2>Welcome, <?php echo $user_name; ?>!</h2>
    <!-- Include your user dashboard content here -->




    <li class="nav-item">
        <a href="logout.php" class="nav-link <?php echo ($current_page == 'logout.php') ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-power-off"></i>
            <p>Logout</p>
        </a>
    </li>

</body>
</html>
