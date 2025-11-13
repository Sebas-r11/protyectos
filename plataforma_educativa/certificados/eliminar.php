<?php
session_start();
require_once("../config/db.php");
$conn->query("DELETE FROM certificados WHERE id=".$_GET['id']);
header("Location: index.php");
