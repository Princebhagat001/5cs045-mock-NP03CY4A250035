<?php
require 'connect.php';
$stmt = $pdo->query('SELECT * FROM exam_movies ORDER BY movieID');
$exam_movies = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Movie Rating</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Students</h1>
    <p><a href="add.php">Add movie</a></p>
    <div class="cards">
        <?php foreach ($exam_movies as $row): ?>
        <div class="card">
            <h3>Movie Name: <?= htmlspecialchars($row['title']) ?></h3>
            <p>Rating: <?= htmlspecialchars($row['rating']) ?></p>
            
            <!-- <div class="actions">
                <a href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['id'] ?>">Delete</a>
            </div> -->
        </div>
        <?php endforeach; ?>
    </div> 
    
</body>
</html>