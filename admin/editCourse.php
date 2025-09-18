<?php
require_once '../core/database.php';
require_once '../core/admin.php';
require_once '../core/authentication.php';

$admin = new Admin();

// Get course ID from query
$course_id = $_GET['id'] ?? null;

if (!$course_id) {
    $_SESSION['message'] = "Invalid course ID.";
    header("Location: viewCourses.php");
    exit;
}

// Fetch course data
$course = $admin->getCourseById($course_id); // you’ll need to add this method in Admin

if (!$course) {
    $_SESSION['message'] = "Course not found.";
    header("Location: viewCourses.php");
    exit;
}

// Handle update form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = $_POST['course'] ?? '';
    $year_level  = $_POST['year_level'] ?? '';

    if (!empty($course_name) && !empty($year_level)) {
        $updated = $admin->updateCourse($course_id, $course_name, $year_level);

        if ($updated) {
            $_SESSION['message'] = "Course updated successfully!";
            header("Location: viewCourses.php");
            exit;
        } else {
            $error = "Failed to update course.";
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-200 min-h-screen flex flex-col">
    <?php include '../navbar.php'; ?>

    <main class="flex-grow p-6">
        <div class="bg-white shadow-lg rounded-lg p-6 max-w-lg mx-auto">
            <h1 class="text-2xl font-bold text-purple-600 mb-4 text-center">Edit Course</h1>

            <?php if (!empty($error)): ?>
                <p class="text-red-500 mb-4"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium">Course Name</label>
                    <input type="text" name="course" 
                           value="<?= htmlspecialchars($course['course']) ?>" 
                           class="w-full border rounded px-3 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Year Level</label>
                    <input type="text" name="year_level" 
                           value="<?= htmlspecialchars($course['year_level']) ?>" 
                           class="w-full border rounded px-3 py-2">
                </div>

                <div class="flex justify-between">
                    <a href="viewCourses.php" 
                       class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                    <button type="submit" 
                            class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
