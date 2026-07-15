<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portfolio - DL Age Checker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #121212;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }

    h2,
    h5 {
      color: #f8f9fa;
    }

    .card {
      background-color: #1e1e1e;
      color: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 8px 25px rgba(13, 110, 253, 0.7);
    }

    ul {
      padding-left: 1.2rem;
    }

    ul li {
      margin-bottom: 0.5rem;
    }
  </style>
</head>

<body>
<!-- portfolio section -->
  <section id="portfolio" class="bg-dark text-white py-5">
    <div class="container">
      <h2 class="text-center mb-4">Our Portfolio</h2>
      <h5 class="text-center mb-5">
        A simple yet effective tool that allows users to check if they are eligible to apply
        for a driving license based on their date of birth and the minimum age requirement.
      </h5>
      <div class="row g-4">

        <!-- Card 1 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="Date of Birth Input">
            <div class="card-body ">
              <h5 class="card-title">Date of Birth Input</h5>
              <p class="card-text">Users enter their date of birth in a simple input field.</p>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="Eligible Result">
            <div class="card-body">
              <h5 class="card-title">Eligibility: Eligible</h5>
              <p class="card-text">If the user meets the age requirement, a success message is shown.</p>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="Not Eligible Result">
            <div class="card-body">
              <h5 class="card-title">Eligibility: Not Eligible</h5>
              <p class="card-text">If underage, the user sees a message stating they are not eligible yet.</p>
            </div>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="Features">
            <div class="card-body">
              <h5 class="card-title">✅ Features:</h5>
              <ul class="card-text">
                <li>Age Calculation</li>
                <li>Eligibility Logic</li>
                <li>Real-time Feedback</li>
                <li>Responsive Design</li>
                <li>Error Handling</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="Technologies Used">
            <div class="card-body">
              <h5 class="card-title">⚙️ Technologies Used:</h5>
              <ul class="card-text">
                <li>HTML, CSS, JavaScript</li>
                <li>Bootstrap (Optional React)</li>
                <li>Backend (Optional: Flask / Node.js)</li>
                <li>Git, GitHub, VS Code</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="Learning Outcomes">
            <div class="card-body">
              <h5 class="card-title">🎯 Learning Outcomes:</h5>
              <ul class="card-text">
                <li>DOM manipulation & event handling</li>
                <li>Age logic & validation</li>
                <li>Responsive UI design</li>
              </ul>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
