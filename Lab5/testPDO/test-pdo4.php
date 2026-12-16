<?php
session_start();
require_once __DIR__ . "/../models/Student.php";

$host = "localhost";
$port = 3306;
$database = "trantruongminhhoa_mydb2";
$username = "root";
$password = "";

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function toStudent(array $row): Student
{
    $student = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
    $student->id = (int)$row["id"];
    return $student;
}

$keyword = trim($_GET["keyword"] ?? "");
$action = $_GET["action"] ?? "";
$editId = (int)($_GET["id"] ?? 0);
$students = [];
$error = "";
$form = ["id" => 0, "studentcode" => "", "fullname" => "", "phone" => "", "gender" => "Nam"];
$conn = null;
$stmt = null;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $task = $_POST["task"] ?? "";
        $id = (int)($_POST["id"] ?? 0);

        if ($task === "delete") {
            $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
            $stmt->execute([":id" => $id]);
            $_SESSION["message"] = $stmt->rowCount() > 0
                ? "Đã xóa sinh viên." : "Không tìm thấy sinh viên cần xóa.";
            header("Location: test-pdo4.php");
            exit;
        }

        if ($task === "add" || $task === "edit") {
            foreach (["studentcode", "fullname", "phone", "gender"] as $field) {
                $form[$field] = trim($_POST[$field] ?? "");
            }
            $form["id"] = $id;
            $action = $task;
            $editId = $id;

            if ($form["studentcode"] === "" || $form["fullname"] === ""
                || !in_array($form["gender"], ["Nam", "Nữ"], true)) {
                $error = "Vui lòng nhập đủ mã SV, họ tên và giới tính.";
            } else {
                $student = new Student($form["studentcode"], $form["fullname"], $form["phone"], $form["gender"]);
                $params = [
                    ":studentcode" => $student->studentCode,
                    ":fullname"    => $student->fullName,
                    ":phone"       => $student->phone,
                    ":gender"      => $student->gender,
                ];

                if ($task === "add") {
                    $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                            VALUES (:studentcode, :fullname, :phone, :gender)";
                } else {
                    $sql = "UPDATE students SET studentcode = :studentcode, fullname = :fullname,
                            phone = :phone, gender = :gender WHERE id = :id";
                    $params[":id"] = $id;
                }

                $stmt = $conn->prepare($sql);
                $stmt->execute($params);
                $_SESSION["message"] = $task === "add"
                    ? "Thêm sinh viên thành công." : "Cập nhật sinh viên thành công.";
                header("Location: test-pdo4.php");
                exit;
            }
        }
    } elseif ($action === "edit") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => $editId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $form = $row;
        } else {
            $error = "Không tìm thấy sinh viên cần sửa.";
            $action = "";
        }
    }
} catch (PDOException $e) {
    $error = $e->getCode() === "23000" ? "Mã sinh viên đã tồn tại." : "Lỗi: " . $e->getMessage();
}

try {
    if ($conn) {
        if ($keyword === "") {
            $stmt = $conn->prepare("SELECT * FROM students ORDER BY id");
            $stmt->execute();
        } else {
            $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :name ORDER BY id");
            $stmt->execute([":name" => "%" . addcslashes($keyword, "%_\\") . "%"]);
        }
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $students[] = toStudent($row);
        }
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}

$message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sinh viên (PDO)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-4" style="max-width: 800px">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h5 fw-bold mb-0">DANH SÁCH SINH VIÊN</h1>
                <a href="test-pdo4.php?action=add" class="btn btn-success">+ Thêm sinh viên</a>
            </div>

            <?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

            <?php if ($action === "add" || $action === "edit"): ?>
                <form method="post" action="test-pdo4.php" class="border rounded p-3 mb-3 row g-2">
                    <h2 class="h6 fw-bold"><?= $action === "add" ? "Thêm sinh viên" : "Sửa sinh viên" ?></h2>
                    <input type="hidden" name="task" value="<?= h($action) ?>">
                    <input type="hidden" name="id" value="<?= h($form["id"]) ?>">
                    <div class="col-md-6">
                        <label class="form-label" for="studentcode">Mã SV</label>
                        <input id="studentcode" name="studentcode" class="form-control" required value="<?= h($form["studentcode"]) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="fullname">Họ tên</label>
                        <input id="fullname" name="fullname" class="form-control" required value="<?= h($form["fullname"]) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Điện thoại</label>
                        <input id="phone" name="phone" class="form-control" value="<?= h($form["phone"]) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="gender">Giới tính</label>
                        <select id="gender" name="gender" class="form-select">
                            <?php foreach (["Nam", "Nữ"] as $g): ?>
                                <option value="<?= $g ?>" <?= $form["gender"] === $g ? "selected" : "" ?>><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Lưu</button>
                        <a href="test-pdo4.php" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            <?php endif; ?>

            <form method="get" class="d-flex gap-2 mb-3">
                <input type="text" name="keyword" class="form-control"
                       placeholder="Nhập họ tên cần tìm" value="<?= h($keyword) ?>">
                <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
            </form>

            <p class="small text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Thao tác</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($students as $i => $s): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= h($s->studentCode) ?></td>
                            <td><?= h($s->fullName) ?></td>
                            <td><?= h($s->gender) ?></td>
                            <td class="text-nowrap">
                                <a href="test-pdo4.php?action=edit&id=<?= $s->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <form method="post" action="test-pdo4.php" class="d-inline"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này?')">
                                    <input type="hidden" name="task" value="delete">
                                    <input type="hidden" name="id" value="<?= $s->id ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>