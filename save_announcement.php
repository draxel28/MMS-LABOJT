<?php
// Include the file containing the database connection code
require 'includes/config.php';

// Process form submission and save announcement to the database
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $title = htmlspecialchars(trim($_POST["title"]));
    $content = htmlspecialchars(trim($_POST["content"]));
    $data = date("Y-m-d"); // Current date

    // Prepare SQL statement
    $sql = "INSERT INTO announcement (title, content, data) VALUES (?, ?, ?)";
    
    // Prepare and bind parameters
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $title, $content, $data);

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect to a success page or any other page
        header("Location: admin.php?success=true");
        exit();
    } else {
        // Display error message
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>
