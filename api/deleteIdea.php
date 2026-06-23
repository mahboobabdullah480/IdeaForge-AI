<?php

session_start();

include "../includes/db.php";

if(!isset($_SESSION['user_id'])){
    die(json_encode([
        "status"=>"error"
    ]));
}

$user_id = $_SESSION['user_id'];

$id = intval($_POST['id']);

$sql = "DELETE FROM favorites
        WHERE id='$id'
        AND user_id='$user_id'";

if(mysqli_query($conn,$sql)){
    echo json_encode([
        "status"=>"success"
    ]);
}else{
    echo json_encode([
        "status"=>"error"
    ]);
}
?>
