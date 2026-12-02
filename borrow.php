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

// personal note: get the book and how many copies are available
$sql = $pdo->prepare("SELECT books.*,
books.copies - (SELECT COUNT(*) FROM loans WHERE loans.book_id = books.id AND loans.returned_date IS NULL) AS available
FROM books WHERE id = ?");
$sql->execute([$id]);
$book = $sql->fetch();
if (!$book) {
    header("Location: index.php");
    exit;
}

// personal note: the form starts with today's date, and a return date 2 weeks from today
$message = "";
$name = "";
$contact = "";
$borrowDate = date('Y-m-d');
$dueDate = date('Y-m-d', strtotime('+14 days'));
if (isset($_POST['name'])) {
    $name = trim(strip_tags($_POST['name']));
    $contact = trim(strip_tags($_POST['contact']));
    $borrowDate = trim($_POST['borrow_date']);
    $dueDate = trim($_POST['due_date']);

    if ($name == "" || $contact == "") {
        $message = "Please fill in the name and the phone or email.";
    } elseif (strlen($name) > 100 || strlen($contact) > 150) {
        $message = "Some of the text is too long.";
    } elseif (strtotime($borrowDate) == false || strtotime($dueDate) == false) {
        $message = "Please choose both dates.";
    } elseif (strtotime($dueDate) < strtotime($borrowDate)) {
        $message = "The return date cannot be before the borrow date.";
    } elseif ($book['available'] < 1) {
        $message = "There are no copies of this book left to lend.";
    } else {
        $sql = $pdo->prepare("INSERT INTO loans (book_id, borrower_name, borrower_contact, borrow_date, due_date) VALUES (?, ?, ?, ?, ?)");
        $sql->execute([$id, $name, $contact, date('Y-m-d', strtotime($borrowDate)), date('Y-m-d', strtotime($dueDate))]);
        header("Location: index.php");
        exit;
    }
}

echo $twig->render('borrow.twig', [
    'book' => $book,
    'message' => $message,
    'name' => $name,
    'contact' => $contact,
    'borrowDate' => $borrowDate,
    'dueDate' => $dueDate
]);
