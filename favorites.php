<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";


$user_id = $_SESSION['user_id'];

$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );
}

$sql = "

SELECT
favorites.*,
ROUND(AVG(ratings.rating),1) AS avg_rating

FROM favorites

LEFT JOIN ratings
ON favorites.id = ratings.idea_id

WHERE favorites.user_id='$user_id'

";

if(!empty($search)){

    $sql .= "

    AND (

    favorites.title LIKE '%$search%'
    OR favorites.description LIKE '%$search%'
    OR favorites.category LIKE '%$search%'
    OR favorites.technology LIKE '%$search%'

    )

    ";

}

$sql .= "

GROUP BY favorites.id

ORDER BY favorites.id DESC

";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>المفضلة</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
      <link rel="stylesheet" href="assets/css/style.css">


<style>

body{
    background:#f5f6fa;
}

.card{
    border:none;
    border-radius:18px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
}

.badge-score{
    font-size:14px;
}

</style>

</head>

<body>
    <?php include "includes/header.php"; ?>

<div class="container py-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
⭐ المفضلة
</h2>

<div class="alert alert-primary text-center">

⭐ عدد الأفكار المحفوظة:

<b>
<?php echo mysqli_num_rows($result); ?>
</b>

</div>

</div>

<form method="GET"
      class="mb-4">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="ابحث عن فكرة..."

value="<?php echo htmlspecialchars($search); ?>">

<button
class="btn btn-dark">

بحث

</button>

</div>

</form>



<?php if(mysqli_num_rows($result) == 0): ?>

<div class="alert alert-warning">

لا توجد أفكار محفوظة

</div>

<?php endif; ?>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<div class="card mb-4">

<div class="card-body">

<div class="d-flex justify-content-between">

<h4>

<?php echo htmlspecialchars($row['title']); ?>

</h4>

<div class="text-muted mb-3">

📅 تم الحفظ:

<?php echo $row['created_at']; ?>

</div>
<span class="badge bg-warning text-dark badge-score">

⭐

<?php

echo $row['avg_rating']
? $row['avg_rating']
: "بدون تقييم";

?>

</span>


</div>

<hr>

<p>

<?php echo htmlspecialchars($row['description']); ?>

</p>

<div class="row">

<div class="col-md-6 mb-2">

<b>التصنيف:</b>

<?php echo htmlspecialchars($row['category']); ?>

</div>

<div class="col-md-6 mb-2">

<b>الميزانية:</b>

<?php echo htmlspecialchars($row['budget']); ?>

</div>

<div class="col-md-6 mb-2">

<b>التقنية:</b>

<?php echo htmlspecialchars($row['technology']); ?>

</div>

<div class="col-md-6 mb-2">

<b>مدة التنفيذ:</b>

<?php echo htmlspecialchars($row['duration']); ?>

</div>

<div class="col-md-6 mb-2">

<b>نسبة النجاح:</b>

<?php echo htmlspecialchars($row['success_rate']); ?>

</div>

<div class="mt-3">

<span class="badge bg-success">
💰 الربحية:
<?php echo $row['profitability']; ?>/10
</span>

<span class="badge bg-primary">
📈 السوق:
<?php echo $row['market_size']; ?>/10
</span>

<span class="badge bg-warning text-dark">
⚡ التنفيذ:
<?php echo $row['execution_ease']; ?>/10
</span>


</div>


</div>

<hr>

<div class="d-flex gap-2 flex-wrap">

<a
href="idea.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary">

📄 التفاصيل

</a>

<a
href="exportPDF.php?id=<?php echo $row['id']; ?>"
class="btn btn-success">

📥 PDF

</a>

<form
action="deleteFavorite.php"
method="POST"
onsubmit="return confirm('هل تريد حذف الفكرة؟');">

<input
type="hidden"
name="id"
value="<?php echo $row['id']; ?>">

<button class="btn btn-danger">

🗑 حذف

</button>

</form>

<button
class="btn btn-secondary"
onclick="navigator.clipboard.writeText('<?php echo addslashes($row['title']); ?>')">

📋 نسخ العنوان

</button>


</div>

</div>

</div>

<?php endwhile; ?>

</div>
<script src="assets/js/script.js"></script>


</body>

</html>