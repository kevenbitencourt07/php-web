<?php
    // Inclui o arquivo de conexão
    include "conexao.php";

    // Consulta todos os departamentos
    $sql = "SELECT * FROM clientes";

    // Executa a consulta
    $resultado = $conexao->query($sql)
?>


<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Aprendendo PHP kkk</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <h1>Conexão com MySQL</h1>
            <p>Trazendo dados do banco de dados SQL</p>
        </header>
    
        <main>
            <div class="card">
                <h2>Tabela da empresa</h2>

                <table align="center" border="1" style="margin: 0 auto";>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Quantidade de compras</th>
                    </tr>

                    <?php
                        // Percorre os departamentos encontrados
                        while ($clientes = $resultado->fetch_assoc()) {
                    ?>

                    <tr>
                        <th><?= $clientes["id"]; ?></th>
                        <th><?= $clientes["nome"]; ?></th>
                        <th><?= $clientes["qnt_compras"]; ?></th>
                    </tr>
                    <?php
                        }
                    ?>
                </table>
            </div>

            <div class="card">
                <h2>Navegação</h2>
                <a href="index.php">Ir para página Departamentos</a>
                <br>
                <a href="funcionarios.php">Ir para página Funcionários</a>
                <br>
                <a href="vendas.php">Ir para página Vendas</a>
            </div>
        </main>
    </body>
</html>