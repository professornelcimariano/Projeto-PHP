<?php
session_start();
require_once '../_conn/connect.php';
$post = filter_input_array(INPUT_POST, FILTER_DEFAULT);
// var_dump($post);

$email = $post['email'];
$password = MD5($post['pass']);

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND pass = :pass");
$stmt->bindParam(':email', $email);
$stmt->bindParam(':pass', $password);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    header("Location: home.php");
    exit();
} else {
    unset($_SESSION['user_id']);
    unset($_SESSION['user_email']);
    echo "Email ou senha incorretos.";
}
?>