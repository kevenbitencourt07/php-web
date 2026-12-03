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
            <h1>Aprendendo PHP</h1>
            <p>Trabalhando com FOR e ARRAY</p>
        </header>

        <main>
            <div class="card">
                <h2>Navegação</h2>
                <a href="sobre.php">Ir para Sobre</a>
            </div>

            <div class="card">
                <h2>Exemplo 1: Contagem de números</h2>

                <?php
                    // Inicia o contador com valor 1
                    // Verifica se o contador é menor ou igual a 5
                    // Aumenta o contador em 1 a cada repetição
                    for ($i = 1; $i <= 5; $i++) {

                        // Exibe o número atual do contador
                        echo "Número: " . $i . "<br>";
                    }
                ?>
            </div>

            <div class="card">
                <h2>Exemplo 2: Lista de alunos</h2>

                <?php
                    // Cria um array com nomes de alunos (4 alunos)
                    $alunos = ["Gabryel", "Catharina", "Erick", "Camilla"];
                ?>

                <ul>
                    <?php
                        for ($i = 0; $i < 4; $i++) {

                        // Exibe cada aluno como um item da lista
                        echo "<li>" . $alunos[$i] . "</li>";

                        }
                    ?>
                </ul>
            </div>

            <div class="card">
                <h2>Exibindo frutas</h2>

                <?php
                    $frutas = [
                        "Maçã", "Banana", "Uva", "Laranja", "Morango",
                        "Abacaxi", "Melancia", "Mamão", "Manga", "Pera",
                        "Kiwi", "Limão", "Melão", "Acerola", "Goiaba",
                        "Jabuticaba", "Ameixa"
                    ];
                ?>

                <ul>
                    <?php
                        for ($i = 0; $i < count($frutas); $i++) {

                        echo "<li>" . $frutas[$i] . "</li>";

                        }
                    ?>
                </ul>
            </div>

        </main>

    </body>
</html>