<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include_once "db.php";

$settings = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM settings LIMIT 1"
));

$user_id = $_SESSION['user_id'] ?? 0;

$isAdmin = false;

if($user_id){

$adminCheck = mysqli_query(
$conn,
"SELECT is_admin
FROM users
WHERE id='$user_id'
LIMIT 1"
);

if($adminCheck){

$adminData = mysqli_fetch_assoc($adminCheck);

$isAdmin =
($adminData['is_admin'] == 1);

}

}

?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<?php

$settings = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM settings LIMIT 1"
));

?>

<a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">

<?php if($settings['logo']){ ?>

<img
src="uploads/<?php echo $settings['logo']; ?>"
width="40"
height="40">

<?php } ?>

<span>
🚀 <?php echo $settings['site_name']; ?>
</span>

</a>


<div class="d-flex gap-2 flex-wrap">

<a href="index.php" class="btn btn-outline-light">
🏠 الرئيسية
</a>

<a href="favorites.php" class="btn btn-outline-light">
⭐ المفضلة
</a>

<a href="history.php" class="btn btn-outline-light">
📚 السجل
</a>

<a href="compare.php" class="btn btn-outline-light">
🆚 المقارنة
</a>

<a href="dashboard.php" class="btn btn-outline-light">
📊 لوحة التحكم
</a>

<a href="profile.php" class="btn btn-warning">
👤 الملف الشخصي
</a>

<?php if($isAdmin): ?>

<a href="admin.php"
class="btn btn-danger">

👑 الإدارة

</a>

<?php endif; ?>

<button
id="toggle-mode"
class="btn btn-secondary">

🌙

</button>

<a href="logout.php"
class="btn btn-outline-danger">

🚪 خروج

</a>

</div>

</div>

</nav>

<script>

document.addEventListener("DOMContentLoaded",function(){

const btn =
document.getElementById("toggle-mode");

if(localStorage.getItem("theme")=="dark"){

document.body.classList.add("dark-mode");

if(btn){
btn.innerHTML="☀️";
}

}

if(btn){

btn.addEventListener("click",function(){

document.body.classList.toggle("dark-mode");

let dark =
document.body.classList.contains("dark-mode");

localStorage.setItem(
"theme",
dark ? "dark" : "light"
);

btn.innerHTML =
dark ? "☀️" : "🌙";

});

}

});

</script>