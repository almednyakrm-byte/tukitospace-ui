<?php
// استدعاء API للحصول على البيانات
$ch = curl_init('http://example.com/api/home.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
// عرض البيانات
?>
<html>
<head>
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl font-bold">الصفحة الرئيسية</h1>
    <div id="data"></div>
    <script>
        // جلب البيانات ديناميكياً
        fetch('http://example.com/api/home.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('data').innerHTML = data;
            });
    </script>
</body>
</html>