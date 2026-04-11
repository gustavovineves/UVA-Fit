<?php
// Configuração básica do banco de dados
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'empresa';

$conn = @new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    // Mantido silencioso para facilitar o trabalho em grupo no ambiente local.
    $conn = null;
} else {
    $conn->set_charset('utf8');
}
?>
