<?php
// Datenbankverbindung
$servername = "localhost";
$username = "dein_username"; // Dein MySQL-Benutzername
$password = "dein_password"; // Dein MySQL-Passwort
$dbname = "hawaii_db"; // Name der Datenbank

// Verbindung herstellen
$conn = new mysqli($servername, $username, $password, $dbname);

// Überprüfung der Verbindung
if ($conn->connect_error) {
    die("Verbindung fehlgeschlagen: " . $conn->connect_error);
}

// Daten aus dem Formular holen
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // SQL-Abfrage zur Überprüfung der Anmeldedaten
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Anmeldung erfolgreich
        echo "Erfolgreich eingeloggt!";
        // Hier kannst du die Weiterleitung auf eine andere Seite einfügen
        header("Location: https://www.hawaii.com");
        exit;
    } else {
        echo "Falscher Benutzername oder falsches Passwort.";
    }
    libxml_use_internal_errors(true);
$dom = new DOMDocument();
if (!$dom->load('data.xml')) {
    foreach (libxml_get_errors() as $error) {
        echo $error->message;
    }
    libxml_clear_errors();
}

}

// Verbindung schließen
$conn->close();
?>
