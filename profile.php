<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";

$user_id = $_SESSION['user_id'];

$userQuery = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($userQuery);

$countQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM favorites
     WHERE user_id='$user_id'"
);

$totalIdeas = mysqli_fetch_assoc($countQuery)['total'];
$historyCount = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM history
WHERE user_id='$user_id'"
));

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>الملف الشخصي</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">


<style>

body{
    background:#f4f7fb;
}

.profile-card{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.stat-card{
    background:white;
    border-radius:15px;
    padding:20px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,.05);
}

.avatar{
    width:100px;
    height:100px;
    border-radius:50%;
    background:#2563eb;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
    margin:auto;
}

</style>

</head>

<body>
    <?php include "includes/header.php"; ?>

<div class="container py-5">

<div class="profile-card">

<div class="text-center">

<div class="avatar">
<?php
echo strtoupper(
mb_substr($user['name'],0,1)
);
?>
</div>

<h2 class="mt-3">
<?php echo htmlspecialchars($user['name']); ?>
</h2>

<p class="text-muted">
<?php echo htmlspecialchars($user['email']); ?>
</p>

</div>

<hr>

<div class="row text-center">
    <p class="text-muted">
📅 تاريخ التسجيل:
<?php echo date('Y-m-d', strtotime($user['created_at'])); ?>
</p>

<div class="col-md-4 mb-3">

<div class="stat-card">

<h5>الأفكار المولدة</h5>

<h2>
<?php echo $historyCount['total']; ?>
</h2>

</div>

</div>

<div class="col-md-6 mb-3">

<div class="stat-card">

<h5>الأفكار المحفوظة</h5>

<h2>
<?php echo $totalIdeas; ?>
</h2>

</div>

</div>

<div class="col-md-6 mb-3">

<div class="stat-card">

<h5>رقم المستخدم</h5>

<h2>
#<?php echo $user['id']; ?>
</h2>

</div>

</div>
<div class="col-md-4 mb-3">

<div class="stat-card">

<h5>نوع الحساب</h5>

<h2>

<?php
echo ($user['is_admin'] == 1)
? '👑 مدير'
: '👤 مستخدم';
?>

</h2>

</div>

</div>
<div class="alert alert-primary mt-4">

مرحباً
<b>
<?php echo htmlspecialchars($user['name']); ?>
</b>

لديك

<b>
<?php echo $totalIdeas; ?>
</b>

فكرة محفوظة و

<b>
<?php echo $historyCount['total']; ?>
</b>

فكرة تم توليدها.

</div>

</div>



</div>

</div>
<script src="assets/js/script.js"></script>
</body>

</html>
