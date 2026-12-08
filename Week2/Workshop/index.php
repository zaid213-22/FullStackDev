<?php
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}

$featuredCourses = [
    [
        "title" => "Web Technologies & Semantic Architecture",
        "description" => "Learn modern document structure, responsive layouts with CSS Grid and Flexbox, and web accessibility standards.",
        "image" => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80",
        "alt" => "Laptop displaying clean HTML and CSS code on a minimal wooden desk",
        "category" => [
            "Tag" => "Featured Module",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Data Structures & Algorithms",
        "description" => "Comprehensive notes on arrays, linked lists, trees, sorting methods, and time complexity analysis.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600&q=80",
        "alt" => "Student notebook with algorithm flowcharts next to a laptop",
        "category" => [
            "Tag" => "CS-201",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Discrete Mathematics",
        "description" => "Logic gates, set theory, combinatorics, and graph theory worksheets with step-by-step solutions.",
        "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=600&q=80",
        "alt" => "Open textbook and handwritten mathematical notes on a study table",
        "category" => [
            "Tag" => "MATH-104",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub | Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- HEADER & NAVIGATION -->
    <header class="site-header">
        <div class="container header-flex">
            <div class="brand">
                <h1>StudyHub</h1>   
                <p>Open Academic Resource Portal</p>
            </div>
            <nav aria-label="Primary Navigation">
                <ul class="nav-list">
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#multimedia">Lectures</a></li>
                    <li><a href="#materials">Study Guides</a></li>
                    <li><a href="#announcements">Notices</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- HERO / INTRO BANNER -->
    <section class="intro-banner">
        <div class="container">
            <h2>Focused Learning Materials for Every Semester</h2>
            <p>Access curated lecture notes, recorded seminars, audio summaries, and reference sheets in one distraction-free environment.</p>
        </div>
    </section>

    <!-- MAIN CONTENT + SIDEBAR (CSS GRID LAYOUT) -->
    <div class="container page-grid">
        
        <main>
            <!-- SECTION 1: COURSE MODULES (CSS GRID WITH SPANNING) -->
            <section id="courses" class="content-section">
                <h2>Core Course Modules</h2>
                <p class="section-desc">Structured learning paths covering foundational computer science and mathematics subjects.</p>
                
                <div class="course-grid">
                    <?php foreach ($featuredCourses as $index => $course): ?>
                        <article class="<?= $index === 0 ? 'card featured-card' : 'card' ?>">
                            <span class="tag"><?= $course["category"]["Tag"] ?></span>
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" class="card-img">
                            <p><?= $course["category"]["Level"] ?> &bull; <?= $course["category"]["Length"] ?></p>
                            <a href="#materials" class="btn-link">Access Notes &rarr;</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- SECTION 1.1: BEGINNER COURSES (array_filter) -->
            <section id="beginner-courses" class="content-section">
                <h2>Beginner Courses</h2>
                <p class="section-desc">Foundational courses recommended for students getting started.</p>

                <div class="course-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="card">
                            <span class="tag"><?= $course["category"]["Tag"] ?></span>
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" class="card-img">
                            <p><?= $course["category"]["Level"] ?> &bull; <?= $course["category"]["Length"] ?></p>
                            <a href="#materials" class="btn-link">Access Notes &rarr;</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- SECTION 1.2 & 1.3: COURSE AT A GLANCE (array_map) & TOTAL STUDY TIME (array_reduce) -->
            <section id="course-overview" class="content-section">
                <h2>Course at a Glance</h2>
                <p class="section-desc">Quick summary of all available modules and their durations.</p>

                <ul class="notice-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>

                <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
            </section>

            <!-- SECTION 2: MULTIMEDIA LECTURES (VIDEO & AUDIO) -->
            <section id="multimedia" class="content-section">
                <h2>Multimedia Learning Lab</h2>
                <p class="section-desc">Watch short concept walkthroughs or listen to audio study summaries during your commute.</p>

                <div class="media-flex">
                    <article class="media-box">
                        <h3>Video Tutorial: Understanding Box Model &amp; Layouts</h3>
                        <p>A brief visual overview demonstrating margins, padding, and structural alignment.</p>
                        <video controls preload="metadata" poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80">
                            <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                            Your browser does not support the HTML5 video tag.
                        </video>
                    </article>

                    <article class="media-box">
                        <h3>Audio Recap: Exam Preparation &amp; Study Techniques</h3>
                        <p>5-minute spoken summary covering spaced repetition and active recall methods.</p>
                        <audio controls>
                            <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3" type="audio/mpeg">
                            Your browser does not support the HTML5 audio element.
                        </audio>
                    </article>
                </div>
            </section>

            <!-- SECTION 3: STUDY MATERIALS & QUICK LINKS (FLEXBOX) -->
            <section id="materials" class="content-section">
                <h2>Downloadable Reference Sheets</h2>
                <p class="section-desc">Printable PDF summaries and quick-reference checklists curated by faculty.</p>
                
                <div class="resource-flex">
                    <article class="resource-item">
                        <h3>HTML5 Semantic Tags Cheatsheet</h3>
                        <p>Complete guide to structural tags, accessibility landmarks, and proper document outlines.</p>
                        <a href="#" class="btn-outline">Read Guide</a>
                    </article>
                    <article class="resource-item">
                        <h3>CSS Flexbox &amp; Grid Reference</h3>
                        <p>Visual property comparison for alignment, track sizing, and responsive breakpoints.</p>
                        <a href="#" class="btn-outline">Read Guide</a>
                    </article>
                    <article class="resource-item">
                        <h3>Academic Citation Handbook</h3>
                        <p>Formatting rules for IEEE and APA references in technical research papers.</p>
                        <a href="#" class="btn-outline">Read Guide</a>
                    </article>
                </div>
            </section>
        </main>

        <!-- SIDEBAR / SECONDARY INFORMATION -->
        <aside id="announcements" class="sidebar">
            <div class="sidebar-block">
                <h3>Academic Notices</h3>
                <ul class="notice-list">
                    <li>
                        <strong>Week 1 Workshop Submission</strong>
                        <span>Due Friday at 5:00 PM via the student portal.</span>
                    </li>
                    <li>
                        <strong>Library Extended Hours</strong>
                        <span>Main reading hall remains open until 9:00 PM during midterms.</span>
                    </li>
                    <li>
                        <strong>Peer Tutoring Desk</strong>
                        <span>Free HTML/CSS debugging sessions every Wednesday in Lab 3.</span>
                    </li>
                </ul>
            </div>

            <div class="sidebar-block">
                <h3>External Documentation</h3>
                <ul class="link-list">
                    <li><a href="https://developer.mozilla.org" target="_blank" rel="noopener">MDN Web Docs</a></li>
                    <li><a href="https://www.w3.org/WAI/" target="_blank" rel="noopener">W3C Accessibility Guidelines</a></li>
                    <li><a href="https://css-tricks.com" target="_blank" rel="noopener">CSS Layout Guides</a></li>
                </ul>
            </div>
        </aside>

    </div>

    <!-- FOOTER (CSS GRID) -->
    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <h4>StudyHub Platform</h4>
                <p>Built with semantic HTML5 and responsive CSS for Week 1 Web Development Workshop.</p>
            </div>
            <div>
                <h4>Quick Sections</h4>
                <ul>
                    <li><a href="#courses">Course Modules</a></li>
                    <li><a href="#multimedia">Multimedia Lab</a></li>
                    <li><a href="#materials">Reference Sheets</a></li>
                </ul>
            </div>
            <div>
                <h4>Academic Support</h4>
                <p>Email: support@studyhub.edu</p>
                <p>Room 204, Computer Science Block</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 StudyHub Student Learning Resource Platform.</p>
        </div>
    </footer>

</body>
</html>