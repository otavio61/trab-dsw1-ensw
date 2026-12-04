<?php 
    require_once '../../model/VO/Questionario.php';

    session_start(); 

    if(!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] != 1 || !isset($_SESSION['questionarios'])) {
        header("Location: ../../");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
        <title>Questionários | BAT Banco de questões</title>
    </head>

    <body>
        <div class="container">
            <h1>Questionário presentes no banco</h1>
            
            <div class="mb-3 mt-3">
                <a href="../dashboard/"><button type="button" class="btn btn-secondary">Voltar</button></a>
                <a href="../../controller/ProfessorController.php?operacao=buscar_materias_questionario"><button type="button" class="btn btn-primary">Novo questionário</button></a>
            </div>

            <?php if(isset($_SESSION['status_cadastro_questionario'])): ?>
                <div class="form-field mb-3">
                    <p><?= $_SESSION['status_cadastro_questionario'] ? '<i style="color: green">Questionário criado com sucesso!</i>' : '<i style="color: red">Falha ao criar o questionário</i>'?></p>
                </div>
            <?php unset($_SESSION['status_cadastro_questionario']); endif; ?>
            
            <?php if(isset($_SESSION['status_exclusao_questionario'])): ?>
                <div class="form-field mb-3">
                    <p><?= $_SESSION['status_exclusao_questionario'] ? '<i style="color: green">Questionário excluido com sucesso!</i>' : '<i style="color: red">Falha ao excluir a questionário</i>'?></p>
                </div>
            <?php unset($_SESSION['status_exclusao_questionario']); endif; ?>

            <?php if(!empty($_SESSION['questionarios'])): $letras = range('A', 'Z');?>
                <?php foreach($_SESSION['questionarios'] as $indice1 => $questionario): ?>
                    <div class="card mb-3 shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Questionário <?=$indice1 + 1?></strong>
                                <span class="text-muted small ms-2"><?=$questionario->getMateria()?> - ID: <?=$questionario->getId()?></span>
                            </div>

                            <span class="badge text-bg-primary"><?=$questionario->getPontuacao()?> pontos</span>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title mb-3"><?=$questionario->getTitulo()?></h5>
                        </div>

                        <div class="card-footer d-flex justify-content-end gap-2">
                            <a href="editar-questionario.php?id=<?=$questionario->getId()?>"><button class="btn btn-outline-primary btn-sm">Editar</button></a>
                            <!-- <a href="../../controller/ProfessorController.php?operacao=excluir_questionario&idQuestionario=<?=$questionario->getId()?>"><button class="btn btn-outline-danger btn-sm">Excluir</button></a> -->
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif;?>
        </div>
            
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>