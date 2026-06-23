<?php

require_once __DIR__ . '/vendor/autoload.php';

session_start();

include "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    exit("يجب تسجيل الدخول");
}

if (!isset($_GET['id'])) {
    exit("الفكرة غير موجودة");
}

$id = (int)$_GET['id'];
$user_id = (int)$_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM favorites
     WHERE id='$id'
     AND user_id='$user_id'"
);

if (!$result || mysqli_num_rows($result) == 0) {
    exit("الفكرة غير موجودة");
}

$idea = mysqli_fetch_assoc($result);

$html = '
<html dir="rtl">
<head>
<meta charset="UTF-8">
<style>
body{
    direction:rtl;
    text-align:right;
    font-family: sans-serif;
}
h1{
    color:#2563eb;
}
</style>
</head>
<body>

<h1>'.$idea['title'].'</h1>

<hr>

<p>'.$idea['description'].'</p>

<p><b>التصنيف:</b> '.$idea['category'].'</p>

<p><b>الميزانية:</b> '.$idea['budget'].'</p>

<p><b>التقنية:</b> '.$idea['technology'].'</p>

<p><b>مدة التنفيذ:</b> '.$idea['duration'].'</p>

<p><b>نسبة النجاح:</b> '.$idea['success_rate'].'</p>

</body>
</html>
';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4'
]);

$mpdf->WriteHTML($html);

$mpdf->Output('idea.pdf', 'I');