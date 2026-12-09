<?php
function configDB ($message) {
    $host = "localhost";
    $username = "root";
    $password = "";

    try {
        $pdo = new PDO(
            "mysql:host=$host;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        echo "Connesso con successo";
    } catch (PDOException $e) {
        die("Connessione fallita: " . $e->getMessage());
    }
    return ($pdo->exec($message));
}
?>