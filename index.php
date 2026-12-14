<?php
session_start();

if (!empty($_SESSION['usuario_id'])) {
    header("Location: catalogo.php");
    exit;
}

header("Location: login.php");
exit;