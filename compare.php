<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";

$user_id = $_SESSION['user_id'];

$ideas = mysqli_query(
    $conn,
    "SELECT *
     FROM favorites
     WHERE user_id='$user_id'
     ORDER BY title"
);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>مقارنة الأفكار</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
      <link rel="stylesheet" href="assets/css/style.css">


</head>

<body class="bg-light">
    <?php include "includes/header.php"; ?>

<div class="container py-5">

<h2 class="mb-4">
🆚 مقارنة فكرتين
</h2>

<form method="POST">

<div class="row">

<div class="col-md-6">

<select
name="idea1"
class="form-select"
required>

<option value="">
اختر الفكرة الأولى
</option>

<?php
mysqli_data_seek($ideas,0);

while($row=mysqli_fetch_assoc($ideas)):
?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['title']; ?>
</option>

<?php endwhile; ?>

</select>

</div>

<div class="col-md-6">

<select
name="idea2"
class="form-select"
required>

<option value="">
اختر الفكرة الثانية
</option>

<?php
mysqli_data_seek($ideas,0);

while($row=mysqli_fetch_assoc($ideas)):
?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['title']; ?>
</option>

<?php endwhile; ?>

</select>

</div>

</div>

<button
class="btn btn-primary mt-3">

مقارنة

</button>

</form>

<?php

if(isset($_POST['idea1']) && isset($_POST['idea2'])){

$id1 = intval($_POST['idea1']);
$id2 = intval($_POST['idea2']);

if($id1 == $id2){

echo '
<div class="alert alert-danger mt-4">
لا يمكن مقارنة الفكرة نفسها.
</div>';

exit;
}

$q1 = mysqli_query(
    $conn,
    "SELECT *
     FROM favorites
     WHERE id='$id1'
     AND user_id='$user_id'"
);

$q2 = mysqli_query(
    $conn,
    "SELECT *
     FROM favorites
     WHERE id='$id2'
     AND user_id='$user_id'"
);

$idea1 = mysqli_fetch_assoc($q1);
$idea2 = mysqli_fetch_assoc($q2);

?>

<hr>

<table class="table table-bordered table-hover text-center bg-white mt-4">

<thead class="table-dark">

<tr>
<th>المعيار</th>

<th>
<?php echo htmlspecialchars($idea1['title']); ?>
</th>

<th>
<?php echo htmlspecialchars($idea2['title']); ?>
</th>

</tr>

</thead>

<tbody>

<tr>

<td>💰 الربحية</td>

<td class="<?php echo ($idea1['profitability'] > $idea2['profitability']) ? 'table-success fw-bold' : ''; ?>">

<?php echo $idea1['profitability']; ?>/10

</td>

<td class="<?php echo ($idea2['profitability'] > $idea1['profitability']) ? 'table-success fw-bold' : ''; ?>">

<?php echo $idea2['profitability']; ?>/10

</td>

</tr>

<tr>

<td>📈 حجم السوق</td>

<td class="<?php echo ($idea1['market_size'] > $idea2['market_size']) ? 'table-success fw-bold' : ''; ?>">

<?php echo $idea1['market_size']; ?>/10

</td>

<td class="<?php echo ($idea2['market_size'] > $idea1['market_size']) ? 'table-success fw-bold' : ''; ?>">

<?php echo $idea2['market_size']; ?>/10

</td>

</tr>

<tr>

<td>⚡ سهولة التنفيذ</td>

<td class="<?php echo ($idea1['execution_ease'] > $idea2['execution_ease']) ? 'table-success fw-bold' : ''; ?>">

<?php echo $idea1['execution_ease']; ?>/10

</td>

<td class="<?php echo ($idea2['execution_ease'] > $idea1['execution_ease']) ? 'table-success fw-bold' : ''; ?>">

<?php echo $idea2['execution_ease']; ?>/10

</td>

</tr>

<tr>

<td>🎯 نسبة النجاح</td>

<td>

<?php echo $idea1['success_rate']; ?>

</td>

<td>

<?php echo $idea2['success_rate']; ?>

</td>

</tr>

</tbody>

</table>

<?php

$score1 =
$idea1['profitability']
+
$idea1['market_size']
+
$idea1['execution_ease'];

$score2 =
$idea2['profitability']
+
$idea2['market_size']
+
$idea2['execution_ease'];

$winner =
$score1 > $score2
? $idea1['title']
: $idea2['title'];

$total = $score1 + $score2;

$percent1 = round(($score1 / $total) * 100);
$percent2 = round(($score2 / $total) * 100);

?>
<div class="mt-4">

<h5>
نتيجة المقارنة
</h5>

<div class="progress" style="height:35px">

<div
class="progress-bar bg-success"
style="width:<?php echo $percent1; ?>%">

<?php echo $percent1; ?>%

</div>

<div
class="progress-bar bg-primary"
style="width:<?php echo $percent2; ?>%">

<?php echo $percent2; ?>%

</div>

</div>

</div>
<div class="alert alert-success mt-4 text-center">

<h4>

🏆 الفكرة الموصى بها للاستثمار

</h4>

<h3>

<?php echo $winner; ?>

</h3>

</div>
<?php } ?>

</div>
<script src="assets/js/script.js"></script>
</body>

</html>