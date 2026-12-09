<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/student_validate.php";

$studentDAO = new StudentDAO();

// Nhận id từ URL và kiểm tra sinh viên có tồn tại hay không
if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}
$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);

$errors = [];
$values = ["studentCode" => "", "fullName" => "", "phone" => "", "gender" => "Nam"];

if ($student !== null) {
    // Hiển thị thông tin hiện tại lên form
    $values = [
        "studentCode" => $student->studentCode,
        "fullName"    => $student->fullName,
        "phone"       => $student->phone ?? "",
        "gender"      => $student->gender,
    ];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Giữ lại dữ liệu đã nhập nếu không hợp lệ
        $values = readStudentForm();
        $errors = validateStudent($values, $studentDAO, $id);

        if (empty($errors)) {
            $student->studentCode = $values["studentCode"];
            $student->fullName = $values["fullName"];
            $student->phone = $values["phone"] === "" ? null : $values["phone"];
            $student->gender = $values["gender"];

            if ($studentDAO->update($student)) {
                header("Location: student_index.php");
                exit;
            }
            $errors[] = "Cập nhật sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";

if ($student === null) { ?>
    <main class="container my-5">
        <div class="alert alert-warning">Không tìm thấy thông tin sinh viên!</div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </main>
<?php } else {
    $title = "Cập nhật sinh viên";
    $submitLabel = "Cập nhật";
    require __DIR__ . "/includes/student_form.php";
}

require_once __DIR__ . "/includes/footer.php";
