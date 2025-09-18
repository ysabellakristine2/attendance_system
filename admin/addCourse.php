<?php
    require_once '../core/database.php'; 
    require_once '../core/authentication.php';
    require_once __DIR__ . '/../core/admin.php'; 

    // php handler

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = $_POST['course'] ?? '';
    $year_level = $_POST['year_level'] ?? '';

    if (!empty($course) && !empty($year_level)) {
        $admin = new Admin();
        if ($admin->addCourse($course, $year_level)) {
            $_SESSION['message'] = "Course added successfully!";
        } else {
            $_SESSION['message'] = "Failed to add course.";
        }
    } else {
        $_SESSION['message'] = "All fields are required.";
    }
}?>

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
            <h1 class="text-2xl font-bold text-center text-blue-600 mb-6">
                Add New Course
            </h1>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Course Name</label>
                    <input type="text" name="course" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="BS Computer Science">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Year Level</label>
                    <input type="text" name="year_level" 
                        type="text" 
                        name="year_level" 
                        pattern="[0-9]+-[0-9]+"
                        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400" placeholder="4-1">
                </div>

                <button type="submit" class="w-full bg-purple-400 hover:bg-purple-600 text-white font-semibold py-2 px-4 rounded">
                    Add Course
                </button>
            </form>
        </div>
    </main>
</body>
</body>
</html>
