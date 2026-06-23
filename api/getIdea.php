<?php

include "../includes/db.php";

$sql = "SELECT * FROM ideas ORDER BY RAND() LIMIT 1";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    echo json_encode(mysqli_fetch_assoc($result), JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "title" => "لا توجد أفكار",
        "description" => "قم بإضافة أفكار إلى قاعدة البيانات"
    ], JSON_UNESCAPED_UNICODE);
}
?>
