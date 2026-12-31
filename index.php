<?php
require 'connect.php';
if ($_SERVER["REQUEST_METHOD"]=='POST'){
	$player_name = $_POST["player_name"];
	$age= $_POST['age'];
    $city_id= $_POST['city_id'];

	$stmt = $pdo ->prepare("INSERT INTO exam_players (player_name, age, city_id) Values(?,?,?)");
	$stmt->execute([$player_name, $age, $city_id]);
	header('Location:index.php');
	exit();
}
$stmt= $pdo->query('SELECT *FROM exam_players ORDER by player_id');
$exam_players=$stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam Players</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Players</h1>

    <form method="POST">

        <label for="player_name">Player Name:</label>
        <input type="text" id="player_name" name="player_name">

        <br><br>

        <label for="age">Ages:</label>
        <input type="number" id="age" name="age">

        <br><br>

        <label for="city_id">City ID:</label>
        <input type="number" id="city_id" name="city_id">

        <br><br>

        <button type="submit">Add Player</button>

    </form>
    <br>

    <div class="players">

        <?php foreach ($exam_players as $player): ?>

            <div class="table">

                Player ID: <?= htmlspecialchars($player['player_id']) ?><br>

                Player Name: <?= htmlspecialchars($player['player_name']) ?><br>

                Age: <?= htmlspecialchars($player['age']) ?><br>


                city_id: <?= htmlspecialchars($player['city_id']) ?><br>


            </div>

        <?php endforeach; ?>

    </div>

</body>
</html>