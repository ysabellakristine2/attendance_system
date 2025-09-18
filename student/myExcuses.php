<?php
require_once '../core/database.php';
require_once '../core/attendance.php';
require_once '../core/authentication.php';

$attendance = new Attendance();

// get logged-in student ID from session
$studentId = $_SESSION['user_id'];

// fetch excuses for this student
$excuses = $attendance->getExcusesByUserID($studentId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Excuse Letters</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-200 min-h-screen flex flex-col">
    <?php include '../navbar.php'; ?>

    <main class="container mx-auto mt-10">
        <div class="max-w-5xl mx-auto bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold text-center text-purple-600 mb-6">My Excuse Letters</h1>

            <?php if (empty($excuses)): ?>
                <p class="text-center text-gray-600">You haven’t submitted any excuse letters.</p>
            <?php else: ?>
                <table class="table-auto w-full border border-gray-300">
    <thead class="bg-purple-200">
        <tr>
            <th class="border border-gray-300 px-4 py-2">Date</th>
            <th class="border border-gray-300 px-4 py-2">Attendance Status</th>
            <th class="border border-gray-300 px-4 py-2">Reason</th>
            <th class="border border-gray-300 px-4 py-2">Excuse Status</th>
            <th class="border border-gray-300 px-4 py-2">Reviewed At</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($excuses as $excuse): ?>
            <tr class="hover:bg-gray-100">
                <!-- Attendance date -->
                <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['attendance_date']) ?></td>

                <!-- Attendance status (with colors) -->
                <td class="border border-gray-300 px-4 py-2 
                    <?= $excuse['attendance_status'] === 'Absent' ? 'text-red-600 font-semibold' : 
                       ($excuse['attendance_status'] === 'Late' ? 'text-yellow-600 font-semibold' : 'text-green-600 font-semibold') ?>">
                    <?= htmlspecialchars($excuse['attendance_status']) ?>
                </td>

                <!-- Reason -->
                <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['reason']) ?></td>

                <!-- Excuse status (Pending/Approved/Rejected) -->
                <td class="border border-gray-300 px-4 py-2
                    <?= $excuse['status'] === 'Pending' ? 'text-orange-600 font-semibold' : 
                       ($excuse['status'] === 'Approved' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold') ?>">
                    <?= htmlspecialchars($excuse['status']) ?>
                </td>

                <!-- Reviewed at -->
                <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['reviewed_at'] ?? '—') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


            <?php endif; ?>
        </div>
    </main>
</body>
</html>
