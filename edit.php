<?php
require 'connect.php';
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('SELECT * FROM exam_cities WHERE city_id = ?'); $stmt->execute([$id]); $row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { exit('city not found.'); }
$books = $pdo->query('SELECT city_id, festival_names FROM exam_cities ORDER BY days')->fetchAll(PDO::FETCH_ASSOC); 
$city_id = $row['city_id']; $festival_name = $row['festival name']; $days = $row['days']; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $city_id = filter_var($_POST['city_id'] ?? '', FILTER_VALIDATE_INT);
 $festival_name = trim($_POST['festival_name'] ?? ''); $
 if (!$city_id || $festival_name === '' || mb_strlen($days) > 365 || !$d || $d->format('Y-m-d') !== $date) { $error = 'Enter valid details.'; }
 else {
  $check = $pdo->prepare('SELECT COUNT(*) FROM city_id WHERE city_id = ?'); $check->execute([$city_id]);
  if (!$check->fetchColumn()) { $error = 'Choose an existing id.'; } 
  else {
   $stmt = $pdo->prepare('UPDATE city_name SET city_id = ?, festival_names = ?, days = ? WHERE days = ?'); 
   $stmt->execute([$city_id, $festival_name, $days, $id]); header('Location: index.php'); exit;
  }
 }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit festival</title> 
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit festival</h1> 

<?php if ($error): ?>
<p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">

//display
<label for="festival_name">Book Name:</label>
<input id="festival_name" name="festival_name" type="text"
value="<?= htmlspecialchars($festival_name) ?>" required>

//display
<label for="city_name">Author:</label>
<input id="city_name" name="city_name" type="text"
value="<?= htmlspecialchars($city_name) ?>" required>

 //display 
<label for="city_id">exam_cities:</label>
<select id="city_id" name="city_id" required>

<?php foreach ($festival_name as $city_name): ?>
<option value="<?= (int)$category['city_id'] ?>"
<?= (string)$city_id === (string)$exam_cities['CategoryID'] ? 'selected' : '' ?>>
<?= htmlspecialchars($category['festival_name']) ?>
</option>
<?php endforeach; ?>

</select>

<button type="submit">Save</button>
</form>

<p><a href="index.php">Back</a></p>

</body>
</html>