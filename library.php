<?php
// personal note: the public website, so there is NO login check here
require 'db.php';
require 'twig.php';

// personal note: what the visitor typed in the search box (empty if nothing)
$search = '';
if (isset($_GET['search'])) {
    $search = trim(strip_tags($_GET['search']));
}
if (strlen($search) > 100) {
    $search = '';
}
$sql = "SELECT books.*,
    
books.copies - (SELECT COUNT(*) FROM loans WHERE loans.book_id = books.id AND loans.returned_date IS NULL) AS available
    
FROM books";
$values = [];
if ($search != '') {
    $sql = $sql . " WHERE title LIKE ? OR author LIKE ?";
    $values[] = "%" . $search . "%";
    $values[] = "%" . $search . "%";
}

$sql = $sql . " ORDER BY title";
$query = $pdo->prepare($sql);
$query->execute($values);
$books = $query->fetchAll();
echo $twig->render('library.twig', ['books' => $books, 'search' => $search]);
