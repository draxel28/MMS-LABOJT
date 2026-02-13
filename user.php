<?php

require 'includes/config.php';

// Establish database connection (assuming $conn is defined)
$sql = "SELECT * FROM announcement ORDER BY data DESC";
$result = $conn->query($sql);

if ($result) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Announcements</title>
    </head>
    <body>
        <h2>Announcements</h2>
        <?php
        while ($row = $result->fetch_assoc()) {
            echo "<h3>{$row['title']}</h3>";
            echo "<p>{$row['content']}</p>";
            echo "<p>Data: {$row['data']}</p>";
        }
        ?>
    </body>
    </html>
    <?php
} else {
    echo "Error: " . $conn->error;
}
?>
