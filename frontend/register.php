<?php
// استدعاء API لتسجيل المستخدم
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $ch = curl_init('http://example.com/api/register.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array('username' => $username, 'email' => $email, 'password' => $password)));
    $data = curl_exec($ch);
    curl_close($ch);
    // عرض النتيجة
    if ($data == 'success') {
        echo 'تسجيل ناجح';
    } else {
        echo 'تسجيل فاشل';
    }
}
?>
<html>
<head>
    <title>تسجيل المستخدم</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">تسجيل المستخدم</h1>
    <form action="" method="post">
        <input type="text" name="username" placeholder="اسم المستخدم">
        <input type="email" name="email" placeholder="البريد الإلكتروني">
        <input type="password" name="password" placeholder="كلمة المرور">
        <button type="submit">تسجيل</button>
    </form>
    <script>
        // تسجيل المستخدم ديناميكياً
        document.querySelector('form').addEventListener('submit', function(event) {
            event.preventDefault();
            fetch('http://example.com/api/register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(new FormData(event.target))
            })
                .then(response => response.text())
                .then(data => {
                    if (data == 'success') {
                        alert('تسجيل ناجح');
                    } else {
                        alert('تسجيل فاشل');
                    }
                });
        });
    </script>
</body>
</html>