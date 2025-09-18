<?php
require_once '../core/database.php';
require_once '../core/admin.php';
require_once '../core/authentication.php';

// ensure only admins can access
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

// --- fetch data ---
$admin   = new Admin();
$courses = $admin->getAllCourses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-200 min-h-screen flex flex-col">
  <?php include '../navbar.php'; ?>
    <main class="container mx-auto mt-10">
    <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-5xl mx-auto">
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold text-center text-purple-600 mb-6">Courses</h1>

            <div class="overflow-x-auto">
                <table class="table-auto border-collapse border border-gray-300 w-full text-sm">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border border-gray-300 px-4 py-2">#</th>
                            <th class="border border-gray-300 px-4 py-2">Course Name</th>
                            <th class="border border-gray-300 px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($courses)): ?>
                            <?php foreach ($courses as $index => $course): ?>
                                <tr class="hover:bg-gray-100">
                                    <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700">
                                        <?= $index + 1 ?>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700">
                                        <?= htmlspecialchars($course['course']) ?>
                                    </td>
                                    <td class="border border-gray-300 px-4 py-2 text-sm text-gray-700">
                                        <a href="editCourse.php?id=<?= urlencode($course['course_id']) ?>" 
                                           class="text-blue-600 hover:underline">Edit</a> |
                                        <a href="deleteCourse.php?id=<?= urlencode($course['course_id']) ?>" 
                                           class="text-red-600 hover:underline"
                                           onclick="return confirm('Are you sure you want to delete this course?');">
                                           Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
