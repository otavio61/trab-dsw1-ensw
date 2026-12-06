<?php 
    require_once '../../model/VO/Questionario.php';

    session_start(); 

    if(!isset($_SESSION['id'])) {
        header("Location: ../../"); 
        exit;
    }else if(!isset($_SESSION['questionarios']) || !isset($_SESSION['respostas'])){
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

    <body class="container">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="./">BAT</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" aria-current="page" href="./">Página inicial</a></li>
                        <li class="nav-item"><a class="nav-link active" href="../../controller/ProfessorController.php?operacao=buscar_questionarios_listagem">Questionários</a></li>
                        <!-- <li class="nav-item"><a class="nav-link" href="#">Pricing</a></li> -->
                        <?php if($_SESSION['tipo_usuario'] == 1):?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Ações do professor</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="../../controller/ProfessorController.php?operacao=obter_questoes">Visualizar banco de questões</a></li>
                                    <li><a class="dropdown-item" href="../../controller/ProfessorController.php?operacao=buscar_questionarios_edicao">Visualizar questionários</a></li>
                                    <!-- <li><a class="dropdown-item" href="#">Something else here</a></li> -->
                                </ul>
                            </li>
                        <?php endif;?>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container py-5">
            <h3 class="mb-4">Questionários disponíveis</h3>

            <div class="row g-4">
                <?php foreach($_SESSION['questionarios'] as $questionario): ?>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">

                            <div class="text-primary mb-3">
                                <i class="bi bi-pc-display fs-1"></i>
                            </div>

                            <h5 class="card-title"><?=$questionario->getTitulo()?></h5>

                            <p class="card-text text-muted"><?=date_format(date_create($questionario->getDataCriacao()), 'd/m/Y') ?></p>

                            <div class="d-flex justify-content-between mb-3">
                                <small class="text-muted"><i class="bi bi-list-check"></i><?=$questionario->getMateria()?></small>
                                <small class="text-muted"><i class="bi bi-clock"></i><?=$questionario->getPontuacao();?> pontos</small>
                            </div>

                            <a href="tentativa-questionario.php?id=<?=$questionario->getId()?>"class="btn btn-primary w-100"><i class="bi bi-play-fill"></i>Iniciar questionário</a>

                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
                    
        <hr>

        <h3>Respostas anteriores</h1>

        <div class="container py-5">
            
            <div class="row g-4">
                <?php foreach($_SESSION['respostas']['tentativa_usuario'] as $indice => $tentativa): ?>
                    <?php $questionario = $_SESSION['questionarios'][array_search($tentativa['id_questionario'], array_map(fn(Questionario $q) => $q->getId(), $_SESSION['questionarios']))];?>
                    
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">

                            <div class="text-primary mb-3">
                                <i class="bi bi-pc-display fs-1"></i>
                            </div>

                            <h5 class="card-title"><?=$questionario->getTitulo()?></h5>

                            <div class="d-flex justify-content-between mb-3">
                                <small class="text-muted"><i class="bi bi-list-check"></i><?=$questionario->getMateria()?></small>
                            </div>

                            <a href="visualizar-resposta.php?idQuestionario=<?=$questionario->getId()?>&idTentativa=<?= $tentativa['id']?>"class="btn btn-primary w-100"><i class="bi bi-play-fill"></i>Visualizar Resultado</a>

                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <a href="./" class="btn btn-secondary">Voltar</a>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </body>
</html>