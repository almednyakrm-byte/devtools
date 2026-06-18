<?php
// استدعاء API لجلب البيانات
$ch = curl_init('http://example.com/api/products.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
$data = json_decode($data, true);
?>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl text-center mt-10">الصفحة الرئيسية</h1>
    <div class="container mx-auto p-4 mt-10">
        <?php foreach ($data as $item) : ?>
            <div class="bg-gray-100 p-4 mb-4">
                <h2 class="text-xl"><?= $item['name'] ?></h2>
                <p><?= $item['description'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <script>
        // استدعاء API لجلب البيانات ديناميكياً
        fetch('http://example.com/api/products.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>