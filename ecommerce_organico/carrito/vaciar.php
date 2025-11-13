<?php
session_start();
require_once("../config/db.php");
$conn->query("DELETE FROM carrito WHERE usuario_id=".$_SESSION['usuario_id']);
header("Location: index.php");
