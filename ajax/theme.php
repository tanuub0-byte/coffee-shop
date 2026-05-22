<?php
require_once '../config.php';

$theme = $_POST['theme'] ?? 'light';
$_SESSION['theme'] = $theme;

echo json_encode(['success' => true]);
?>
