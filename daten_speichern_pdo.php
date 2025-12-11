<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- Verbindung über PDO herstellen ---
$dsn  = "mysql:host=localhost;dbname=db_info_kinitz;charset=utf8";
$user = "root";
$pass = "";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Verbindung erfolgreich!<br>";
} catch (PDOException $e) {
    die("Fehler bei der Verbindung: " . $e->getMessage());
}


// --- Prepared Statement vorbereiten ---
$sql = "INSERT INTO personen (vorname, nachname, age) VALUES (:v, :n, :a)";
$stmt = $pdo->prepare($sql);


// --- 1. Eintrag ---
$stmt->execute([
    ":v" => "Mercedes",
    ":n" => "Kinitz",
    ":a" => 19
]);

// --- 2. Eintrag ---
$stmt->execute([
    ":v" => "Matteo",
    ":n" => "Frühwald",
    ":a" => 20
]);

// --- 3. Eintrag ---
$stmt->execute([
    ":v" => "Jonas",
    ":n" => "Binder",
    ":a" => 18
]);

// --- 4. Eintrag ---
$stmt->execute([
    ":v" => "Daniel",
    ":n" => "Pöttler",
    ":a" => 17
]);

echo "Daten erfolgreich eingefügt! (PDO)<br>";

?>