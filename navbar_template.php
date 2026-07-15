<?php
$current_page = basename($_SERVER['PHP_SELF']);
$nav_items = include('nav.php');  // include PHP array instead of JSON
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top" id="navbar">
  <div class="container">
    <a class="navbar-brand" href="#">DL Age Checker</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <?php foreach ($nav_items as $item): ?>
          <li class="nav-item">
            <a class="nav-link <?= (isset($item['page']) && $current_page === $item['page']) ? 'active' : '' ?>"
               href="<?= htmlspecialchars($item['href']) ?>">
              <?= htmlspecialchars($item['label']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>


