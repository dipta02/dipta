
<?php
include("../config/db.php");

$sql = "SELECT * FROM hero_section WHERE status = 1 ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Our School | Academy Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
         
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
           background: linear-gradient(45deg, rgb(227, 237, 252), rgb(255, 254, 254));
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #4361ee;
            text-align: center;
            margin-bottom: 20px;
        }
        p {
            font-size: 16px;
            line-height: 1.6;
            color: #333;
            margin-bottom: 15px;
        }
        ul {
            list-style-type: disc;
            margin-left: 20px;
            margin-bottom: 15px;
        }
        li {
            margin-bottom: 10px;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Academy Pro</h1>
        <p>Academy Pro is dedicated to providing quality education and a nurturing environment for students to grow academically, socially, and personally.</p>

        <h2>Our Mission</h2>
        <p>To inspire lifelong learning and empower students to achieve their full potential through innovative teaching and holistic development.</p>

        <h2>Our Facilities</h2>
        <ul>
            <li>Modern classrooms equipped with smart boards</li>
            <li>Science and computer laboratories</li>
            <li>Library with a vast collection of books</li>
            <li>Sports and extracurricular activity areas</li>
            <li>Safe and secure campus environment</li>
        </ul>

        <h2>Why Choose Us?</h2>
        <p>We focus on academic excellence, creative thinking, and character building. Our dedicated teachers and staff work tirelessly to support every student’s success.</p>
    </div>
</body>
</html>