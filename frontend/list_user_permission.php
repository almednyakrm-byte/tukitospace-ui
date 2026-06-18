<?php
// استدعاء API للحصول على قائمة صلاحيات المستخدمين
$ch = curl_init('http://example.com/api/user_permissions.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض القائمة
?>
<html>
<head>
    <title>قائمة صلاحيات المستخدمين</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">قائمة صلاحيات المستخدمين</h1>
    <ul id="user-permissions"></ul>
    <script>
        // جلب القائمة ديناميكياً
        fetch('http://example.com/api/user_permissions.php')
            .then(response => response.json())
            .then(data => {
                const userPermissions = document.getElementById('user-permissions');
                data.forEach(permission => {
                    const li = document.createElement('li');
                    li.textContent = permission.name;
                    userPermissions.appendChild(li);
                });
            });
    </script>
</body>
</html>