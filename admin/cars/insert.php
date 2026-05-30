<?php
require_once '../../_conn/connect.php';

$post = filter_input_array(INPUT_POST, FILTER_DEFAULT);

if ($post) {
    $name = $post['name'];
    $placa = $post['placa'];

    $sql = "INSERT INTO cars (name, placa) VALUES (:name, :placa)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':placa', $placa);

    if ($stmt->execute()) {
        header("Location: form.php?inserted=true");
        exit();
    } else {
        echo "Erro ao Cadastrar o produto.";
    }
}


?>