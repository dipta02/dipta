<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Schedule</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .form-container { 
            max-width: 500px; 
            margin: auto; 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; margin-bottom: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc; }
        button { 
            margin-top: 20px; 
            width: 100%; 
            padding: 10px; 
            background: #4361ee; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 16px;
        }
        button:hover { background: #3a50d1; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Schedule</h2>
    <form action="schedule_backend.php" method="POST">
        <label for="day">Day of Week:</label>
        <select name="day" id="day" required>
            <option value="">--Select Day--</option>
            <option value="Monday">Monday</option>
            <option value="Tuesday">Tuesday</option>
            <option value="Wednesday">Wednesday</option>
            <option value="Thursday">Thursday</option>
            <option value="Friday">Friday</option>
        </select>

        <label for="time">Start Time:</label>
        <input type="time" name="time" id="time" required>

        <label for="duration">Duration (minutes):</label>
        <input type="number" name="duration" id="duration" required placeholder="e.g., 60">

        <label for="subject">Subject:</label>
        <input type="text" name="subject" id="subject" required>

        <label for="teacher">Teacher:</label>
        <input type="text" name="teacher" id="teacher" required>

        <label for="room">Room:</label>
        <input type="text" name="room" id="room" required>

        <label for="grade">Grade:</label>
        <input type="text" name="grade" id="grade" required placeholder="e.g., 10">

        <label for="color_class">Color Class (CSS):</label>
        <input type="text" name="color_class" id="color_class" placeholder="e.g., subject-math">

        <button type="submit">Add Schedule</button>
    </form>
</div>

</body>
</html>
