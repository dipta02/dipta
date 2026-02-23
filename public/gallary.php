<?php
include("../config/db.php");

$sql = "SELECT * FROM image_content WHERE status = 1 ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
    <link rel="stylesheet" href="../styles/gallary.css">
</head>

<body>
    <div class="containers">
        <main class="container">

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="contant" style="background-color: <?= htmlspecialchars($row['background_color']); ?>;">
                        <div class="img-box">
                            <img src="../<?= htmlspecialchars($row['image_path']); ?>" 
                                 class="gallaryimg" 
                                 alt="<?= htmlspecialchars($row['heading']); ?>">
                        </div>

                        <h3 class="imgh3"><?= htmlspecialchars($row['heading']); ?></h3>
                        <p class="imgp"><?= htmlspecialchars($row['paragraph']); ?></p>
                    </div>
                <?php endwhile; ?>

            <?php else: ?>
                <p>No data found.</p>
            <?php endif; ?>

        </main>
    </div>
</body>
</html>
