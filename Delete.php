<?php
require 'db.php';
 
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM transaction WHERE id = :id");
$stmt->execute([':id' => $id]);
 
header("Location: read.php");
?>