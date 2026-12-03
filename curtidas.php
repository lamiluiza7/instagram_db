<?php

require "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_usuario = $_POST["id_usuario"];
    $id_publicacao = $_POST["id_publicacao"];

    $sql = "INSERT INTO curtidas (id_usuario, id_publicacao)
            VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_usuario, $id_publicacao]);

    echo "Curtida realizada com sucesso!";
}

?>

