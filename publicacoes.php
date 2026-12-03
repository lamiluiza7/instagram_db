
<?php

require "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_usuario = $_POST["id_usuario"];
    $legenda = $_POST["legenda"];
    $imagem_url = $_POST["imagem_url"];

    $sql = "INSERT INTO publicacoes (id_usuario, legenda, imagem_url)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_usuario, $legenda, $imagem_url]);

    echo "Publicação cadastrada com sucesso!";
}

?>
