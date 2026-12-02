<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Página Info</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <h1>Black Friday</h1>
            <p>Ofetas de produtos eletrônicos</p>
        </header>

        <nav>
            <a href="#inicio">Início</a>
            <a href="#sobre">Sobre</a>
            <a href="#servicos">Serviços</a>
            <a href="#contato">Contato</a>
        </nav>

        <main>
            <div class="card">
                <h2>Produtos Disponíveis</h2>

                <?php
                    // Cria uma array com os nomes dos produtos
                    $produtos = ["Notebook", "Smartphone", "Tablet", "Fones de ouvido"];
                    //               0             1           2             3
                ?>

                <!-- <?= $produtos[2] ?> -->

                <table border="1" width="100%">
                    <tr>
                        <th>ID</th>
                        <th>Produtos</th>
                    </tr>
                    <tr align="center">
                        <td>1</td>
                        <td><?= $produtos[0] ?></td>
                    </tr>
                    <tr align="center">
                        <td>2</td>
                        <td><?= $produtos[1] ?></td>
                    </tr>
                    <tr align="center">
                        <td>3</td>
                        <td><?= $produtos[2] ?></td>
                    </tr>
                    <tr align="center">
                        <td>4</td>
                        <td><?= $produtos[3] ?></td>
                    </tr>
                </table>
            </div>

            <div class="card">
                <h2>Produtos em promoção</h2>

                <?php
                    // Array com os nomes dos produtos
                    $produtosGeral = ["Notebook", "Smartphone", "Tablet"];

                    // Verifica se o notebook está no array
                    if (in_array("Notebook", $produtosGeral)) {
                        $mensagem = "Notebook está disponível na Black Friday!";
                    } else {
                        $mensagem = "Produto indisponível";
                    }
                ?>

                <p><strong>Estoque: </strong> <?= $mensagem ?></p>
            </div>
        </main>
        
        <footer>
            <p>&copy; 2026 - Minha Página</p>
            <p>Todos os direitos reservados.</p>
            <p>Desenvolvido por <a href="#">Seu Nome</a></p>
        </footer>

    </body>
</html>