<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";

if(!isset($_GET['id'])){
    die("الفكرة غير موجودة");
}

$id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM favorites
     WHERE id='$id'
     AND user_id='$user_id'"
);

if(mysqli_num_rows($result) == 0){
    die("الفكرة غير موجودة");
}

$idea = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title><?php echo htmlspecialchars($idea['title']); ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">


<style>

body{
    background:#f4f6f9;
}

.idea-card{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.info-box{
    background:#f8f9fa;
    padding:15px;
    border-radius:12px;
    margin-bottom:10px;
}

</style>

</head>

<body>
    <?php include "includes/header.php"; ?>

<div class="container py-5">

<div class="idea-card">

<h1 class="mb-4">
<?php echo htmlspecialchars($idea['title']); ?>
</h1>

<div class="info-box">
<b>الوصف:</b><br>
<?php echo htmlspecialchars($idea['description']); ?>
</div>

<div class="info-box">
<b>التصنيف:</b>
<?php echo htmlspecialchars($idea['category']); ?>
</div>

<div class="info-box">
<b>الميزانية:</b>
<?php echo htmlspecialchars($idea['budget']); ?>
</div>

<div class="info-box">
<b>التقنية:</b>
<?php echo htmlspecialchars($idea['technology']); ?>
</div>

<div class="info-box">
<b>مدة التنفيذ:</b>
<?php echo htmlspecialchars($idea['duration']); ?>
</div>

<div class="info-box">
<b>نسبة النجاح:</b>
<?php echo htmlspecialchars($idea['success_rate']); ?>
</div>

<a
href="developIdea.php?id=<?php echo $idea['id']; ?>"
class="btn btn-success">

🚀 تطوير الفكرة

</a>

<div class="mt-4">

<a href="exportPDF.php?id=<?php echo $idea['id']; ?>"
   class="btn btn-primary">
📄 تصدير PDF
</a>

</div>

<?php

$avgResult = mysqli_query(
    $conn,
    "SELECT AVG(rating) AS avg_rating
     FROM ratings
     WHERE idea_id='$id'"
);

$avgRating = mysqli_fetch_assoc($avgResult)['avg_rating'];

?>

<hr>

<h4>
⭐ تقييم الفكرة
</h4>

<form method="POST"
      action="saveRating.php">

<input
type="hidden"
name="idea_id"
value="<?php echo $idea['id']; ?>">

<select
name="rating"
class="form-select mb-3">

<option value="1">⭐</option>
<option value="2">⭐⭐</option>
<option value="3">⭐⭐⭐</option>
<option value="4">⭐⭐⭐⭐</option>
<option value="5">⭐⭐⭐⭐⭐</option>

</select>

<button
class="btn btn-warning">

حفظ التقييم

</button>

</form>

<div class="mt-3">

متوسط التقييم:

<b>

<?php

echo $avgRating
? round($avgRating,1)
: "لا يوجد";

?>

</b>

</div>

</div>

</div>

</body>

</html>