<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT *
     FROM history
     WHERE user_id='$user_id'
     ORDER BY id DESC"
);

$totalIdeas = mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>سجل الأفكار</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
      <link rel="stylesheet" href="assets/css/style.css">


<style>

body{
    background:#f4f7fb;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.stats-card{
    background:white;
    border-radius:20px;
    padding:20px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.idea-card{
    background:white;
    border:none;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.idea-card:hover{
    transform:translateY(-3px);
}

.idea-number{
    width:45px;
    height:45px;
    background:#2563eb;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

.date-badge{
    background:#e2e8f0;
    padding:8px 15px;
    border-radius:10px;
}

</style>

</head>

<body>
    <?php include "includes/header.php"; ?>

<div class="container py-5">

<div class="page-header">

<h2>
📚 سجل الأفكار
</h2>

</div>

<div class="stats-card">

<h5>
إجمالي الأفكار المولدة
</h5>

<h2 class="text-primary">

<?php echo $totalIdeas; ?>

</h2>

</div>

<?php if($totalIdeas == 0): ?>

<div class="alert alert-warning text-center">

لا يوجد أي سجل أفكار حتى الآن

</div>

<?php endif; ?>

<?php

$counter = $totalIdeas;

while($row = mysqli_fetch_assoc($result)):

?>

<div class="card idea-card mb-4">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3">

<div class="idea-number">

<?php echo $counter--; ?>

</div>

<div class="date-badge">

🕒 <?php echo $row['created_at']; ?>

</div>

</div>

<h4 class="mb-3">

<?php echo htmlspecialchars($row['title']); ?>

</h4>

<p class="text-muted">

<?php echo htmlspecialchars($row['description']); ?>

</p>

</div>

</div>

<?php endwhile; ?>

</div>
<script src="assets/js/script.js"></script>
</body>

</html>