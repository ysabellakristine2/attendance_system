<?php
require_once "Database.php"; 

// Student inherits methods from parent class for easier coding
class Student extends Database {

    // Register a new student (also inserts into users table)
    public function registerStudent(string $username, string $email, string $password, string $name, int $course_id): bool {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $userId = $this->createRegister("users", [
            "username" => $username,
            "email" => $email,
            "password" => $hashedPassword,
            "role" => "student"
        ]);

        // If creation, return false
        if (!$userId) return false;

        return $this->create("students", [
            "user_id" => $userId,
            "course_id" => $course_id,
            "name" => $name
        ]);
    }

    // Get student profile using user_id
    public function getStudentByUserId(int $user_id): array {
        $query = "
            SELECT s.id AS student_id, s.name, u.email, c.course, c.year_level
            FROM students s
            JOIN users u ON s.user_id = u.id
            JOIN courses c ON s.course_id = c.course_id
            WHERE s.user_id = $user_id
        ";
        $result = $this->customQuery($query);
        return $result ? $result[0] : [];
    }

    // Students updates info
    public function updateProfile(int $user_id, string $name, string $email, int $course_id): bool {
        // Update students table
        $this->update("students", ["name" => $name, "course_id" => $course_id], "user_id = $user_id");

        // Updates users table
        return $this->update("users", ["email" => $email], "id = $user_id");
    }

    // Get da student's attendance history
    public function getAttendanceHistory(int $student_id): array {
        return $this->customQuery( "SELECT * FROM attendance WHERE student_id = :id ORDER BY date DESC",
        [":id" => $student_id]);
    }

    // marks student attendance(Present by default)
    public function markAttendance(int $student_id, string $status = "Present"): bool {
        return $this->create("attendance", [
            "student_id" => $student_id,
            "status" => $status,
            "date" => date("Y-m-d")
        ]);
    }

    // checks if student is late today
    public function isStudentLateToday(int $student_id): bool {
    $today = date("Y-m-d");
    $sql = "SELECT status FROM attendance 
            WHERE student_id = :id 
            AND date = :today 
            LIMIT 1";
    $result = $this->customQuery($sql, [
        ":id" => $student_id,
        ":today" => $today
    ]);
    return !empty($result) && $result[0]['status'] === "Late";
}

}