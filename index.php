<?php
    require_once 'core/database.php'; 
    require_once 'core/authentication.php';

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
<body class="bg-blue-200 min-h-screen flex flex-col">
    <!-- include the navbar-->
<?php include 'navbar.php'?>

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
            <h1 class="text-2xl font-bold text-center text-purple-600 mb-6">
                Welcome <?= $username ?>! <!-- basically changes name based on your username-->
            </h1>

            <?php if ($role === 'admin'): ?>
                <!-- Admin links -->
                <div class="space-y-4">
                    <a href="admin/addCourse.php" class="block w-full text-center bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded">Add Course</a>
                    <a href="admin/viewStudents.php" class="block w-full text-center bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded">View Students</a>
                    <a href="admin/viewAttendance.php" class="block w-full text-center bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded">View Attendance</a>
                    <a href="admin/viewExcuse.php" class="block w-full text-center bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded">View Excuse Letters</a>
                </div>

                <?php elseif ($role === 'student'): ?>
                <!-- Student links -->
                <div class="space-y-4">
                    <a href="student/attendanceForm.php" class="block w-full text-center bg-pink-400 hover:bg-purple-600 text-white font-semibold py-2 px-4 rounded">Mark Attendance</a>
                    <a href="student/historyAttendance.php" class="block w-full text-center bg-pink-500 hover:bg-purple-600 text-white font-semibold py-2 px-4 rounded">My Attendance History</a>
                    <a href="student/excuseLetter.php" class="block w-full text-center bg-pink-800 hover:bg-purple-600 text-white font-semibold py-2 px-4 rounded">Excuse Letter</a>
                    <a href="student/myExcuses.php" class="block w-full text-center bg-pink-800 hover:bg-purple-800 text-white font-semibold py-2 px-4 rounded">See my Excuses</a>

                </div>

            <?php else: ?>
                <p class="text-center text-red-500">Role not recognized.</p>
            <?php endif; ?>
        
        </div>
            </main>
    <?php if (isset($_SESSION['message'])): ?>
    <script>
        alert("<?= addslashes($_SESSION['message']) ?>");
    </script>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>
</body>
</html>
