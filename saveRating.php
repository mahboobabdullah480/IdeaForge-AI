<?php

session_start();

include "includes/db.php";

if(!isset($_SESSION['user_id'])){
    die("Login Required");
}

$user_id = $_SESSION['user_id'];

$idea_id = intval($_POST['idea_id']);
$rating = intval($_POST['rating']);

$check = mysqli_query(
    $conn,
    "SELECT * FROM ratings
     WHERE user_id='$user_id'
     AND idea_id='$idea_id'"
);

if(mysqli_num_rows($check) > 0){

    mysqli_query(
        $conn,
        "UPDATE ratings
         SET rating='$rating'
         WHERE user_id='$user_id'
         AND idea_id='$idea_id'"
    );

}else{

    mysqli_query(
        $conn,
        "INSERT INTO ratings
         (user_id,idea_id,rating)
         VALUES
         ('$user_id','$idea_id','$rating')"
    );

}

header("Location: idea.php?id=".$idea_id);
exit;
?>