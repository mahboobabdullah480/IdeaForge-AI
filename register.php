<?php
include "includes/db.php";

$message = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    if(mysqli_query($conn,$sql)){
        $message = "تم إنشاء الحساب بنجاح";
    }else{
        $message = "حدث خطأ";
    }
}
?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>تسجيل حساب</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">

```
<div class="col-md-6 mx-auto">

    <div class="card shadow">

        <div class="card-body">

            <h3 class="mb-4">إنشاء حساب</h3>

            <?php if($message): ?>
                <div class="alert alert-info">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <input type="text"
                       name="name"
                       class="form-control mb-3"
                       placeholder="الاسم"
                       required>

                <input type="email"
                       name="email"
                       class="form-control mb-3"
                       placeholder="البريد الإلكتروني"
                       required>

                <input type="password"
                       name="password"
                       class="form-control mb-3"
                       placeholder="كلمة المرور"
                       required>

                <button
                    name="register"
                    class="btn btn-primary w-100">
                    إنشاء حساب
                </button>
                <a href="login.php"
       class="btn btn-outline-secondary w-100">
            تسجيل الدخول </a>

            </form>

        </div>

    </div>

</div>
```

</div>

</body>
</html>
