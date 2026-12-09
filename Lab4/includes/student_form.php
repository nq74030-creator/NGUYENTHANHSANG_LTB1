<?php
// Biến cần có: $title, $errors (mảng), $values (mảng), $submitLabel
?>
<main class="container my-4">
    <h2><?= htmlspecialchars($title) ?></h2>

    <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error) { ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label" for="studentCode">Mã sinh viên</label>
            <input type="text" id="studentCode" name="studentCode" class="form-control"
                   maxlength="20" required
                   value="<?= htmlspecialchars($values["studentCode"]) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label" for="fullName">Họ và tên</label>
            <input type="text" id="fullName" name="fullName" class="form-control"
                   maxlength="100" required
                   value="<?= htmlspecialchars($values["fullName"]) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label" for="phone">Số điện thoại</label>
            <input type="text" id="phone" name="phone" class="form-control"
                   maxlength="20"
                   value="<?= htmlspecialchars($values["phone"]) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>
            <?php foreach (["Nam", "Nữ"] as $g) { ?>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender"
                           id="gender_<?= $g ?>" value="<?= $g ?>"
                           <?= $values["gender"] === $g ? "checked" : "" ?>>
                    <label class="form-check-label" for="gender_<?= $g ?>"><?= $g ?></label>
                </div>
            <?php } ?>
        </div>

        <button type="submit" class="btn btn-primary"><?= htmlspecialchars($submitLabel) ?></button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</main>
