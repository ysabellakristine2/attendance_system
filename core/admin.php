<?php
require_once "database.php";

// crying about how to do this
class Admin extends Database {

    // Registers admin
    public function registerAdmin(string $username, string $email, string $password): bool {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        return $this->create("users", [
            "username" => $username,
            "email" => $email,
            "password" => $hashedPassword,
            "role" => "admin"
        ]);
    }


    // deletes user by id
    public function deleteUser(int $user_id): bool {
        return $this->delete("users", "id = $user_id");
    }

    // Adds a new course
    public function addCourse(string $course, string $year_level): bool {
        return $this->create("courses", [
            "course" => $course,
            "year_level" => $year_level
        ]);
    }
    // update course
    public function updateCourse(int $course_id, string $course, string $year_level): bool {
    $data = [
        'course' => $course,
        'year_level' => $year_level
    ];
    return $this->update("courses", $data, "course_id = $course_id");
}
    // get course by id
    public function getCourseById(int $course_id): ?array {
    $rows = $this->customQuery("SELECT * FROM courses WHERE course_id = ?", [$course_id]);
    return $rows[0] ?? null;
}
    // delete course
    public function deleteCourse(int $course_id): bool {
        return $this->delete("courses", "course_id = $course_id");
}
    //for students
    public function getAllStudents(): array {
        return $this->customQuery("SELECT id, username, email FROM users WHERE role = 'student'");
    }

    // gets all attendance
    public function getAllAttendance(): array {
        $sql = "
            SELECT a.id AS attendance_id, s.name, c.course, a.status, a.created_at
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            JOIN courses c ON s.course_id = c.course_id
            ORDER BY a.created_at DESC
        ";
        return $this->customQuery($sql);
    }

    // Mark student attendance (admin can override)
    public function markAttendance(int $student_id, string $status): bool {
        return $this->create("attendance", [
            "student_id" => $student_id,
            "status" => $status,
            "date" => date("Y-m-d")
        ]);
    }
}
?>
