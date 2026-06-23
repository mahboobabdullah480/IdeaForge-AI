<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}

include "includes/db.php";

$id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT *
     FROM favorites
     WHERE id='$id'
     AND user_id='$user_id'"
);

if(mysqli_num_rows($result)==0){
    die("الفكرة غير موجودة");
}

$idea = mysqli_fetch_assoc($result);

$title = $idea['title'];
$category = $idea['category'];

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

<title>تطوير الفكرة</title>

</head>

<body class="bg-light">
    <?php include "includes/header.php"; ?>

<div class="container py-5">

<h1 class="mb-4">
🚀 <?php echo $title; ?>
</h1>

<div class="card mb-3">
<div class="card-body">

<h4>🎯 العملاء المستهدفون</h4>

<p>
الأشخاص المهتمون بمجال
<?php echo $category; ?>
والشركات والجهات ذات العلاقة.
</p>

</div>
</div>

<div class="card mb-3">
<div class="card-body">

<h4>💰 نموذج الربح</h4>

<ul>

<li>اشتراك شهري</li>

<li>إعلانات</li>

<li>خدمات مدفوعة</li>

<li>بيع خطط مميزة</li>

</ul>

</div>
</div>

<div class="card mb-3">
<div class="card-body">

<h4>📈 خطة التسويق</h4>

<ul>

<li>حملات سوشيال ميديا</li>

<li>SEO</li>

<li>تسويق بالمحتوى</li>

<li>التسويق عبر المؤثرين</li>

</ul>

</div>
</div>

<div class="card mb-3">
<div class="card-body">

<h4>🛠 MVP</h4>

<p>

نسخة أولية تحتوي فقط على:

- تسجيل المستخدم
- لوحة التحكم
- الوظائف الأساسية
- صفحة الدفع

</p>

</div>
</div>

<div class="card mb-3">
<div class="card-body">

<h4>📅 خطة التنفيذ</h4>

<ul>

<li>الأسبوع 1 : تحليل المشروع</li>

<li>الأسبوع 2 : تصميم الواجهة</li>

<li>الأسبوع 3 : البرمجة</li>

<li>الأسبوع 4 : الاختبار والإطلاق</li>

</ul>

</div>
</div>

<a
href="idea.php?id=<?php echo $id; ?>"
class="btn btn-primary">

رجوع

</a>

</div>
<script src="assets/js/script.js"></script>
</body>

</html>