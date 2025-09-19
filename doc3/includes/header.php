<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/auth.php';

// Fetch categories + subcategories
$cats = [];
$result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
while ($cat = $result->fetch_assoc()) {
    $sub = $conn->prepare("SELECT * FROM subcategories WHERE category_id = ? ORDER BY name ASC");
    $sub->bind_param("i", $cat['id']);
    $sub->execute();
    $cat['subcategories'] = $sub->get_result()->fetch_all(MYSQLI_ASSOC);
    $cats[] = $cat;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Fiverr Clone</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.php">Fiverr Clone</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" 
          aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNavDropdown">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
        <a class="nav-link" href="index.php">Home</a>
      </li>

      <?php foreach ($cats as $c): ?>
      <li class="nav-item dropdown <?= isset($_GET['subcategory_id']) && in_array($_GET['subcategory_id'], array_column($c['subcategories'], 'id')) ? 'active' : '' ?>">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown<?= $c['id'] ?>" role="button" 
           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <?= htmlspecialchars($c['name']) ?>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown<?= $c['id'] ?>">
          <?php if (!empty($c['subcategories'])): ?>
            <?php foreach ($c['subcategories'] as $s): ?>
              <a class="dropdown-item <?= (isset($_GET['subcategory_id']) && $_GET['subcategory_id'] == $s['id']) ? 'active' : '' ?>" 
                 href="proposals.php?subcategory_id=<?= $s['id'] ?>">
                <?= htmlspecialchars($s['name']) ?>
              </a>
            <?php endforeach; ?>
          <?php else: ?>
            <span class="dropdown-item text-muted">No subcategories</span>
          <?php endif; ?>
        </div>
      </li>
      <?php endforeach; ?>

      <?php if (isLoggedIn() && getUserRole() === 'fiverr_administrator'): ?>
        <li class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'admin_categories.php' ? 'active' : '' ?>">
          <a class="nav-link" href="admin_categories.php">Manage Categories</a>
        </li>
      <?php endif; ?>

      <li class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'proposals.php' ? 'active' : '' ?>">
        <a class="nav-link" href="proposals.php">All Proposals</a>
      </li>
    </ul>

    <ul class="navbar-nav">
      <?php if (isLoggedIn()): ?>
        <li class="nav-item">
          <span class="navbar-text mr-3">Hello, <?= htmlspecialchars($_SESSION['role']) ?></span>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<main class="container mt-4">

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
