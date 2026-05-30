<?php
require_once '../../_conn/connect.php';
$post = filter_input_array(INPUT_POST, FILTER_DEFAULT);
if ($post) {
    $id = $post['id'];
    $name = $post['name'];
    $placa = $post['placa'];

    $sql = "UPDATE cars SET name = :name, placa = :placa WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':placa', $placa);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        header("Location: edit.php?id=$id&updated=true");
        exit();
    } else {
        echo "Erro ao Editar o produto.";
    }
}