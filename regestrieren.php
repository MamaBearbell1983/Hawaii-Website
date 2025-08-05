<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Formulardaten abrufen
    $vorname = $_POST['vorname'];
    $nachname = $_POST['nachname'];
    $land = $_POST['land'];
    $email = $_POST['email'];

    // Verbindung zur MySQL-Datenbank herstellen
    $servername = "localhost"; // Ersetzen Sie dies ggf. durch Ihren Servernamen
    $username = "root";       // Ersetzen Sie dies durch Ihren MySQL-Benutzernamen
    $password = "";           // Ersetzen Sie dies durch Ihr MySQL-Passwort
    $dbname = "hawaii";       // Name der Datenbank

    // Verbindung herstellen
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verbindung prüfen
    if ($conn->connect_error) {
        die("Verbindung fehlgeschlagen: " . $conn->connect_error);
    }

    // SQL-Abfrage vorbereiten
    $sql = "INSERT INTO wettbewerb (vorname, nachname, land, email) VALUES (?, ?, ?, ?)";

    // Prepared Statement verwenden
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $vorname, $nachname, $land, $email);

    // Abfrage ausführen und Ergebnis prüfen
    if ($stmt->execute()) {
        echo "Registrierung erfolgreich!";
    } else {
        echo "Fehler: " . $stmt->error;
    }

    // Verbindung schließen
    $stmt->close();
    $conn->close();
}
?>
