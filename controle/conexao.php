
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "riuue";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>

