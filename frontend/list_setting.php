<?php
// استدعاء API للحصول على قائمة الإعدادات
$ch = curl_init('http://example.com/api/settings.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض القائمة
?>
<html>
<head>
    <title>قائمة الإعدادات</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">قائمة الإعدادات</h1>
    <ul id="settings"></ul>
    <script>
        // جلب القائمة ديناميكياً
        fetch('http://example.com/api/settings.php')
            .then(response => response.json())
            .then(data => {
                const settings = document.getElementById('settings');
                data.forEach(setting => {
                    const li = document.createElement('li');
                    li.textContent = setting.name;
                    settings.appendChild(li);
                });
            });
    </script>
</body>
</html>