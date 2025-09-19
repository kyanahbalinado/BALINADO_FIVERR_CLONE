<?php
require 'db.php';
require 'includes/auth.php';

$userRole = getUserRole();
if (!in_array($userRole, ['client', 'fiverr_administrator'])) {
    header("Location: login.php");
    exit;
}

$proposal_id = (int)($_GET['proposal_id'] ?? 0);
if (!$proposal_id) header("Location: proposals.php");

$client_id = $_SESSION['user_id'];

// Check existing offer
$stmt = $conn->prepare("SELECT id FROM offers WHERE proposal_id = ? AND client_id = ?");
$stmt->bind_param("ii", $proposal_id, $client_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) $error = "You have already submitted an offer.";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
    $message = trim($_POST['message']);
    $amount = (float) $_POST['amount'];
    if ($message && $amount > 0) {
        $stmt = $conn->prepare("INSERT INTO offers (proposal_id, client_id, message, amount) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iisd", $proposal_id, $client_id, $message, $amount);
        if ($stmt->execute()) header("Location: proposals.php");
        else $error = "Failed to submit offer.";
    } else $error = "All fields are required.";
}
?>
<?php include 'navbar.php'; ?>
<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="style.css">


<div class="container mt-4">
  <h2>Submit Offer</h2>
  <?php if (!empty($error)) echo "<p class='text-danger'>" . htmlspecialchars($error) . "</p>"; ?>

  <form method="post">
    <label>Message:</label>
    <textarea name="message" class="form-control mb-2" required></textarea>

    <label>Offer Amount ($):</label>
    <input type="number" step="0.01" name="amount" class="form-control mb-2" required>

    <button type="submit" class="btn btn-success">Submit Offer</button>
  </form>
</div>
