<?php
require_once 'function.php';

$courses = [
    [
        "title" => "Web Designing",
        "description" => "Learn HTML and CSS basics.",
        "image" => "images.jpg",
        "alt" => "Web course",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Data Management",
        "description" => "Learn about data and information.",
        "image" => "image data management.jpg",
        "alt" => "Data course",
        "category" => [
            "Name" => "Technology",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Study Planning",
        "description" => "Improve your learning habits.",
        "image" => "images study group.jpg",
        "alt" => "Study course",
        "category" => [
            "Name" => "Personal Development",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MY STUDY SPACE</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>MY STUDY SPACE</h1>
        <p>A place to learn and explore</p>

        <nav>
            <a href="#courses">Courses</a>
            <a href="#about">About</a>
            <a href="#tips">Study Tips</a>
        </nav>
    </header>

    <div class="layout">

        <main>

            <section id="courses">
                <h2>Available Courses</h2>

                <div class="cards">

                    <?php foreach ($courses as $course): ?>

                    <article>
                        <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
                        <h3><?= $course['title'] ?></h3>
                        <p><?= $course['description'] ?></p>
                    </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>

                <div class="cards">

                    <?php foreach ($beginnerCourses as $course): ?>

                    <article>
                        <img src="<?= $course['image'] ?>" alt="<?= $course['alt'] ?>">
                        <h3><?= $course['title'] ?></h3>
                        <p><?= $course['description'] ?></p>
                    </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <section>
                <h2>Course at a Glance</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>

                <p>Total Study Time: <?= $totalWeeks ?> weeks</p>
            </section>

            <section id="media">
                <h2>Watch and listen</h2>

                <figure>
                    <iframe width="560" height="315"
                      src="https://www.youtube.com/embed/-4e3ewcTupM"
                      allowfullscreen></iframe>
                    <figcaption>Click Here for Roadmap Of Web Development (YouTube).</figcaption>
                </figure>
            </section>

            <section id="about">
                <h2>About This Website</h2>
                <p>Welcome to My Study Space! This website provides
                useful learning materials and simple tips to help
                students improve their knowledge and skills.</p>
            </section>

            <section id="tips">
                <h2>Study Tips</h2>

                <ul>
                    <li>Make a daily timetable.</li>
                    <li>Practice what you learn.</li>
                    <li>Take short breaks.</li>
                    <li>Read books regularly.</li>
                    <li>Stay focused on your goals.</li>
                </ul>

                <a href="https://www.w3schools.com/html/" target="_blank">
                    Learn More
                </a>
            </section>

        </main>

        <aside>
            <h2>Announcements</h2>

            <div class="announcement">
                <h3>Reminder</h3>
                <p>Complete your daily practice tasks.</p>
            </div>

            <div class="announcement">
                <h3>New Update</h3>
                <p>Study materials are now available online.</p>
            </div>

            <div class="announcement">
                <h3>Keep Learning!</h3>
                <p>Never stop improving your skills.</p>
            </div>

        </aside>

    </div>

    <footer>
        <p>&copy; 2026 My Study Space. All Rights Reserved.</p>
    </footer>

</body>
</html>