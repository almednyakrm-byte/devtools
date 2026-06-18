<?php
// استدعاء API لتحقق من بيانات الدخول
$ch = curl_init('http://example.com/api/auth.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($_POST));
$data = curl_exec($ch);
curl_close($ch);
$data = json_decode($data, true);
if ($data['success']) {
    // تحقق من البيانات بنجاح
} else {
    // خطأ في التحقق
}
?>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl text-center mt-10">تسجيل الدخول</h1>
    <div class="container mx-auto p-4 mt-10">
        <form action="" method="post">
            <input type="text" name="username" placeholder="اسم المستخدم" class="w-full p-2 mb-4 border border-gray-400">
            <input type="password" name="password" placeholder="كلمة المرور" class="w-full p-2 mb-4 border border-gray-400">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تسجيل الدخول</button>
        </form>
    </div>
    <script>
        // استدعاء API لتحقق من بيانات الدخول ديناميكياً
        const form = document.querySelector('form');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            fetch('http://example.com/api/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(new FormData(form))
            })
                .then(response => response.json())
                .then(data => console.log(data));
        });
    </script>
</body>
</html>