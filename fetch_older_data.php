<?php
include('includes/config.php');


$oldestTimestamp = isset($_GET['oldestTimestamp']) ? $_GET['oldestTimestamp'] : null;

// Query to fetch older data from the database
$query = "SELECT * FROM blog WHERE created_at < '$oldestTimestamp' ORDER BY created_at DESC LIMIT 10";
$result = mysqli_query($conn, $query);

// Check if there are any older blog posts
if ($result && mysqli_num_rows($result) > 0) {
    // Start building the HTML content for the older blog posts
    $html = "";
    while ($row = mysqli_fetch_assoc($result)) {
        // Append each blog post to the HTML content
        $title = $row['title'];
        $category = $row['category'];
        $content = $row['content'];
        $author = $row['author'];
        $time = $row['created_at'];
        $photo = $row['blogpict'];
        
        $html .= "<article class='blog-post'>";
        $html .= "<h2 class='blog-post-title' style='font-weight: 400;'>$title</h2>";
        $html .= "<p class='blog-post-meta'>$time by <a href='#'>$author</a></p>";
        if (!empty($photo)) {
            $html .= "<div class='col-auto d-none d-lg-block p-2'>";
            $html .= "<img src='uploads/$photo' alt='Thumbnail' width='650PX' height='300PX'>";
            $html .= "</div>";
        }
        $html .= "<p>$content</p>";
        $html .= "<hr>";
        $html .= "</article>";
    }
    // Output the HTML content
    echo $html;
} else {
    // If there are no older blog posts, return an empty response
    echo "No older data found";
}

// Close the database connection
mysqli_close($conn);
?>
