<?php include('header.php'); ?>

<main id="main" class="main" style="padding: 20px; margin-left: 250px;">
  <div class="pagetitle">
    <h1><a href="dashboard.php">Dashboard</a></h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active">Edit Navbar</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section dashboard">
    <div class="row">
      <div class="col-lg-12">
        <div class="card p-4">

          <?php
          $nav_file = 'nav.php';
          $nav_items = include($nav_file);

          if ($_SERVER['REQUEST_METHOD'] === 'POST') {
              $updated_nav = [];

              foreach ($_POST['label'] as $i => $label) {
                  $updated_nav[] = [
                      'label' => trim($label),
                      'href'  => trim($_POST['href'][$i]),
                      'page'  => trim($_POST['page'][$i]) ?: null
                  ];
              }

              // Convert the array back to PHP code string to save in nav.php
              $export = "<?php\nreturn " . var_export($updated_nav, true) . ";\n";

              file_put_contents($nav_file, $export);
              echo "<div class='alert alert-success'>Navigation updated successfully.</div>";

              // Reload updated nav items
              $nav_items = $updated_nav;
          }
          ?>

          <h2>Edit Navigation Bar</h2>
          <form method="POST">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Label</th>
                  <th>Link (href)</th>
                  <th>Page (optional for active state)</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($nav_items as $i => $item): ?>
                  <tr>
                    <td><input type="text" name="label[]" value="<?= htmlspecialchars($item['label']) ?>" class="form-control" required></td>
                    <td><input type="text" name="href[]" value="<?= htmlspecialchars($item['href']) ?>" class="form-control" required></td>
                    <td><input type="text" name="page[]" value="<?= htmlspecialchars($item['page'] ?? '') ?>" class="form-control"></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <button type="submit" class="btn btn-primary">Save Navigation</button>
          </form>

        </div>
      </div>
    </div>
  </section>
</main>

<?php include('footer.php'); ?>
