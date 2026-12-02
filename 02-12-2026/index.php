<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Curso PHP</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <h1>Aprendendo PHP</h1>
            <p>Trabalhando com condições IF e ELSE</p>
        </header>

        <nav>
            <a href="#inicio">Início</a>
            <a href="#sobre">Sobre</a>
            <a href="#servicos">Serviços</a>
            <a href="#contato">Contato</a>
        </nav>

        <main>
            <div class="card">
                <h2>Verificando a aprovação do aluno</h2>

                <?php
                    $nota = 8;

                    // Verifica se o aluno foi aprovado
                    if ($nota >= 8) {
                        $resultado = "Aprovado";
                    } else {
                        $resultado = "Reprovado";
                    }
                ?>

                <p><strong>Nota do aluno: </strong> <?= $nota ?></p>
                <p><strong>Resultado: </strong> <?= $resultado ?></p>

                <hr>
                <br>

                <p>Agora vamos trabalhar com IF e ARRAY!</p>
                <a href="info.php">Ir para o próximo exemplo</a>
            </div>
        </main>

        <footer>
            <p>&copy; 2026 - Minha Página</p>
            <p>Todos os direitos reservados.</p>
            <p>Desenvolvido por <a href="#">Seu Nome</a></p>
        </footer>
        
    </body>
</html>