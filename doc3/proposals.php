<?php
require_once 'db.php';
require_once 'includes/auth.php';

$userRole = getUserRole();

// Handle deletion BEFORE fetching proposals
if ($userRole === 'fiverr_administrator' && isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];
    $conn->query("DELETE FROM offers WHERE proposal_id = $deleteId");
    $conn->query("DELETE FROM proposals WHERE id = $deleteId");
    header("Location: proposals.php");
    exit;
}

// Get filters if set
$filterCat = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;
$filterSubcat = isset($_GET['subcategory_id']) ? (int) $_GET['subcategory_id'] : 0;

// Fetch proposals with optional filters
$sql = "
    SELECT p.id, p.title, p.description, p.created_at,
           u.username AS freelancer_username,
           c.name AS category_name,
           s.name AS subcategory_name
    FROM proposals p
    JOIN users u ON p.user_id = u.id
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    WHERE 1
";

if ($filterCat > 0) {
    $sql .= " AND p.category_id = $filterCat";
}

if ($filterSubcat > 0) {
    $sql .= " AND p.subcategory_id = $filterSubcat";
}

$sql .= " ORDER BY p.created_at DESC";
$res = $conn->query($sql);

// Fetch all categories and subcategories for filter dropdowns
$categoriesRes = $conn->query("SELECT * FROM categories ORDER BY name");
$subcategoriesRes = $conn->query("SELECT * FROM subcategories ORDER BY name");
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Welcome to Fiverr Clone</h2>
        <p class="mb-0">Logged in as: <?= htmlspecialchars($_SESSION['role'] ?? 'Guest') ?></p>
    </div>

    <!-- Filter Form -->
    <form method="get" class="form-inline mb-3">
        <label class="mr-2">Category:</label>
        <select name="category_id" class="form-control mr-3">
            <option value="0">All</option>
            <?php while ($cat = $categoriesRes->fetch_assoc()): ?>
                <option value="<?= $cat['id'] ?>" <?= $filterCat == $cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label class="mr-2">Subcategory:</label>
        <select name="subcategory_id" class="form-control mr-3">
            <option value="0">All</option>
            <?php while ($sub = $subcategoriesRes->fetch_assoc()): ?>
                <option value="<?= $sub['id'] ?>" <?= $filterSubcat == $sub['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($sub['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </form>

    <div class="mb-4">
        <?php if (in_array($userRole, ['freelancer', 'fiverr_administrator'])): ?>
            <a href="create_proposal.php" class="btn btn-primary mr-2">Create Proposal</a>
        <?php endif; ?>
        <?php if ($userRole === 'fiverr_administrator'): ?>
            <a href="admin_categories.php" class="btn btn-warning">Manage Categories</a>
        <?php endif; ?>
    </div>

    <h3>All Proposals <?= ($filterCat || $filterSubcat) ? "(Filtered)" : "" ?></h3>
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

                        <!-- Show users who submitted offers -->
                        <?php
                        $offersRes = $conn->query("
                            SELECT o.amount, o.message, u.username
                            FROM offers o
                            JOIN users u ON o.client_id = u.id
                            WHERE o.proposal_id = " . (int)$row['id']
                        );
                        if ($offersRes->num_rows > 0):
                        ?>
                            <div class="mt-2">
                                <strong>Offers Submitted:</strong>
                                <ul class="list-unstyled mb-0">
                                    <?php while ($offer = $offersRes->fetch_assoc()): ?>
                                        <li>
                                            <span class="font-weight-bold"><?= htmlspecialchars($offer['username']) ?></span> 
                                            offered $<?= number_format($offer['amount'], 2) ?> 
                                            <em>(<?= htmlspecialchars($offer['message']) ?>)</em>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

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
