<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Contact Us | Our School</title>

  <title>Contact Us | Our techacademy</title>

  <link rel="stylesheet" href="../styles/contact.css">
</head>
<body>

  <!-- NAVBAR: replace the file names with your team's real pages -->
  <nav class="navbar">

    <a href="home.php" class="brand">TechAcademy</a>

    <a href="home.php" class="brand">Our techacademy</a>

    <ul class="menu">
      <li><a href="home.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li class="dropdown">
        <a href="courses.php">Programs</a>
        <ul class="submenu">
          <li><a href="courses.php">Primary</a></li>
          <li><a href="courses.php">Secondary</a></li>
        </ul>
      </li>
      <li><a href="contact.php" class="active">Contact</a></li>
    </ul>
  </nav>

  <header class="hero">
    <h1>Contact Us</h1>
    <p>Questions about admissions, classes, or visits? We reply within two school days.</p>
    <!-- HTML ANCHORS -->
    <div class="anchors">
      <a href="#form">Send a message</a>
      <a href="#info">School details</a>
      <a href="#map">Find us</a>
    </div>
  </header>

  <main class="container">

    <section id="form" class="card form-card">
      <h2>Send a message</h2>
      <form id="contactForm" action="submit_contact.php" method="POST" novalidate>
        <div class="field">
          <label for="name">Full name</label>
          <input type="text" id="name" name="name" maxlength="100">
          <small class="error" id="nameError"></small>
        </div>
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" maxlength="100">
          <small class="error" id="emailError"></small>
        </div>
        <div class="field">
          <label for="subject">Subject</label>
          <input type="text" id="subject" name="subject" maxlength="150">
          <small class="error" id="subjectError"></small>
        </div>
        <div class="field">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="6" maxlength="1000"></textarea>
          <small class="counter" id="counter">0 / 1000</small>
          <small class="error" id="messageError"></small>
        </div>
        <button type="submit" class="btn">Send message</button>
      </form>
    </section>

    <section id="info" class="card">
      <h2>School details</h2>
      <!-- HTML TABLE -->
      <table class="info-table">
        <thead>
          <tr><th>Department</th><th>Phone</th><th>Email</th><th>Hours</th></tr>
        </thead>
        <tbody>
          <tr><td>Main office</td><td>+1 555 0100</td><td>office@ourschool.edu</td><td>Mon–Fri, 8:00–16:00</td></tr>
          <tr><td>Admissions</td><td>+1 555 0101</td><td>admissions@ourschool.edu</td><td>Mon–Fri, 9:00–15:00</td></tr>
          <tr><td>Principal</td><td>+1 555 0102</td><td>principal@ourschool.edu</td><td>By appointment</td></tr>
        </tbody>
      </table>
    </section>

    <section id="map" class="card">
      <h2>Find us</h2>

      <p>123 School Street, Your City</p>
      <!-- Put any school/building image in the images folder and name it school.jpg -->
      <img src="../images/school.jpeg" alt="Our school building" class="school-img">
      <p>123 techacademy Street, Your City</p>
      <!-- Put any techacademy/building image in the images folder and name it techacademy.jpg -->
      <img src="../images/techacademy.jpg" alt="Our techacademy building" class="techacademy-img">

      <p><a href="#form">Back to the form</a> · <a href="home.php">Back to Home</a></p>
    </section>

  </main>


  <footer class="footer">
    
  </footer>


  <script src="../contact.js"></script>
</body>
</html>
