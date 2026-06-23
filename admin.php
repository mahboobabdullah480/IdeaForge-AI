<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";

$user_id = $_SESSION['user_id'];

$checkAdmin = mysqli_query(
    $conn,
    "SELECT is_admin
     FROM users
     WHERE id='$user_id'"
);

$admin = mysqli_fetch_assoc($checkAdmin);

if($admin['is_admin'] != 1){
    die("غير مصرح لك بالدخول");
}

if(isset($_GET['delete_user'])){

    $delete_id = intval($_GET['delete_user']);

    if($delete_id != $_SESSION['user_id']){

        mysqli_query(
            $conn,
            "DELETE FROM users
             WHERE id='$delete_id'"
        );

        mysqli_query(
            $conn,
            "DELETE FROM favorites
             WHERE user_id='$delete_id'"
        );

        mysqli_query(
            $conn,
            "DELETE FROM history
             WHERE user_id='$delete_id'"
        );
    }

    header("Location: admin.php");
    exit;
}

if(isset($_GET['make_admin'])){

    $id = intval($_GET['make_admin']);

    mysqli_query(
        $conn,
        "UPDATE users
         SET is_admin=1
         WHERE id='$id'"
    );

    header("Location: admin.php");
    exit;
}

if(isset($_GET['remove_admin'])){

    $id = intval($_GET['remove_admin']);

    if($id != 1){

        mysqli_query(
            $conn,
            "UPDATE users
             SET is_admin=0
             WHERE id='$id'"
        );
    }

    header("Location: admin.php");
    exit;
}

if(isset($_GET['delete_favorite'])){

    $id = intval($_GET['delete_favorite']);

    mysqli_query(
        $conn,
        "DELETE FROM favorites
         WHERE id='$id'"
    );

    header("Location: admin.php");
    exit;
}

$totalUsers =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total FROM users"
)
)['total'];

$totalAdmins =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM users
 WHERE is_admin=1"
)
)['total'];

$totalFavorites =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM favorites"
)
)['total'];

$totalHistory =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
 FROM history"
)
)['total'];

$users = mysqli_query(
    $conn,
    "SELECT *
     FROM users
     ORDER BY id DESC"
);

$favorites = mysqli_query(
    $conn,
    "SELECT *
     FROM favorites
     ORDER BY id DESC
     LIMIT 20"
);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>لوحة الإدارة</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">


</head>

<body class="bg-light">
    <?php include "includes/header.php"; ?>

<div class="container py-4">

<h1 class="mb-4">
👑 لوحة الإدارة
</h1>

<a href="settings.php"
class="btn btn-dark mb-3">

⚙️ إعدادات الموقع

</a>



<div class="row">

<div class="col-md-3 mb-3">
<div class="card text-center shadow">
<div class="card-body">
<h5>المستخدمون</h5>
<h2><?php echo $totalUsers; ?></h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card text-center shadow">
<div class="card-body">
<h5>المدراء</h5>
<h2><?php echo $totalAdmins; ?></h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card text-center shadow">
<div class="card-body">
<h5>المفضلة</h5>
<h2><?php echo $totalFavorites; ?></h2>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card text-center shadow">
<div class="card-body">
<h5>السجل</h5>
<h2><?php echo $totalHistory; ?></h2>
</div>
</div>
</div>

</div>

<hr>

<h3 class="mb-3">
👥 إدارة المستخدمين
</h3>

<table class="table table-bordered bg-white">

<tr>
<th>ID</th>
<th>الاسم</th>
<th>البريد</th>
<th>مدير</th>
<th>الإجراءات</th>
</tr>

<?php while($user = mysqli_fetch_assoc($users)): ?>

<tr>

<td><?php echo $user['id']; ?></td>

<td><?php echo $user['name']; ?></td>

<td><?php echo $user['email']; ?></td>

<td>

<?php
echo $user['is_admin']
? "✅"
: "❌";
?>

</td>

<td>

<?php if($user['is_admin']==0): ?>

<a
href="?make_admin=<?php echo $user['id']; ?>"
class="btn btn-success btn-sm">

ترقية مدير

</a>

<?php endif; ?>

<?php if($user['id'] != 1): ?>

<a
href="?remove_admin=<?php echo $user['id']; ?>"
class="btn btn-warning btn-sm">

إلغاء الإدارة

</a>

<a
href="?delete_user=<?php echo $user['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('حذف المستخدم؟')">

حذف

</a>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

<hr>

<h3 class="mb-3">
💾 آخر الأفكار المحفوظة
</h3>

<table class="table table-bordered bg-white">

<tr>
<th>ID</th>
<th>العنوان</th>
<th>المستخدم</th>
<th>التصنيف</th>
<th>الإجراء</th>
</tr>

<?php while($idea = mysqli_fetch_assoc($favorites)): ?>

<tr>

<td><?php echo $idea['id']; ?></td>

<td><?php echo $idea['title']; ?></td>

<td><?php echo $idea['user_id']; ?></td>

<td><?php echo $idea['category']; ?></td>

<td>

<a
href="?delete_favorite=<?php echo $idea['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('حذف الفكرة؟')">

حذف

</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>
<script src="assets/js/script.js"></script>
</body>
</html>