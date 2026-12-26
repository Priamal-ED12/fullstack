
<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/helpers.php';

// Search, filter and page number come from the URL
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'c.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

// Count matches to work out the number of pages
$count = $pdo->prepare('SELECT COUNT(*) FROM Course c' . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// READ: one page of courses, with the level name from the Level table
$stmt = $pdo->prepare('SELECT c.*, l.LevelName FROM Course c
    JOIN Level l ON l.LevelID = c.LevelID' . $whereSql . '
    ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$featuredCourses = $stmt->fetchAll();

// All courses, for the summary sections lower down
$allCourses = $pdo->query('SELECT c.*, l.LevelName FROM Course c
    JOIN Level l ON l.LevelID = c.LevelID ORDER BY c.CourseID DESC')->fetchAll();
$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();
$totalModules = array_sum(array_column($allCourses, 'ModuleCount'));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Gyan Hub – Student Learning Resource Platform</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="crud.css">
</head>

<body>

<header class="site-header">

    <div class="brand">
        <h1>Gyan Hub</h1>
        <p>Free notes, tutorials and videos for every student</p>
    </div>

    <nav>
        <ul class="nav-list">
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="add.php">Add course</a></li>
            <li><a href="#tutorial">Tutorial</a></li>
            <li><a href="#media">Watch &amp; Listen</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#announcements">Announcements</a></li>
        </ul>
    </nav>

</header>


<section class="hero" id="home">

    <h2>Learn at your own pace, from anywhere.</h2>

    <p>
        Gyan Hub brings course notes, tutorials, videos and podcasts
        into one place, so you spend less time searching and more time studying.
    </p>

    <a class="btn" href="#courses">Browse courses</a>

</section>


<div class="layout">

<main>

    <!-- FEATURED COURSES -->

    <section id="courses">

        <h2>Featured courses</h2>

        <p>Pick a subject and start with the first module.</p>

        <form class="search" method="get" action="index.php">
            <input type="search" name="q" placeholder="Search courses" value="<?= e($search) ?>">
            <select name="filter">
                <option value="">All levels and courses</option>
                <?php foreach ($levels as $l): ?>
                    <option value="<?= (int) $l['LevelID'] ?>" <?= $filter == $l['LevelID'] ? 'selected' : '' ?>><?= e($l['LevelName']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>

        <div class="card-grid">

            <?php if (count($featuredCourses) > 0): ?>

                <?php foreach ($featuredCourses as $course): ?>

                    <article class="card">

                        <?php if (!empty($course['ImageFile'])): ?>

                            <img
                                src="uploads/<?= rawurlencode($course['ImageFile']) ?>"
                                alt="<?= htmlspecialchars($course['CourseName']) ?>"
                            >

                        <?php endif; ?>

                        <h3>
                            <?= htmlspecialchars($course['CourseName']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($course['Description']) ?>
                        </p>

                        <ul>

                            <li>
                                <?= (int) $course['ModuleCount'] ?> modules
                            </li>

                            <li>Level: <?= e($course['LevelName']) ?></li>

                        </ul>

                        <a href="#resources">View resources</a>
                        <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No records found.</p>

            <?php endif; ?>

        </div>

        <nav class="pages">
        <?php for ($i = 1; $i <= $totalPages; $i++):
            $url = 'index.php?' . http_build_query(['page' => $i, 'q' => $search, 'filter' => $filter]) . '#courses'; ?>
            <a href="<?= e($url) ?>" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
        <?php endfor; ?>
        </nav>

    </section>


    <!-- BEGINNER COURSES -->

    <section id="beginner">

        <h2>Courses from database</h2>

        <p>All courses currently stored in MySQL.</p>

        <div class="card-grid">

            <?php foreach ($allCourses as $course): ?>

                <article class="card">

                    <h3>
                        <?= htmlspecialchars($course['CourseName']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course['Description']) ?>
                    </p>

                    <ul>

                        <li>
                            <?= (int) $course['ModuleCount'] ?> modules
                        </li>

                        <li>
                            Level: <?= e($course['LevelName']) ?>
                        </li>

                    </ul>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- COURSE SUMMARY -->

    <section id="glance">

        <h2>Course at a glance</h2>

        <ul>

            <?php foreach ($allCourses as $course): ?>

                <li>
                    <?= htmlspecialchars($course['CourseName']) ?>
                    - <?= (int) $course['ModuleCount'] ?> modules
                </li>

            <?php endforeach; ?>

        </ul>

    </section>


    <!-- TOTAL MODULES -->

    <section id="total">

        <p>
            <strong>
                Total courses: <?= count($allCourses) ?>
            </strong>
        </p>

        <p>
            <strong>
                Total modules: <?= $totalModules ?>
            </strong>
        </p>

    </section>


    <!-- TUTORIAL -->

    <section id="tutorial">

        <h2>Tutorial: build a responsive navigation bar</h2>

        <article class="tutorial">

            <p>
                Flexbox lines the links up in a row, and a media query
                stacks them on small screens.
            </p>

            <ol>
                <li>Put your links in a nav with a ul.</li>
                <li>Set display: flex on the list.</li>
                <li>Add gap and flex-wrap: wrap.</li>
                <li>Use flex-direction: column inside a media query.</li>
            </ol>

            <a
                href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Flexbox"
                target="_blank"
                rel="noopener"
            >
                Read more on MDN
            </a>

        </article>

    </section>


    <!-- WATCH AND LISTEN -->

    <section id="media">

        <h2>Watch &amp; listen</h2>

        <p>
            Watch this NASA footage from orbit to explore Earth's
            atmosphere, clouds, and space environment.
        </p>

        <video controls width="600">

            <source
                src="https://upload.wikimedia.org/wikipedia/commons/9/90/NASA_Earth_from_Orbit_2012.webm"
                type="video/webm"
            >

            Your browser does not support the HTML5 video element.

        </video>

        <h3>Study podcast: focus tips</h3>

        <audio controls>

            <source src="Audio/hello_MGojBKO.mp3" type="audio/mpeg">

        </audio>

    </section>


    <!-- RESOURCES -->

    <section id="resources">

        <h2>Study resources</h2>

        <div class="resource-list">

            <article>
                <h3>Exam revision checklist</h3>
                <p>Plan the last two weeks before exams.</p>
                <a href="#">Download PDF</a>
            </article>

            <article>
                <h3>HTML &amp; CSS cheat sheet</h3>
                <p>Common tags and layout properties.</p>
                <a href="#">Download PDF</a>
            </article>

            <article>

                <h3>Useful websites</h3>

                <ul>
                    <li>
                        <a href="https://developer.mozilla.org"
                           target="_blank" rel="noopener">
                            MDN Web Docs
                        </a>
                    </li>

                    <li>
                        <a href="https://www.khanacademy.org"
                           target="_blank" rel="noopener">
                            Khan Academy
                        </a>
                    </li>
                </ul>

            </article>

        </div>

    </section>

</main>


<!-- SIDEBAR -->

<aside id="announcements">

    <section class="side-box">

        <h2>Announcements</h2>

        <ul>
            <li>
                <strong>Tue 8 Dec:</strong>
                New Web Development module goes live.
            </li>

            <li>
                <strong>Sat 12 Dec:</strong>
                Live revision session, 4 PM.
            </li>
        </ul>

    </section>


    <section class="side-box">

        <h2>Quick links</h2>

        <ul>
            <li><a href="#courses">All courses</a></li>
            <li><a href="#beginner">Courses</a></li>
            <li><a href="#tutorial">Tutorial</a></li>
            <li><a href="#resources">Downloads</a></li>
        </ul>

    </section>

</aside>

</div>


<!-- FOOTER -->

<footer class="site-footer">

    <p>
        Gyan Hub is a not-for-profit initiative to help students learn.
    </p>

    <p>&copy; 2026 Gyan Hub</p>

</footer>

</body>
</html>
