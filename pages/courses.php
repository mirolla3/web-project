<?php

function course_escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$courses = array(
    array(
        'title' => 'Java OOP',
        'category' => 'Programming',
        'description' => 'Learn the fundamentals of Object-Oriented Programming, including Classes, Objects, and Inheritance.',
        'instructor' => 'Ahmed Mohamed',
        'price' => '1000 EGP',
        'image' => '../assets/courses/oop.jpg'
    ),
    array(
        'title' => 'Data Structures',
        'category' => 'Computer Science',
        'description' => 'Understand how to organize and store data using Arrays, Linked Lists, Stacks, Queues, and Trees.',
        'instructor' => 'Sara Ahmed',
        'price' => '2000 EGP',
        'image' => '../assets/courses/Data-Structures.jpg'
    ),
    array(
        'title' => 'Artificial Intelligence (AI)',
        'category' => 'Artificial Intelligence',
        'description' => 'Explore the basics of Artificial Intelligence, Machine Learning, Neural Networks, and how AI systems solve real-world problems.',
        'instructor' => 'Esraa Mohamed',
        'price' => '3000 EGP',
        'image' => '../assets/courses/AI.jpg'
    ),
    array(
        'title' => 'Algorithms',
        'category' => 'Problem Solving',
        'description' => 'Learn how to solve problems efficiently using Searching, Sorting, Recursion, and different algorithm techniques.',
        'instructor' => 'Shaimaa Aly',
        'price' => '1000 EGP',
        'image' => '../assets/courses/Algo.jpg'
    )
);

$categories = array();
foreach ($courses as $course) {
    $categories[$course['category']] = $course['category'];
}
ksort($categories, SORT_NATURAL | SORT_FLAG_CASE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore available courses and find your next learning opportunity.">
    <title>Courses | Our School</title>
    <link rel="stylesheet" href="../styles/style.css">
    <link rel="stylesheet" href="../styles/courses.css">
</head>
<body class="courses-page">
    <header class="courses-header">

    <div class="courses-nav">

        <a href="home.php" class="courses-brand">
            TechAcademy
        </a>

        <nav aria-label="Main navigation">
            <a href="home.php">Home</a>

            <a href="courses.php" class="active">
                Courses
            </a>

            <a href="about.php">About</a>

            <a href="contact.php">Contact</a>

            <a href="login.php">Login</a>

            <a href="signup.php">Sign Up</a>
        </nav>

    </div>

    <div class="courses-hero">
        <span class="courses-eyebrow">LEARN SOMETHING NEW</span>

        <h1>Explore Our Courses</h1>

        <p>
            Discover courses designed to help you build knowledge
            and practical skills.
        </p>
    </div>

</header>

    <main class="courses-main">
        <section class="courses-toolbar" aria-label="Find a course">
            <div class="courses-toolbar-copy">
                <h2>Available Courses</h2>
                <p>Find the course that matches your interests.</p>
            </div>
            <div class="courses-controls">
                <label class="visually-hidden" for="course-search">Search courses by title</label>
                <input type="search" id="course-search" placeholder="Search courses by title..." autocomplete="off">
                <label class="visually-hidden" for="course-category">Filter by category</label>
                <select id="course-category">
                    <option value="all">All categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo course_escape(strtolower($category)); ?>"><?php echo course_escape($category); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </section>

        <?php if (empty($courses)): ?>
            <div class="courses-message" role="status">
                <h3>No courses have been added yet</h3>
                <p>Please check back later for available courses.</p>
            </div>
        <?php else: ?>
            <div class="courses-grid" id="courses-grid">
                <?php foreach ($courses as $course): ?>
                    <article class="course-card"
                        data-title="<?php echo course_escape(strtolower($course['title'])); ?>"
                        data-category="<?php echo course_escape(strtolower($course['category'])); ?>">
                        <div class="course-image-wrap">
                            <img src="<?php echo course_escape($course['image']); ?>"
                                 alt="<?php echo course_escape($course['title']); ?> course image"
                                 loading="lazy">
                            <span class="course-category"><?php echo course_escape($course['category']); ?></span>
                        </div>
                        <div class="course-card-content">
                            <h3><?php echo course_escape($course['title']); ?></h3>
                            <p class="course-description"><?php echo course_escape($course['description']); ?></p>
                            <div class="course-meta">
                                <p><span>Instructor</span><?php echo course_escape($course['instructor']); ?></p>
                                <p><span>Price</span><?php echo course_escape($course['price']); ?></p>
                            </div>
                            <a class="course-register" href="signup.php">Register Now <span aria-hidden="true">&rarr;</span></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="courses-no-results" id="courses-no-results" hidden>No courses match your search. Try another title or category.</p>
        <?php endif; ?>
    </main>

    <footer class="courses-footer">
        <p>&copy; <?php echo date('Y'); ?> Our School. All rights reserved.</p>
    </footer>
    <script src="../scripts/courses.js" defer></script>
</body>
</html>
