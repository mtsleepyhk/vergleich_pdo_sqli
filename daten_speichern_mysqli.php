<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- Verbindung herstellen ---
$mysqli = new mysqli("localhost", "root", "", "db_info_kinitz");

// Verbindung prüfen
if ($mysqli->connect_error) {
    die("Verbindung fehlgeschlagen: " . $mysqli->connect_error);
}

echo "Verbindung erfolgreich!<br>";


// --- Prepared Statement vorbereiten ---
$sql = "INSERT INTO personen (vorname, nachname, age) VALUES (?, ?, ?)";
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    die("Fehler beim Prepared Statement: " . $mysqli->error);
}

// Datentypen binden: s = string, s = string, i = integer
$stmt->bind_param("ssi", $vorname, $nachname, $age);


// --- 1. Eintrag ---
$vorname = "Mercedes";
$nachname = "Kinitz";
$age = 19;
$stmt->execute();

// --- 2. Eintrag ---
$vorname = "Matteo";
$nachname = "Frühwald";
$age = 20;
$stmt->execute();

// --- 3. Eintrag ---
$vorname = "Jonas";
$nachname = "Binder";
$age = 18;
$stmt->execute();

// --- 4. Eintrag ---
$vorname = "Daniel";
$nachname = "Pöttler";
$age = 17;
$stmt->execute();

echo "Daten erfolgreich eingefügt! (MySQLi)<br>";

$stmt->close();
$mysqli->close();
?>