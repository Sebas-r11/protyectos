<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: ../login.php'); exit; }
// Simulación de eliminación de notificación
header('Location: index.php'); exit;
