<?php
require_once 'functions.php';
$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "HTML, CSS and layout fundamentals for building your first responsive site.",
        "image" => "https://aoasoftwaresolution.com/wp-content/uploads/2023/06/wde.jpg",
        "alt" => "Web development code on a screen",
        "category" => ["Level" => "Beginner", "Length" => 6],
        "modules" => 8,
        "link" => "#tutorial",
        "linkText" => "View lesson"
    ],
    [
        "title" => "Math",
        "description" => "Algebra, logic and problem solving explained with everyday examples.",
        "image" => "https://mylearningspringboard.com/wp-content/uploads/2015/08/Math-Doodle.jpg",
        "alt" => "Colourful math doodles with numbers and shapes",
        "category" => ["Level" => "Intermediate", "Length" => 8],
        "modules" => 10,
        "link" => "#resources",
        "linkText" => "View notes"
    ],
    [
        "title" => "Concepts and Technologies of AI",
        "description" => "Learn what AI is, how machine learning works and where it is used today.",
        "image" => "https://thumb.wikimedia.org/wikipedia/commons/thumb/8/81/Artificial_Intelligence_%26_AI_%26_Machine_Learning_-_30212411048.jpg/1280px-Artificial_Intelligence_%26_AI_%26_Machine_Learning_-_30212411048.jpg?utm_source=en.wikiversity.org&utm_campaign=index&utm_content=thumbnail",
        "alt" => "Artificial intelligence and machine learning illustration",
        "category" => ["Level" => "Beginner", "Length" => 5],
        "modules" => 6,
        "link" => "#media",
        "linkText" => "Watch intro"
    ],
    [
        "title" => "Academic Writing",
        "description" => "Plan essays, cite sources properly and write clearly under deadlines.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT17xaXFZFfC_RDNH70vfHyMcb38NUNTLyQKgXtYjpBLl1IodKyATHM15o&s=10",
        "alt" => "Student writing an essay in a notebook",
        "category" => ["Level" => "All levels", "Length" => 4],
        "modules" => 5,
        "link" => "#resources",
        "linkText" => "View guides"
    ]
];
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gyan Hub – Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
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
        <li><a href="#tutorial">Tutorial</a></li>
        <li><a href="#media">Watch &amp; Listen</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#announcements">Announcements</a></li>
      </ul>
    </nav>
  </header>

  <section class="hero" id="home">
    <h2>Learn at your own pace, from anywhere.</h2>
    <p>Gyan Hub brings course notes, tutorials, videos and podcasts into one place, so you spend less time searching and more time studying.</p>
    <a class="btn" href="#courses">Browse courses</a>
  </section>

  <div class="layout">

    <main>

<section id="courses">
  <h2>Featured courses</h2>
 <p>Pick a subject and start with the first module.</p>
  <div class="card-grid">
   <?php foreach ($featuredCourses as $course): ?>
    <article class="card">
      <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
        <h3><?= $course["title"] ?></h3>
      <p><?= $course["description"] ?></p>
    <ul>
      <li><?= $course["modules"] ?> modules</li>
      <li>Level: <?= $course["category"]["Level"] ?></li>
    </ul>
            <a href="<?= $course["link"] ?>"><?= $course["linkText"] ?></a>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

  <section id="beginner">
  <h2>Beginner Courses</h2>
  <div class="card-grid">
  <?php foreach ($beginnerCourses as $course): ?>
   <article class="card">
       <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
   <h3><?= $course["title"] ?></h3>
      <p><?= $course["description"] ?></p>
        <ul>
        <li><?= $course["modules"] ?> modules</li>
        <li>Level: <?= $course["category"]["Level"] ?></li>
      </ul>
            <a href="<?= $course["link"] ?>"><?= $course["linkText"] ?></a>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
      </section>

  <section id="total">
    <?php echo "<p><strong>Total study time: " . formatDuration($totalWeeks) . "</strong></p>"; ?>
   </section>

      <section id="tutorial">
        <h2>Tutorial: build a responsive navigation bar</h2>
        <article class="tutorial">
          <p>Flexbox lines the links up in a row, and a media query stacks them on small screens.</p>
    <ol>
       <li>Put your links in a <code>nav</code> with a <code>ul</code>.</li>
       <li>Set <code>display: flex</code> on the list.</li>
       <li>Add <code>gap</code> and <code>flex-wrap: wrap</code>.</li>
       <li>Use <code>flex-direction: column</code> inside a media query.</li>
     </ol>
          <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Flexbox" target="_blank" rel="noopener">Read more on MDN</a>
        </article>
      </section>

      <section id="media">
        <h2>Watch &amp; listen</h2>
        <p>Watch this NASA footage from orbit to explore Earth's atmosphere, clouds, and space environment.</p>
        <video controls width="600">
          <source src="https://upload.wikimedia.org/wikipedia/commons/9/90/NASA_Earth_from_Orbit_2012.webm" type="video/webm">
          Your browser does not support the HTML5 video element.
        </video>
        <h3>Study podcast: focus tips</h3>
        <audio controls>
          <source src="Audio/hello_MGojBKO.mp3" type="audio/mpeg">
        </audio>
      </section>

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
       <li><a href="https://developer.mozilla.org" target="_blank" rel="noopener">MDN Web Docs</a></li>
       <li><a href="https://www.khanacademy.org" target="_blank" rel="noopener">Khan Academy</a></li>
   </ul>
 </article>
        </div>
      </section>

    </main>

    <aside id="announcements">
      <section class="side-box">
        <h2>Announcements</h2>
   <ul>
    <li><strong>Tue 8 Dec:</strong> New Web Development module goes live.</li>
    <li><strong>Sat 12 Dec:</strong> Live revision session, 4 PM.</li>
   </ul>
      </section>
     <section class="side-box">
    <h2>Quick links</h2>
     <ul>
   <li><a href="#courses">All courses</a></li>
 <li><a href="#beginner">Beginner courses</a></li>
   <li><a href="#tutorial">Tutorial</a></li>
   <li><a href="#resources">Downloads</a></li>
        </ul>
      </section>
    </aside>

  </div>

  <footer class="site-footer">
    <p>Gyan Hub is a not-for-profit initiative to help students learn.</p>
    <p>&copy; 2026 Gyan Hub</p>
  </footer>

</body>
</html>