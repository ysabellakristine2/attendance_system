<?php
require_once '../core/database.php';
require_once '../core/attendance.php';
require_once '../core/authentication.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excuse_id'], $_POST['status'])) {
    $excuseId = (int) $_POST['excuse_id'];
    $status   = $_POST['status']; 
    $adminId  = $_SESSION['user_id']; 

    $attendance = new Attendance();
    $success = $attendance->reviewExcuse($excuseId, $status, $adminId);

    if ($success) {
        $_SESSION['message'] = "Excuse #$excuseId marked as $status.";
    } else {
        $_SESSION['message'] = "Failed to update excuse #$excuseId.";
    }

    header("Location: viewExcuse.php");
    exit;
} ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Selected Excuse Letter</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pur-200 min-h-screen flex flex-col">
    <?php include '../navbar.php' ?>

        <main class="container mx-auto mt-10">
                <div class="max-w-6xl mx-auto bg-white shadow rounded-lg p-6">
                    <h1 class="text-2xl font-bold text-center text-purple-600 mb-6">Excuse Letter</h1>
                        <div class="overflow-x-auto">
                    <?php if (empty($excuse['reviewed_at'])): ?>
                        <form action="reviewExcuse.php" method="POST" class="flex space-x-2">
                            <p><strong>Excuse ID:</strong> <?= htmlspecialchars($excuse['excuse_id']) ?></p>
                            <p><strong>Student ID:</strong> <?= htmlspecialchars($excuse['student_id']) ?></p>

                            <!-- Still send them to PHP -->
                            <input type="hidden" name="excuse_id" value="<?= $excuse['excuse_id'] ?>">
                            <input type="hidden" name="student_id" value="<?= $excuse['student_id'] ?>">

                            <input type="hidden" name="excuse_id" value="<?= $excuse['id'] ?>">

                            <button type="submit" name="status" value="approved"
                                class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                Approve
                            </button>

                            <button type="submit" name="status" value="rejected"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                Reject
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="text-gray-600">
                            <?= htmlspecialchars($excuse['status']) ?> 
                            on <?= htmlspecialchars($excuse['reviewed_at']) ?>
                        </span>
                    <?php endif; ?>
                </td>

                    </table>
                </div>
        </div>
    </main>
</body>
</html>

