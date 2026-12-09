<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/student_validate.php";

$studentDAO = new StudentDAO();
$errors = [];
$values = ["studentCode" => "", "fullName" => "", "phone" => "", "gender" => "Nam"];

// Xử lý dữ liệu nếu người dùng nhấn nút Lưu
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = readStudentForm();
    $errors = validateStudent($values, $studentDAO);

    if (empty($errors)) {
        $student = new Student(
            $values["studentCode"],
            $values["fullName"],
            $values["phone"] === "" ? null : $values["phone"],
            $values["gender"]
        );

        if ($studentDAO->insert($student)) {
            header("Location: student_index.php");
            exit;
        }
        $errors[] = "Thêm sinh viên thất bại!";
    }
}

$title = "Thêm sinh viên";
$submitLabel = "Lưu";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/student_form.php";
require_once __DIR__ . "/includes/footer.php";
