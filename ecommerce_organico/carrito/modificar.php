<?php
session_start();
require_once("../config/db.php");
$id = $_POST['id'];
$cantidad = $_POST['cantidad'];
$conn->query("UPDATE carrito SET cantidad=$cantidad WHERE id=$id");
header("Location: index.php");
