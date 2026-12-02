<?php 
    require_once '../../model/VO/Questao.php';
    require_once '../../model/VO/Alternativa.php';

    session_start(); 

    if(!isset($_SESSION['id']) || $_SESSION['tipo_usuario'] != 1 || empty($_SESSION['questoes']) || !isset($_GET['id'])) {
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

            <?php $questao = $_SESSION['questoes'][array_search($_GET['id'], array_map(fn(Questao $q) => $q->getId(), $_SESSION['questoes']))];?>

            <form action="../../controller/ProfessorController.php" method="POST">
                <div class="form-field mb-3">
                    <label for="enunciadoId" class="form-label">Enunciado:</label>
                    <input type="text" class="form-control" name="enunciado" value="<?=$questao->getEnunciado()?>" id="enunciadoId" required>
                </div>

                <div class="form-field mb-3">
                    <label for="valorQuestaoId" class="form-label">Valor da questão:</label>
                    <input type="number" step="1" min="1" class="form-control" name="valorQuestao" value="<?=$questao->getValorQuestao()?>" id="valorQuestaoId" required>
                </div>

                <div class="form-field mb-3">
                    <label for="materiaId" class="form-label">Materia:</label>
                    <input type="text" class="form-control" name="materia" value="<?=$questao->getMateria()?>" id="materiaId" disabled required>
                </div>

                <div class="mb-3 mt-3">
                    <input type="hidden" class="form-control" name="questaoId" value="<?=$questao->getId()?>" id="questaoId" required>
                    <button type="submit" name="operacao" value="editar_questao" class="btn btn-primary">Editar</button>
                    <a href="questoes.php"><button type="button" class="btn btn-secondary">Voltar</button></a>
                </div>
            </form>

            <?php if(isset($_SESSION['status_edicao_questao'])): ?>
                <div class="form-field mb-3">
                    <p><?= $_SESSION['status_edicao_questao'] ? '<i style="color: green">Questão alterada com sucesso!</i>' : '<i style="color: red">Falha ao alterar a questão</i>'?></p>
                </div>
            <?php unset($_SESSION['status_edicao_questao']); endif; ?>

            <?php if(isset($_SESSION['status_exclusao_alternativa'])): ?>
                <div class="form-field mb-3">
                    <p><?= $_SESSION['status_exclusao_alternativa'] ? '<i style="color: green">Alternativa excluida com sucesso!</i>' : '<i style="color: red">Falha ao excluir a alternativa</i>'?></p>
                </div>
            <?php unset($_SESSION['status_exclusao_alternativa']); endif; ?>

            <?php if(isset($_SESSION['status_cadastro_alternativa'])): ?>
                <div class="form-field mb-3">
                    <p><?= $_SESSION['status_cadastro_alternativa'] ? '<i style="color: green">Alternativa criada com sucesso!</i>' : '<i style="color: red">Falha ao criar nova alternativa</i>'?></p>
                </div>
            <?php unset($_SESSION['status_cadastro_alternativa']); endif; ?>

            <hr>

            <h1>Nova alternativa</h1>

            <form action="../../controller/ProfessorController.php" method="POST">
                <div class="form-field mb-3">
                    <label for="descricaoId" class="form-label">Descricao:</label>
                    <input type="text" class="form-control" name="descricao" id="descricaoId" required>
                </div>

                <p>Resposta correta:</p>

                <div class="form-field">
                    <input class="radio" name="respostaCorreta" type="radio" value="1" id="radioLabel" required/>
                    <label for="radioLabel">Sim</label>
                </div>

                <div class="form-field">
                    <input class="radio" name="respostaCorreta" type="radio" value="0" id="radioLabel2" />
                    <label for="radioLabel2">Não</label>
                </div>

                <div class="mb-3 mt-3">
                    <input type="hidden" class="form-control" name="questaoId" value="<?=$questao->getId()?>" id="questaoId" required>
                    <button type="submit" name="operacao" value="cadastrar_alternativa_questao" class="btn btn-primary">Enviar</button>
                </div>
            </form>

            <hr>
            
            <h1>Alternativas</h1>
                <?php var_dump($questao);?>
            <?php foreach($questao->getAlternativas() as $indice => $alternativa): ?>
                <form action="../../controller/ProfessorController.php" method="POST">
                    <div class="form-field mb-3">
                        <label for="descricaoId" class="form-label">Alternativa <?=$indice + 1?>:</label>
                        <input type="text" class="form-control" name="descricao" value="<?=$alternativa->getDescricao()?>" id="descricaoId" required>
                    </div>

                    <p>Resposta correta:</p>

                    <div class="form-field">
                        <input class="radio" name="respostaCorreta" type="radio" value="1" id="radioLabel" <?=$alternativa->isRespostaCorreta() ? 'checked' : ''?> required/>
                        <label for="radioLabel">Sim</label>
                    </div>

                    <div class="form-field">
                        <input class="radio" name="respostaCorreta" type="radio" value="0" <?=!$alternativa->isRespostaCorreta() ? 'checked' : ''?> id="radioLabel2" />
                        <label for="radioLabel2">Não</label>
                    </div>

                    <div class="mb-3 mt-3">
                        <input type="hidden" class="form-control" name="questaoId" value="<?=$questao->getId()?>" id="questaoId" required>
                        <input type="hidden" class="form-control" name="alternativaId" value="<?=$alternativa->getId()?>" id="alternativaId" required>
                        <button type="submit" name="operacao" value="editar_alternativa_questao" class="btn btn-primary">Editar</button>
                        <a href="../../controller/ProfessorController.php?operacao=excluir_alternativa_questao&alternativaId=<?=$alternativa->getId()?>&questaoId=<?=$questao->getId()?>"><button type="button" class="btn btn-danger">Excluir</button></a>
                    </div>
                </form>
                
                <?php if(isset($_SESSION["status_edicao_alternativa_{$alternativa->getId()}"])): ?>
                    <div class="form-field mb-3">
                        <p><?= $_SESSION["status_edicao_alternativa_{$alternativa->getId()}"] ? '<i style="color: green">Alternativa alterada com sucesso!</i>' : '<i style="color: red">Falha ao alterar a alternativa</i>'?></p>
                    </div>
                <?php unset($_SESSION["status_edicao_alternativa_{$alternativa->getId()}"]); endif; ?> 
            <?php endforeach; ?>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>