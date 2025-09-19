<?php
require 'db.php';
require 'includes/auth.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$id = (int) $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM proposals WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$proposal = $stmt->get_result()->fetch_assoc();

if (!$proposal) {
    die("Proposal not found.");
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
  <h2><?= htmlspecialchars($proposal['title']) ?></h2>
  <p><?= nl2br(htmlspecialchars($proposal['description'])) ?></p>

  <?php if (getUserRole() === 'client'): ?>
    <a href="submit_offer.php?proposal_id=<?= $proposal['id'] ?>">Submit an Offer</a>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
