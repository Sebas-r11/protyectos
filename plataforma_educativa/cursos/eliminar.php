<?php
session_start();
require_once("../config/db.php");
$conn->query("DELETE FROM cursos WHERE id=".$_GET['id']);
header("Location: index.php");
