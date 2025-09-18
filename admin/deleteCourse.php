<?php
require_once '../core/database.php';
require_once '../core/admin.php';

$admin = new Admin();

if (isset($_GET['id'])) {
    $course_id = (int) $_GET['id'];
    if ($admin->deleteCourse($course_id)) {
        $_SESSION['message'] = "Course deleted successfully!";
    } else {
        $_SESSION['message'] = "Failed to delete course.";
    }
}

header("Location: viewCourses.php");
exit();
?>
