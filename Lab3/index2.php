<?php
require_once __DIR__ . "/classes/Student.php";

$students = [
    new Student("SV001", "Nguyễn Thành Sang", "Nam", 2004, 8.5, 8.0, 9.0),
    new Student("SV002", "Trần Thị Mai", "Nữ", 2004, 9.0, 8.5, 8.5),
    new Student("SV003", "Lê Hoàng Nam", "Nam", 2003, 7.5, 8.0, 7.0),
    new Student("SV004", "Phạm Minh Anh", "Nữ", 2004, 8.0, 9.0, 8.5),
];

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <h2 class="mb-4">Danh sách sinh viên</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="60">STT</th>
                    <th width="110">Mã SV</th>
                    <th>Họ và tên</th>
                    <th width="100">Giới tính</th>
                    <th width="110">Năm sinh</th>
                    <th width="100" class="text-end">HTML</th>
                    <th width="100" class="text-end">CSS</th>
                    <th width="100" class="text-end">PHP</th>
                    <th width="110" class="text-end">ĐTB</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $index => $student): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($student->studentId) ?></td>
                        <td><?= htmlspecialchars($student->fullName) ?></td>
                        <td><?= htmlspecialchars($student->gender) ?></td>
                        <td><?= $student->birthYear ?></td>
                        <td class="text-end"><?= number_format($student->scoreHtml, 1) ?></td>
                        <td class="text-end"><?= number_format($student->scoreCss, 1) ?></td>
                        <td class="text-end"><?= number_format($student->scorePhp, 1) ?></td>
                        <td class="text-end fw-bold"><?= number_format($student->getAverage(), 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>