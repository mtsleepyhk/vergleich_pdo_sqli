<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>PDO & MySQLi Beispiel</title>
</head>
<body>

<h1>PDO Beispiel</h1>

<?php

// PDO Verbindung
$dsn = "mysql:host=localhost;dbname=db_info_kinitz;charset=utf8";
$user = "root";
$pass = "";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT vorname, nachname, age FROM personen");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row["vorname"] . " - " . $row["nachname"] . " (" . $row["age"] . ")<br>";
    }

} catch (PDOException $e) {
    echo "PDO Fehler: " . $e->getMessage();
}
?>

<hr>

<h1>MySQLi Beispiel</h1>

<?php

// MySQLi Verbindung
$conn = new mysqli("localhost", "root", "", "db_info_kinitz");

if ($conn->connect_error) {
    die("MySQLi Fehler: " . $conn->connect_error);
}

$sql = "SELECT vorname, nachname, age FROM personen";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo $row["vorname"] . " - " . $row["nachname"] . " (" . $row["age"] . ")<br>";
}

$conn->close();
?>

</body>
</html>