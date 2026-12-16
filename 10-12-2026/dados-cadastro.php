<?php
    include "conexao.php";

    // Recebe os dados do formulário
    $cliente = $_POST["cliente"];
    $produto = $_POST["produto"];
    $quantidade = $_POST["quantidade"];
    $valor = $_POST["valor"];

    // Insere os dados na tabela de vendas
    $sql = "INSERT INTO vendas (cliente, produto, quantidade, valor)
            VALUES ('$cliente', '$produto', '$quantidade', '$valor')";

    // Executa o cadastro
    $conexao->query($sql);

    // Redireciona para a página de vendas
    header("Location: cadastro.php")
?>