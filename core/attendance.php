<?php
require_once "database.php";

// crying again
class Attendance extends Database {

    // marks attendance
    public function markAttendance(int $studentId, string $status): bool {
        $date = date("Y-m-d");

        // checks to see if attendance is present
        $stmt = $this->pdo->prepare("SELECT id FROM attendance WHERE student_id = ? AND date = ?");
        $stmt->execute([$studentId, $date]);
        $existing = $stmt->fetch();

        if ($existing) {
            // updates attendance isntead of existing
            return $this->update("attendance", ["status" => $status], "id = {$existing['id']}");
        }

        // inserts new attendance
        return $this->create("attendance", [
            "student_id" => $studentId,
            "date" => $date,
            "status" => $status
        ]);
    }

    // gets all attendance
    public function getAllAttendance(): array {
        $query = "
            SELECT a.id, a.date, a.status, s.name, c.course, c.year_level
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            JOIN courses c ON s.course_id = c.course_id
            ORDER BY a.date DESC
        ";
        return $this->customQuery($query);
    }

    //attendance for specific student
    public function getStudentAttendance(int $studentId , array $statuses = []): array {
        $query = "
            SELECT a.id AS attendance_id, 
            a.date, a.status, c.course, c.year_level
            FROM attendance a
            JOIN students s ON a.student_id = s.id
            JOIN courses c ON s.course_id = c.course_id
            WHERE s.id = ?";

         $params = [$studentId];

    // If we want to filter by specific statuses (Absent, Late, etc.)
    if (!empty($statuses)) {
        $in  = str_repeat('?,', count($statuses) - 1) . '?';
        $query .= " AND a.status IN ($in)";
        $params = array_merge([$studentId], $statuses);
    }

    $query .= " ORDER BY a.date DESC";

    $stmt = $this->pdo->prepare($query);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC); 
}

    //updates attendance (students)
    public function updateAttendance(int $id, string $status): bool {
        return $this->update("attendance", ["status" => $status], "id = $id");
    }

    public function getAttendanceByCourseYear(string $courseName, int $yearLevel): array {
    $sql = "
        SELECT a.id AS attendance_id, a.date, a.status,
               s.name AS student_name,
               c.course, c.year_level
        FROM attendance a
        JOIN students s ON a.student_id = s.id
        JOIN courses  c ON s.course_id  = c.course_id
        WHERE c.course = :courseName
          AND c.year_level = :yearLevel
        ORDER BY a.date DESC
    ";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        ':courseName' => $courseName,
        ':yearLevel'  => $yearLevel
    ]);
    return $stmt->fetchAll();
}

    // student submits excuse letter
    public function submitExcuse(int $studentId, int $attendanceId, string $reason): bool {
        return $this->create("excuse_letters", [
            "student_id"    => $studentId,
            "attendance_id" => $attendanceId,
            "reason"        => $reason
        ]);
    }

    // get all excuses of one student
    public function getExcusesByStudent(int $studentId): array {
        $query = "
            SELECT 
                e.id AS excuse_id, e.reason, e.status,
                e.submitted_at, e.reviewed_at, a.date AS attendance_date,
                a.status AS attendance_status
            FROM excuse_letters e
            JOIN attendance a ON e.attendance_id = a.id
            WHERE e.student_id = ?
            ORDER BY e.submitted_at DESC
        ";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$studentId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // admin reviews excuse letter
    public function reviewExcuse(int $excuseId, string $status, int $adminId): bool {
        return $this->update("excuse_letters", [
            "status"      => $status,
            "reviewed_by" => $adminId,
            "reviewed_at" => date("Y-m-d H:i:s")
        ], "id = $excuseId");
    }

    public function getExcusesByUserId(int $userId): array {
    // map user_id → student.id
    $stmt = $this->pdo->prepare("SELECT id FROM students WHERE user_id = ?");
    $stmt->execute([$userId]);
    $student = $stmt->fetch();

    if (!$student) {
        return []; // no student record found
    }

    $studentId = $student['id'];

    $query = "
        SELECT e.id, e.reason, e.status, e.submitted_at, e.reviewed_at,
               a.date AS attendance_date, a.status AS attendance_status
        FROM excuse_letters e
        JOIN attendance a ON e.attendance_id = a.id
        WHERE e.student_id = ?
        ORDER BY e.submitted_at DESC
    ";
    $stmt = $this->pdo->prepare($query);
    $stmt->execute([$studentId]);

    return $stmt->fetchAll();
}


    // get all excuses (admin dashboard)
    public function getAllExcuses(): array {
        $query = "
            SELECT 
            e.id AS excuse_id, e.reason, e.status, e.submitted_at,
            e.reviewed_at, s.name AS student_name, 
            a.date AS attendance_date, a.status AS attendance_status, 
            u.username AS reviewed_by_name,  
            c.course AS course_name, 
            c.year_level
        FROM excuse_letters e
        JOIN students s ON e.student_id = s.id
        JOIN attendance a ON e.attendance_id = a.id
        LEFT JOIN users u ON e.reviewed_by = u.id
        JOIN courses c ON s.course_id = c.course_id
        ORDER BY c.course, s.name, e.submitted_at DESC
        ";
        return $this->customQuery($query);
        
    }

    public function getExcusesByCourse(int $courseId): array {
        $query = "
            SELECT 
            e.id AS excuse_id, e.reason, e.status, e.submitted_at,
            e.reviewed_at, s.name AS student_name, 
            a.date AS attendance_date, a.status AS attendance_status, 
            u.username AS reviewed_by_name, c.course AS course_name,
            c.year_level
        FROM excuse_letters e
        JOIN students s ON e.student_id = s.id
        JOIN attendance a ON e.attendance_id = a.id
        LEFT JOIN users u ON e.reviewed_by = u.id
        JOIN courses c ON s.course_id = c.course_id
        WHERE c.course_id = ?
        ORDER BY s.name, e.submitted_at DESC
        ";
        return $this->customQuery($query, [$courseId]);
    }
}
