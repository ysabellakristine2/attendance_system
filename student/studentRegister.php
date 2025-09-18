<?php
require_once __DIR__ . "/../core/admin.php";
require_once __DIR__ . "/../core/student.php";

$admin = new Admin();
$student = new Student();  // <-- and this if Student class is in students.php
$courses = $admin->getAllCourses();

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $student->registerStudent(
        $_POST['username'],
        $_POST['email'],
        $_POST['password'],
        $_POST['name'],
        $_POST['course_id']
    );

    if ($result) {
        echo "<p style='color:green;'>Registration successful!</p>";
    } else {
        echo "<p style='color:red;'>Registration failed!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!--installing tailwind / not for development purposes-->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
    <body class = "min-h-screen flex flex-col justify-center items-center text-center overflow-auto text-[#ee007f] bg-cyan-300 leading-relaxed font-[Comic_Sans_MS,cursive,sans-serif]">
    <div class = "bg-[#b0faf3] p-5 rounded-lg shadow-md w-[600px] text-center border-[10px] border-[#e601ff] mt-12 gap-5">
        <h1 class = "font-bold" >Student Registration</h1>
        <form method="POST">
            <p class="flex justify-center items-center gap-4 my-3 text-[#fd7ff5] font-sans font-bold">
                <label>Full Name:</label>
                <input type="text" name="name" class="w-64 p-2.5 border border-gray-300 rounded" required>
            </p>
            <p class = "flex justify-center items-center gap-4 my-2 text-[#fd7ff5] font-sans text-[#fd7ff5] font-bold">
                <label>Username:</label>
                <input type="text" name="username" class="w-64 p-2.5 border border-gray-300 rounded" required>
            </p>

             <p class="flex justify-center items-center gap-4 ms-8 my-3 text-[#fd7ff5] font-sans text-[#fd7ff5] font-bold">
                <label>Email:</label>
                <input type="email" name="email" required>
            </p>
             <p class="flex justify-center items-center gap-2 ms-2 my-3 text-[#fd7ff5] font-sans text-[#fd7ff5] font-bold">
                <label>Password:</label>
                <input type="password" name="password" required>
            </p>
             <p class="font-[Comic_Sans_MS,cursive,sans-serif] text-[#fd7ff5] font-bold">
                <label>Course:</label>
                <select name="course_id" required>
                    <option value="">-- Select a Course --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= $c['course_id'] ?>">
                            <?= $c['course'] ?> (Year <?= $c['year_level'] ?>)
                        </option>
                    <?php endforeach; ?>
                </p>
                </select>
                <p>----------------------------</p>
            <p class="flex justify-center items-center gap-2 ms-2 my-3 text-[#fd7ff5] font-sans text-[#fd7ff5] font-bold">
                <button type="submit" class = "bg-purple-500 hover:bg-purple-800 text-white font-semibold py-2 px-4 rounded">Register</button>
            </p>
            <p>----------------------------</p>
            <p class="flex justify-center items-center gap-2 ms-2 my-3 text-[#fd7ff5] font-sans text-[#fd7ff5] font-bold">
                <a href="../loginH.php" class="text-center bg-purple-500 hover:bg-purple-800 text-white font-semibold py-2 px-4"> Login </a>
            </p>
            <p>----------------------------</p>
            <p class="flex justify-center items-center gap-2 ms-2 my-3 font-sans font-bold">
                <a href="../chooseRegister.php" class="text-center hover:text-purple-800 text-red font-semibold py-2 px-4"> Return to Choose Register </a>
            </p>
                    </p>
                    </div>
</form>
</body>
</html>
