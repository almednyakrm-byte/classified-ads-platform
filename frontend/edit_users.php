<?php
// edit_users.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: list_users.php');
    exit;
}

$id = $_GET['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-gray-200 rounded-md shadow-md">
        <h2 class="text-2xl font-bold text-orange-500 mb-4">Edit User</h2>
        <form id="edit-user-form">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text" id="name" name="name" class="block w-full p-2 bg-gray-200 border border-gray-200 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" class="block w-full p-2 bg-gray-200 border border-gray-200 rounded-md focus:outline-none focus:ring-orange-500 focus:border-orange-500">
            </div>
            <button type="submit" class="w-full p-2 bg-orange-500 text-white rounded-md hover:bg-orange-700">Update User</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            const id = '<?php echo $id; ?>';
            $.ajax({
                type: 'GET',
                url: '../backend/users.php?id=' + id,
                success: function(data) {
                    const userData = JSON.parse(data);
                    $('#name').val(userData.name);
                    $('#email').val(userData.email);
                }
            });

            $('#edit-user-form').submit(function(e) {
                e.preventDefault();
                const formData = {
                    id: id,
                    name: $('#name').val(),
                    email: $('#email').val()
                };
                $.ajax({
                    type: 'PUT',
                    url: '../backend/users.php',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function() {
                        window.location.href = 'list_users.php';
                    }
                });
            });
        });
    </script>
</body>
</html>