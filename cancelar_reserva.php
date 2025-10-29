<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alojamiento_id'])) {
    $user_id = $_SESSION['user_id'];
    $alojamiento_id = intval($_POST['alojamiento_id']);
    eliminarAlojamientoUsuario($user_id, $alojamiento_id);
}

header('Location: account.php');
exit;