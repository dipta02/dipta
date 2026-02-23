<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Section Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
        }

        form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input[type="text"],
        textarea,
        input[type="color"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        input[type="submit"] {
            margin-top: 20px;
            padding: 12px 25px;
            background-color: #4CAF50;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>

    <form action="insert_hero.php" method="POST">
        <h2>Hero Section Form</h2>

        <label for="heading">Heading</label>
        <input type="text" id="heading" name="heading" required>

        <label for="description">Description</label>
        <textarea id="description" name="description"></textarea>

        <label for="button1_text">Button 1 Text</label>
        <input type="text" id="button1_text" name="button1_text">

        <label for="button1_link">Button 1 Link</label>
        <input type="text" id="button1_link" name="button1_link">

        <label for="button2_text">Button 2 Text</label>
        <input type="text" id="button2_text" name="button2_text">

        <label for="button2_link">Button 2 Link</label>
        <input type="text" id="button2_link" name="button2_link">

        <label for="background_color">Background Color</label>
        <input type="color" id="background_color" name="background_color" value="#000000">

        <input type="submit" value="Save Hero Section">

    </form>

</body>

</html>