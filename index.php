<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";
$settings = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM settings LIMIT 1"
));

$user_id = $_SESSION['user_id'];

$countQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM favorites
     WHERE user_id='$user_id'"
);

$totalIdeas = mysqli_fetch_assoc($countQuery)['total'];

$adminCheck = mysqli_query(
    $conn,
    "SELECT is_admin
     FROM users
     WHERE id='$user_id'
     LIMIT 1"
);

$adminData = mysqli_fetch_assoc($adminCheck);

$isAdmin = ($adminData['is_admin'] == 1);

$historyCount = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM history
 WHERE user_id='$user_id'"
));

$totalGenerated = $historyCount['total'];

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>IdeaForge AI | مولد أفكار المشاريع الذكية</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="<?php
echo $settings['dark_mode']
? 'bg-dark text-white'
: '';
?>">
<?php include "includes/header.php"; ?>



<div class="container mt-4">

<div class="row">

<div class="col-md-4 mb-3">

<div class="card shadow border-0">

<div class="card-body text-center">

<h5>الأفكار المحفوظة</h5>

<h2>
<?php echo $totalIdeas; ?>
</h2>

</div>

</div>

</div>
<div class="col-md-4 mb-3">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <h5>الأفكار المولدة</h5>
            <h2><?php echo $totalGenerated; ?></h2>
        </div>
    </div>
</div>
<div class="col-md-4 mb-3">
    <div class="card shadow border-0">
        <div class="card-body text-center">
            <h5>نوع الحساب</h5>
            <h2>
                <?php echo $isAdmin ? '👑 مدير' : '👤 مستخدم'; ?>
            </h2>
        </div>
    </div>
</div>

</div>

</div>

<section class="hero">

<div class="container text-center">

<h1>
ولد فكرة مشروعك القادمة خلال ثوانٍ
</h1>

<p>
اكتشف أفكار مشاريع تقنية جاهزة للتنفيذ
</p>

<button id="generateBtn" class="btn btn-lg btn-light mt-3">
✨ توليد فكرة جديدة
</button>

</div>

</section>

<div class="container">

<div class="idea-card">

<h2 id="title">
اضغط على الزر للبدء
</h2>

<p id="description">
سيتم عرض وصف المشروع هنا
</p>

<div class="row mt-4">

<div class="col-md-4 mb-3">
<div class="info-box">
التصنيف
<br>
<span id="category"></span>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="info-box">
الميزانية
<br>
<span id="budget"></span>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="info-box">
الصعوبة
<br>
<span id="difficulty"></span>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="info-box">
التقنية
<br>
<span id="technology"></span>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="info-box">
مدة التنفيذ
<br>
<span id="duration"></span>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="info-box">
نسبة النجاح
<br>
<span id="success_rate"></span>
</div>
</div>

<div class="col-md-6 mb-3">
<div class="info-box">
مستوى المشروع
<br>
<span id="level"></span>
</div>
</div>

<div class="col-md-6 mb-3">
<div class="info-box">
المشكلة التي يحلها
<br>
<span id="problem"></span>
</div>
</div>

</div>

<div class="text-center mt-4">

<button id="saveBtn"
        class="btn btn-success"
        style="display:none;">
💾 حفظ الفكرة
</button>

</div>
<div class="mt-4">

<h4>
📊 تقييم المشروع
</h4>

<div class="progress mb-3" style="height:30px;">
    <div id="scoreBar"
         class="progress-bar"
         role="progressbar"
         style="width:0%">
         0%
    </div>
</div>

<div class="row">

<div class="col-md-4">
    <div class="info-box">
        الربحية
        <br>
        <span id="profitability"></span>/10
    </div>
</div>

<div class="col-md-4">
    <div class="info-box">
        حجم السوق
        <br>
        <span id="market_size"></span>/10
    </div>
</div>

<div class="col-md-4">
    <div class="info-box">
        سهولة التنفيذ
        <br>
        <span id="execution_ease"></span>/10
    </div>
</div>

</div>
<div class="text-center mt-4">

<a href="favorites.php"
class="btn btn-warning">
⭐ المفضلة
</a>

<a href="history.php"
class="btn btn-info">
📚 السجل
</a>

<a href="compare.php"
class="btn btn-secondary">
🆚 مقارنة
</a>

</div>

</div>


</div>

</div>

<script src="assets/js/script.js"></script>

<footer class="text-center py-4 mt-5">

<hr>

<p class="mb-0">
© <?php echo date("Y"); ?>
IdeaForge AI
</p>

<small>
منصة ذكية لتوليد أفكار المشاريع التقنية
</small>

</footer>
<script src="assets/js/script.js"></script>

</body>

</html>
