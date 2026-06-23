<?php

session_start();
file_put_contents("test.txt", "وصل الطلب\n", FILE_APPEND);

include "../includes/db.php";

if(!isset($_SESSION['user_id'])){
    exit;
}

$user_id = $_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);

$title = mysqli_real_escape_string($conn,$data['title']);
$description = mysqli_real_escape_string($conn,$data['description']);
$category = mysqli_real_escape_string($conn,$data['category']);
$budget = mysqli_real_escape_string($conn,$data['budget']);
$technology = mysqli_real_escape_string($conn,$data['technology']);
$duration = mysqli_real_escape_string($conn,$data['duration']);
$success_rate = mysqli_real_escape_string($conn,$data['success_rate']);

$sql = "INSERT INTO history
(
user_id,
title,
description,
category,
budget,
technology,
duration,
success_rate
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
'$success_rate'
)";

mysqli_query($conn,$sql);

echo json_encode([
    "status"=>"success"
]);