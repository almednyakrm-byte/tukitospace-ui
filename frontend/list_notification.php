<?php
// استدعاء API للحصول على قائمة الإشعارات
$ch = curl_init('http://example.com/api/notifications.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض القائمة
?>
<html>
<head>
    <title>قائمة الإشعارات</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">قائمة الإشعارات</h1>
    <ul id="notifications"></ul>
    <script>
        // جلب القائمة ديناميكياً
        fetch('http://example.com/api/notifications.php')
            .then(response => response.json())
            .then(data => {
                const notifications = document.getElementById('notifications');
                data.forEach(notification => {
                    const li = document.createElement('li');
                    li.textContent = notification.name;
                    notifications.appendChild(li);
                });
            });
    </script>
</body>
</html>