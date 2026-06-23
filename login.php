<?php

session_start();

include "includes/db.php";

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            header("Location: index.php");
            exit;
        }
    }

    $message = "البريد الإلكتروني أو كلمة المرور غير صحيحة";
}
?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>تسجيل الدخول</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card shadow">

<div class="card-body p-4">

<h3 class="text-center mb-4">
🚀 تسجيل الدخول
</h3>

<?php if($message): ?>

<div class="alert alert-danger">
<?php echo $message; ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label>البريد الإلكتروني</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>كلمة المرور</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-primary w-100">
دخول
</button>

</form>

<hr>

<a href="register.php" class="btn btn-outline-secondary w-100">
إنشاء حساب جديد
</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>
