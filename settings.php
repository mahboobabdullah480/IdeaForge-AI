<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

include "includes/db.php";

$user_id = $_SESSION['user_id'];

$admin = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT is_admin
 FROM users
 WHERE id='$user_id'"
));

if($admin['is_admin'] != 1){
    die("غير مصرح");
}

if(isset($_POST['save'])){

    $site_name = mysqli_real_escape_string(
        $conn,
        $_POST['site_name']
    );

    $dark_mode = isset($_POST['dark_mode'])
    ? 1
    : 0;

    $logoName = "";

    if(!empty($_FILES['logo']['name'])){

        $logoName =
        time()."_".$_FILES['logo']['name'];

        move_uploaded_file(
            $_FILES['logo']['tmp_name'],
            "uploads/".$logoName
        );

        mysqli_query(
            $conn,
            "UPDATE settings
             SET logo='$logoName'"
        );
    }

    mysqli_query(
        $conn,
        "UPDATE settings
         SET
         site_name='$site_name',
         dark_mode='$dark_mode'"
    );

    header("Location: settings.php");
    exit;
}

$settings = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM settings LIMIT 1"
));

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<title>إعدادات الموقع</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">


</head>

<body>
    <?php include "includes/header.php"; ?>

<div class="container py-5">

<h2>
⚙️ إعدادات الموقع
</h2>

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>
اسم المنصة
</label>

<input
type="text"
name="site_name"
class="form-control"
value="<?php echo $settings['site_name']; ?>">

</div>

<div class="mb-3">

<label>
الشعار
</label>

<input
type="file"
name="logo"
class="form-control">

</div>

<?php if($settings['logo']): ?>

<img
src="uploads/<?php echo $settings['logo']; ?>"
width="120">

<?php endif; ?>

<div class="form-check mt-3">

<input
type="checkbox"
name="dark_mode"
class="form-check-input"

<?php
if($settings['dark_mode']==1)
echo "checked";
?>>

<label class="form-check-label">

الوضع الليلي

</label>

</div>

<button
name="save"
class="btn btn-primary mt-3">

حفظ

</button>

</form>

</div>
<script src="assets/js/script.js"></script>
</body>

</html>