<?php
session_start();
    require_once '../core/database.php'; 
    require_once '../core/authentication.php';
    require_once '../core/attendance.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['student_id'])) {
        die("No student record found for this user.");
    }

    $studentId = (int) $_SESSION['student_id'];
    $status    = $_POST['status'];

    $attendance = new Attendance();
    if ($attendance->markAttendance($studentId, $status)) {
        $_SESSION['message'] = "Attendance recorded successfully!";
    } else {
        $_SESSION['message'] = "Failed to record attendance.";
    }
    header("Location: attendanceForm.php");
    exit;
}
?>

<!-- I'm just winging this at this point -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance for Students</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-200 min-h-screen flex flex-col">
    <?php include '../navbar.php'?>

    <!--message eme pwede pala isama ang js tsaka php -->
        <?php if (isset($_SESSION['message'])): ?>
                <div id="flash-message" 
                    class="w-full bg-green-100 border border-green-400 text-green-700 px-4 py-3 mt-5 ms-3 text-center text-4xl">
                    <?= htmlspecialchars($_SESSION['message']); ?>
                </div>
                <script>
                    // auto-hide after 3 seconds
                    setTimeout(() => {
                        const msg = document.getElementById('flash-message');
                        if (msg) {
                            msg.style.transition = "opacity 0.5s ease";
                            msg.style.opacity = "0";
                            setTimeout(() => msg.remove(), 500); // remove after fade-out
                        }
                    }, 3000);
                </script>
        <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
            <h1 class="text-2xl font-bold text-center text-purple-600 mb-6"> Attendance Form </h1>

            <form method="POST" action="">                <br>
                <p class="text-center text-xl">  <?php echo date('F j, Y'); ?></p>
                <select name="status" required class="block mx-auto border rounded px-3 py-4 text-center mt-5">
                    <option value="Present">Present</option>
                    <option value="Absent">Absent</option>
                    <option value="Late">Late</option>
                </select>
                 <button type="submit" class="w-full bg-purple-400 hover:bg-purple-600 text-white font-semibold py-2 px-4 mt-5 rounded">
                    Record Attendance
                </button>
            </form>

        </div>
    </main>
</body>
</html>
