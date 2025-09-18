<?php
require_once "database.php";
require_once "authentication.php";

// this is a class dedicated for login since apparently i figured i can do this here
class Login extends Database {
    public function authenticate($usernameOrEmail, $password) {
        // fetches user info using the read function from database.php
        $sql = "SELECT * FROM users WHERE username = :ue OR email = :ue LIMIT 1";
        $user = $this->customQuery($sql, [":ue" => $usernameOrEmail]);

        if (!$user) {
            return "User not found!";
        }

        $user = $user[0];

        // verifies password
        if (!password_verify($password, $user['password'])) {
            return "Invalid password!";
        }

        // stores session data
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        // if you are a student, fetches your profile info
        if ($user['role'] === 'student') {
            $query = "
                SELECT s.name, c.course, c.year_level
                FROM students s
                JOIN courses c ON s.course_id = c.course_id
                WHERE s.user_id = {$user['id']}
            ";
            $stmt = $this->pdo->query($query);
            $studentData = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($studentData) {
                $_SESSION['student_name'] = $studentData['name'];
                $_SESSION['student_course'] = $studentData['course'];
                $_SESSION['student_year'] = $studentData['year_level'];
            }
            // goes to student dashboard
            header("Location: studentDashboard.php");

            // for admin
        } elseif ($user['role'] === 'admin') {
            // goes to admin dashboard
            header("Location: adminDashboard.php");
            exit();
        
    }

// Handle login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Login();
    $result = $db->authenticate($_POST['username'], $_POST['password']);

    $result = $db->authenticate($usernameOrEmail, $password);

        if ($result !== "User not found!" && $result !== "Invalid password!" && $result !== "Your account is suspended. Please contact the Administration." && $result !== "Unknown role!") {
            // Successful login → redirect happens in authenticate()
            exit;
        } else {
            $_SESSION['message'] = $result;
            header("Location: login.php");
            exit;
        }
    } else {
        $_SESSION['message'] = "Please fill in all fields.";
        header("Location: login.php");
        exit;
    }
    } }