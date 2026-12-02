<?php
session_start();
if (!isset($_SESSION['username'])) {
    
header("Location: login.php");
    
exit;
}
require 'db.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id == false) {
    
header("Location: loans.php");
    
exit;
}
// personal note: give the loan today's date as the returned date, so the copy is available again
$sql = $pdo->prepare("UPDATE loans SET returned_date = ? WHERE id = ? AND returned_date IS NULL");
$sql->execute([date('Y-m-d'), $id]);
header("Location: loans.php");
exit;
