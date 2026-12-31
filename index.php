<?php
require __DIR__ . '/connect.php';

$sql = "SELECT exam_buses.bus_name, exam_buses.seats, exam_cities.city_name FROM exam_cities JOIN exam_buses ON exam_cities.city_id = exam_buses.city_id";

$stmt = $pdo->query($sql);
$results = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<title>Buses</title>
	<link rel='stylesheet' href='style.css'>
</head>
<body>
	<h1>Buses</h1>

	<form action='add.php' method='POST'>
		<label>Bus Name: </label>
		<input type='text' name='bus_name' required>

		<label>Seats: </label>
		<input type='number' name='seats' required>

		<label>City ID: </label>
		<input type='number' name='city_id' required>

		<button type='submit' name='submit'>Add Bus</button>
	</form>

	<table border='1'>
		<tr>
			<th>Bus Name</th>
			<th>Seats</th>
			<th>City Name</th>
		</tr>

		<?php foreach($results as $result){ ?>
			<tr>
				<td><?php echo htmlspecialchars($result['bus_name']); ?></td>
				<td><?php echo htmlspecialchars($result['seats']); ?></td>
				<td><?php echo htmlspecialchars($result['city_name']) ?></td>
			</tr>
		<?php } ?>
	</table>
</body>
</html>