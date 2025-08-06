<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}
?>

<h2>Bienvenido, usuario</h2>
<a href="logout.php">Cerrar sesión</a>