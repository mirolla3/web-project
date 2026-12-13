<<<<<<< HEAD
@@ -0,0 +1,150 @@
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli("localhost", "root", "", "school-db");
$teachers = [];

if ($conn && !$conn->connect_error) {
    $sql = "SELECT DISTINCT teacher_name, course_name FROM courses WHERE teacher_name != ''";
    $result = @$conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $teachers[] = $row;
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us & Instructors - Group49</title>
    <link rel="stylesheet" href="../styles/style.css">
    <link rel="stylesheet" href="../styles/about.css">
</head>
<body>

    <nav class="schoolbar">
        <a href="home.php" class="logo">TechAcademy</a>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php">Sign Up</a></li>
        </ul>
    </nav>

    <header class="page-header">
        <h1>About Our Platform & Instructors</h1>
        <p class="head">Explore our computer science courses and meet the instructors behind them</p>
    </header>

    <div class="quick-nav">
        <a href="#about-us">Who We Are</a>
        <a href="#our-teachers">Our Instructors</a>
        <a href="#group-table">Group49</a>
    </div>

    <section id="about-us" class="about-section">
        <div class="about-content">
            <img src="../images/academy.jpeg" alt="Online Learning">
            <div class="about-text">
                <h2>Welcome to Our Learning Platform</h2>
                <p>We provide practical, hands-on courses in programming, data structures, and artificial intelligence to help students build real-world tech skills.</p>
                <p>Our goal is to make complex computer science topics clear, structured, and accessible for every learner.</p>
            </div>
        </div>
    </section>

    <section id="our-teachers" class="teachers-section">
        <h2>Meet Our Instructors</h2>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search by instructor or course...">
        </div>

        <div class="teachers-container">
            <?php if (!empty($teachers)): ?>
                <?php foreach ($teachers as $i => $t): ?>
                    <div class="teacher-card">
                        <img src="../images/ahmed.jpeg" alt="Instructor">
                        <h3><?php echo htmlspecialchars($t['teacher_name']); ?></h3>
                        <p class="teacher-subject">Course: <?php echo htmlspecialchars($t['course_name']); ?></p>
                        <p class="teacher-details" id="details-<?php echo $i; ?>">
                            Experienced software instructor specializing in <?php echo htmlspecialchars($t['course_name']); ?>.
                        </p>
                        <button class="details-btn" data-target="details-<?php echo $i; ?>">Show Bio</button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="teacher-card">
                    <img src="../images/ahmed.jpeg" alt="Ahmed Mohamed">
                    <h3>Ahmed Mohamed</h3>
                    <p class="teacher-subject">Course: Java OOP</p>
                    <p class="teacher-details" id="details-1">Teaches the fundamentals of Object-Oriented Programming, including Classes, Objects, and Inheritance.</p>
                    <button class="details-btn" data-target="details-1">Show Bio</button>
                </div>

                <div class="teacher-card">
                    <img src="../images/sara.jpeg" alt="Sara Ahmed">
                    <h3>Sara Ahmed</h3>
                    <p class="teacher-subject">Course: Data Structures</p>
                    <p class="teacher-details" id="details-2">Specializes in organizing and storing data using Arrays, Linked Lists, Stacks, Queues, and Trees.</p>
                    <button class="details-btn" data-target="details-2">Show Bio</button>
                </div>

                <div class="teacher-card">
                    <img src="../images/esraa.jpeg" alt="Esraa Mohamed">
                    <h3>Esraa Mohamed</h3>
                    <p class="teacher-subject">Course: Artificial Intelligence (AI)</p>
                    <p class="teacher-details" id="details-3">Expert in the basics of Artificial Intelligence, Machine Learning, and Neural Networks.</p>
                    <button class="details-btn" data-target="details-3">Show Bio</button>
                </div>

                <div class="teacher-card">
                    <img src="../images/shaimaa.jpeg" alt="Shaimaa Aly">
                    <h3>Shaimaa Aly</h3>
                    <p class="teacher-subject">Course: Algorithms</p>
                    <p class="teacher-details" id="details-4">Focuses on algorithm design, problem-solving strategies, and code optimization.</p>
                    <button class="details-btn" data-target="details-4">Show Bio</button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="group-table" class="table-section">
        <h2>Group49</h2>
        <table class="teachers-table">
            <thead>
                <tr>
                    <th>Require</th>
                    <th>Address</th>
                    <th>Excrete</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>23159</td>
                    <td>SU193</td>
                    <td>59467</td>
                </tr>
                <tr>
                    <td>79352</td>
                    <td>XC536</td>
                    <td>71085</td>
                </tr>
                <tr>
                    <td>87259</td>
                    <td>ZX276</td>
                    <td>10671</td>
                </tr>
            </tbody>
        </table>
    </section>

    <script src="../about.js"></script>
</body>
=======
<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli("localhost", "root", "", "school-db");
$teachers = [];

if ($conn && !$conn->connect_error) {
    $sql = "SELECT DISTINCT teacher_name, course_name FROM courses WHERE teacher_name != ''";
    $result = @$conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $teachers[] = $row;
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us & Instructors - Group49</title>
    <link rel="stylesheet" href="../styles/style.css">
    <link rel="stylesheet" href="../styles/about.css">
</head>
<body>

    <nav class="schoolbar">
        <a href="home.php" class="logo">TechAcademy</a>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="courses.php">Courses</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php">Sign Up</a></li>
        </ul>
    </nav>

    <header class="page-header">
        <h1>About Our Platform & Instructors</h1>
        <p class="head">Explore our computer science courses and meet the instructors behind them</p>
    </header>

    <div class="quick-nav">
        <a href="#about-us">Who We Are</a>
        <a href="#our-teachers">Our Instructors</a>
        <a href="#group-table">Group49</a>
    </div>

    <section id="about-us" class="about-section">
        <div class="about-content">
            <img src="../images/academy.jpeg" alt="Online Learning">
            <div class="about-text">
                <h2>Welcome to Our Learning Platform</h2>
                <p>We provide practical, hands-on courses in programming, data structures, and artificial intelligence to help students build real-world tech skills.</p>
                <p>Our goal is to make complex computer science topics clear, structured, and accessible for every learner.</p>
            </div>
        </div>
    </section>

    <section id="our-teachers" class="teachers-section">
        <h2>Meet Our Instructors</h2>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search by instructor or course...">
        </div>

        <div class="teachers-container">
            <?php if (!empty($teachers)): ?>
                <?php foreach ($teachers as $i => $t): ?>
                    <div class="teacher-card">
                        <img src="../images/ahmed.jpeg" alt="Instructor">
                        <h3><?php echo htmlspecialchars($t['teacher_name']); ?></h3>
                        <p class="teacher-subject">Course: <?php echo htmlspecialchars($t['course_name']); ?></p>
                        <p class="teacher-details" id="details-<?php echo $i; ?>">
                            Experienced software instructor specializing in <?php echo htmlspecialchars($t['course_name']); ?>.
                        </p>
                        <button class="details-btn" data-target="details-<?php echo $i; ?>">Show Bio</button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="teacher-card">
                    <img src="../images/ahmed.jpeg" alt="Ahmed Mohamed">
                    <h3>Ahmed Mohamed</h3>
                    <p class="teacher-subject">Course: Java OOP</p>
                    <p class="teacher-details" id="details-1">Teaches the fundamentals of Object-Oriented Programming, including Classes, Objects, and Inheritance.</p>
                    <button class="details-btn" data-target="details-1">Show Bio</button>
                </div>

                <div class="teacher-card">
                    <img src="../images/sara.jpeg" alt="Sara Ahmed">
                    <h3>Sara Ahmed</h3>
                    <p class="teacher-subject">Course: Data Structures</p>
                    <p class="teacher-details" id="details-2">Specializes in organizing and storing data using Arrays, Linked Lists, Stacks, Queues, and Trees.</p>
                    <button class="details-btn" data-target="details-2">Show Bio</button>
                </div>

                <div class="teacher-card">
                    <img src="../images/esraa.jpeg" alt="Esraa Mohamed">
                    <h3>Esraa Mohamed</h3>
                    <p class="teacher-subject">Course: Artificial Intelligence (AI)</p>
                    <p class="teacher-details" id="details-3">Expert in the basics of Artificial Intelligence, Machine Learning, and Neural Networks.</p>
                    <button class="details-btn" data-target="details-3">Show Bio</button>
                </div>

                <div class="teacher-card">
                    <img src="../images/shaimaa.jpeg" alt="Shaimaa Aly">
                    <h3>Shaimaa Aly</h3>
                    <p class="teacher-subject">Course: Algorithms</p>
                    <p class="teacher-details" id="details-4">Focuses on algorithm design, problem-solving strategies, and code optimization.</p>
                    <button class="details-btn" data-target="details-4">Show Bio</button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="group-table" class="table-section">
        <h2>Group49</h2>
        <table class="teachers-table">
            <thead>
                <tr>
                    <th>Require</th>
                    <th>Address</th>
                    <th>Excrete</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>23159</td>
                    <td>SU193</td>
                    <td>59467</td>
                </tr>
                <tr>
                    <td>79352</td>
                    <td>XC536</td>
                    <td>71085</td>
                </tr>
                <tr>
                    <td>87259</td>
                    <td>ZX276</td>
                    <td>10671</td>
                </tr>
            </tbody>
        </table>
    </section>

    <script src="../about.js"></script>
</body>
>>>>>>> cc5f1c90c7671198d5791e6d04187ed08aa8eabd
</html>