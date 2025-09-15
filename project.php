<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Our Projects</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <?php include "navbar.php"; 
    
    ?>
  <header class="site-header">
    <div class="container">
      <h1>Our Projects</h1>
      <nav>
        <a href="/">Home</a>
        <a href="/services">Services</a>
        <a href="/projects">Projects</a>
        <a href="/contact">Contact</a>
      </nav>
    </div>
  </header>

  <main class="projects-section">
    <div class="container">
      <h2>Featured Work</h2>
      <div class="projects-grid">

        <!-- Project 1 -->
        <div class="project-card">
          <img src="https://via.placeholder.com/400x250" alt="Project 1">
          <div class="project-info">
            <h3>Project One</h3>
            <p>Custom website for a retail brand with full CMS integration.</p>
          </div>
        </div>

        <!-- Project 2 -->
        <div class="project-card">
          <img src="https://via.placeholder.com/400x250" alt="Project 2">
          <div class="project-info">
            <h3>Project Two</h3>
            <p>Mobile-first design for a food delivery startup.</p>
          </div>
        </div>

        <!-- Project 3 -->
        <div class="project-card">
          <img src="https://via.placeholder.com/400x250" alt="Project 3">
          <div class="project-info">
            <h3>Project Three</h3>
            <p>E-commerce solution for a fashion brand with SEO optimization.</p>
          </div>
        </div>

        <!-- Project 4 -->
        <div class="project-card">
          <img src="https://via.placeholder.com/400x250" alt="Project 4">
          <div class="project-info">
            <h3>Project Four</h3>
            <p>Web application for internal business analytics.</p>
          </div>
        </div>

      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container">
      <p>&copy; 2025 YourCompany. All rights reserved.</p>
      <nav class="footer-nav">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms</a>
        <a href="#">Contact</a>
      </nav>
    </div>
  </footer>

</body>
</html>
