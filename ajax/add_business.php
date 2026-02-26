<?php
include '../db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$email = $_POST['email'];

if($id == ""){

    $stmt = $conn->prepare("INSERT INTO businesses (name, address, phone, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $address, $phone, $email);

}else{

    $stmt = $conn->prepare("UPDATE businesses SET name=?, address=?, phone=?, email=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $address, $phone, $email, $id);
}

$stmt->execute();

echo "success";
?>