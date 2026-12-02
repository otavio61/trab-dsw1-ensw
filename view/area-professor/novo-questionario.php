<?php 
    session_start(); 

    if(!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] != 1 || empty($_SESSION['materias'])) {
        header("Location: ../dashboard/");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <title>Novo Questionário | BAT Banco de questões</title>
    </head>

    <body>
        <div class="container align-content-stretch mt-3">
            <h1>Banco BAT</h1>

            <form action="../../controller/ProfessorController.php" method="POST">
                <div class="form-field mb-3">
                    <label for="tituloId" class="form-label">Titulo:</label>
                    <input type="text" class="form-control" name="titulo" id="tituloId" required>
                </div>

                <div class="form-field mb-3">
                    <label for="quantidadeQuestoesId" class="form-label">Quantidade de questões:</label>
                    <input type="number" step="1" min="1" class="form-control" name="quantidadeQuestoes" id="quantidadeQuestoesId" required>
                </div>

                <div class="form-field mb-3">
                    <label for="materiaId" class="form-label">Materia:</label>

                    <select name="materia" id="materiaId">
                        <?php foreach ($_SESSION['materias'] as $materia): ?>
                            <option value=<?= $materia['id']?>><?= $materia['nome']?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3 mt-3">
                    <button type="submit" name="operacao" value="cadastrar_questionario" class="btn btn-primary">Cadastrar</button>
                    <a href="../dashboard/"><button type="button" class="btn btn-secondary">Voltar</button></a>
                </div>
            </form>

            <?php if(isset($_SESSION['status_cadastro_questionario'])): ?>
                <div class="form-field mb-3">
                    <p><?= $_SESSION['status_cadastro_questionario'] ? '<i style="color: green">Questionario criado com sucesso!</i>' : '<i style="color: red">Falha ao criar o questionario</i>'?></p>
                </div>
            <?php unset($_SESSION['status_cadastro_questionario']); endif; ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>