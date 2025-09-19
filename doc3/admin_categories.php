<?php
require 'db.php';
require 'includes/auth.php';



if (getUserRole() !== 'fiverr_administrator') {
    die("Access denied!");
}

// Handle add category
if (isset($_POST['add_category'])) {
    $name = trim($_POST['category_name']);
    if ($name) {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
    }
}

// Handle add subcategory
if (isset($_POST['add_subcategory'])) {
    $name = trim($_POST['subcategory_name']);
    $category_id = (int) $_POST['category_id'];
    if ($name && $category_id > 0) {
        $stmt = $conn->prepare("INSERT INTO subcategories (category_id, name) VALUES (?, ?)");
        $stmt->bind_param("is", $category_id, $name);
        $stmt->execute();
    }
}

// Fetch categories + subcategories
$cats = $conn->query("SELECT * FROM categories");
$subcats = $conn->query("SELECT * FROM subcategories ORDER BY category_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
 <a href="index.php" class="btn btn-outline-secondary mb-3">&larr; Back to Dashboard</a>
<body class="p-4">
    <div class="container">
        <h2 class="mb-4">Manage Categories & Subcategories</h2>

        <!-- Add Category -->
        <form method="post" class="mb-3 form-inline">
            <input type="text" name="category_name" placeholder="New Category" class="form-control mr-2" required>
            <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
        </form>

        <!-- Add Subcategory -->
        <form method="post" class="mb-4 form-inline">
            <select name="category_id" class="form-control mr-2" required>
                <option value="">Select Category</option>
                <?php while ($c = $cats->fetch_assoc()): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <input type="text" name="subcategory_name" placeholder="New Subcategory" class="form-control mr-2" required>
            <button type="submit" name="add_subcategory" class="btn btn-secondary">Add Subcategory</button>
        </form>

        <h4>Existing Categories & Subcategories</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Subcategories</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch categories again for table
                $cats_table = $conn->query("SELECT * FROM categories");
                while ($c = $cats_table->fetch_assoc()):
                ?>
                <tr>
                    <td><?= htmlspecialchars($c['name']) ?></td>
                    <td>
                        <?php
                        $stmt = $conn->prepare("SELECT name FROM subcategories WHERE category_id = ?");
                        $stmt->bind_param("i", $c['id']);
                        $stmt->execute();
                        $res = $stmt->get_result();
                        $subs = [];
                        while ($s = $res->fetch_assoc()) {
                            $subs[] = htmlspecialchars($s['name']);
                        }
                        echo implode(", ", $subs) ?: "—";
                        ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
