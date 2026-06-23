<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";

$user_id = $_SESSION['user_id'];

$totalGenerated = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM history
 WHERE user_id='$user_id'"
));

$totalIdeas = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM favorites
 WHERE user_id='$user_id'"
));

$avgSuccess = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT AVG(REPLACE(success_rate,'%','')) avg_rate
 FROM favorites
 WHERE user_id='$user_id'"
));

$avgProfit = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT AVG(profitability) avg_profit
 FROM favorites
 WHERE user_id='$user_id'"
));

$avgMarket = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT AVG(market_size) avg_market
 FROM favorites
 WHERE user_id='$user_id'"
));

$avgEase = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT AVG(execution_ease) avg_ease
 FROM favorites
 WHERE user_id='$user_id'"
));

$topCategory = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT category,
COUNT(*) total
FROM favorites
WHERE user_id='$user_id'
GROUP BY category
ORDER BY total DESC
LIMIT 1"
));

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
   content="width=device-width, initial-scale=1">

<title>لوحة التحكم</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
      <link rel="stylesheet" href="assets/css/style.css">


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-light">
    <?php include "includes/header.php"; ?>

<div class="container py-5">

<h2 class="mb-4">
📊 لوحة التحكم
</h2>

<div class="row">

<div class="col-md-3 mb-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>الأفكار المحفوظة</h5>
<h2><?php echo $totalIdeas['total']; ?></h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>الأفكار المولدة</h5>
<h2><?php echo $totalGenerated['total']; ?></h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>سهولة التنفيذ</h5>
<h2><?php echo round($avgEase['avg_ease']); ?>/10</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>حجم السوق</h5>
<h2><?php echo round($avgMarket['avg_market']); ?>/10</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>متوسط النجاح</h5>
<h2><?php echo round($avgSuccess['avg_rate']); ?>%</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>متوسط الربحية</h5>
<h2><?php echo round($avgProfit['avg_profit']); ?>/10</h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow text-center">
<div class="card-body">
<h5>التصنيف الأكثر استخداماً</h5>
<h6>
<?php echo $topCategory['category'] ?? 'لا يوجد'; ?>
</h6>
</div>
</div>
</div>

</div>

<?php

$overall =
(
round($avgProfit['avg_profit'])
+
round($avgMarket['avg_market'])
+
round($avgEase['avg_ease'])
) / 3;

?>

<div class="alert alert-info">

<?php

if($overall >= 8){

echo "🔥 أفكارك تمتلك مؤشرات ممتازة للتنفيذ.";

}elseif($overall >= 6){

echo "👍 أفكارك جيدة وتحتاج بعض الدراسة.";

}else{

echo "⚠️ يفضل تحسين جودة الأفكار قبل التنفيذ.";

}

?>

</div>

<div class="card shadow mt-4">

<div class="card-body">

<h4 class="mb-4">
📈 تحليل الأفكار
</h4>

<canvas id="ideasChart"></canvas>

</div>

</div>

<div class="mt-4 d-flex gap-2">

<a href="index.php"
class="btn btn-primary">
🏠 الرئيسية
</a>

<a href="favorites.php"
class="btn btn-warning">
⭐ المفضلة
</a>

<a href="history.php"
class="btn btn-info">
📚 السجل
</a>

</div>
</div>

<script>

new Chart(
document.getElementById('ideasChart'),
{
type:'radar',
data:{
labels:[
'الربحية',
'حجم السوق',
'سهولة التنفيذ'
],
datasets:[{
label:'متوسط تقييم أفكارك',
data:[
<?php echo round($avgProfit['avg_profit'] ?? 0); ?>,
<?php echo round($avgMarket['avg_market']?? 0); ?>,
<?php echo round($avgEase['avg_ease']?? 0); ?>
]
}]
}
}
);

</script>
<script src="assets/js/script.js"></script>

</body>


</html>
