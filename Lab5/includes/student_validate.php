<?php
// Lấy dữ liệu từ $_POST (đã trim)
function readStudentForm(): array
{
    return [
        "studentCode" => trim($_POST["studentCode"] ?? ""),
        "fullName"    => trim($_POST["fullName"] ?? ""),
        "phone"       => trim($_POST["phone"] ?? ""),
        "gender"      => $_POST["gender"] ?? "Nam",
    ];
}

// Kiểm tra dữ liệu, trả về mảng lỗi (rỗng nếu hợp lệ)
function validateStudent(array $v, StudentDAO $dao, int $excludeId = 0): array
{
    $errors = [];

    if ($v["studentCode"] === "") {
        $errors[] = "Mã sinh viên không được để trống.";
    } elseif (mb_strlen($v["studentCode"]) > 20) {
        $errors[] = "Mã sinh viên tối đa 20 ký tự.";
    } elseif ($dao->codeExists($v["studentCode"], $excludeId)) {
        $errors[] = "Mã sinh viên đã tồn tại.";
    }

    if ($v["fullName"] === "") {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($v["fullName"]) > 100) {
        $errors[] = "Họ và tên tối đa 100 ký tự.";
    }

    if ($v["phone"] !== "" && !preg_match('/^[0-9]{9,11}$/', $v["phone"])) {
        $errors[] = "Số điện thoại phải gồm 9–11 chữ số.";
    }

    if (!in_array($v["gender"], ["Nam", "Nữ"], true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }

    return $errors;
}
