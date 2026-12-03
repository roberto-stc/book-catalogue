<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

require 'db.php';
require 'twig.php';
$message = "";
$username = "";

if (isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $captcha = filter_input(INPUT_POST, 'captcha', FILTER_VALIDATE_INT);
    $sql = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $sql->execute([$username]);
    $user = $sql->fetch();
    if (!isset($_SESSION['captcha_answer']) || $captcha !== $_SESSION['captcha_answer']) {
        $message = "Wrong answer to the maths question.";
    } elseif ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit;
    } else {
        $message = "Wrong username or password.";
    }
}

$num1 = rand(1, 10);
$num2 = rand(1, 10);
$_SESSION['captcha_answer'] = $num1 + $num2;
echo $twig->render('login.twig', ['message' => $message, 'num1' => $num1, 'num2' => $num2, 'username' => $username]);
