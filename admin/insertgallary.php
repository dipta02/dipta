<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Content Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }

        .form-container {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

<div class="form-container">
    <h2>Image Content Form</h2>

    <form action="gallary.php" method="POST" enctype="multipart/form-data">

        <label>Upload Image</label>
        <input type="file" name="image" required>

        <label>Heading</label>
        <input type="text" name="heading" placeholder="Enter heading" required>

        <label>Paragraph</label>
        <textarea name="paragraph" placeholder="Enter description"></textarea>

        <label>Background Color</label>
        <input type="color" name="background_color">

        <button type="submit">Save Data</button>

    </form>
</div>

</body>
</html>
