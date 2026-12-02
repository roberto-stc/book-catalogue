<?php
session_start();
if (!isset($_SESSION['username'])) {
    
header("Location: login.php");
    
exit;
}
// personal note: to connect to the database
require 'db.php';
// personal note: to load Twig
require 'twig.php';
// personal note: to get all the books from the database
// and how many copies are available (copies minus the ones borrowed right now)
$result = $pdo->query("SELECT books.*,
    
books.copies - (SELECT COUNT(*) FROM loans WHERE loans.book_id = books.id AND loans.returned_date IS NULL) AS available
    
FROM books ORDER BY title");
$books = $result->fetchAll();
echo $twig->render('index.twig', ['books' => $books]);
