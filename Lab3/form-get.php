
<?php
require_once __DIR__ . "/includes/header.php";

if (isset($_GET['fullname'])) {
    $fullname = $_GET['fullname'] ?? '';
    $age = $_GET['age'] ?? '';
    $email = $_GET['email'] ?? '';
    $gender = $_GET['gender'] ?? '';
    $mclass = $_GET['mclass'] ?? '';

    $genderText = ($gender == "1") ? "Nam" :
                  (($gender == "2") ? "Nữ" : "Khác");
?>

<div class="card mt-4">
    <div class="card-header bg-primary text-white">
        Thông tin đã nhập
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Họ và tên</th>
                <td><?= htmlspecialchars($fullname) ?></td>
            </tr>
            <tr>
                <th>Tuổi</th>
                <td><?= htmlspecialchars($age) ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($email) ?></td>
            </tr>
            <tr>
                <th>Giới tính</th>
                <td><?= htmlspecialchars($genderText) ?></td>
            </tr>
            <tr>
                <th>Lớp</th>
                <td><?= htmlspecialchars($mclass) ?></td>
            </tr>
        </table>
    </div>
</div>

<?php } ?>

<section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
    <h2>Thông tin sinh viên</h2>

    <form action="form-get.php" method="get">

        <div class="mb-3">
            <label for="fullname">Họ và tên</label>
            <input type="text" class="form-control"
                id="fullname" name="fullname" required>
        </div>

        <div class="mb-3">
            <label for="age">Tuổi</label>
            <input type="number" class="form-control"
                id="age" name="age" required>
        </div>

        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" class="form-control"
                id="email" name="email" required>
        </div>

        <!-- Radio giới tính -->
        <div class="mb-3">
            <label>Giới tính:</label>

            <div class="form-check-inline">
                <input type="radio" class="form-check-input"
                    id="gender1" name="gender" value="1" checked>
                <label class="form-check-label" for="gender1">Nam</label>
            </div>

            <div class="form-check-inline">
                <input type="radio" class="form-check-input"
                    id="gender2" name="gender" value="2">
                <label class="form-check-label" for="gender2">Nữ</label>
            </div>

            <div class="form-check-inline">
                <input type="radio" class="form-check-input"
                    id="gender3" name="gender" value="3">
                <label class="form-check-label" for="gender3">Khác</label>
            </div>
        </div>

        <!-- Select lớp -->
        <div class="mb-3">
            <label for="mclass">Lớp</label>
            <select class="form-select" id="mclass" name="mclass">
                <option value="CNTT1">CNTT1</option>
                <option value="CNTT2">CNTT2</option>
                <option value="CNTT3">CNTT3</option>
            </select>
        </div>

        <div class="d-flex justify-content-center gap-3">
            <button type="submit" class="btn btn-primary">
                Gửi
            </button>

            <button type="reset" class="btn btn-secondary">
                Làm lại
            </button>
        </div>

    </form>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
