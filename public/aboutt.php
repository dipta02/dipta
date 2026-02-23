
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Contact</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e3f2fd, #ffffff);
        }

        .contact-box {
            width: 90%;
            max-width: 600px;
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .contact-box h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .contact-item {
            margin-bottom: 12px;
            font-size: 16px;
            color: #333;
        }

        .contact-item span {
            font-weight: bold;
            color: #000;
        }

        .footer-note {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>

    <div class="contact-box">
        <h2>Contact Us</h2>

        <div class="contact-item">
            <span>School Name:</span> Diprta Secondary School
        </div>

        <div class="contact-item">
            <span>Address:</span> Diprta, Khotang, Nepal
        </div>

        <div class="contact-item">
            <span>Mobile:</span> 9840813234
        </div>

        <div class="contact-item">
            <span>Telephone:</span> 036-420215
        </div>

        <div class="contact-item">
            <span>Email:</span> diprtaschool@gmail.com
        </div>

        <div class="contact-item">
            <span>Office Hours:</span> Sunday – Friday (9:00 AM – 4:00 PM)
        </div>

        <div class="footer-note">
            We are happy to assist you with any school-related inquiries.
        </div>
    </div>

</body>
</html>
