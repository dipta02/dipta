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
<title>Our Team | Academy Pro</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #e8f0ff; 
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 1000px;
        margin: 50px auto;
        padding: 30px;
    }
    h1 {
        text-align: center;
        color: #1a3d9c;
        margin-bottom: 50px;
        font-weight: 700;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
    }

    .team-member {
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        overflow: hidden;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .team-member:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    }

    .member-photo {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-bottom: 4px solid #1a3d9c; 
    }

    .member-info {
        padding: 20px;
    }

    .member-info h3 {
        margin: 0 0 8px 0;
        color: #1a3d9c;
        font-size: 20px;
    }

    .member-info p {
        margin: 0;
        font-size: 15px;
        color: #333;
        line-height: 1.5;
    }

    .social-links {
        margin-top: 12px;
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .social-links a {
        display: inline-block;
        width: 35px;
        height: 35px;
        background: #1a3d9c;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: background 0.3s ease;
    }

    .social-links a:hover {
        background: #4895ef; 
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">
    <h1>Meet Our Team</h1>

    <div class="team-grid">
        <div class="team-member">
            <img src="../image/rak.png" alt="Mr. Rakesh" class="member-photo">
            <div class="member-info">
                <h3>Mr. Rakesh</h3>
                <p>Teacher</p>
            </div>
        </div>

        <div class="team-member">
            <img src="../image/mahesh.jpg" alt="Mr. Mahesh" class="member-photo">
            <div class="member-info">
                <h3>Mr. Mahesh</h3>
                <p>Teacher</p>
            </div>
        </div>

        <div class="team-member">
            <img src="../image/cat.jpg" alt="Ms. Bejata" class="member-photo">
            <div class="member-info">
                <h3>Ms. Bejata</h3>
                <p>Teacher</p>
            </div>
        </div>

        <div class="team-member">
            <img src="../image/dipta.jpg" alt="Ms. Dipta" class="member-photo">
            <div class="member-info">
                <h3>Ms. Dipta</h3>
                <p>Teacher</p>
            </div>
        </div>

        <div class="team-member">
            <img src="../image/bejata.jpg" alt="Ms. Bina" class="member-photo">
            <div class="member-info">
                <h3>Ms. Bina</h3>
                <p>Teacher</p>
            </div>
        </div>

        <div class="team-member">
            <img src="../image/sush.jpg" alt="Ms. Sushila" class="member-photo">
                <h3>Ms. Sushila</h3>
                <p>Teacher</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>