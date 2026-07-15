<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Metadata and title -->
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>RunOnSneaks</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <!-- Link to the website icon -->
  <link href="https://as2.ftcdn.net/v2/jpg/05/13/41/79/1000_F_513417977_gAVtfGelVnp6dvzkGE96NwZHnKcT6QpJ.jpg" rel="icon">
  <!-- Link to the apple-touch-icon for iOS devices -->
  <link href="assets_new/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <!-- Link to the Google Fonts stylesheet -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <!-- Link to vendor CSS files -->
  <link href="assets_new/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets_new/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets_new/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets_new/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets_new/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets_new/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets_new/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <!-- Link to the main stylesheet -->
  <link href="assets_new/css/style.css" rel="stylesheet">
</head>

<body>
  <!-- Main Content -->
  <main>
    <div class="container">

      <!-- Registration Section -->
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <!-- Logo Section -->
              <div class="d-flex justify-content-center py-4">
                <a href="index.html" class="logo d-flex align-items-center w-auto">
                  <!-- Logo image -->
                  <img
                    src="https://as2.ftcdn.net/v2/jpg/05/13/41/79/1000_F_513417977_gAVtfGelVnp6dvzkGE96NwZHnKcT6QpJ.jpg"
                    alt="">
                  <!-- Logo text (hidden on larger screens) -->
                  <span class="d-none d-lg-block">RunOnSneaks</span>
                </a>
              </div><!-- End Logo -->

              <!-- Registration Card -->
              <div class="card mb-3">
                <div class="card-body">
                  <!-- Card header -->
                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Create an Account</h5>
                    <p class="text-center small">Enter your personal details to create an account</p>
                  </div>

                  <!-- Registration Form -->
                  <form method="post" class="row g-3 needs-validation" action="process/register.php" novalidate>
                    <!-- Name Input -->
                    <div class="col-12">
                      <label for="yourName" class="form-label">Your Name</label>
                      <input type="text" name="fullname" class="form-control" id="yourName" required>
                      <div class="invalid-feedback">Please, enter your name!</div>
                    </div>

                    <!-- Email Input -->
                    <div class="col-12">
                      <label for="yourEmail" class="form-label">Your Email</label>
                      <input type="email" name="email" class="form-control" id="yourEmail" required>
                      <div class="invalid-feedback">Please enter a valid Email address!</div>
                    </div>

                    <!-- Username Input -->
                    <div class="col-12">
                      <label for="yourUsername" class="form-label">Username</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend">@</span>
                        <input type="text" name="username" class="form-control" id="yourUsername" required>
                        <div class="invalid-feedback">Please choose a username.</div>
                      </div>
                    </div>

                    <!-- Password Input -->
                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback">Please enter your password!</div>
                    </div>

                    <!-- Accept Terms Checkbox -->
                    <div class="col-12">
                      <div class="form-check">
                        <input class="form-check-input" name="terms" type="checkbox" value="" id="acceptTerms" required>
                        <label class="form-check-label" for="acceptTerms">I agree and accept the <a href="#">terms and
                            conditions</a></label>
                        <div class="invalid-feedback">You must agree before submitting.</div>
                      </div>
                    </div>
                    <!-- Submit Button -->
                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit" name="submit">Create Account</button>
                    </div>
                    <!-- Login Link -->
                    <div class="col-12">
                      <p class="small mb-0">Already have an account? <a href="login.php">Log in</a></p>
                    </div>
                  </form>

                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

    </div>
  </main><!-- End #main -->

  <!-- Back to top button -->
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <!-- Include various vendor JS files -->
  <script src="assets_new/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets_new/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets_new/vendor/chart.js/chart.umd.js"></script>
  <script src="assets_new/vendor/echarts/echarts.min.js"></script>
  <script src="assets_new/vendor/quill/quill.min.js"></script>
  <script src="assets_new/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets_new/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets_new/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <!-- Main JavaScript file -->
  <script src="assets_new/js/main.js"></script>

</body>

</html>
