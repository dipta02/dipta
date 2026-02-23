<?php
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $heading = $_POST['heading'] ?? '';
    $paragraph = $_POST['paragraph'] ?? '';
    $background_color = $_POST['background_color'] ?? '';

    // Upload folder (server path)
    $target_dir = "../uploads/";

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (!empty($_FILES["image"]["name"])) {

        $file_name = $_FILES["image"]["name"];
        $file_tmp = $_FILES["image"]["tmp_name"];
        $file_size = $_FILES["image"]["size"];

        $allowed = ['jpg','jpeg','png','gif'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed)) {
            die("Invalid file type");
        }

        if ($file_size > 5 * 1024 * 1024) {
            die("File too large (Max 5MB)");
        }

        // Unique file name
        $new_file_name = time() . "_" . uniqid() . "." . $file_ext;

        // Server save path
        $target_file = $target_dir . $new_file_name;

        // DB save path (IMPORTANT)
        $db_path = "uploads/" . $new_file_name;

        if (move_uploaded_file($file_tmp, $target_file)) {

            $stmt = $conn->prepare("INSERT INTO image_content 
                (image_path, heading, paragraph, background_color, status) 
                VALUES (?, ?, ?, ?, 1)");

            $stmt->bind_param("ssss", $db_path, $heading, $paragraph, $background_color);

            if ($stmt->execute()) {
                echo "Upload Success";
            } else {
                echo "DB Error: " . $stmt->error;
            }

            $stmt->close();

        } else {
            echo "Upload failed";
        }

    } else {
        echo "Select image first";
    }
}
?>
