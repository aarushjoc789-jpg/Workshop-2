<?php
require_once 'functions.php';
$featuredCourses = [
  [
    "title" => "HTML",
    "description" => "Structure of the page.",
    "image" => "data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPSc2MDAnIGhlaWdodD0nMzAwJz48cmVjdCB3aWR0aD0nNjAwJyBoZWlnaHQ9JzMwMCcgZmlsbD0nI2U0NGQyNicvPjx0ZXh0IHg9JzMwMCcgeT0nMTc1JyBmb250LWZhbWlseT0nQXJpYWwnIGZvbnQtc2l6ZT0nNzInIGZvbnQtd2VpZ2h0PSdib2xkJyBmaWxsPSd3aGl0ZScgdGV4dC1hbmNob3I9J21pZGRsZSc+SFRNTDwvdGV4dD48L3N2Zz4=",
    "alt" => "HTML code on a screen",
    "category" => ["Level" => "Beginner", "Length" => 6]
  ],
  [
    "title" => "CSS",
    "description" => "Style of the page.",
    "image" => "data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPSc2MDAnIGhlaWdodD0nMzAwJz48cmVjdCB3aWR0aD0nNjAwJyBoZWlnaHQ9JzMwMCcgZmlsbD0nIzI2NGRlNCcvPjx0ZXh0IHg9JzMwMCcgeT0nMTc1JyBmb250LWZhbWlseT0nQXJpYWwnIGZvbnQtc2l6ZT0nNzInIGZvbnQtd2VpZ2h0PSdib2xkJyBmaWxsPSd3aGl0ZScgdGV4dC1hbmNob3I9J21pZGRsZSc+Q1NTPC90ZXh0Pjwvc3ZnPg==",
    "alt" => "A CSS layout diagram",
    "category" => ["Level" => "Beginner", "Length" => 4]
  ],
  [
    "title" => "JavaScript",
    "description" => "Action on the page.",
    "image" => "data:image/svg+xml;base64,PHN2ZyB4bWxucz0naHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmcnIHdpZHRoPSc2MDAnIGhlaWdodD0nMzAwJz48cmVjdCB3aWR0aD0nNjAwJyBoZWlnaHQ9JzMwMCcgZmlsbD0nI2Q5OWEwMCcvPjx0ZXh0IHg9JzMwMCcgeT0nMTc1JyBmb250LWZhbWlseT0nQXJpYWwnIGZvbnQtc2l6ZT0nNzInIGZvbnQtd2VpZ2h0PSdib2xkJyBmaWxsPSd3aGl0ZScgdGV4dC1hbmNob3I9J21pZGRsZSc+SmF2YVNjcmlwdDwvdGV4dD48L3N2Zz4=",
    "alt" => "JavaScript code in an editor",
    "category" => ["Level" => "Intermediate", "Length" => 5]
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
  <title>HTML Basics</title>
  <link rel="stylesheet" href="work2.css">   <!-- connects the CSS file -->
</head>

<body>

  <header>
    <h1>Workshop 2</h1>
    <p>Learning HTML step by step</p>
  </header>


  <nav>
    <a href="#text">Text</a>
    <a href="#lists">Lists</a>
    <a href="#media">Media</a>
    <a href="#footer">Footer</a>
  </nav>

  <div class="layout">

  <main>

    
    <section id="text">
      <h2>Text</h2>
      <h3>This is a heading 3</h3>
      <p>This is a paragraph with <strong>bold</strong> and <em>italic</em> text.</p>
      <p>First line<br>Second line</p>
      <a href="https://www.google.com" target="_blank">Open Google</a>
    </section>

    
    <section id="lists">
      <h2>Lists and Table</h2>

      <ul>
        <li>HTML</li>
        <li>CSS</li>
      </ul>

      <ol>
        <li>Open Sublime text </li>
        <li>Write code</li>
      </ol>

      <table>
        <tr>
          <th>Name</th>
          <th>Marks</th>
        </tr>
        <tr>
          <td>Aarush</td>
          <td>90</td>
        </tr>
      </table>
    </section>

    
    <section id="cards">
      <h2>Cards</h2>
      <div class="cards">
        <!-- Task 2: cards now printed with foreach -->
        <?php foreach ($featuredCourses as $course): ?>
        <article class="card">
          <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
          <h3><?= $course["title"] ?></h3>
          <p><?= $course["description"] ?></p>
          <span><?= $course["category"]["Level"] ?> - <?= formatDuration($course["category"]["Length"]) ?></span>
        </article>
        <?php endforeach; ?>
      </div>
    </section>


    <!-- Task 3.1: only Beginner courses (array_filter) -->
    <section id="beginner">
      <h2>Beginner Courses</h2>
      <div class="cards">
        <?php foreach ($beginnerCourses as $course): ?>
        <article class="card">
          <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
          <h3><?= $course["title"] ?></h3>
          <p><?= $course["description"] ?></p>
          <span><?= $course["category"]["Level"] ?> - <?= formatDuration($course["category"]["Length"]) ?></span>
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
      <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
    </section>

    
    <section id="media">
      <h2>Media</h2>

      <figure>
        <img src="https://interactive-examples.mdn.mozilla.net/media/cc0-images/elephant-660-480.jpg" alt="An elephant walking in the grass">
        <figcaption>Figure 1: An image with a caption</figcaption>
      </figure>

      <video controls>
        <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
      </video>

      <audio controls>
        <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3" type="audio/mpeg">
      </audio>
    </section>

  </main>

  
  <aside>
    <h2>Sidebar</h2>

    <h3>Notices</h3>
    <ul>
      <li>Test on Monday</li>
      <li>Library open till 6 PM</li>
    </ul>

    <h3>Quick Links</h3>
    <ul>
      <li><a href="#text">Text</a></li>
      <li><a href="#lists">Lists</a></li>
      <li><a href="#media">Media</a></li>
    </ul>
  </aside>

  </div>

  

  <footer id="footer">
    <div>
      <h3>About</h3>
      <p>Learning HTML step by step.</p>
    </div>
    <div>
      <h3>Links</h3>
      <p><a href="#text">Text</a></p>
      <p><a href="#lists">Lists</a></p>
      <p><a href="#media">Media</a></p>
    </div>
    <div>
      <h3>Contact</h3>
      <p>hello@mysite.example</p>
    </div>
    <p class="copy">&copy; 2026 My Basic Website</p>
  </footer>

</body>
</html>