<?php
    // Inclui o arquivo de conexão
    include "conexao.php";

    // Consulta todos os departamentos
    $sql = "SELECT * FROM vendas";

    // Executa a consulta
    $resultado = $conexao->query($sql)
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Aprendendo PHP</title>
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
                        <th>Cliente</th>
                        <th>Produto</th>
                        <th>Quantidade</th>
                        <th>Valor</th>
                    </tr>

                    <?php
                        // Percorre os departamentos encontrados
                        while ($vendas = $resultado->fetch_assoc()) {
                    ?>

                    <tr>
                        <th><?= $vendas["id"]; ?></th>
                        <th><?= $vendas["cliente"]; ?></th>
                        <th><?= $vendas["produto"]; ?></th>
                        <th><?= $vendas["quantidade"]; ?></th>
                        <th>R$<?= $vendas["valor"]; ?></th>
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
                <a href="clientes.php">Ir para página Clientes</a>
                <br>
                <a href="cadastro.php">Ir para a página Cadastro</a>
            </div>
        </main>
    </body>
</html>