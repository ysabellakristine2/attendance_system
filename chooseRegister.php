<?php
    require_once 'core/database.php'; 

    // initialize user_id, role, and username
$role = $_SESSION['role'] ?? 'guest';
$username = htmlspecialchars($_SESSION['username'] ?? 'User');
?>

<!-- Hopefully this works -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<!-- include the navbar-->

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-blue-600 mb-6">
            Welcome <?= $username ?>! <!-- basically changes name based on your username-->
        </h1>

        <div class="space-y-4">
                <p>Already have an account? Login here</p>
                <a href="loginH.php" class="block w-full text-center bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded">Login</a>
            </div>

            <div class="space-y-4">
                <p>Register here if you are an Admin</p>
                <a href="admin/registerAdmin.php" class="block w-full text-center bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded">Admin Register</a>
            </div>

            <div class="space-y-4">
                <p>Register here if you are a Student</p>
                <a href="student/studentRegister.php" class="block w-full text-center bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded">Student Register</a>
            </div>
    
    </div>

</body>
</html>
