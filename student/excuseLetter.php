<?php
require_once '../core/database.php';
require_once '../core/student.php';
require_once '../core/authentication.php';
require_once '../core/attendance.php';

$studentId = $_SESSION['student_id'];
$attendance = new Attendance();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId    = (int) $_SESSION['student_id'];
    $attendanceId = (int) ($_POST['attendance_id'] ?? 0);
    $reason       = trim($_POST['reason'] ?? "");

    if ($attendanceId && $reason !== "") {
        $success = $attendance->submitExcuse($studentId, $attendanceId, $reason);
        
        if ($success) {
            $message = "Excuse letter submitted successfully.";
        } else {
            $message = "Failed to submit excuse letter.";
        }
    } else {
        $message = "Please select attendance and enter a reason.";
    }
}

$attendanceHistory = $attendance->getStudentAttendance($studentId, ['Absent', 'Late']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Excuse</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-200 min-h-screen flex flex-col">
        <?php include '../navbar.php'?>
<main class="container mx-auto mt-10">
        
    <div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">
         <h1 class="text-2xl font-bold mb-4 text-center text-purple-600">Submit Excuse Letter</h1>

    <?php if ($message): ?>
        <p class="mb-4 p-2 bg-yellow-100 border rounded"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post" class="space-y-4 bg-white shadow p-6 rounded-lg">
        <div>
            <label class="block font-semibold mb-1 text-center text-xl">Select Attendance Date:</label>
            <select name="attendance_id" class="border rounded p-2 w-full" required>
                <option value=""> Choose a date </option>
                <?php foreach ($attendanceHistory as $row): ?>
                    <option value="<?= htmlspecialchars($row['attendance_id']) ?>">
                        <?= htmlspecialchars($row['date'] . " - " . $row['status']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-1">Reason:</label>
            <textarea name="reason" rows="4" class="border rounded p-2 w-full" required></textarea>
        </div>

       <div class="flex justify-center">
            <button type="submit" class="bg-purple-600 text-white px-5 py-5 rounded hover:bg-purple-700">
                Submit Excuse Letter
            </button>
    </div>  
    </div>
    </main>
</body>
</html>
