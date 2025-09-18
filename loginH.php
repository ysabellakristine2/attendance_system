<?php 
session_start();
require_once __DIR__ .'/core/database.php';

$db = new Database();
$pdo = $db->getPdo();

// php code for login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_input = trim($_POST['login_input'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login_input && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$login_input, $login_input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // checks if user is suspended
        if ($user && password_verify($password, $user['password'])) {
            if (!empty($user['is_suspended'])) {
                $_SESSION['message'] = "Your account is suspended. Please contact the Administration.";
                header("Location: loginH.php");
                exit;
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['userLoginStatus'] = 1;
            $_SESSION['welcomeMessage'] = "Welcome, " . $_SESSION['username'] . "!";

            if ($user['role'] === 'student') {
                $stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
                $stmt->execute([$user['id']]);
                $studentRow = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$studentRow) {
                    // create a student record automatically if missing
                    $insert = $pdo->prepare(
                        "INSERT INTO students (user_id, course_id, name)
                         VALUES (?, NULL, ?)"
                    );
                    $insert->execute([$user['id'], $user['username']]);
                    $studentRow = ['id' => $pdo->lastInsertId()];
                }

                $_SESSION['student_id'] = $studentRow['id'];
            }
            header("Location: index.php");
            exit;
        } else {
            // invalid message
            $_SESSION['message'] = "Invalid login credentials.";
            header("Location: loginH.php");
            exit;
        }
    } else {
        $_SESSION['message'] = "Please fill in all fields.";
        header("Location: loginH.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!--installing tailwind / not for development purposes-->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class = "min-h-screen flex flex-col justify-center items-center text-center overflow-auto text-[#ee007f] bg-cyan-300 leading-relaxed font-[Comic_Sans_MS,cursive,sans-serif]">
    <?php if (isset($_SESSION['message'])): ?>
        <p style="color: red;"><?php echo $_SESSION['message']; ?></p>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class = "bg-[#b0faf3] p-5 rounded-lg shadow-md w-[600px] text-center border-[10px] border-[#e601ff] mt-12 gap-5">
        <h1 class= "font-bold text-5xl mb-10">Login</h1>
        <form action="loginH.php" method="POST">
                <p class ="flex justify-center items-center gap-4 my-2 text-[#fd7ff5] font-sans text-[#fd7ff5] font-bold">
                <label for="login_input">Username or Email</label>
                <input class="w-64 p-2.5 border border-gray-300 rounded ms-3" type="text" name="login_input" required placeholder="Enter your username or email">
            </p>

            <p class ="flex justify-center items-center gap-4 my-2 text-[#fd7ff5] font-sans text-[#fd7ff5] font-bold">
                <label for="password">Password</label>
                <input class="w-64 p-2.5 border border-gray-300 rounded ms-20" type="password" name="password" required placeholder="Enter your password">
            </p>
            <input 
            type="submit" 
            name="loginBtn" 
            value="Login"
            class="w-80 p-2.5 my-2 border border-gray-300 rounded bg-pink-500 text-white font-bold hover:bg-pink-700 transition"
            >
        </p>
        <br>
        </form>
        <p>Don't have an account? Register Here: </p>
        <a class="inline-block px-4 py-2 mt-2 bg-pink-500 text-white rounded hover:bg-pink-700 transition" href="chooseRegister.php">Register</a>
        </p>
        <br>
        <p> Want to contact the Administration? Please send an email to <strong>admin@eac.com </strong></p>
    </div>
</body>
</html>
