<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';
require 'twig.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id == false) {
    header("Location: index.php");
    exit;
}

$message = "";
$sql = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE book_id = ? AND returned_date IS NULL");
$sql->execute([$id]);
$onLoan = $sql->fetchColumn();
if (isset($_POST['title'])) {

    $title = trim(strip_tags($_POST['title']));
    $author = trim(strip_tags($_POST['author']));
    $genre = trim(strip_tags($_POST['genre']));
    $year = filter_input(INPUT_POST, 'year', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => 2100]]);
    $copies = filter_input(INPUT_POST, 'copies', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
    $shelf = trim(strip_tags($_POST['shelf']));

    if ($title == "" || $author == "" || $genre == "" || $shelf == "") {
        $message = "Please fill in all the boxes.";
    } elseif ($year == false) {
        $message = "The year must be a number between 1000 and 2100.";
    } elseif ($copies == false) {
        $message = "The copies must be a number between 1 and 100.";
    } elseif ($copies < $onLoan) {
        $message = "There are " . $onLoan . " copies on loan, so copies cannot be less than that.";
    } elseif (strlen($title) > 200 || strlen($author) > 150 || strlen($genre) > 50 || strlen($shelf) > 20) {
        $message = "Some of the text is too long.";
    } else {
        $sql = $pdo->prepare("UPDATE books SET title = ?, author = ?, genre = ?, year = ?, copies = ?, shelf = ? WHERE id = ?");
        $sql->execute([$title, $author, $genre, $year, $copies, $shelf, $id]);
        header("Location: index.php");
        exit;
    }
}
$sql = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$sql->execute([$id]);
$book = $sql->fetch();
if (!$book) {
    header("Location: index.php");
    exit;
}

echo $twig->render('edit.twig', ['book' => $book, 'message' => $message, 'onLoan' => $onLoan]);
