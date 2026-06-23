<?php

session_start();

include "../includes/db.php";

if(!isset($_SESSION['user_id'])){

    echo json_encode([
        "status" => "error",
        "message" => "يجب تسجيل الدخول أولاً"
    ]);

    exit;
}

$user_id = $_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);

$title = mysqli_real_escape_string($conn, $data['title']);
$description = mysqli_real_escape_string($conn, $data['description']);
$category = mysqli_real_escape_string($conn, $data['category']);
$budget = mysqli_real_escape_string($conn, $data['budget']);
$technology = mysqli_real_escape_string($conn, $data['technology']);
$duration = mysqli_real_escape_string($conn, $data['duration']);
$success_rate = mysqli_real_escape_string($conn, $data['success_rate']);
$profitability = mysqli_real_escape_string(
    $conn,
    $data['profitability'] ?? ''
);

$market_size = mysqli_real_escape_string(
    $conn,
    $data['market_size'] ?? ''
);

$execution_ease = mysqli_real_escape_string(
    $conn,
    $data['execution_ease'] ?? ''
);

$sql = "INSERT INTO favorites
(
user_id,
title,
description,
category,
budget,
technology,
duration,
success_rate,
profitability,
market_size,
execution_ease
)
VALUES
(
'$user_id',
'$title',
'$description',
'$category',
'$budget',
'$technology',
'$duration',
'$success_rate',
'$profitability',
'$market_size',
'$execution_ease'
)";

if(mysqli_query($conn,$sql)){

    echo json_encode([
        "status" => "success"
    ]);

}else{

    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);

}
?>
