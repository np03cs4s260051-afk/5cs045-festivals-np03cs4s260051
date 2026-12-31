<?php
require 'connect.php'; 

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT); 
if (!$id || $id < 1) {
    header('Location: index.php');
    exit;
}


$stmt = $pdo->prepare('SELECT city_id FROM exam_cities WHERE city_id = ?');
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    exit('city not found.'); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

   
    $stmt = $pdo->prepare('DELETE FROM exam_cities WHERE city_id = ?');

    $stmt->execute([$id]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Delete Borrowing</title><link rel="stylesheet" href="style.css"></head><body>
<h1>Delete city</h1><p>Are you sure?</p><form method="POST"><button type="submit">Yes, delete</button> <a href="index.php">Cancel</a></form></body></html>
