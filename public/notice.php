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
    <title>School Notices | Academy Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #4361ee;
            margin-bottom: 30px;
        }
        .notice {
            background: #f8f9fa;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid #4361ee;
            border-radius: 8px;
        }
        .notice h2 {
            margin: 0 0 5px 0;
            font-size: 20px;
        }
        .notice .date {
            font-size: 14px;
            color: #6c757d;
        }
        .notice p {
            margin-top: 10px;
            font-size: 15px;
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>School Notices</h1>

        <!-- Notice 1 -->
        <div class="notice">
            <h2>Midterm Examinations</h2>
            <span class="date">20th – 25th February 2026</span>
            <p>All students are required to be present in their respective classes on time.</p>
        </div>

        <!-- Notice 2 -->
        <div class="notice">
            <h2>Parent-Teacher Meeting</h2>
            <span class="date">28th February 2026</span>
            <p>Venue: School Auditorium. Parents are encouraged to attend to discuss academic progress.</p>
        </div>

        <!-- Notice 3 -->
        <div class="notice">
            <h2>Annual Sports Day</h2>
            <span class="date">10th March 2026</span>
            <p>Students should wear their house colors and assemble at 8:00 AM.</p>
        </div>

    </div>
</body>
</html>