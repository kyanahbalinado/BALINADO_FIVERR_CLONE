<?php
// navbar.php
require_once 'includes/auth.php';
$userRole = getUserRole();
?>

<?php if (basename($_SERVER['PHP_SELF']) === 'proposals.php'): 
// Fetch subcategories for filter
$subcatsRes = $conn->query("
    SELECT s.id, s.name, c.name AS cat_name
    FROM subcategories s
    JOIN categories c ON s.category_id = c.id
    ORDER BY c.name, s.name
");
?>
<div class="container mt-3 mb-4">
  <form method="get" class="form-inline">
    <label class="mr-2 font-weight-bold">Filter by Subcategory:</label>
    <select name="subcategory_id" class="form-control mr-2">
      <option value="0">All Subcategories</option>
      <?php while ($s = $subcatsRes->fetch_assoc()): ?>
        <option value="<?= $s['id'] ?>" <?= (isset($_GET['subcategory_id']) && $_GET['subcategory_id'] == $s['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($s['cat_name'] . ' → ' . $s['name']) ?>
        </option>
      <?php endwhile; ?>
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
  </form>
</div>
<?php endif; ?>
