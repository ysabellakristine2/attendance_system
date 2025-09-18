<?php
require_once '../core/database.php';
require_once '../core/attendance.php';
require_once '../core/authentication.php';

$attendance = new Attendance();
$excuses = $attendance->getAllExcuses();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excuse_id'], $_POST['status'])) {
    $excuseId = (int) $_POST['excuse_id'];
    $status   = $_POST['status']; 
    $adminId  = $_SESSION['user_id']; 

    $success = $attendance->reviewExcuse($excuseId, $status, $adminId);

    $_SESSION['message'] = $success 
        ? "Excuse #$excuseId marked as $status." 
        : "Failed to update excuse #$excuseId.";

    header("Location: viewExcuse.php");
    exit;
}

// ✅ Handle GET approve/reject
if (isset($_GET['action'], $_GET['id'])) {
    $excuseId = (int) $_GET['id'];
    $status   = ($_GET['action'] === 'approve') ? 'Approved' : 'Rejected';
    $adminId  = $_SESSION['user_id'];

    $success = $attendance->reviewExcuse($excuseId, $status, $adminId);

    $_SESSION['message'] = $success 
        ? "Excuse #$excuseId marked as $status." 
        : "Failed to update excuse #$excuseId.";

    header("Location: viewExcuse.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Excuse Letters</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-200 min-h-screen flex flex-col">
    <?php include '../navbar.php' ?>

    <main class="container mx-auto mt-10">
        <div class="max-w-6xl mx-auto bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold text-center text-purple-600 mb-6">
                All Excuse Letters
            </h1>

            <?php if (empty($excuses)): ?>
                <p class="text-center text-red-600">No excuse letters found.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="table-auto min-w-full border-collapse border border-gray-300">
                        <thead class="bg-purple-200">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2">Student</th>
                                <th class="border border-gray-300 px-4 py-2">Course</th>
                                <th class="border border-gray-300 px-4 py-2">Year Level</th>
                                <th class="border border-gray-300 px-4 py-2">Attendance Date</th>
                                <th class="border border-gray-300 px-4 py-2">Attendance Status</th>
                                <th class="border border-gray-300 px-4 py-2">Reason</th>
                                <th class="border border-gray-300 px-4 py-2">Status</th>
                                <th class="border border-gray-300 px-4 py-2">Submitted At</th>
                                <th class="border border-gray-300 px-4 py-2">Reviewed By</th>
                                <th class="border border-gray-300 px-4 py-2">Reviewed At</th>
                                <th class="border border-gray-300 px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($excuses as $excuse): ?>
                                <tr class="hover:bg-gray-100">
                                    <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['student_name']) ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['course_name'] ?? '—') ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['year_level'] ?? '—') ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['attendance_date']) ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['attendance_status']) ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['reason']) ?></td>
                                    <td class="border border-gray-300 px-4 py-2 
                                        <?= $excuse['status'] === 'Pending' ? 'text-orange-600 font-semibold' : 
                                           ($excuse['status'] === 'Approved' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold') ?>">
                                        <?= htmlspecialchars($excuse['status']) ?>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['submitted_at']) ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['reviewed_by_name'] ?? '—') ?></td>
                                    <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($excuse['reviewed_at'] ?? '—') ?></td>
                                    <td class="border border-gray-300 px-4 py-2 text-center">
                                        <?php if (empty($excuse['reviewed_at'])): ?>
                                            <div class="flex justify-center space-x-2">
                                                <a href="viewExcuse.php?action=approve&id=<?= $excuse['excuse_id'] ?>" 
                                                class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                                Approve
                                                </a> 
                                                <a href="viewExcuse.php?action=reject&id=<?= $excuse['excuse_id'] ?>" 
                                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                                Reject
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-gray-600">
                                                <?= htmlspecialchars($excuse['status']) ?> 
                                                on <?= htmlspecialchars($excuse['reviewed_at']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
