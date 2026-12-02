<?php 
    require_once '../../model/VO/Questionario.php';

    session_start(); 

    if(!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] != 1 || empty($_SESSION['questionarios']) || !isset($_GET['id'])) {
        header("Location: questoes.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <title>Editar Questões | BAT Banco de questões</title>
    </head>

    <body>
        <div class="container align-content-stretch mt-3">
            <h1>Banco BAT</h1>

            <?php $questionario = $_SESSION['questionarios'][array_search($_GET['id'], array_map(fn(Questionario $q) => $q->getId(), $_SESSION['questionarios']))];?>

            <form action="../../controller/ProfessorController.php" method="POST">
                <div class="form-field mb-3">
                    <label for="tituloId" class="form-label">Titulo:</label>
                    <input type="text" class="form-control" name="titulo" value="<?=$questionario->getTitulo()?>" id="tituloId" required>
                </div>

                <div class="mb-3 mt-3">
                    <input type="hidden" class="form-control" name="questionarioId" value="<?=$questionario->getId()?>" id="questionarioId" required>
                    <button type="submit" name="operacao" value="editar_questionario" class="btn btn-primary">Editar</button>
                    <a href="questionarios.php"><button type="button" class="btn btn-secondary">Voltar</button></a>
                </div>
            </form>

            <?php if(isset($_SESSION['status_exclusao_questao'])): ?>
                <div class="form-field mb-3">
                    <p><?= $_SESSION['status_exclusao_questao'] ? '<i style="color: green">Questão excluida com sucesso!</i>' : '<i style="color: red">Falha ao excluir a questão</i>'?></p>
                </div>
            <?php unset($_SESSION['status_exclusao_questao']); endif; ?>

            <hr>
            
            <h1>Questões</h1>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>