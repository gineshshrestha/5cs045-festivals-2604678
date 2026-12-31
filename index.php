<?php

require __DIR__ . '/connect.php';

try {
  $sql = "SELECT city_id,city_name FROM exam_cities";
  $stmt = $pdo->query($sql);
  $city=$stmt->fetchAll();
 }
 catch(PDOException $e) {
  exit($e->getMessage());
}

try{
	$sql = "SELECT festival_id, festival_name, days, city_name FROM  exam_festivals
		INNER JOIN exam_cities
ON exam_festivals.city_id = exam_cities.city_id";
  
  $stmt = $pdo->query($sql);
  $festival=$stmt->fetchAll();
} 
catch(PDOException $e) {
  exit($e->getMessage());
}


$festival_name = $days =$city_id ="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $festival_name = trim($_POST["festival_name"]);
  $days = trim($_POST["days"]);
  $city_id=trim($_POST["city_id"]);

  try {
  $sql = "INSERT INTO exam_festivals (festival_name, days,city_id)
  VALUES (?,?,?)";
  $stmt=$pdo->prepare($sql);
  $stmt->execute([$festival_name,$days,$city_id]);
  header("Location: index.php");
  exit;
} catch(PDOException $e) {
 	exit($e->getMessage());
 }
}
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>index</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Festivals</h1>
	<form action="" method="post">
	festival_name:
  	<input type="text" name="festival_name" value="<?=htmlspecialchars($festival_name) ?>" required><br><br>
  	days:
  	<input type="text" name="days" value="<?=htmlspecialchars($days) ?>" required><br><br>
  	city_id:
  	<input type="text" name="city_id" value="<?=htmlspecialchars($city_id) ?>" required><br><br>
  	<button type="submit">Add</button>
	</form>
	<h3> Data</h3>
	<table>
		<tr><th>festival_name</th><th>days</th><th>city_name</th></tr>
		
			<?php foreach($festival as $row): ?>
				<tr>
		<td><?= htmlspecialchars($row['festival_name']) ?></td>
		<td><?= htmlspecialchars($row['days']) ?></td>
		<td><?= htmlspecialchars($row['city_name']) ?></td>
		</tr>
		<?php endforeach ?>
	</table>
</body>
</html>