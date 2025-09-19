<?php
require 'db.php';
require 'includes/auth.php';

if (!in_array(getUserRole(), ['freelancer', 'fiverr_administrator'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = (int) $_POST['category_id'];
    $subcategory_id = (int) $_POST['subcategory_id'];

    if ($title && $description) {
        $stmt = $conn->prepare("INSERT INTO proposals (title, description, user_id, category_id, subcategory_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiii", $title, $description, $_SESSION['user_id'], $category_id, $subcategory_id);
        $stmt->execute();
        header("Location: proposals.php");
        exit;
    } else {
        $error = "All fields are required.";
    }
}

// Fetch categories/subcategories
$categories = $conn->query("SELECT * FROM categories");
$subcategories = $conn->query("SELECT * FROM subcategories ORDER BY category_id");
?>
<?php include 'navbar.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'navbar.php'; ?>
 <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="style.css">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4">Create Proposal</h3>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="form-group">
                            <label>Title:</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Description:</label>
                            <textarea name="description" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Category:</label>
                            <select name="category_id" class="form-control" required>
                                <?php while ($c = $categories->fetch_assoc()): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Subcategory:</label>
                            <select name="subcategory_id" class="form-control">
                                <option value="">None</option>
                                <?php while ($s = $subcategories->fetch_assoc()): ?>
                                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Submit Proposal</button>
                        <a href="index.php" class="btn btn-secondary mt-3 ml-2">Back to Home</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Optional Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
