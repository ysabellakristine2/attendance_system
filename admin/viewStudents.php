<?php
require_once '../core/database.php'; 
require_once '../core/admin.php';

// instance of new class
$student = new Admin();

// use subckass
$students = $student->getAllStudents();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Students</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-200 flex flex-col">
    <?php include '../navbar.php'; ?>

    <div class="container mx-auto mt-10">
<div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-3xl  mx-auto mt-10">

    <div class=" bg-white shadow rounded-lg p-6">
    <h1 class="text-2xl font-bold text-center text-purple-600 mb-6">Registered Students</h1>

    <?php if (!empty($students)): ?>
        <div class="mx-5">
            <table class="table-auto border-collapse border border-gray-300 w-full text-sm">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border border-gray-300 px-4 py-2">ID</th>
                        <th class="border border-gray-300 px-4 py-2">Username</th>
                        <th class="border border-gray-300 px-4 py-2">Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $row): ?>
                        <tr class="hover:bg-gray-100">
                            <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($row['id']) ?></td>
                            <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($row['username']) ?></td>
                            <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($row['email']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-center text-gray-600">No students found.</p>
    <?php endif; ?>
    </div>
</div>
</div>
</div>
</body>
</html>
