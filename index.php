<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Driving License Age Checker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    .portcard:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 8px 25px rgba(13, 110, 253, 0.7);
    }

    body {
      scroll-behavior: smooth;
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
      overflow-x: hidden;

    }

    /* Navbar */

    .navbar {
      background-color: rgba(0, 0, 0, 0.85);
      transition: background-color 0.4s ease;
    }

    .navbar.scrolled {
      background-color: rgba(0, 0, 0, 1);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.8);
    }

    .navbar-nav .nav-link {
      color: #fff !important;
      transition: color 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      color: #0d6efd !important;
      text-decoration: underline;
    }

    /* Hero */
    .hero::selection {
      background-color: black;
      color: blue;
    }

    .hero {
      padding: 100px 0;
      text-align: center;
      background: url('https://images.unsplash.com/photo-1570129477492-45c003edd2be') no-repeat center center/cover;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: -1;
    }

    .hero h1 {
      font-size: 3.5rem;
      font-weight: 700;
      animation: floatText 3s ease-in-out infinite alternate, fadeInDown 1.2s ease-out forwards;
      opacity: 0;
    }

    .hero p {
      font-size: 1.25rem;
      animation: fadeInUp 1.5s ease-in forwards;
      opacity: 0;
    }

    .hero a.btn {
      margin-top: 2rem;
      font-weight: 600;
      padding: 12px 30px;
      transition: background-color 0.3s ease, transform 0.3s ease;
      opacity: 0;
      animation: fadeInUp 1.8s ease-in forwards;
      display: inline-block;

    }

    .hero a.btn:hover {
      background-color: #0b5ed7;
      transform: scale(1.1);
    }

    /* Sections fade in on scroll */
    section {
      padding: 60px 0;
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease-out;
    }

    section.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* Cards */
    .card {
      background-color: #1e1e1e;
      color: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      cursor: default;
    }

    .card:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 8px 25px rgba(13, 110, 253, 0.7);
    }

    /* Buttons */
    button.btn-success {
      font-weight: 600;
      padding: 12px;
      border-radius: 50px;
      box-shadow: 0 5px 15px rgba(25, 135, 84, 0.5);
      transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
    }

    button.btn-success:hover {
      background-color: #157347;
      box-shadow: 0 8px 20px rgba(25, 135, 84, 0.8);
      transform: scale(1.05);
    }

    /* Result Box */
    .result-box {
      margin-top: 20px;
      padding: 20px;
      border-radius: 8px;
      font-size: 1.2rem;
      font-weight: 600;
      opacity: 0;
      transform: scale(0.8);
      transition: opacity 0.4s ease, transform 0.4s ease;
    }

    .result-box.show {
      opacity: 1;
      transform: scale(1);
    }

    .eligible {
      background-color: #198754;
      color: #fff;
      box-shadow: 0 0 15px #198754aa;
    }

    .not-eligible {
      background-color: #dc3545;
      color: #fff;
      box-shadow: 0 0 15px #dc3545aa;
    }

    /* Footer */
    footer {
      background: #111;
      padding: 20px 0;
      text-align: center;
      color: #aaa;
      font-size: 0.9rem;
    }

    /* Animations */
    @keyframes fadeInDown {
      0% {
        opacity: 0;
        transform: translateY(-20px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(20px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes floatText {
      0% {
        transform: translateY(0);
      }

      100% {
        transform: translateY(-15px);
      }
    }

    /* Scroll to Top Button */
    #scrollTopBtn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      display: none;
      background-color: #0d6efd;
      color: white;
      border: none;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      font-size: 24px;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(13, 110, 253, 0.7);
      transition: background-color 0.3s ease;
      z-index: 1000;
    }

    #scrollTopBtn:hover {
      background-color: #0848c1;
    }
  </style>
</head>

<body>



  <!-- Navbar -->
   <?php include 'navbar_template.php'; ?> 

  <!-- <nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="navbar">
    <div class="container">
      <a class="navbar-brand" href="#">DL Age Checker</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#Portfolio">Portfolio</a></li>
          <li class="nav-item"><a class="nav-link" href="#form-section">Check</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="#applyform">Apply</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav> -->

  <!-- Hero Section -->
  <section class="hero text-white">
    <div class="container">
      <h1> Age Eligibility Checker For Driving License Guide </h1>
      <h2>Check Your Driving License Eligibility</h2>
      <p>Fast and accurate eligibility checker based on your age.</p>
      <a href="#form-section" class="btn btn-primary mt-4">Get Started</a>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="bg-dark">
    <div class="container">
      <h2 class="text-center mb-4">About Us</h2>
      <p class="text-center">We are a team dedicated to helping you understand the eligibility rules for obtaining a
        driving license based on your age. Our tool is simple, fast, and effective for every region.</p>
      <h3><a href="About.php">To know More About Us Click Here</a></h3>
    </div>
  </section>

  <!-- Services Section -->
  <section id="services">
    <div class="container">
      <h2 class="text-center mb-5">Our Services</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card p-4 text-center">
            <h4>Age Checker</h4>
            <p>Enter your date of birth and know instantly if you qualify.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-4 text-center">
            <h4>State Rules</h4>
            <p>Check the legal age requirements across different states or regions.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-4 text-center">
            <h4>Application Guide</h4>
            <p>Step-by-step instructions on how to apply for a driving license once you're eligible.</p>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- Portfolio Section -->
  <section id="Portfolio" class="bg-dark text-white py-5">
    <div class="container">
      <h2 class="text-center mb-4">Our Portfolio</h2>
      <h5 class="text-center mb-5">
        A simple yet effective tool that allows users to check if they are eligible to apply
        for a driving license based on their date of birth and the minimum age requirement.
      </h5>
      <div class="row g-4">

        <!-- Card 1 -->
        <div class="portcard  bg-dark  col-md-4 ">
          <div class="card text-white h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="Date of Birth Input">
            <div class="card-body">
              <h5 class="card-title">Date of Birth Input</h5>
              <p class="card-text">Users enter their date of birth in a simple input field.</p>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="portcard  bg-dark  col-md-4">
          <div class="card text-white h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="Eligibility Result - Eligible">
            <div class="card-body">
              <h5 class="card-title">Eligibility: Eligible</h5>
              <p class="card-text">If the user meets the age requirement, a success message is shown.</p>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="portcard  bg-dark  col-md-4">
          <div class="card text-white h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="Eligibility Result - Not Eligible">
            <div class="card-body">
              <h5 class="card-title">Eligibility: Not Eligible</h5>
              <p class="card-text">If underage, the user sees a message stating they are not eligible yet.</p>
            </div>
          </div>
        </div>

        <!-- card 4 -->
        <div class="portcard  bg-dark col-md-4">
          <div class="card text-white h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="">
            <div class="card-body">
              <h5 class="card-title">✅ Features:</h5>
              <p class="card-text">
              <ul>
                <li>Age Calculation: Calculates current age from date of birth.</li>
                <li>Eligibility Logic: Compares user's age with required minimum age (e.g., 18 years).</li>
                <li>Real-time Feedback: Instantly informs user if they are eligible or not.</li>
                <li>Responsive Design: Works across devices (desktop, tablet, mobile).</li>
                <li>Error Handling: Handles invalid or missing inputs gracefully.</li>
              </ul>
              </p>
            </div>
          </div>
        </div>

        <!-- card 5 -->
        <div class="portcard col-md-4 bg-dark">
          <div class="card text-white h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="">
            <div class="card-body">
              <h5 class="card-title">⚙️ Technologies Used:</h5>
              <p class="card-text">
              <ul>
                <li>Frontend: HTML, CSS, JavaScript</li>
                <li>(Optional) Frameworks: Bootstrap / React (if applicable)</li>
                <li>Backend: (if applicable) Node.js / Python Flask / PHP</li>
                <li>Other Tools: Git, GitHub, VS Code</li>
              </ul>
              </p>
            </div>
          </div>
        </div>

        <!-- card 6 -->
        <div class="portcard bg-dark col-md-4">
          <div class="card text-white h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="">
            <div class="card-body">
              <h5 class="card-title">🎯 Learning Outcomes:</h5>
              <p class="card-text">
              <ul>
                <li>Implemented input validation and condition-based output.</li>
                <li>Practiced DOM manipulation and event handling.</li>
                <li>Understood age-related logic and user-friendly design.</li>
              </ul>
              </p>
            </div>
          </div>
        </div>


      </div>
    </div>
  </section>

  </section>

  <!-- Age Eligibility Form -->
  <section class="form-section" id="form-section">
    <div class="container">
      <h2 class="text-center mb-4">Check Your Age Eligibility</h2>
      <div class="row justify-content-center">
        <div class="col-md-6">
          <form id="ageForm">
            <div class="mb-3">
              <label for="dob" class="form-label">Enter your Date of Birth:</label>
              <input type="date" class="form-control" id="dob" required />
            </div>
            <button type="submit" class="btn btn-success w-100">Check Eligibility</button>
          </form>
          <div id="result" class="result-box mt-4 text-center"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Apply Section -->
  <section id="applyform" class=" applyform bg-dark">
    <div class="container">
      <button style="position: relative;left: 36%;" type="button" class=" btn btn-success ">
        <h2 class="text-center"><a style="text-decoration: none;color: white;" href="Applyform.php">If Eligible Apply
            Now</a></h2>
      </button>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="bg-dark">
    <div class="container">
      <h2 class="text-center mb-4">Contact Us</h2>
      <div class="row justify-content-center">
        <div class="col-md-6 text-center">
          <p>gosaviaryan73@gmail.com</p>
          <p>Phone: +19 8805195544</p>
          <p>Address: kangoni Road sonai, Maharashtra</p>
          <p>Tal-Newasa, Dist-Ahilyanagar</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Age Eligibility Checker For Driving License. All rights reserved.</p>
    <p>Designed by:Gosavi Aryan</p>
  </footer>

  <!-- Scroll to top button -->
  <button id="scrollTopBtn" title="Go to top">↑</button>

  <!-- Scripts -->

  <script>

    // Navbar background change on scroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Section fade-in on scroll
    const sections = document.querySelectorAll('section');
    const observerOptions = {
      root: null,
      threshold: 0.15,
    };

    const sectionObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    sections.forEach(section => {
      sectionObserver.observe(section);
    });

    // Age eligibility form logic
    document.getElementById('ageForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const dobInput = document.getElementById('dob').value;
      if (!dobInput) return;

      const dob = new Date(dobInput);
      const today = new Date();
      let age = today.getFullYear() - dob.getFullYear();
      const m = today.getMonth() - dob.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;

      const result = document.getElementById('result');
      result.classList.remove('eligible', 'not-eligible', 'show');

      if (age >= 18) {
        result.classList.add('eligible');
        result.innerHTML = `<h4>You are ${age} years old.</h4><pre><p>You are <strong>eligible</strong> to apply for a driving license.</p><h5>"Please click below to quick apply for "DL".</h5</pre>`;
      } else {
        result.classList.add('not-eligible');
        result.innerHTML = `<h4>You are ${age} years old.</h4><p>Sorry, you are <strong>not eligible</strong> yet.</p>`;
      }
      setTimeout(() => result.classList.add('show'), 10);
    });

    // Scroll to top button logic
    const scrollTopBtn = document.getElementById('scrollTopBtn');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 300) {
        scrollTopBtn.style.display = 'block';
      } else {
        scrollTopBtn.style.display = 'none';
      }
    });
    scrollTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });



  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>