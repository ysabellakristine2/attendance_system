<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $_SESSION['role'];

// shifts navbar depending on admin or user
if ($role === 'admin'): ?>
    <!-- Admin Navbar -->
    <nav class="bg-purple-700 text-white p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href = "/mycodes/attendance_system/index.php" class="text-2xl font-bold">ADMIN</a>
            <ul class="flex space-x-4">
                <li><a href="/mycodes/attendance_system/index.php" class="hover:text-yellow-300">Home</a></li>
                <li><a href="/mycodes/attendance_system/admin/viewStudents.php" class="hover:text-yellow-300">Students</a></li>
                <li><a href="/mycodes/attendance_system/admin/viewAttendance.php" class="hover:text-yellow-300">Attendance</a></li>
                <li><a href="/mycodes/attendance_system/admin/viewCourses.php" class="hover:text-yellow-300">Courses</a></li>
                <li><a href="/mycodes/attendance_system/logout.php" class="hover:text-red-500">Logout</a></li>
            </ul>
        </div>
    </nav>
<?php else: ?>
    <!-- Student Navbar -->
    <nav class="bg-pink-600 text-white p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href = "/mycodes/attendance_system/index.php">Student Dashboard</a>
            <ul class="flex space-x-4">
                <li><a href="/mycodes/attendance_system/index.php" class="hover:text-green-400">Home</a></li>
                <li><a href="/mycodes/attendance_system/student/attendanceForm.php" class="hover:text-yellow-300">Attendance</a></li>
                <li><a href="/mycodes/attendance_system/student/historyAttendance.php" class="hover:text-yellow-300">View Attendance</a></li>
                <li><a href="/mycodes/attendance_system/student/excuseLetter.php" class="hover:text-yellow-300">Submit Excuse</a></li>
                <li><a href="/mycodes/attendance_system/logout.php" class="hover:text-red-200">Logout</a></li>
            </ul>
        </div>
    </nav>
<?php endif; ?>

