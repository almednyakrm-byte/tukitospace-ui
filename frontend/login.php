<?php
// استدعاء API لتسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $ch = curl_init('http://example.com/api/auth.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array('username' => $username, 'password' => $password)));
    $data = curl_exec($ch);
    curl_close($ch);
    // عرض النتيجة
    if ($data == 'success') {
        echo 'دخول ناجح';
    } else {
        echo 'دخول فاشل';
    }
}
?>
<html>
<head>
    <title>تسجيل الدخول</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">تسجيل الدخول</h1>
    <form action="" method="post">
        <input type="text" name="username" placeholder="اسم المستخدم">
        <input type="password" name="password" placeholder="كلمة المرور">
        <button type="submit">دخول</button>
    </form>
    <script>
        // تسجيل الدخول ديناميكياً
        document.querySelector('form').addEventListener('submit', function(event) {
            event.preventDefault();
            fetch('http://example.com/api/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(new FormData(event.target))
            })
                .then(response => response.text())
                .then(data => {
                    if (data == 'success') {
                        alert('دخول ناجح');
                    } else {
                        alert('دخول فاشل');
                    }
                });
        });
    </script>
</body>
</html>