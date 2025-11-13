<?php
session_start();
require_once("../config/db.php");
$conn->query("UPDATE animales SET activo=0 WHERE id=".$_GET['id']);
header("Location: index.php");
?>
