<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";

$user_id = $_SESSION['user_id'];

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    mysqli_query(
        $conn,
        "DELETE FROM favorites
         WHERE id='$id'
         AND user_id='$user_id'"
    );
}

header("Location: favorites.php");
exit;

?>