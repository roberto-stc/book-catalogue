<?php
session_start();
if (!isset($_SESSION['username'])) {
    
header("Location: login.php");
    
exit;
}
require 'db.php';
require 'twig.php';
// personal note: JOIN gets the book title for each loan. These are the books that are still out
$result = $pdo->query("SELECT loans.*, books.title FROM loans
    
JOIN books ON books.id = loans.book_id
    
WHERE loans.returned_date IS NULL
    
ORDER BY loans.due_date");
$loans = $result->fetchAll();
// personal note: the last 20 books that came back
$result = $pdo->query("SELECT loans.*, books.title FROM loans
    
JOIN books ON books.id = loans.book_id
    
WHERE loans.returned_date IS NOT NULL
    
ORDER BY loans.returned_date DESC LIMIT 20");
$returned = $result->fetchAll();
echo $twig->render('loans.twig', ['loans' => $loans, 'returned' => $returned]);
