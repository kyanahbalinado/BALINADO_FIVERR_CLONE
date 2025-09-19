<?php
require_once 'db.php';
require_once 'includes/auth.php';

$userRole = getUserRole();

// Handle deletion BEFORE output
if ($userRole === 'fiverr_administrator' && isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];

    // Delete offers first (to avoid foreign key issues)
    $conn->query("DELETE FROM offers WHERE proposal_id = $deleteId");

    // Delete the proposal
    $conn->query("DELETE FROM proposals WHERE id = $deleteId");

    // Redirect to the same page
    header("Location: proposals.php");
    exit;
}

// Fetch proposals
$sql = "
    SELECT p.id, p.title, p.description, p.created_at,
           u.username AS freelancer_username,
           c.name AS category_name,
           s.name AS subcategory_name
    FROM proposals p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    ORDER BY p.created_at DESC
";
$res = $conn->query($sql);
?>

<?php include 'includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Welcome to Fiverr Clone</h2>
        <p class="mb-0">Logged in as: <?= htmlspecialchars($_SESSION['role'] ?? 'Guest') ?></p>
    </div>

    <div class="mb-4">
        <?php if (in_array($userRole, ['freelancer', 'fiverr_administrator'])): ?>
            <a href="create_proposal.php" class="btn btn-primary mr-2">Create Proposal</a>
        <?php endif; ?>
        <?php if ($userRole === 'fiverr_administrator'): ?>
            <a href="admin_categories.php" class="btn btn-warning">Manage Categories</a>
        <?php endif; ?>
    </div>

    <h3>All Proposals</h3>
    <div class="row">
        <?php while ($row = $res->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($row['title']) ?></h5>
                        <p class="card-text flex-grow-1"><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                        <p class="mb-1"><strong>Freelancer:</strong> <?= htmlspecialchars($row['freelancer_username']) ?></p>
                        <p class="mb-1">
                            <strong>Category:</strong> <?= htmlspecialchars($row['category_name'] ?? 'Uncategorized') ?> 
                            → <strong>Subcategory:</strong> <?= htmlspecialchars($row['subcategory_name'] ?? 'N/A') ?>
                        </p>
                        <p class="text-muted"><small>Posted on <?= $row['created_at'] ?></small></p>

                        <div class="mt-auto">
                            <?php
                            if (in_array($userRole, ['client', 'fiverr_administrator'])):
                                $stmt = $conn->prepare("SELECT id FROM offers WHERE proposal_id = ? AND client_id = ?");
                                $stmt->bind_param("ii", $row['id'], $_SESSION['user_id']);
                                $stmt->execute();
                                $check = $stmt->get_result();
                            ?>
                                <?php if ($check->num_rows === 0): ?>
                                    <a href="submit_offer.php?proposal_id=<?= $row['id'] ?>" class="btn btn-success btn-sm mr-2">Submit Offer</a>
                                <?php else: ?>
                                    <span class="text-muted">Offer already submitted</span>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if ($userRole === 'fiverr_administrator'): ?>
                                <a href="?delete=<?= $row['id'] ?>" 
                                   onclick="return confirm('Are you sure you want to delete this proposal?');" 
                                   class="btn btn-danger btn-sm mt-2">
                                    Delete
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
