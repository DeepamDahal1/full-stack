<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "Web Development Basics",
    "description" => "Build your first pages with HTML and CSS.",
    "image" => "images/coding.svg",
    "alt" => "Code editor window showing HTML tags",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks", "Topic" => "HTML and CSS"]
  ],
  [
    "title" => "Mathematics for Computing",
    "description" => "Algebra, logic and number systems explained simply.",
    "image" => "images/math.svg",
    "alt" => "Mathematical equation with a triangle on a yellow background",
    "category" => ["Level" => "Intermediate", "Length" => "8 weeks", "Topic" => "Logic"]
  ],
  [
    "title" => "Introduction to Science",
    "description" => "Core ideas in physics, chemistry and biology.",
    "image" => "images/science.svg",
    "alt" => "Atom diagram with orbiting electrons",
    "category" => ["Level" => "Beginner", "Length" => "5 weeks", "Topic" => "Lab notes"]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnNest | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
  <div class="brand">
    <span class="logo" aria-hidden="true">LN</span>
    <div>
      <h1>LearnNest</h1>
      <p>Free study resources for every student</p>
    </div>
  </div>
  <nav aria-label="Main navigation">
    <ul class="nav-list">
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Study Materials</a></li>
      <li><a href="#media">Video &amp; Audio</a></li>
      <li><a href="#announcements">Announcements</a></li>
    </ul>
  </nav>
</header>

<div class="layout">
  <main>

    <section id="home" class="hero">
      <figure>
        <img src="images/hero.svg" alt="Laptop showing an online lesson with text and a start button">
        <figcaption>Learn at your own pace, wherever you study.</figcaption>
      </figure>
      <div class="hero-text">
        <h2>Everything you need to study, in one place</h2>
        <p>LearnNest brings together course modules, notes, video lessons and audio summaries so you can revise faster and understand more.</p>
        <a class="btn" href="#courses">Browse courses</a>
      </div>
    </section>

    <section id="courses">
      <h2>Popular courses</h2>
      <div class="card-grid">
        <?php foreach ($featuredCourses as $course): ?>
        <article class="card">
          <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
          <h3><?= htmlspecialchars($course["title"]) ?></h3>
          <p><?= htmlspecialchars($course["description"]) ?></p>
          <ul class="tags">
            <li><?= htmlspecialchars($course["category"]["Level"]) ?></li>
            <li><?= htmlspecialchars($course["category"]["Length"]) ?></li>
            <li><?= htmlspecialchars($course["category"]["Topic"]) ?></li>
          </ul>
          <a href="#resources">View modules</a>
        </article>
        <?php endforeach; ?>
      </div>

      <h3 class="sub-heading">Beginner Courses</h3>
      <div class="card-grid">
        <?php foreach ($beginnerCourses as $course): ?>
        <article class="card">
          <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
          <h3><?= htmlspecialchars($course["title"]) ?></h3>
          <p><?= htmlspecialchars($course["description"]) ?></p>
          <ul class="tags">
            <li><?= htmlspecialchars($course["category"]["Level"]) ?></li>
            <li><?= htmlspecialchars($course["category"]["Length"]) ?></li>
            <li><?= htmlspecialchars($course["category"]["Topic"]) ?></li>
          </ul>
          <a href="#resources">View modules</a>
        </article>
        <?php endforeach; ?>
      </div>

      <div class="glance">
        <h3>Course at a glance</h3>
        <ul>
          <?php foreach ($courseSummaries as $line): ?>
          <li><?= htmlspecialchars($line) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </div>
    </section>

    <section id="resources">
      <h2>Study materials</h2>
      <div class="resource-grid">
        <article class="featured">
          <h3>Web Development Starter Pack</h3>
          <p>Our most downloaded bundle. It includes cheat sheets, practice tasks and a final mini project.</p>
          <ol>
            <li>HTML structure and semantic tags</li>
            <li>CSS selectors and the box model</li>
            <li>Flexbox and Grid layouts</li>
            <li>Responsive design with media queries</li>
          </ol>
        </article>
        <article>
          <h3>Revision notes</h3>
          <ul>
            <li><a href="https://developer.mozilla.org/en-US/docs/Learn" target="_blank" rel="noopener">MDN Learn Web Development</a></li>
            <li><a href="https://www.w3schools.com/html/" target="_blank" rel="noopener">HTML tutorial</a></li>
            <li><a href="https://www.w3schools.com/css/" target="_blank" rel="noopener">CSS tutorial</a></li>
          </ul>
        </article>
        <article>
          <h3>Practice and tools</h3>
          <ul>
            <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank" rel="noopener">Flexbox guide</a></li>
            <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">Grid guide</a></li>
            <li><a href="https://validator.w3.org/" target="_blank" rel="noopener">HTML validator</a></li>
          </ul>
        </article>
      </div>
    </section>

    <section id="media">
      <h2>Video and audio lessons</h2>
      <div class="media-row">
        <article class="media-box">
          <h3>Video lesson: Observing nature</h3>
          <video controls preload="metadata" poster="images/science.svg">
            <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <p>A short clip to practise taking notes from what you watch.</p>
        </article>
        <article class="media-box">
          <h3>Audio summary: Quick revision</h3>
          <audio controls preload="metadata">
            <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3" type="audio/mpeg">
            Your browser does not support the audio tag.
          </audio>
          <p>Listen while travelling, then test yourself with the practice tasks.</p>
        </article>
      </div>
    </section>

    <section id="announcements">
      <h2>Announcements</h2>
      <article class="notice">
        <h3>New module released</h3>
        <p>The Responsive Design module is now open. Complete it before the next workshop.</p>
      </article>
      <article class="notice">
        <h3>Study group sessions</h3>
        <p>Join the weekly study group on Fridays to ask questions and share notes.</p>
      </article>
    </section>

  </main>

  <aside>
    <section class="side-box">
      <h2>Quick links</h2>
      <ul>
        <li><a href="#courses">All courses</a></li>
        <li><a href="#resources">Download notes</a></li>
        <li><a href="#media">Watch lessons</a></li>
        <li><a href="https://fullstack.bicnepal.edu.np/guide" target="_blank" rel="noopener">Server guide</a></li>
      </ul>
    </section>
    <section class="side-box">
      <h2>Upcoming deadlines</h2>
      <ul>
        <li>Week 1 workshop: upload to server</li>
        <li>Quiz 1: HTML basics</li>
        <li>Project proposal due</li>
      </ul>
    </section>
    <section class="side-box">
      <h2>Study tip</h2>
      <p>Study in short 25-minute sessions with 5-minute breaks. It helps you remember more.</p>
    </section>
  </aside>
</div>

<footer class="site-footer">
  <section>
    <h2>LearnNest</h2>
    <p>A student learning resource platform built with HTML and CSS.</p>
  </section>
  <section>
    <h2>Explore</h2>
    <ul>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Study Materials</a></li>
      <li><a href="#media">Video &amp; Audio</a></li>
    </ul>
  </section>
  <section>
    <h2>Contact</h2>
    <p>help@learnnest.example</p>
    <p>Itahari, Nepal</p>
  </section>
  <p class="copy">&copy; 2026 LearnNest. Week 1 Workshop project.</p>
</footer>

</body>
</html>
