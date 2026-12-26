<?php
// Shared by add.php and edit.php, which set $editing
if (!isset($editing)) { header('Location: index.php'); exit; }
require __DIR__ . '/connect.php';
require __DIR__ . '/helpers.php';

$course = $editing ? findCourse($pdo) : null;
$name = $course['CourseName'] ?? '';
$description = $course['Description'] ?? '';
$modules = $course['ModuleCount'] ?? '';
$level = $course['LevelID'] ?? '';
$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $modules = trim($_POST['modules'] ?? '');
    $level = $_POST['level'] ?? '';

    if ($name === '' || mb_strlen($name) > 150) {
        $errors[] = 'Course name is required (150 characters at most).';
    }
    if ($description === '' || mb_strlen($description) > 255) {
        $errors[] = 'Description is required (255 characters at most).';
    }
    if (filter_var($modules, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]) === false) {
        $errors[] = 'Modules must be a whole number from 1 to 100.';
    }
    // The chosen level must exist in the Level table
    if (!in_array($level, array_column($levels, 'LevelID'))) {
        $errors[] = 'Choose a level.';
    }

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $file = $_FILES['file'] ?? null;
    $mime = null;
    $imageFile = null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $imageFile)) {
            $errors[] = 'The image could not be saved.';
        }
    }

    if (!$errors) {
        $data = [
            'name' => $name,
            'description' => $description,
            'modules' => $modules,
            'level' => $level,
            'image' => $imageFile,
        ];
        try {
            if ($editing) {
                $sql = 'UPDATE Course SET CourseName = :name, Description = :description,
                        ModuleCount = :modules, LevelID = :level,
                        ImageFile = COALESCE(:image, ImageFile)
                        WHERE CourseID = :id';
                $data['id'] = $course['CourseID'];
            } else {
                $sql = 'INSERT INTO Course (CourseName, Description, ModuleCount, LevelID, ImageFile)
                        VALUES (:name, :description, :modules, :level, :image)';
            }
            $pdo->prepare($sql)->execute($data);
            if ($editing && $imageFile !== null) removeImage($course['ImageFile']);
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            removeImage($imageFile);
            error_log($ex->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

require __DIR__ . '/header.php';
?>
<h2><?= $editing ? 'Edit course' : 'Add course' ?></h2>
<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>
<form class="stack" method="post" enctype="multipart/form-data">
    <label for="name">Course name</label>
    <input type="text" id="name" name="name" value="<?= e($name) ?>">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e($description) ?></textarea>
    <label for="modules">Number of modules</label>
    <input type="number" id="modules" name="modules" value="<?= e($modules) ?>">
    <label for="level">Level</label>
    <select id="level" name="level">
        <option value="">Choose one</option>
        <?php foreach ($levels as $l): ?>
            <option value="<?= (int) $l['LevelID'] ?>" <?= $level == $l['LevelID'] ? 'selected' : '' ?>><?= e($l['LevelName']) ?></option>
        <?php endforeach; ?>
    </select>
    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
    <button type="submit"><?= $editing ? 'Save changes' : 'Add' ?></button>
</form>
<?php require __DIR__ . '/footer.php'; ?>
