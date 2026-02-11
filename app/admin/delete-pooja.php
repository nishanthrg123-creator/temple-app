<?php
session_start();
include "../api/db.php";

$id = $_GET['id'];
$conn->query("DELETE FROM pooja WHERE id=$id");

header("Location: manage-pooja.php");
