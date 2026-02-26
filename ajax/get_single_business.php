<?php
include '../db.php';

$id = $_POST['id'];

$result = $conn->query("SELECT * FROM businesses WHERE id=$id");
$row = $result->fetch_assoc();

echo json_encode($row);
?>