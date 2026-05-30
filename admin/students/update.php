<?php
require_once '../../_conn/connect.php';
$post = filter_input_array(INPUT_POST, FILTER_DEFAULT);
if ($post) {
    $id = $post['id'];
    $description = $post['description'];
    $price = $post['price'];

    $sql = "UPDATE products SET description = :description, price = :price WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        header("Location: edit.php?id=$id&updated=true");
        exit();
    } else {
        echo "Erro ao Editar o produto.";
    }
}