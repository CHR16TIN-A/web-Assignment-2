<?php
include_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM students ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>