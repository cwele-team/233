<?php
require_once 'db.php';

if ($conn->connect_error) {
    echo "Błąd połączenia z bazą danych: " . $conn->connect_error;
} else {
    echo "Połączenie z bazą danych nawiązane pomyślnie!";
    $conn->close();
}
?>
