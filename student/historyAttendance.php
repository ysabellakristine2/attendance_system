<?php
require_once '../core/database.php';
require_once '../core/student.php';
require_once '../core/authentication.php';
require_once '../core/attendance.php';

$studentId = $_SESSION['student_id'];
$attendance = new Attendance();
$history = $attendance->getStudentAttendance($studentId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Attendance History</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-200 min-h-screen flex flex-col">
        <?php include '../navbar.php'?>
<main class="container mx-auto mt-10">
        
    <div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold text-center text-purple-600 mb-6">
            My Attendance History
        </h1>

        <?php if (empty($history)): ?>
            <p class="text-center text-red-600">No attendance records found.</p>
        <?php else: ?>
            <table class="table-auto min-w-full border-collapse border border-gray-300">
                <thead class="bg-purple-200">
                    <tr>
                        <th class="border border-purple-300 px-4 py-2">Date</th>
                        <th class="border border-purple-300 px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($history as $row): ?>
                    <tr class ="hover:bg-gray-100">
                        <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($row['date']) ?></td>
                        <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($row['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    </main>
</body>
</html>
