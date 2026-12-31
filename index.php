<?php
require 'connect.php'; 
$stmt = $pdo->query('SELECT festival_name, days, city_id, k.Title, FROM exam_festivals b INNER JOIN cities  ON f.city_id = c.city_id INNER JOIN exam_cities  ON c.c.city_id = c.city_id ORDER BY festival_name');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>peoples</title><link rel="stylesheet" href="style.css"></head><body>
<h1>Festivals</h1>
<p><a href="add.php">Add Names</a></p>
<div class="cards">
<?php foreach ($rows as $row): ?>
<div class="card">
<p>festival_name: <?= htmlspecialchars($row['festival_name']) ?></p>
<p>festivals: <?= htmlspecialchars($row['days']) ?></p>
<p>City: <?= htmlspecialchars($row['City_id']) ?></p>
<p>days: <?= htmlspecialchars($row['days']) ?></p>
<a href="edit.php?id=<?= (int)$row['city_id'] ?>">Edit</a>
<a href="delete.php?id=<?= (int)$row['city_id'] ?>">Delete</a>
</div>
<?php endforeach; ?>
</div>
</body></html>
