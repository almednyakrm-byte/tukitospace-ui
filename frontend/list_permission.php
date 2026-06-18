<?php
// استدعاء API للحصول على قائمة الصلاحيات
$ch = curl_init('http://example.com/api/permissions.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض القائمة
?>
<html>
<head>
    <title>قائمة الصلاحيات</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">قائمة الصلاحيات</h1>
    <ul id="permissions"></ul>
    <script>
        // جلب القائمة ديناميكياً
        fetch('http://example.com/api/permissions.php')
            .then(response => response.json())
            .then(data => {
                const permissions = document.getElementById('permissions');
                data.forEach(permission => {
                    const li = document.createElement('li');
                    li.textContent = permission.name;
                    permissions.appendChild(li);
                });
            });
    </script>
</body>
</html>