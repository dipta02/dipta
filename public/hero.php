<?php include("../config/db.php");
$sql = "SELECT * FROM hero_section WHERE status = 1 ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);
$data = $result->fetch_assoc(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../styles/hero.css">
</head>

<body>
    <div class="hero" style="background: <?php echo $data['background_color']; ?>">
        <div class="herotext">
            <h1 class="heroheading"> <?php echo $data['heading']; ?> </h1>
            <p class="heroprag"> <?php echo $data['description']; ?> </p>
        </div>
        <div class="herobutton"> <a href="<?php echo $data['button1_link']; ?>"> <a href="public/getstarted.php">
                    <button class="herobtn"> <?php echo $data['button1_text']; ?> </button></a> </a> <a
                href="<?php echo $data['button2_link']; ?>"> <a href="./watch.php"> <button class="herobtn">
                        <?php echo $data['button2_text']; ?> </button></a> </a> </div>
    </div>
</body>

</html>