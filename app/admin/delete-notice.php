<?php
session_start();
include "../api/db.php";

$id = $_GET['id'];
$conn->query("DELETE FROM notices WHERE id=$id");

header("Location: manage-notice.php");
