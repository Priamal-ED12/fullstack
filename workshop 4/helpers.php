<?php
function e($value) {
    return htmlspecialchars((string) $value);
}

function removeImage($name) {
    if (!empty($name)) {
        $path = __DIR__ . '/uploads/' . basename($name);
        if (is_file($path)) unlink($path);
    }
}

// Loads the course named by ?id= or stops
function findCourse($pdo) {
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        header('Location: index.php');
        exit;
    }
    $stmt = $pdo->prepare('SELECT * FROM Course WHERE CourseID = :id');
    $stmt->execute(['id' => $id]);
    $course = $stmt->fetch();
    if (!$course) exit('Record not found.');
    return $course;
}
