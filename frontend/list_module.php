<?php
// استدعاء API للحصول على قائمة الوحدات
$ch = curl_init('http://example.com/api/modules.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض القائمة
?>
<html>
<head>
    <title>قائمة الوحدات</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">قائمة الوحدات</h1>
    <ul id="modules"></ul>
    <script>
        // جلب القائمة ديناميكياً
        fetch('http://example.com/api/modules.php')
            .then(response => response.json())
            .then(data => {
                const modules = document.getElementById('modules');
                data.forEach(module => {
                    const li = document.createElement('li');
                    li.textContent = module.name;
                    modules.appendChild(li);
                });
            });
    </script>
</body>
</html>