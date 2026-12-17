<?php
    // Inclui o arquivo de conexão
    include "./conexao/conexao.php";

    // Consulta todos os departamentos
    $sql = "SELECT * FROM colaboradores";

    // Executa a consulta
    $resultado = $conexao->query($sql)
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lista de Colaboradores</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">

    </head>
    <body class="bg-info">
        <main class="container">

            <div class="col-md-6">
                <div class="card shadow mt-5">
                    <div class="card-header bg-primary text-white">
                        <h4>Lista de Colaboradores</h4>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered table-striped" data-bs-theme="dark">
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Telefone</th>
                            </tr>

                            <?php
                                // Percorre os departamentos encontrados
                                while ($colaboradores = $resultado->fetch_assoc()) {
                            ?>

                            <tr>
                                <th><?= $colaboradores["id"]; ?></th>
                                <th><?= $colaboradores["nome"]; ?></th>
                                <th><?= $colaboradores["email"]; ?></th>
                                <th><?= $colaboradores["telefone"]; ?></th>
                            </tr>
                            <?php
                                }
                            ?>
                        </table>

                        <a href="index.php" class="btn-solid theme-success w-100">Cadastrar novo colaborador</a>
                    </div>

                </div>

            </div>
        </main>

        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    </body>
</html>