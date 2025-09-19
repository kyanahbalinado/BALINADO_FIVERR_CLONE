<?php
require 'db.php';

$category_id = (int) ($_GET['category_id'] ?? 0);
$result = $conn->prepare("SELECT id, name FROM subcategories WHERE category_id = ? ORDER BY name");
$result->bind_param("i", $category_id);
$result->execute();
$res = $result->get_result();

$subs = [];
while ($row = $res->fetch_assoc()) {
    $subs[] = $row;
}

header('Content-Type: application/json');
echo json_encode($subs);
