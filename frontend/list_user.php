<?php
// استدعاء API للحصول على قائمة المستخدمين
$ch = curl_init('http://example.com/api/users.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض القائمة
?>
<html>
<head>
    <title>قائمة المستخدمين</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">قائمة المستخدمين</h1>
    <ul id="users"></ul>
    <script>
        // جلب القائمة ديناميكياً
        fetch('http://example.com/api/users.php')
            .then(response => response.json())
            .then(data => {
                const users = document.getElementById('users');
                data.forEach(user => {
                    const li = document.createElement('li');
                    li.textContent = user.name;
                    users.appendChild(li);
                });
            });
    </script>
</body>
</html>