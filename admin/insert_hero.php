<?php
include("../config/db.php");



$heading = $_POST["heading"];

$description = $_POST["description"];
$button1_text = $_POST["button1_text"];

$button1_link = $_POST["button1_link"];
$button2_text = $_POST["button2_text"];
$button2_link = $_POST["button2_link"];
$background_color = $_POST["background_color"];



$sql = "INSERT INTO hero_section(heading,description,button1_text,button1_link,button2_text,button2_link,background_color) 
        VALUES('$heading', '$description','$button1_text',
        '$button1_link','$button2_text','$button2_link','$background_color')";



if ($conn->query($sql) === TRUE) {
    echo "Data Inserted Sucessfully";
} else {
    echo "Failed to Load";
}

?>