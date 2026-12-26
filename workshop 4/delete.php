<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/helpers.php';
$course = findCourse($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $course['CourseID']]);
        removeImage($course['ImageFile']);
        header('Location: index.php');
        exit;
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = 'This course could not be deleted. It may still have resources.';
    }
}
require __DIR__ . '/header.php';
?>
<?php if ($error): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
<p>Are you sure you want to delete <strong><?= e($course['CourseName']) ?></strong>?</p>
<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>
<?php require __DIR__ . '/footer.php'; ?>
