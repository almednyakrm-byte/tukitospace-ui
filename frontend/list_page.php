<?php
// استدعاء API للحصول على قائمة الصفحات
$ch = curl_init('http://example.com/api/pages.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض القائمة
?>
<html>
<head>
    <title>قائمة الصفحات</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">قائمة الصفحات</h1>
    <ul id="pages"></ul>
    <script>
        // جلب القائمة ديناميكياً
        fetch('http://example.com/api/pages.php')
            .then(response => response.json())
            .then(data => {
                const pages = document.getElementById('pages');
                data.forEach(page => {
                    const li = document.createElement('li');
                    li.textContent = page.name;
                    pages.appendChild(li);
                });
            });
    </script>
</body>
</html>