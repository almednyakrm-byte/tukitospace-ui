<?php
// استدعاء API للحصول على قائمة الملفات الشخصية
$ch = curl_init('http://example.com/api/profiles.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض القائمة
?>
<html>
<head>
    <title>قائمة الملفات الشخصية</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">قائمة الملفات الشخصية</h1>
    <ul id="profiles"></ul>
    <script>
        // جلب القائمة ديناميكياً
        fetch('http://example.com/api/profiles.php')
            .then(response => response.json())
            .then(data => {
                const profiles = document.getElementById('profiles');
                data.forEach(profile => {
                    const li = document.createElement('li');
                    li.textContent = profile.name;
                    profiles.appendChild(li);
                });
            });
    </script>
</body>
</html>