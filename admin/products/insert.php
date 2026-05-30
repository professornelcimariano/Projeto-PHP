<?php
require_once '../../_conn/connect.php';

$post = filter_input_array(INPUT_POST);
if (isset($_FILES['image'])) {
    $post['image'] = $_FILES['image'];
}
var_dump($post);
if($post['image']) {
    $uploadDir = '../../uploads/';
    $fileName = basename($_FILES['image']['name']);
    $uploadFile = $uploadDir . $fileName;
    move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile);
    $post['image'] = $fileName;
} else {
    unset($post['image']);
}

$table = 'products';
$fields = [];
$placeholders = [];
foreach ($post as $key => $value) {
    $fields[] = $key;
    $placeholders[] = ':' . $key;
}
$sql = "INSERT INTO " . $table. " (" . implode(", ", $fields) . ") VALUES (" . implode(", ", $placeholders) . ")";
$stmt = $pdo->prepare($sql);
foreach ($post as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->execute();
if ($stmt->rowCount()) {
    header('LOCATION: form.php?inserted=True'); 
    exit;
} else {
    header('LOCATION: form.php?errorinsert=True'); 
    exit;
}



/*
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
*/

?>