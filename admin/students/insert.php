<?php
require_once '../../_conn/connect.php';

$post = filter_input_array(INPUT_POST, FILTER_DEFAULT);

if ($post) {
    $description = $post['description'];
    $price = $post['price'];

    $sql = "INSERT INTO products (description, price) VALUES (:description, :price)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);

    if ($stmt->execute()) {
        header("Location: form.php?inserted=true");
        exit();
    } else {
        echo "Erro ao Cadastrar o produto.";
    }
}


?>