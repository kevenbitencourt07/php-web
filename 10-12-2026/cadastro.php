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
            <p>Cadastrando dados no banco de dados SQL</p>
        </header>

        <main>
            <div class="card">
                <h1>Cadastro de Vendas</h1>

                <form action="dados-cadastro.php" method="post">
                   <label for="cliente">Cliente: </label><br>
                   <input type="text" name="cliente" /><br><br>

                    <label for="produto">Produto: </label><br>
                    <input type="text" name="produto" /><br><br>

                    <label for="quantidade">Quantidade: </label><br>
                    <input type="text" name="quantidade" /><br><br>

                    <label for="valor">Valor: </label><br>
                    <input type="text" name="valor" /><br><br>

                    <input type="submit" value="Cadastrar">
                </form>
            </div>

            <div class="card">
                <h2>Navegação</h2>
                <a href="vendas.php">Ir para página Vendas</a>
            </div>
        </main>
    </body>
</html>