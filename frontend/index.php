<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إعلانات مبوبة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-gray-200 h-screen">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-orange-500">مرحباً <?php echo $_SESSION['username']; ?></h1>
            <button class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold mb-2">إجمالي الإعلانات</h2>
                <p id="total-ads" class="text-2xl font-bold"></p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold mb-2">إجمالي المستخدمين</h2>
                <p id="total-users" class="text-2xl font-bold"></p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold mb-2">إجمالي الفئات</h2>
                <p id="total-categories" class="text-2xl font-bold"></p>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold mb-2">إجمالي الإعلانات النشطة</h2>
                <p id="active-ads" class="text-2xl font-bold"></p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold mb-2">إدارة الإعلانات</h2>
                <a href="ads.php" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">إدارة الإعلانات</a>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold mb-2">إدارة المستخدمين</h2>
                <a href="users.php" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">إدارة المستخدمين</a>
            </div>
            <div class="glass p-4 rounded">
                <h2 class="text-lg font-bold mb-2">إدارة الفئات</h2>
                <a href="categories.php" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded">إدارة الفئات</a>
            </div>
        </div>
    </div>

    <script>
        function logout() {
            window.location.href = 'logout.php';
        }

        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-ads').innerText = data.total_ads;
                document.getElementById('total-users').innerText = data.total_users;
                document.getElementById('total-categories').innerText = data.total_categories;
                document.getElementById('active-ads').innerText = data.active_ads;
            });
    </script>
</body>
</html>