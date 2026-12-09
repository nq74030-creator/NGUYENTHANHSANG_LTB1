<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Student.php";

class StudentDAO
{
    // Kết nối
    private mysqli $conn;

    // Constructor
    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Chuyển một dòng dữ liệu thành đối tượng Student
    private function mapRow(array $row): Student
    {
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id = (int)$row["id"];
        $student->createdAt = $row["created_at"];
        return $student;
    }

    // Lấy danh sách sinh viên
    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $result = $this->conn->query($sql);

        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $this->mapRow($row);
        }
        return $students;
    }

    // Lấy sinh viên theo ID
    public function getById(int $id): ?Student
    {
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();
        return $row ? $this->mapRow($row) : null;
    }

    // Kiểm tra mã sinh viên đã tồn tại chưa (bỏ qua id đang sửa nếu có)
    public function codeExists(string $code, int $excludeId = 0): bool
    {
        $sql = "SELECT id FROM students WHERE studentcode = ? AND id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $code, $excludeId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // Thêm sinh viên
    public function insert(Student $student): bool
    {
        $sql = "INSERT INTO students(studentcode, fullname, phone, gender)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender
        );
        return $stmt->execute();
    }

    // Cập nhật sinh viên
    public function update(Student $student): bool
    {
        $sql = "UPDATE students
                SET studentcode = ?, fullname = ?, phone = ?, gender = ?
                WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender,
            $student->id
        );
        return $stmt->execute();
    }

    // Xóa sinh viên
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
