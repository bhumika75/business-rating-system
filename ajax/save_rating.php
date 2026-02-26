<?php
require_once __DIR__ . '/../db.php';

$business_id = $_POST['business_id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$rating = $_POST['rating'];

/* CHECK IF EMAIL OR PHONE EXISTS FOR SAME BUSINESS */
$check = $conn->prepare("SELECT id FROM ratings 
                         WHERE business_id=? 
                         AND (email=? OR phone=?)");

$check->bind_param("iss", $business_id, $email, $phone);
$check->execute();
$result = $check->get_result();

if($result->num_rows > 0){

    // UPDATE existing rating
    $row = $result->fetch_assoc();
    $update = $conn->prepare("UPDATE ratings 
                              SET name=?, rating=? 
                              WHERE id=?");

    $update->bind_param("sdi", $name, $rating, $row['id']);
    $update->execute();

}else{

    // INSERT new rating
    $insert = $conn->prepare("INSERT INTO ratings 
        (business_id, name, email, phone, rating) 
        VALUES (?, ?, ?, ?, ?)");

    $insert->bind_param("isssd", 
        $business_id, $name, $email, $phone, $rating);

    $insert->execute();
}

/* RECALCULATE AVERAGE */
$avgQuery = $conn->prepare("SELECT AVG(rating) as avg_rating 
                            FROM ratings 
                            WHERE business_id=?");

$avgQuery->bind_param("i", $business_id);
$avgQuery->execute();
$avgResult = $avgQuery->get_result()->fetch_assoc();

echo json_encode([
    "success" => true,
    "average" => round($avgResult['avg_rating'], 1)
]);