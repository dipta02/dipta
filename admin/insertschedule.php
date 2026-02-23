<?php
// Include your database configuration
include("../config/db.php");

// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect POST data safely
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $link_text = $_POST['link_text'] ?? '';
    $link_url = $_POST['link_url'] ?? '';
    $status = $_POST['status'] ?? 'active'; // example field
    $background_color = $_POST['background_color'] ?? '#ffffff';

    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO schedule (title, content, link_text, link_url, status, background_color) 
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $title, $content, $link_text, $link_url, $status, $background_color);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Data inserted successfully!";
    } else {
        echo "Failed to insert data: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection (optional if persistent connection)
$conn->close();
?>
