<?php
require_once '../php/auth.php';
require_admin();

// Verwijderen mag alleen via het formulier in het adminpaneel.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header("Location: admin_products.php");
    exit;
}
verify_csrf();

require_once '../php/db.php';

$id = intval($_POST['id']);

$stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

header("Location: admin_products.php");
exit;
