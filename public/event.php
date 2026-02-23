<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Events | Academy Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #e8f0ff; /* light blue background */
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            background: white; /* main white card */
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #1a3d9c; /* deep blue */
            text-align: center;
            margin-bottom: 40px;
            font-weight: 700;
        }
        .event {
            border-left: 6px solid #1a3d9c; /* deep blue */
            padding: 20px 25px;
            margin-bottom: 25px;
            background: #f0f5ff; /* light blue inside card */
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .event:hover {
            background: #d6e0ff; /* slightly darker blue on hover */
            transform: translateY(-3px);
        }
        .event h2 {
            margin: 0 0 8px 0;
            color: #1a3d9c;
            font-size: 22px;
        }
        .event .date {
            font-size: 14px;
            color: #0d1b45;
            margin-bottom: 12px;
            font-weight: 500;
        }
        .event p {
            margin: 0;
            font-size: 15px;
            color: #333;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Upcoming School Events</h1>

        <div class="event">
            <div class="date">February 20, 2026</div>
            <h2>Science Fair</h2>
            <p>Students showcase their innovative science projects. Awards will be given for creativity and scientific accuracy.</p>
        </div>

        <div class="event">
            <div class="date">March 5, 2026</div>
            <h2>Sports Day</h2>
            <p>A fun-filled day of athletic events and competitions, promoting teamwork, fitness, and school spirit.</p>
        </div>

        <div class="event">
            <div class="date">April 10, 2026</div>
            <h2>Annual Cultural Program</h2>
            <p>A celebration of music, dance, and arts where students perform and showcase their talents to parents and guests.</p>
        </div>

        <div class="event">
            <div class="date">May 1, 2026</div>
            <h2>Parent-Teacher Meeting</h2>
            <p>An interactive session with parents to discuss students’ progress, achievements, and future goals.</p>
        </div>
    </div>
</body>
</html>