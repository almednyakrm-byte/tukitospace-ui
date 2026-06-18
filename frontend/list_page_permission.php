<?php
// استدعاء API للحصول على قائمة صلاحيات الصفحات
$ch = curl_init('http://example.com/api/page_permissions.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض القائمة
?>
<html>
<head>
    <title>قائمة صلاحيات الصفحات</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">قائمة صلاحيات الصفحات</h1>
    <ul id="page-permissions"></ul>
    <script>
        // جلب القائمة ديناميكياً
        fetch('http://example.com/api/page_permissions.php')
            .then(response => response.json())
            .then(data => {
                const pagePermissions = document.getElementById('page-permissions');
                data.forEach(permission => {
                    const li = document.createElement('li');
                    li.textContent = permission.name;
                    pagePermissions.appendChild(li);
                });
            });
    </script>
</body>
</html>