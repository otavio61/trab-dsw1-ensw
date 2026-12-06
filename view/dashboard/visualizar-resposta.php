<?php
require_once '../../model/VO/Questionario.php';
require_once '../../model/VO/Questao.php';
require_once '../../model/VO/Alternativa.php';

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../../");
    exit;
} else if (!isset($_SESSION['questionarios']) || !isset($_SESSION['respostas']) || !isset($_GET['idQuestionario']) || !isset($_GET['idTentativa'])) {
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

    <?php $questionario = $_SESSION['questionarios'][array_search($_GET['idQuestionario'], array_map(fn(Questionario $q) => $q->getId(), $_SESSION['questionarios']))];?>
    <?php $posicao = array_search($_GET['idTentativa'], array_map(fn($array) => $array['id'], $_SESSION['respostas']['tentativa_usuario']));?>
    <?php $tentativa = $_SESSION['respostas']['tentativa_usuario'][$posicao];?>
    <?php $acertos = 0;?>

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
                        </div>
                    </div>

                    
                    <input type="hidden" name="idQuestionario" value="<?=$questionario->getId()?>">
                    
                    <div class="card shadow-sm mb-3">
                        <?php foreach ($questionario->getQuestoes() as $indice1 => $questao):?>
                            <div class="card-body">
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-3"><?=$indice1 + 1?> . <?=$questao->getEnunciado()?></h5>
                                    <span class="badge bg-primary"><?=$questao->getValorQuestao()?> pontos</span>
                                </div>

                                <?php $letras = range('A', 'Z'); foreach($questao->getAlternativas() as $indice2 => $alternativa): $resposta = $_SESSION['respostas']["tentativa_questao_$posicao"][$indice1] ?>
                                <?php var_dump($resposta['resposta'])?>
                                    <div class="form-check mb-2">
                                        <input type="hidden" name="questao_<?=$questao->getId()?>" value="<?=$questao->getId()?>">
                                        
                                        <input class="form-check-input" type="radio" name="alternativa_<?=$questao->getId()?>" value="<?=$alternativa->getId()?>" id="alternativa_<?=$questao->getId()?>" <?= $resposta['resposta'] == $alternativa->getId() ? 'checked' : ''?> disabled>
                                        <?php if($resposta['resposta'] == $alternativa->getId()) $acertos++;?>
                                        <label class="form-check-label" for="alternativa_<?=$questao->getId()?>"><?=$letras[$indice2]?>) <?=$alternativa->getDescricao()?></label>
                                        
                                        <?=$alternativa->isRespostaCorreta() ? '<span class="text-success">✓</span>' : '<span class="text-danger">✕</span>'?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="alert alert-info"><?=$acertos?> acertos de <?=$questionario->getPontuacao()?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a href="lista-questionarios.php" class="btn btn-secondary">Voltar</a>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>