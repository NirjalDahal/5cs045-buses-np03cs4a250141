<?php
require __DIR__ . "/connect.php";

$citiesSql = "SELECT * FROM exam_cities";
$citiesStmt = $pdo->query($citiesSql);
$city_ids = $citiesStmt->fetchAll();


if(isset($_POST['submit'])){
	$bus_name = $_POST['bus_name'];
	$seats = $_POST['seats'];
	$city_id = $_POST['city_id'];

	try{
		$sql = "INSERT INTO exam_buses(bus_name, seats, city_id) VALUES(?, ?, ?)";
		$stmt = $pdo->prepare($sql);
		$stmt->execute([$bus_name, $seats, $city_id]);

		header("Location: index.php");
		exit;
	}
	catch (Exception $e) {
    	echo ("The given city id does not exist");
	};
}
?>