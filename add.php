<?php
require 'connect.php';
$books = $pdo->query('SELECT city_id, city_name, festival_id FROM exam_cities ORDER BY city_id')->fetchAll(PDO::FETCH_ASSOC);
$error = ''; $city_id = ''; $city_name = ''; $date = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $city_id = filter_var($_POST['city_id'] ?? '',
 $city_name = trim($_POST['city_name'] ?? '');//
 $days = trim($_POST['days'] ?? '');/
 $d = DateTimeImmutable::createFromFormat('!Y-m-d', $days);
 if (!$city_id || $city_name === '' || mb_strlen($city_name) > 100 || !$d || $d->format('Y-m-d') !== $days) {
  $error = 'Enter a valid name, festival name and days.';
 } else {
  $check = $pdo->prepare('SELECT COUNT(*) FROM exam_cities WHERE city_id = ?');
  $check->execute([$bookID]);
  if (!$check->fetchColumn()) { $error = 'Choose an existing book.'; }
  else {
   $stmt = $pdo->prepare('INSERT INTO exam_cities (city_id, city_name, days) VALUES (?, ?, ?)');//
   $stmt->execute([$bookID, $student, $date]);
   header('Location: index.php'); exit;
  }
 }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add name</title>  topic -->
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Add name</h1> 

<?php if ($error): ?>
<p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">

<
<label for="city_name">city_name:</label>
<input type="text" id="city_name" name="city_name"
value="<?= htmlspecialchars($bookName) ?>" required>


<label for="festival_name">festival_name:</label>
<input type="text" id="author" name="author"
value="<?= htmlspecialchars($author) ?>" required>


<label for="city_id">Category:</label>
<select name="city_id" id="category_id" required>
<option value="">Choose category</option>

<?php foreach ($exam_cities as $city_id): ?>
<option value="<?= (int)$exam_cities['city_id'] ?>"
<?= (string)$city_id === (string)$category['City_id'] ? 'selected' : '' ?>>
<?= htmlspecialchars($category['festival_name']) ?>
</option>
<?php endforeach; ?>

</select>

<button type="submit">Add</button>
</form>

<p><a href="index.php">Back</a></p>
</body>
</html>