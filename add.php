<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';
require 'twig.php';
$message = "";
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
    } elseif (strlen($title) > 200 || strlen($author) > 150 || strlen($genre) > 50 || strlen($shelf) > 20) {
        $message = "Some of the text is too long.";
    } else {
        $sql = $pdo->prepare("INSERT INTO books (title, author, genre, year, copies, shelf) VALUES (?, ?, ?, ?, ?, ?)");
        $sql->execute([$title, $author, $genre, $year, $copies, $shelf]);
        header("Location: index.php");
        exit;
    }
}
echo $twig->render('add.twig', ['message' => $message]);
