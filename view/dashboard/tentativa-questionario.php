<?php
require_once '../../model/VO/Questionario.php';
require_once '../../model/VO/Questao.php';
require_once '../../model/VO/Alternativa.php';

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../../");
    exit;
} else if (!isset($_SESSION['questionarios'])) {
    header("Location: ../../controller/ProfessorController.php?operacao=buscar_questionarios_listagem");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
        <title>Página Inicial | BAT Banco de questões</title>
    </head>

    <?php $questionario = $_SESSION['questionarios'][array_search($_GET['id'], array_map(fn(Questionario $q) => $q->getId(), $_SESSION['questionarios']))]; $_SESSION['questionario_selecionado'] = $questionario;?>

    <body class="container">
        <div class="container py-5">

            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="mb-2"><?=$questionario->getTitulo()?></h3>
                                <span class="badge bg-primary"><?=$questionario->getPontuacao()?> pontos</span>
                            </div>

                            <p class="text-muted"> Responda todas as questões abaixo.</p>

                            <!-- <div class="d-flex justify-content-between mb-2">
                                <small id="contador">0 de 5 respondidas</small>
                                <small id="percentual">0%</small>
                            </div>

                            <div class="progress">
                                <div id="progresso" class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div> -->
                        </div>
                    </div>

                    <form action="teste.php" method="POST" id="formQuestionario">
                        <input type="hidden" name="idQuestionario" value="<?=$questionario->getId()?>">

                        <div class="card shadow-sm mb-3">
                            <?php foreach ($questionario->getQuestoes() as $indice1 => $questao): ?>
                                <div class="card-body">

                                    <h5 class="mb-3"><?=$indice1 + 1?> . <?=$questao->getEnunciado()?></h5>

                                    <?php $letras = range('A', 'Z'); foreach($questao->getAlternativas() as $indice2 => $alternativa): ?>
                                        <div class="form-check mb-2">
                                            <input type="hidden" name="questao_<?=$questao->getId()?>" value="<?=$questao->getId()?>">
                                            
                                            <input class="form-check-input" type="radio" name="alternativa_<?=$questao->getId()?>" value="<?=$alternativa->getId()?>" id="alternativa_<?=$questao->getId()?>" required>
                                            
                                            <label class="form-check-label" for="alternativa_<?=$questao->getId()?>"><?=$letras[$indice2]?>) <?=$alternativa->getDescricao()?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="card shadow-sm">
                            <div class="card-body">

                                <div class="alert alert-info">
                                    Confira suas respostas antes de finalizar.
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    Finalizar questionário
                                </button>

                            </div>
                        </div>

                    </form>

                    <div id="resultado" class="mt-4"></div>

                </div>
            </div>
        </div>

        <a href="./" class="btn btn-secondary">Voltar</a>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>