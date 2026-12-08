
<?php
require_once __DIR__ . "/includes/header.php";

class Student {
    public $fullname;
    public $gender;
    public $mclass;

    public function __construct($fullname, $gender, $mclass) {
        $this->fullname = $fullname;
        $this->gender = $gender;
        $this->mclass = $mclass;
    }
}

$students = [
    new Student("Nguyễn Văn An", "1", "CNTT1"),
    new Student("Trần Thị Bình", "2", "CNTT2"),
    new Student("Lê Văn Cường", "1", "CNTT1"),
    new Student("Phạm Thị Dung", "2", "CNTT3"),
    new Student("Hoàng Văn Đức", "1", "CNTT2"),
    new Student("Vũ Thị Hà", "2", "CNTT1"),
    new Student("Đặng Văn Hùng", "1", "CNTT3"),
    new Student("Bùi Thị Lan", "2", "CNTT2"),
    new Student("Ngô Văn Minh", "1", "CNTT1"),
    new Student("Đỗ Thị Ngọc", "2", "CNTT3")
];

$fullname = trim($_GET['fullname'] ?? '');
$gender = $_GET['gender'] ?? '';
$mclass = $_GET['mclass'] ?? '';

$errors = [];

if (mb_strlen($fullname) > 100) {
    $errors[] = "Họ tên không được vượt quá 100 ký tự.";
}

if (!in_array($gender, ['', '1', '2', '3'], true)) {
    $errors[] = "Giới tính không hợp lệ.";
}

$allowedClasses = ['', 'CNTT1', 'CNTT2', 'CNTT3'];

if (!in_array($mclass, $allowedClasses, true)) {
    $errors[] = "Lớp không hợp lệ.";
}

$result = [];

if (empty($errors)) {
    foreach ($students as $student) {
        $matchName = ($fullname === '') ||
            (mb_stripos($student->fullname, $fullname) !== false);

        $matchGender = ($gender === '') ||
            ($student->gender === $gender);

        $matchClass = ($mclass === '') ||
            ($student->mclass === $mclass);

        if ($matchName && $matchGender && $matchClass) {
            $result[] = $student;
        }
    }
}

function getGender($gender) {
    if ($gender == "1") {
        return "Nam";
    } elseif ($gender == "2") {
        return "Nữ";
    }
    return "Khác";
}
?>

<div class="container mt-4">

    <h2 class="text-center mb-4">
        TÌM KIẾM SINH VIÊN
    </h2>

    <form action="student-search.php" method="get"
          class="shadow p-4 mb-4 rounded">

        <div class="mb-3">
            <label for="fullname" class="form-label">
                Họ và tên
            </label>

            <input type="text"
                   class="form-control"
                   id="fullname"
                   name="fullname"
                   placeholder="Nhập họ tên cần tìm"
                   value="<?= htmlspecialchars($fullname) ?>">
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">
                Giới tính
            </label>

            <select name="gender" id="gender"
                    class="form-select">

                <option value="">Tất cả</option>

                <option value="1"
                    <?= $gender === '1' ? 'selected' : '' ?>>
                    Nam
                </option>

                <option value="2"
                    <?= $gender === '2' ? 'selected' : '' ?>>
                    Nữ
                </option>

                <option value="3"
                    <?= $gender === '3' ? 'selected' : '' ?>>
                    Khác
                </option>

            </select>
        </div>

        <div class="mb-3">
            <label for="mclass" class="form-label">
                Lớp
            </label>

            <select name="mclass" id="mclass"
                    class="form-select">

                <option value="">Tất cả các lớp</option>

                <option value="CNTT1"
                    <?= $mclass === 'CNTT1' ? 'selected' : '' ?>>
                    CNTT1
                </option>

                <option value="CNTT2"
                    <?= $mclass === 'CNTT2' ? 'selected' : '' ?>>
                    CNTT2
                </option>

                <option value="CNTT3"
                    <?= $mclass === 'CNTT3' ? 'selected' : '' ?>>
                    CNTT3
                </option>

            </select>
        </div>

        <div class="d-flex justify-content-center gap-3">
            <button type="submit" class="btn btn-primary">
                Tìm kiếm
            </button>

            <a href="student-search.php"
               class="btn btn-secondary">
                Làm lại
            </a>
        </div>

    </form>

    <?php if (!empty($errors)): ?>

        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p class="mb-0">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endforeach; ?>
        </div>

    <?php elseif (isset($_GET['fullname']) ||
                  isset($_GET['gender']) ||
                  isset($_GET['mclass'])): ?>

        <div class="alert alert-info">
            Tìm thấy
            <strong><?= count($result) ?></strong>
            sinh viên.
        </div>

        <?php if (count($result) > 0): ?>

            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>STT</th>
                        <th>Họ và tên</th>
                        <th>Giới tính</th>
                        <th>Lớp</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($result as $index => $student): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($student->fullname) ?></td>
                            <td><?= getGender($student->gender) ?></td>
                            <td><?= htmlspecialchars($student->mclass) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <div class="alert alert-warning">
                Không tìm thấy sinh viên phù hợp!
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
