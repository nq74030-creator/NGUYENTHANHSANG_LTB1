<?php
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "nguyenthanhsang_mydb1";
$username = "root";
$password = "";

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$error = "";
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword === "") {
        $stmt = $conn->prepare("SELECT * FROM students ORDER BY id");
        $stmt->execute();
    } else {
        // Named Parameter :name. addcslashes để % và _ được tìm như ký tự thường
        $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :name ORDER BY id");
        $stmt->execute([":name" => "%" . addcslashes($keyword, "%_\\") . "%"]);
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $student = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $student->id = (int)$row["id"];
        $students[] = $student;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tìm kiếm sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-4" style="max-width: 800px">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h5 fw-bold mb-3">DANH SÁCH SINH VIÊN</h1>

            <form method="get" class="d-flex gap-2 mb-3">
                <input type="text" name="keyword" class="form-control"
                       placeholder="Nhập họ tên cần tìm" value="<?= h($keyword) ?>">
                <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
            </form>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= h($error) ?></div>
            <?php else: ?>
                <p class="small text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($students as $i => $s): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= h($s->studentCode) ?></td>
                                <td><?= h($s->fullName) ?></td>
                                <td><?= h($s->phone) ?></td>
                                <td><?= h($s->gender) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>